<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_login_and_access_dashboard_and_exports(): void
    {
        $admin = User::query()->create([
            'name' => 'Admin Griyasoft',
            'email' => 'admin@griyasoft.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $this->get('/admin/dashboard')->assertRedirect('/login');

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Attendance Analytics');

        $this->actingAs($admin)
            ->get('/admin/students')
            ->assertOk()
            ->assertSee('Data Siswa PKL');

        $this->actingAs($admin)
            ->get('/admin/students-recap')
            ->assertOk()
            ->assertSee('Rekap Peserta PKL');

        $this->actingAs($admin)
            ->get('/admin/students-recap/export')
            ->assertOk();

        $this->actingAs($admin)
            ->get('/admin/attendances')
            ->assertOk()
            ->assertSee('Rekap Absensi Siswa PKL');

        $this->actingAs($admin)
            ->get('/admin/work-schedules')
            ->assertOk()
            ->assertSee('Konfigurasi Jam Kerja');

        foreach (['/admin/articles', '/admin/products', '/admin/messages', '/admin/galleries', '/admin/testimonials', '/admin/projects', '/admin/payments', '/admin/cashbooks', '/admin/alumni'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }
}
