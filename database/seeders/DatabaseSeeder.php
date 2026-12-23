<?php

namespace Database\Seeders;

use App\Models\Journal;
use App\Models\Major;
use App\Models\Mentor;
use App\Models\School;
use App\Models\Student;
use App\Models\User;
use App\Models\WorkSchedule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin Utama
        User::query()->firstOrCreate(
            ['email' => 'admin@griyasoft.id'],
            [
                'name' => 'Admin Griyasoft',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081234567890',
            ]
        );

        // 2. Jadwal Kerja & Lokasi GPS Default
        WorkSchedule::query()->firstOrCreate(
            ['name' => 'Kantor Utama Griyasoft'],
            [
                'office_address' => 'Banjarnegara, Jawa Tengah',
                'latitude' => -7.3900000,
                'longitude' => 109.6900000,
                'radius_meters' => 100,
                'gps_required' => true,
                'check_in_start' => '07:00:00',
                'check_in_end' => '09:00:00',
                'late_after' => '08:00:00',
                'check_out_start' => '16:00:00',
                'is_active' => true,
            ]
        );

        // 3. Master Sekolah & Jurusan (diperlukan untuk akun & pendaftaran siswa)
        $school1 = School::query()->firstOrCreate(['name' => 'SMKN 1 Pejawaran'], ['address' => 'Pejawaran, Banjarnegara', 'contact_person' => 'Bpk. Hendra', 'phone' => '081211112222']);
        $school2 = School::query()->firstOrCreate(['name' => 'SMKN 1 Bawang'], ['address' => 'Bawang, Banjarnegara', 'contact_person' => 'Ibu Ratna', 'phone' => '081233334444']);
        $school3 = School::query()->firstOrCreate(['name' => 'SMKN 1 Bukateja'], ['address' => 'Bukateja, Purbalingga', 'contact_person' => 'Bpk. Wahyu', 'phone' => '081255556666']);

        $major1 = Major::query()->firstOrCreate(['name' => 'PENGEMBANGAN PERANGKAT LUNAK DAN GIM'], ['code' => 'PPLG']);
        $major2 = Major::query()->firstOrCreate(['name' => 'TEKNIK JARINGAN KOMPUTER DAN TELEKOMUNIKASI'], ['code' => 'TJKT']);
        $major3 = Major::query()->firstOrCreate(['name' => 'DESAIN KOMUNIKASI VISUAL'], ['code' => 'DKV']);

        // 4. Akun Mentor
        $mentorUser = User::query()->firstOrCreate(
            ['email' => 'dafa@griyasoft.id'],
            [
                'name' => "Dafa' Syafiq Nazhif Dhaifulloh",
                'password' => Hash::make('password'),
                'role' => 'mentor',
                'phone' => '081262270465',
            ]
        );
        $mentor = Mentor::query()->firstOrCreate(
            ['email' => 'dafa@griyasoft.id'],
            [
                'user_id' => $mentorUser->id,
                'name' => "Dafa' Syafiq Nazhif Dhaifulloh",
                'phone' => '081262270465',
                'division' => 'Software Engineering',
                'is_active' => true,
            ]
        );
        if (! $mentor->user_id) {
            $mentor->update(['user_id' => $mentorUser->id]);
        }

        $mentorUser2 = User::query()->firstOrCreate(
            ['email' => 'andi@griyasoft.id'],
            [
                'name' => 'Andi Wijaya',
                'password' => Hash::make('password'),
                'role' => 'mentor',
                'phone' => '081277778888',
            ]
        );
        $mentor2 = Mentor::query()->firstOrCreate(
            ['email' => 'andi@griyasoft.id'],
            [
                'user_id' => $mentorUser2->id,
                'name' => 'Andi Wijaya',
                'phone' => '081277778888',
                'division' => 'Mobile Development',
                'is_active' => true,
            ]
        );

        // 5. Akun Siswa (Aktif, Pending, Alumni) tanpa data dummy transaksi/log
        $sampleStudents = [
            [
                'name' => 'Aisyah',
                'email' => 'siswa@griyasoft.id',
                'gender' => 'PEREMPUAN',
                'school' => $school1,
                'major' => $major1,
                'mentor' => $mentor,
                'has_laptop' => true,
                'is_boarding' => true,
                'start_date' => now()->startOfMonth()->toDateString(),
                'end_date' => now()->startOfMonth()->addMonths(4)->toDateString(),
                'status' => 'APPROVED',
            ],
            [
                'name' => 'Zahrotul Fitriyah',
                'email' => 'zahrotul@griyasoft.id',
                'gender' => 'PEREMPUAN',
                'school' => $school1,
                'major' => $major1,
                'mentor' => $mentor,
                'has_laptop' => true,
                'is_boarding' => false,
                'start_date' => now()->startOfMonth()->toDateString(),
                'end_date' => now()->startOfMonth()->addMonths(4)->toDateString(),
                'status' => 'APPROVED',
            ],
            [
                'name' => 'Rizky Pratama',
                'email' => 'rizky@griyasoft.id',
                'gender' => 'LAKI-LAKI',
                'school' => $school2,
                'major' => $major2,
                'mentor' => null,
                'has_laptop' => true,
                'is_boarding' => false,
                'start_date' => now()->startOfMonth()->toDateString(),
                'end_date' => now()->startOfMonth()->addMonths(4)->toDateString(),
                'status' => 'PENDING',
            ],
            [
                'name' => 'Nadia Putri',
                'email' => 'nadia@griyasoft.id',
                'gender' => 'PEREMPUAN',
                'school' => $school3,
                'major' => $major3,
                'mentor' => $mentor2,
                'has_laptop' => true,
                'is_boarding' => true,
                'start_date' => now()->startOfMonth()->toDateString(),
                'end_date' => now()->startOfMonth()->addMonths(4)->toDateString(),
                'status' => 'APPROVED',
            ],
            [
                'name' => 'Bagas Pratama',
                'email' => 'alumni@griyasoft.id',
                'gender' => 'LAKI-LAKI',
                'school' => $school3,
                'major' => $major1,
                'mentor' => $mentor,
                'has_laptop' => true,
                'is_boarding' => true,
                'start_date' => now()->subMonths(5)->startOfMonth()->toDateString(),
                'end_date' => now()->subDays(5)->toDateString(),
                'status' => 'COMPLETED',
            ],
        ];

        foreach ($sampleStudents as $item) {
            $user = User::query()->firstOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'password' => Hash::make('password'),
                    'role' => 'siswa',
                ]
            );

            $student = Student::query()->firstOrCreate(
                ['user_id' => $user->id],
                [
                    'school_id' => $item['school']->id,
                    'major_id' => $item['major']->id,
                    'mentor_id' => $item['mentor']?->id,
                    'gender' => $item['gender'],
                    'has_laptop' => $item['has_laptop'],
                    'is_boarding' => $item['is_boarding'],
                    'start_date' => $item['start_date'],
                    'end_date' => $item['end_date'],
                    'status' => $item['status'],
                ]
            );

            if ($item['status'] === 'APPROVED') {
                Journal::query()->firstOrCreate(
                    ['student_id' => $student->id, 'date' => today()->subDays(2)->toDateString()],
                    [
                        'title' => 'Integrasi API Presensi & Validasi Lokasi',
                        'activity' => 'Mempelajari endpoint Laravel Sanctum serta menguji alur presensi masuk dan pulang.',
                        'obstacles' => 'Penyesuaian akurasi GPS di dalam ruangan.',
                        'progress' => 100,
                        'status' => 'REVIEWED',
                        'mentor_note' => 'Bagus, lanjutkan pengujian di perangkat fisik.',
                    ]
                );

                Journal::query()->firstOrCreate(
                    ['student_id' => $student->id, 'date' => today()->toDateString()],
                    [
                        'title' => 'Pengembangan Modul Rekap & Laporan PKL',
                        'activity' => 'Menyusun tampilan rekap kehadiran bulanan siswa dan sinkronisasi tagihan.',
                        'obstacles' => null,
                        'progress' => 85,
                        'status' => 'SUBMITTED',
                    ]
                );
            }
        }
    }
}
