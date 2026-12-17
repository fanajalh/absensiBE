<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Major;
use App\Models\Mentor;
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

        $mentor = Mentor::query()->firstOrCreate(
            ['email' => 'dafa@griyasoft.id'],
            [
                'name' => "Dafa' Syafiq Nazhif Dhaifulloh",
                'division' => 'Software Engineering',
                'is_active' => true,
            ]
        );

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
    }
}
