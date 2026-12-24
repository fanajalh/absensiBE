<?php

namespace Tests\Feature;

use App\Models\ApkRelease;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApkReleaseTest extends TestCase
{
    use RefreshDatabase;

    private string $storageRoot;

    protected function setUp(): void
    {
        parent::setUp();

        $this->storageRoot = sys_get_temp_dir().DIRECTORY_SEPARATOR.'griyasoft-apk-tests-'.bin2hex(random_bytes(8));
        File::ensureDirectoryExists($this->storageRoot.DIRECTORY_SEPARATOR.'views');
        config(['filesystems.disks.local.root' => $this->storageRoot]);
        config(['view.compiled' => $this->storageRoot.DIRECTORY_SEPARATOR.'views']);
        Storage::forgetDisk('local');
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->storageRoot);

        parent::tearDown();
    }

    public function test_admin_can_publish_an_apk_for_website_download_and_app_updates(): void
    {
        $this->get(route('apk.download'))->assertNotFound();
        $this->get(route('apk.version'))->assertNotFound();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get(route('admin.apk.index'))
            ->assertOk()
            ->assertSee('Kelola APK Android');

        $this->actingAs($admin)
            ->post(route('admin.apk.update'), [
                'version' => '1.2.3',
                'build_number' => 42,
                'release_notes' => 'Perbaikan keamanan dan stabilitas.',
                'apk' => UploadedFile::fake()->create('griyasoft.apk', 32, 'application/vnd.android.package-archive'),
            ])
            ->assertRedirect(route('admin.apk.index'));

        $release = ApkRelease::query()->firstOrFail();
        Storage::disk('local')->assertExists($release->file_path);

        $this->get(route('apk.version'))
            ->assertOk()
            ->assertHeader('Cache-Control', 'no-store, private')
            ->assertJsonPath('version', '1.2.3')
            ->assertJsonPath('build_number', 42)
            ->assertJsonPath('download_url', route('apk.download'));

        $this->get(route('apk.download'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/vnd.android.package-archive')
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        $this->actingAs($admin)
            ->post(route('admin.apk.update'), [
                'version' => '1.2.4',
                'build_number' => 42,
                'release_notes' => 'Build yang tidak bertambah harus ditolak.',
                'apk' => UploadedFile::fake()->create('griyasoft.apk', 32, 'application/vnd.android.package-archive'),
            ])
            ->assertSessionHasErrors('build_number');

        $this->assertSame($release->file_path, ApkRelease::query()->firstOrFail()->file_path);
    }

    public function test_only_an_admin_can_upload_an_apk(): void
    {
        $student = User::factory()->create(['role' => 'siswa']);

        $this->actingAs($student)
            ->get(route('admin.apk.index'))
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('apk_releases', 0);
    }

    public function test_admin_upload_rejects_files_without_the_apk_extension(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.apk.update'), [
                'version' => '1.2.3',
                'build_number' => 42,
                'release_notes' => null,
                'apk' => UploadedFile::fake()->create('release.zip', 32, 'application/zip'),
            ])
            ->assertSessionHasErrors('apk');

        $this->assertDatabaseCount('apk_releases', 0);
    }
}
