<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Attendance;
use App\Models\Major;
use App\Models\Mentor;
use App\Models\Product;
use App\Models\School;
use App\Models\Student;
use App\Models\StudentPayment;
use App\Models\User;
use App\Models\WorkSchedule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'admin@griyasoft.id'],
            [
                'name' => 'Admin Griyasoft',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081234567890',
            ]
        );

        WorkSchedule::query()->firstOrCreate(
            ['name' => 'Kantor Utama Griyasoft'],
            [
                'office_address' => 'Banjarnegara, Jawa Tengah',
                'latitude' => -7.3900000,
                'longitude' => 109.6900000,
                'radius_meters' => 100,
                'check_in_start' => '07:00:00',
                'check_in_end' => '09:00:00',
                'late_after' => '08:00:00',
                'check_out_start' => '16:00:00',
                'is_active' => true,
            ]
        );

        $school1 = School::query()->firstOrCreate(['name' => 'SMKN 1 Pejawaran'], ['address' => 'Pejawaran, Banjarnegara']);
        $school2 = School::query()->firstOrCreate(['name' => 'SMKN 1 Bawang'], ['address' => 'Bawang, Banjarnegara']);

        $major1 = Major::query()->firstOrCreate(['name' => 'PENGEMBANGAN PERANGKAT LUNAK DAN GIM'], ['code' => 'PPLG']);
        $major2 = Major::query()->firstOrCreate(['name' => 'TEKNIK JARINGAN KOMPUTER DAN TELEKOMUNIKASI'], ['code' => 'TJKT']);

        $mentorUser = User::query()->firstOrCreate(
            ['email' => 'dafa@griyasoft.id'],
            [
                'name' => "Dafa' Syafiq Nazhif Dhaifulloh",
                'password' => Hash::make('password'),
                'role' => 'mentor',
            ]
        );

        $mentor = Mentor::query()->firstOrCreate(
            ['email' => 'dafa@griyasoft.id'],
            [
                'user_id' => $mentorUser->id,
                'name' => "Dafa' Syafiq Nazhif Dhaifulloh",
                'division' => 'Software Engineering',
                'is_active' => true,
            ]
        );
        if (! $mentor->user_id) {
            $mentor->update(['user_id' => $mentorUser->id]);
        }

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
                'status' => 'PENDING',
            ],
        ];

        foreach ($sampleStudents as $idx => $item) {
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
                    'start_date' => now()->startOfMonth()->toDateString(),
                    'end_date' => now()->startOfMonth()->addMonths(4)->toDateString(),
                    'status' => $item['status'],
                ]
            );

            if ($idx === 0) {
                $todayAttendance = Attendance::query()
                    ->where('student_id', $student->id)
                    ->whereDate('date', today())
                    ->first();
                if (! $todayAttendance) {
                    Attendance::query()->create([
                        'student_id' => $student->id,
                        'date' => today()->toDateString(),
                        'check_in_at' => now()->setTime(7, 45),
                        'check_in_lat' => -7.3900100,
                        'check_in_lng' => 109.6900200,
                        'check_in_distance' => 12,
                        'status' => 'HADIR',
                    ]);
                }

                $months = [
                    ['Desember 2026', '2026-12-01'],
                    ['Januari 2027', '2027-01-01'],
                    ['Februari 2027', '2027-02-01'],
                    ['Maret 2027', '2027-03-01'],
                ];
                foreach ($months as [$label, $dueDate]) {
                    StudentPayment::query()->firstOrCreate(
                        ['student_id' => $student->id, 'title' => $label],
                        [
                            'period_type' => 'PERIODE BULANAN',
                            'due_date' => $dueDate,
                            'amount' => 300000,
                            'status' => 'BELUM',
                        ]
                    );
                }
            }
        }

        // Seed public Products & Articles so landing cards open real detail pages
        $seedProducts = [
            [
                'name' => 'Absensi PKL Flutter',
                'category' => 'APK',
                'description' => "Aplikasi absensi mobile Android berbasis Flutter untuk peserta PKL Griyasoft.\n\nFitur utama:\n- Validasi radius GPS (geofencing) real-time\n- Verifikasi foto selfie masuk (IN) dan pulang (OUT)\n- Jurnal harian, pengajuan izin/sakit, tagihan, dan portofolio proyek",
                'price' => 0,
                'is_active' => true,
            ],
            [
                'name' => 'Admin Command Center',
                'category' => 'WEB',
                'description' => "Dashboard web terpusat berbasis Laravel untuk mengelola seluruh ekosistem PKL.\n\nFitur utama:\n- Approval siswa baru & penugasan mentor\n- Monitoring presensi harian lengkap dengan foto IN/OUT\n- Analitik lengkap, manajemen proyek, pembayaran, dan pembukuan kas",
                'price' => 0,
                'is_active' => true,
            ],
            [
                'name' => 'Griyasoft Sanctum API',
                'category' => 'API',
                'description' => "REST API v1 aman berbasis Laravel Sanctum yang menghubungkan aplikasi mobile Flutter, web PWA, dan dashboard admin.\n\nMendukung autentikasi token, konfigurasi geofencing GPS dinamis, unggah foto presensi, jurnal, proyek, dan pembayaran.",
                'price' => 0,
                'is_active' => true,
            ],
            [
                'name' => 'Rekap & Export Otomatis',
                'category' => 'REPORT',
                'description' => "Sistem pelaporan dan ekspor data kehadiran serta peserta PKL otomatis dalam format PDF cetak dan Excel CSV.\n\nMemudahkan pembimbing sekolah dan admin memantau kedisiplinan siswa secara periodik.",
                'price' => 0,
                'is_active' => true,
            ],
        ];
        foreach ($seedProducts as $p) {
            Product::query()->firstOrCreate(['name' => $p['name']], $p);
        }

        $seedArticles = [
            [
                'title' => 'Peluncuran Aplikasi Absensi PKL Mobile dengan Validasi Radius GPS',
                'slug' => 'peluncuran-aplikasi-absensi-pkl-mobile-gps',
                'category' => 'Produk',
                'excerpt' => 'Griyasoft resmi merilis aplikasi mobile PKL dengan validasi lokasi GPS real-time dan foto selfie IN/OUT.',
                'content' => "Griyasoft resmi meluncurkan aplikasi absensi PKL berbasis Flutter yang terintegrasi penuh dengan dashboard web Admin & Mentor.\n\nMelalui fitur geofencing GPS dan verifikasi foto selfie, setiap presensi masuk dan pulang siswa tercatat akurat beserta jarak dari kantor.\n\nSelain presensi, siswa juga dapat mengisi jurnal harian, mengunggah proyek PKL, memeriksa tagihan, hingga mengajukan izin atau sakit langsung dari ponsel.",
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Penyambutan Peserta PKL SMKN Partner Gelombang Baru 2026',
                'slug' => 'penyambutan-peserta-pkl-smkn-partner-2026',
                'category' => 'Kegiatan',
                'excerpt' => 'Peserta PKL dari berbagai SMK mitra memulai program bimbingan industri di Griyasoft Banjarnegara.',
                'content' => "Gelombang baru peserta PKL dari SMKN 1 Pejawaran, SMKN 1 Bawang, dan sekolah mitra lainnya resmi bergabung di Griyasoft.\n\nSelama program berlangsung, setiap siswa didampingi oleh mentor divisi untuk mengerjakan proyek nyata mulai dari pengembangan web Laravel, aplikasi mobile Flutter, hingga UI/UX design.",
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Bagaimana Kurikulum Proyek Nyata Mempercepat Kesiapan Kerja Siswa',
                'slug' => 'kurikulum-proyek-nyata-kesiapan-kerja-siswa',
                'category' => 'Alumni',
                'excerpt' => 'Pendekatan belajar berbasis proyek industri membantu siswa PKL membangun portofolio sebelum lulus.',
                'content' => "Di Griyasoft, siswa PKL tidak hanya mempelajari teori tetapi langsung terlibat dalam siklus pengembangan perangkat lunak nyata.\n\nMelalui pencatatan jurnal harian yang direview mentor dan publikasi portofolio proyek, lulusan PKL memiliki bekal pengalaman teknis, kolaborasi tim, dan disiplin kerja yang siap digunakan di dunia industri.",
                'is_published' => true,
                'published_at' => now()->subDays(9),
            ],
        ];
        foreach ($seedArticles as $a) {
            Article::query()->firstOrCreate(['slug' => $a['slug']], $a);
        }
    }
}
