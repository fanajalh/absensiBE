<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use App\Models\WorkSchedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AttendanceApiTest extends TestCase
{
    use RefreshDatabase;

    private function createApprovedStudent(): User
    {
        WorkSchedule::query()->create([
            'name' => 'Kantor Utama Griyasoft',
            'latitude' => -7.3900000,
            'longitude' => 109.6900000,
            'radius_meters' => 100,
            'check_in_start' => '07:00:00',
            'check_in_end' => '09:00:00',
            'late_after' => '08:00:00',
            'check_out_start' => '16:00:00',
            'is_active' => true,
        ]);

        $user = User::query()->create([
            'name' => 'Siswa Test',
            'email' => 'siswa.test@griyasoft.id',
            'password' => Hash::make('password123'),
            'role' => 'siswa',
        ]);

        Student::query()->create([
            'user_id' => $user->id,
            'gender' => 'LAKI-LAKI',
            'status' => 'APPROVED',
        ]);

        return $user;
    }

    public function test_student_can_login_and_fetch_profile(): void
    {
        $user = $this->createApprovedStudent();

        $login = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $login->assertOk()
            ->assertJsonStructure(['token', 'user', 'schedule']);

        $token = $login->json('token');

        $this->withToken($token)
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('user.email', $user->email);
    }

    public function test_check_in_rejects_outside_geofence_and_accepts_inside_geofence(): void
    {
        Storage::fake('public');
        $this->travelTo(today()->setTime(7, 45));
        $user = $this->createApprovedStudent();
        $token = $user->createToken('test')->plainTextToken;

        // Outside geofence (~10 km away)
        $this->withToken($token)
            ->post('/api/v1/attendance/check-in', [
                'latitude' => -7.4900000,
                'longitude' => 109.6900000,
                'photo' => UploadedFile::fake()->image('selfie.jpg', 320, 320),
            ], ['Accept' => 'application/json'])
            ->assertStatus(422);

        // Inside geofence (~10m away)
        $this->withToken($token)
            ->post('/api/v1/attendance/check-in', [
                'latitude' => -7.3900500,
                'longitude' => 109.6900500,
                'photo' => UploadedFile::fake()->image('selfie.jpg', 320, 320),
            ], ['Accept' => 'application/json'])
            ->assertCreated()
            ->assertJsonPath('attendance.date', today()->toDateString());

        // Check-out inside geofence (after check_out_start)
        $this->travelTo(today()->setTime(16, 15));
        $this->withToken($token)
            ->post('/api/v1/attendance/check-out', [
                'latitude' => -7.3900500,
                'longitude' => 109.6900500,
                'photo' => UploadedFile::fake()->image('selfie-out.jpg', 320, 320),
            ], ['Accept' => 'application/json'])
            ->assertOk();

        // History
        $this->withToken($token)
            ->getJson('/api/v1/attendance/history')
            ->assertOk()
            ->assertJsonPath('meta.total', 1);
    }
}
