<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Attendance;
use App\Models\Mentor;
use App\Models\Product;
use App\Models\School;
use App\Models\Student;
use App\Models\StudentPayment;
use App\Models\User;
use App\Support\SecurityHelper;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SecurityAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_security_headers_are_applied_to_web_and_api_responses(): void
    {
        $webRes = $this->get('/');
        $webRes->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Cross-Origin-Opener-Policy', 'same-origin');
        $this->assertStringContainsString('camera=(self)', (string) $webRes->headers->get('Permissions-Policy'));

        $apiRes = $this->getJson('/api/v1/attendance/config');
        $apiRes->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_api_login_is_rate_limited(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->postJson('/api/v1/auth/login', [
                'email' => 'bruteforce@example.com',
                'password' => 'wrong-pass',
            ])->assertStatus(401);
        }

        $this->postJson('/api/v1/auth/login', [
            'email' => 'bruteforce@example.com',
            'password' => 'wrong-pass',
        ])->assertStatus(429);
    }

    public function test_project_upload_blocks_dangerous_file_types_and_unsafe_urls(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'siswa']);
        Student::query()->create([
            'user_id' => $user->id,
            'status' => 'APPROVED',
        ]);
        Sanctum::actingAs($user);

        $htmlPayload = UploadedFile::fake()->create('xss.html', 10, 'text/html');
        $this->postJson('/api/v1/student/projects', [
            'name' => 'Test Project',
            'description' => 'Testing file allowlist',
            'file' => $htmlPayload,
        ])->assertStatus(422)->assertJsonValidationErrors(['file']);

        $this->postJson('/api/v1/student/projects', [
            'name' => 'Bad URL Project',
            'description' => 'Testing URL scheme check',
            'project_url' => 'javascript:alert(1)',
        ])->assertStatus(422)->assertJsonValidationErrors(['project_url']);
    }

    public function test_pending_and_rejected_students_cannot_mutate_api_modules(): void
    {
        $user = User::factory()->create(['role' => 'siswa']);
        Student::query()->create([
            'user_id' => $user->id,
            'status' => 'REJECTED',
        ]);
        Sanctum::actingAs($user);

        $this->postJson('/api/v1/student/journals', [
            'activity' => 'Attempting write while rejected',
        ])->assertStatus(403);

        $this->postJson('/api/v1/student/projects', [
            'name' => 'Unauthorized',
            'description' => 'Should fail',
        ])->assertStatus(403);
    }

    public function test_cannot_overwrite_paid_payment_proof(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'siswa']);
        $student = Student::query()->create([
            'user_id' => $user->id,
            'status' => 'APPROVED',
        ]);
        $payment = StudentPayment::query()->create([
            'student_id' => $student->id,
            'title' => 'Bulan 1',
            'amount' => 300000,
            'status' => 'LUNAS',
            'paid_at' => today(),
        ]);

        Sanctum::actingAs($user);

        $this->postJson("/api/v1/student/payments/{$payment->id}/proof", [
            'proof' => UploadedFile::fake()->image('proof.jpg', 300, 300),
        ])->assertStatus(422);
    }

    public function test_student_project_is_visible_to_its_owner_in_web_and_api(): void
    {
        $owner = User::factory()->create(['role' => 'siswa']);
        Student::query()->create(['user_id' => $owner->id, 'status' => 'APPROVED']);
        Sanctum::actingAs($owner);
        $this->postJson('/api/v1/student/projects', [
            'name' => 'Proyek QA',
            'description' => 'Integrasi portal dan aplikasi',
        ])->assertCreated();
        $this->getJson('/api/v1/student/projects')->assertOk()->assertJsonPath('data.0.name', 'Proyek QA');
        $this->actingAs($owner, 'web')->get(route('student.projects'))->assertOk()->assertSee('Proyek QA');

        $other = User::factory()->create(['role' => 'siswa']);
        Student::query()->create(['user_id' => $other->id, 'status' => 'APPROVED']);
        Sanctum::actingAs($other);
        $this->getJson('/api/v1/student/projects')->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_new_payment_proof_requires_a_valid_temporary_url(): void
    {
        $user = User::factory()->create(['role' => 'siswa']);
        $student = Student::query()->create(['user_id' => $user->id, 'status' => 'APPROVED']);
        $payment = StudentPayment::query()->create(['student_id' => $student->id, 'title' => 'Tagihan QA']);
        Sanctum::actingAs($user);
        try {
            $response = $this->postJson("/api/v1/student/payments/{$payment->id}/proof", [
                'proof' => UploadedFile::fake()->image('bukti.jpg'),
            ])->assertOk();
            $url = $response->json('data.proof_url');
            $this->get($url)->assertOk();
            $this->travel(31)->minutes();
            $this->get($url)->assertForbidden();
        } finally {
            if ($path = $payment->fresh()->proof_photo) {
                Storage::disk('local')->delete($path);
            }
        }
    }

    public function test_legacy_sensitive_files_move_to_private_storage_without_changing_references(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $path = 'attendances/2026-12/old-check-in.jpg';
        Storage::disk('public')->put($path, 'legacy-private-photo');
        $user = User::factory()->create(['role' => 'siswa']);
        $student = Student::query()->create(['user_id' => $user->id, 'status' => 'APPROVED']);
        $attendance = Attendance::query()->create([
            'student_id' => $student->id,
            'date' => today(),
            'check_in_photo' => $path,
            'status' => 'HADIR',
        ]);

        $this->artisan('files:secure-sensitive')
            ->expectsOutput('1 unique files and 1 database references checked.')
            ->assertSuccessful();
        Storage::disk('public')->assertExists($path);
        Storage::disk('local')->assertMissing($path);

        $this->artisan('files:secure-sensitive', ['--apply' => true])->assertSuccessful();
        Storage::disk('public')->assertMissing($path);
        Storage::disk('local')->assertExists($path);
        $this->assertSame('private/'.$path, $attendance->fresh()->check_in_photo);

        $url = $attendance->fresh()->check_in_photo_url;
        $this->get($url)->assertOk();
        $this->get('/storage/'.$path)->assertNotFound();
        $this->travel(11)->minutes();
        $this->get($url)->assertForbidden();
    }

    public function test_mentor_search_does_not_leak_other_mentors_students(): void
    {
        $school = School::query()->create(['name' => 'SMK Negeri Rahasia']);

        $mentorUserA = User::factory()->create(['role' => 'mentor', 'email' => 'mentor-a@test.id']);
        $mentorA = Mentor::query()->create(['user_id' => $mentorUserA->id, 'name' => 'Mentor A', 'email' => 'mentor-a@test.id']);

        $mentorUserB = User::factory()->create(['role' => 'mentor', 'email' => 'mentor-b@test.id']);
        $mentorB = Mentor::query()->create(['user_id' => $mentorUserB->id, 'name' => 'Mentor B', 'email' => 'mentor-b@test.id']);

        $studentUserA = User::factory()->create(['role' => 'siswa', 'name' => 'Siswa Milik A']);
        Student::query()->create(['user_id' => $studentUserA->id, 'mentor_id' => $mentorA->id, 'school_id' => $school->id, 'status' => 'APPROVED']);

        $studentUserB = User::factory()->create(['role' => 'siswa', 'name' => 'Siswa Milik B']);
        Student::query()->create(['user_id' => $studentUserB->id, 'mentor_id' => $mentorB->id, 'school_id' => $school->id, 'status' => 'APPROVED']);

        $this->actingAs($mentorUserA)
            ->get('/mentor/students?search=Rahasia')
            ->assertOk()
            ->assertSee('Siswa Milik A')
            ->assertDontSee('Siswa Milik B');
    }

    public function test_public_search_does_not_leak_inactive_products_or_draft_articles(): void
    {
        Product::query()->create([
            'name' => 'Produk Aktif',
            'category' => 'WEB',
            'description' => 'KeywordRahasia',
            'price' => 100000,
            'is_active' => true,
        ]);
        Product::query()->create([
            'name' => 'Produk Nonaktif Rahasia',
            'category' => 'WEB',
            'description' => 'KeywordRahasia',
            'price' => 100000,
            'is_active' => false,
        ]);

        Article::query()->create([
            'title' => 'Artikel Publik',
            'slug' => 'artikel-publik',
            'category' => 'Berita',
            'excerpt' => 'ExcerptRahasia',
            'is_published' => true,
            'published_at' => now(),
        ]);
        Article::query()->create([
            'title' => 'Artikel Draft Rahasia',
            'slug' => 'artikel-draft-rahasia',
            'category' => 'Berita',
            'excerpt' => 'ExcerptRahasia',
            'is_published' => false,
        ]);

        $this->get('/produk?search=KeywordRahasia')
            ->assertOk()
            ->assertSee('Produk Aktif')
            ->assertDontSee('Produk Nonaktif Rahasia');

        $this->get('/berita?search=ExcerptRahasia')
            ->assertOk()
            ->assertSee('Artikel Publik')
            ->assertDontSee('Artikel Draft Rahasia');
    }

    public function test_csv_formula_injection_cells_are_sanitized(): void
    {
        $sanitized = SecurityHelper::sanitizeCsvRow([
            '=HYPERLINK("http://example.com","click")',
            '+1+1',
            '-2+3',
            '@SUM(A1:A2)',
            'Normal Name',
        ]);

        $this->assertSame("'=HYPERLINK(\"http://example.com\",\"click\")", $sanitized[0]);
        $this->assertSame("'+1+1", $sanitized[1]);
        $this->assertSame("'-2+3", $sanitized[2]);
        $this->assertSame("'@SUM(A1:A2)", $sanitized[3]);
        $this->assertSame('Normal Name', $sanitized[4]);
    }

    public function test_rejecting_student_revokes_existing_sanctum_tokens(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $studentUser = User::factory()->create([
            'role' => 'siswa',
            'password' => Hash::make('secret123'),
        ]);
        $student = Student::query()->create([
            'user_id' => $studentUser->id,
            'status' => 'APPROVED',
        ]);

        $studentUser->createToken('flutter-app');
        $this->assertSame(1, $studentUser->tokens()->count());

        $this->actingAs($admin)
            ->patch("/admin/students/{$student->id}/status", ['status' => 'REJECTED'])
            ->assertRedirect();

        $this->assertSame(0, $studentUser->fresh()->tokens()->count());
    }
}
