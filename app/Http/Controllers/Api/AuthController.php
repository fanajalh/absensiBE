<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Major;
use App\Models\School;
use App\Models\Student;
use App\Models\User;
use App\Models\WorkSchedule;
use App\Support\SecurityHelper;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function registerOptions(): JsonResponse
    {
        // Cache plain arrays only so Laravel 13 serializable_classes=false never corrupts collections.
        $payload = Cache::remember(SecurityHelper::REGISTER_OPTIONS_CACHE, now()->addMinutes(10), fn (): array => [
            'schools' => School::query()->orderBy('name')->get(['id', 'name'])->toArray(),
            'majors' => Major::query()->orderBy('name')->get(['id', 'name', 'code'])->toArray(),
        ]);

        return response()->json($payload);
    }

    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'name' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'in:LAKI-LAKI,PEREMPUAN'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:1000'],
            'school_id' => ['nullable', 'exists:schools,id'],
            'school_name' => ['nullable', 'string', 'max:255'],
            'major_id' => ['nullable', 'exists:majors,id'],
            'major_name' => ['nullable', 'string', 'max:255'],
            'nis' => ['nullable', 'string', 'max:50'],
            'start_date' => ['required', 'date'],
            'duration_months' => ['required', 'integer', 'min:3', 'max:12'],
            'has_laptop' => ['required', 'boolean'],
            'is_boarding' => ['required', 'boolean'],
        ]);

        if (empty($validated['school_id']) && trim((string) ($validated['school_name'] ?? '')) === '') {
            return response()->json(['message' => 'Asal sekolah wajib dipilih atau diisi.'], 422);
        }

        if (empty($validated['major_id']) && trim((string) ($validated['major_name'] ?? '')) === '') {
            return response()->json(['message' => 'Program keahlian / jurusan wajib dipilih atau diisi.'], 422);
        }

        $result = DB::transaction(function () use ($validated) {
            $schoolId = $validated['school_id'] ?? null;
            if (! $schoolId && ! empty($validated['school_name'])) {
                $schoolId = School::query()->firstOrCreate(['name' => trim($validated['school_name'])])->id;
                SecurityHelper::forgetRegisterOptions();
            }

            $majorId = $validated['major_id'] ?? null;
            if (! $majorId && ! empty($validated['major_name'])) {
                $majorId = Major::query()->firstOrCreate(['name' => trim($validated['major_name'])])->id;
                SecurityHelper::forgetRegisterOptions();
            }

            $startDate = Carbon::parse($validated['start_date']);
            $endDate = $startDate->copy()->addMonths((int) $validated['duration_months']);

            $user = User::query()->create([
                'name' => trim($validated['name']),
                'email' => strtolower(trim($validated['email'])),
                'password' => Hash::make($validated['password']),
                'role' => 'siswa',
                'phone' => trim($validated['phone']),
            ]);

            $student = Student::query()->create([
                'user_id' => $user->id,
                'school_id' => $schoolId,
                'major_id' => $majorId,
                'nis' => $validated['nis'] ?? null,
                'gender' => $validated['gender'],
                'phone' => trim($validated['phone']),
                'address' => trim($validated['address']),
                'has_laptop' => (bool) $validated['has_laptop'],
                'is_boarding' => (bool) $validated['is_boarding'],
                'start_date' => $startDate->toDateString(),
                'end_date' => $endDate->toDateString(),
                'status' => 'PENDING',
            ]);

            SecurityHelper::forgetAdminCounts();

            return $student->load(['user', 'school', 'major']);
        });

        return response()->json([
            'message' => 'Pendaftaran PKL berhasil dikirim! Silakan tunggu persetujuan (Approval) Admin.',
            'status' => 'PENDING',
            'student' => [
                'name' => $result->user?->name,
                'email' => $result->user?->email,
                'school' => $result->school?->name,
                'major' => $result->major?->name,
                'start_date' => $result->start_date?->toDateString(),
                'end_date' => $result->end_date?->toDateString(),
                'duration' => $result->duration_label,
                'is_boarding' => $result->is_boarding,
                'monthly_fee' => $result->is_boarding ? 300000 : 100000,
            ],
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $email = strtolower(trim($credentials['email']));

        Student::autoGraduateExpired();

        $user = User::query()
            ->with(['mentor', 'student.school', 'student.major', 'student.mentor'])
            ->where('email', $email)
            ->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'message' => 'Email atau password salah.',
            ], 401);
        }

        if ($user->role === 'siswa') {
            if (! $user->student) {
                return response()->json([
                    'message' => 'Profil siswa PKL tidak ditemukan untuk akun ini.',
                ], 403);
            }

            if (! in_array($user->student->status, ['APPROVED', 'COMPLETED'], true)) {
                return response()->json([
                    'message' => 'Akun PKL Anda belum aktif (status: '.$user->student->status.').',
                    'status' => $user->student->status,
                ], 403);
            }
        }

        $tokenName = $credentials['device_name'] ?? 'flutter-app';
        $token = $user->createToken($tokenName)->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil.',
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => $this->formatUser($user),
            'schedule' => $this->formatSchedule(WorkSchedule::active()),
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user()->load([
            'mentor',
            'student.school',
            'student.major',
            'student.mentor',
            'student.todayAttendance',
        ]);

        return response()->json([
            'user' => $this->formatUser($user),
            'today_attendance' => $user->student?->todayAttendance
                ? AttendanceController::formatAttendance($user->student->todayAttendance)
                : null,
            'schedule' => $this->formatSchedule(WorkSchedule::active()),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'message' => 'Logout berhasil.',
        ]);
    }

    private function formatUser(User $user): array
    {
        $student = $user->student;
        $mentorProfile = $user->mentor;

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'phone' => $user->phone,
            'avatar' => $user->avatar,
            'avatar_url' => $user->avatar_url,
            'mentor_profile' => $mentorProfile ? [
                'id' => $mentorProfile->id,
                'name' => $mentorProfile->name,
                'division' => $mentorProfile->division,
                'is_active' => (bool) $mentorProfile->is_active,
            ] : null,
            'student' => $student ? [
                'id' => $student->id,
                'nis' => $student->nis,
                'gender' => $student->gender,
                'address' => $student->address,
                'has_laptop' => $student->has_laptop,
                'is_boarding' => $student->is_boarding,
                'start_date' => $student->start_date?->toDateString(),
                'end_date' => $student->end_date?->toDateString(),
                'duration' => $student->duration_label,
                'status' => $student->status,
                'school' => $student->school?->name,
                'major' => $student->major?->name,
                'mentor' => $student->mentor?->name,
            ] : null,
        ];
    }

    public static function formatSchedule(WorkSchedule $schedule): array
    {
        return [
            'id' => $schedule->id,
            'name' => $schedule->name,
            'office_address' => $schedule->office_address,
            'latitude' => $schedule->latitude,
            'longitude' => $schedule->longitude,
            'radius_meters' => $schedule->radius_meters,
            'gps_required' => (bool) ($schedule->gps_required ?? true),
            'check_in_start' => substr((string) $schedule->check_in_start, 0, 5),
            'check_in_end' => substr((string) $schedule->check_in_end, 0, 5),
            'late_after' => substr((string) $schedule->late_after, 0, 5),
            'check_out_start' => substr((string) $schedule->check_out_start, 0, 5),
        ];
    }
}
