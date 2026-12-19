<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\WorkSchedule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AttendanceController extends Controller
{
    public function config(): JsonResponse
    {
        return response()->json([
            'schedule' => AuthController::formatSchedule(WorkSchedule::active()),
            'server_time' => now()->toIso8601String(),
        ]);
    }

    public function today(Request $request): JsonResponse
    {
        $student = $this->resolveApprovedStudent($request);
        if ($student instanceof JsonResponse) {
            return $student;
        }

        $attendance = Attendance::query()
            ->where('student_id', $student->id)
            ->whereDate('date', today())
            ->first();

        return response()->json([
            'date' => today()->toDateString(),
            'has_checked_in' => (bool) $attendance?->check_in_at,
            'has_checked_out' => (bool) $attendance?->check_out_at,
            'attendance' => $attendance ? self::formatAttendance($attendance) : null,
            'schedule' => AuthController::formatSchedule(WorkSchedule::active()),
        ]);
    }

    public function checkIn(Request $request): JsonResponse
    {
        $student = $this->resolveApprovedStudent($request);
        if ($student instanceof JsonResponse) {
            return $student;
        }

        $validated = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'photo' => ['required', 'image', 'max:5120'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $existing = Attendance::query()
            ->where('student_id', $student->id)
            ->whereDate('date', today())
            ->first();

        if ($existing && $existing->check_in_at) {
            return response()->json([
                'message' => 'Anda sudah melakukan absen masuk hari ini.',
                'attendance' => self::formatAttendance($existing),
            ], 422);
        }

        $schedule = WorkSchedule::active();
        $distance = $schedule->distanceMeters((float) $validated['latitude'], (float) $validated['longitude']);

        if ($distance > $schedule->radius_meters) {
            return response()->json([
                'message' => "Anda berada di luar radius kantor ({$distance}m dari batas {$schedule->radius_meters}m).",
                'distance_meters' => $distance,
                'allowed_radius_meters' => $schedule->radius_meters,
            ], 422);
        }

        $photoPath = $request->file('photo')->store('attendances/'.now()->format('Y-m'), 'public');
        $now = now();
        $lateCutoff = Carbon::parse($now->toDateString().' '.$schedule->late_after);
        $status = $now->greaterThan($lateCutoff) ? 'TERLAMBAT' : 'HADIR';

        $attendance = Attendance::query()->updateOrCreate(
            [
                'student_id' => $student->id,
                'date' => today()->toDateString(),
            ],
            [
                'check_in_at' => $now,
                'check_in_lat' => $validated['latitude'],
                'check_in_lng' => $validated['longitude'],
                'check_in_distance' => $distance,
                'check_in_photo' => $photoPath,
                'status' => $status,
                'notes' => $validated['notes'] ?? null,
            ]
        );

        return response()->json([
            'message' => $status === 'TERLAMBAT'
                ? 'Absen masuk berhasil tercatat (Terlambat).'
                : 'Absen masuk berhasil tercatat.',
            'attendance' => self::formatAttendance($attendance),
        ], 201);
    }

    public function checkOut(Request $request): JsonResponse
    {
        $student = $this->resolveApprovedStudent($request);
        if ($student instanceof JsonResponse) {
            return $student;
        }

        $validated = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'photo' => ['required', 'image', 'max:5120'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $attendance = Attendance::query()
            ->where('student_id', $student->id)
            ->whereDate('date', today())
            ->first();

        if (! $attendance || ! $attendance->check_in_at) {
            return response()->json([
                'message' => 'Anda belum melakukan absen masuk hari ini.',
            ], 422);
        }

        if ($attendance->check_out_at) {
            return response()->json([
                'message' => 'Anda sudah melakukan absen pulang hari ini.',
                'attendance' => self::formatAttendance($attendance),
            ], 422);
        }

        $schedule = WorkSchedule::active();
        $distance = $schedule->distanceMeters((float) $validated['latitude'], (float) $validated['longitude']);

        if ($distance > $schedule->radius_meters) {
            return response()->json([
                'message' => "Anda berada di luar radius kantor ({$distance}m dari batas {$schedule->radius_meters}m).",
                'distance_meters' => $distance,
                'allowed_radius_meters' => $schedule->radius_meters,
            ], 422);
        }

        $photoPath = $request->file('photo')->store('attendances/'.now()->format('Y-m'), 'public');

        $attendance->update([
            'check_out_at' => now(),
            'check_out_lat' => $validated['latitude'],
            'check_out_lng' => $validated['longitude'],
            'check_out_distance' => $distance,
            'check_out_photo' => $photoPath,
            'notes' => $validated['notes'] ?? $attendance->notes,
        ]);

        return response()->json([
            'message' => 'Absen pulang berhasil tercatat.',
            'attendance' => self::formatAttendance($attendance->fresh()),
        ]);
    }

    public function history(Request $request): JsonResponse
    {
        $student = $this->resolveApprovedStudent($request);
        if ($student instanceof JsonResponse) {
            return $student;
        }

        $month = $request->string('month')->toString() ?: now()->format('Y-m');
        $perPage = min(50, max(5, (int) $request->input('per_page', 15)));

        $baseQuery = Attendance::query()
            ->where('student_id', $student->id)
            ->where('date', 'like', $month.'%');

        $counts = (clone $baseQuery)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $paginator = $baseQuery
            ->orderByDesc('date')
            ->paginate($perPage);

        return response()->json([
            'month' => $month,
            'summary' => [
                'hadir' => (int) ($counts['HADIR'] ?? 0),
                'terlambat' => (int) ($counts['TERLAMBAT'] ?? 0),
                'izin' => (int) ($counts['IZIN'] ?? 0),
                'sakit' => (int) ($counts['SAKIT'] ?? 0),
                'alpha' => (int) ($counts['ALPHA'] ?? 0),
            ],
            'data' => $paginator->getCollection()->map(fn (Attendance $a) => self::formatAttendance($a))->values(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    public function leave(Request $request): JsonResponse
    {
        $student = $this->resolveApprovedStudent($request);
        if ($student instanceof JsonResponse) {
            return $student;
        }

        $validated = $request->validate([
            'date' => ['nullable', 'date'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'in:IZIN,SAKIT'],
            'notes' => ['required', 'string', 'max:500'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $start = Carbon::parse($validated['start_date'] ?? $validated['date'] ?? today());
        $end = isset($validated['end_date']) ? Carbon::parse($validated['end_date']) : $start->copy();
        if ($start->diffInDays($end) > 30) {
            $end = $start->copy()->addDays(30);
        }

        $attachmentPath = $request->hasFile('attachment')
            ? $request->file('attachment')->store('leaves/'.now()->format('Y-m'), 'public')
            : null;

        $lastAttendance = null;
        $daysCount = 0;
        for ($cursor = $start->copy(); $cursor->lte($end); $cursor->addDay()) {
            $lastAttendance = Attendance::query()->updateOrCreate(
                [
                    'student_id' => $student->id,
                    'date' => $cursor->toDateString(),
                ],
                [
                    'status' => $validated['status'],
                    'notes' => $validated['notes'],
                    'attachment' => $attachmentPath,
                ]
            );
            $daysCount++;
        }

        $rangeLabel = $daysCount > 1
            ? " ({$daysCount} hari: {$start->toDateString()} s/d {$end->toDateString()})"
            : '';

        return response()->json([
            'message' => 'Pengajuan '.$validated['status'].$rangeLabel.' berhasil disimpan.',
            'attendance' => $lastAttendance ? self::formatAttendance($lastAttendance) : null,
        ], 201);
    }

    public function updateLeave(Request $request, Attendance $attendance): JsonResponse
    {
        $student = $this->resolveApprovedStudent($request);
        if ($student instanceof JsonResponse) {
            return $student;
        }
        if ($attendance->student_id !== $student->id || ! in_array($attendance->status, ['IZIN', 'SAKIT'], true)) {
            return response()->json(['message' => 'Pengajuan izin/sakit tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'date' => ['nullable', 'date'],
            'status' => ['required', 'in:IZIN,SAKIT'],
            'notes' => ['required', 'string', 'max:500'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $attachmentPath = $attendance->attachment;
        if ($request->hasFile('attachment')) {
            if ($attachmentPath) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($attachmentPath);
            }
            $attachmentPath = $request->file('attachment')->store('leaves/'.now()->format('Y-m'), 'public');
        }

        $attendance->update([
            'date' => isset($validated['date']) ? Carbon::parse($validated['date'])->toDateString() : $attendance->date?->toDateString(),
            'status' => $validated['status'],
            'notes' => $validated['notes'],
            'attachment' => $attachmentPath,
        ]);

        return response()->json([
            'message' => 'Pengajuan '.$validated['status'].' berhasil diperbarui.',
            'attendance' => self::formatAttendance($attendance),
        ]);
    }

    public function destroyLeave(Request $request, Attendance $attendance): JsonResponse
    {
        $student = $this->resolveApprovedStudent($request);
        if ($student instanceof JsonResponse) {
            return $student;
        }
        if ($attendance->student_id !== $student->id || ! in_array($attendance->status, ['IZIN', 'SAKIT'], true)) {
            return response()->json(['message' => 'Pengajuan izin/sakit tidak ditemukan.'], 404);
        }

        if ($attendance->attachment) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($attendance->attachment);
        }
        $attendance->delete();

        return response()->json(['message' => 'Pengajuan izin/sakit berhasil dihapus.']);
    }

    private function resolveApprovedStudent(Request $request): Student|JsonResponse
    {
        $student = $request->user()?->student;

        if (! $student) {
            return response()->json([
                'message' => 'Profil siswa PKL tidak ditemukan untuk akun ini.',
            ], 404);
        }

        if ($student->status !== 'APPROVED') {
            return response()->json([
                'message' => 'Status siswa PKL belum APPROVED.',
            ], 403);
        }

        return $student;
    }

    public static function formatAttendance(Attendance $attendance): array
    {
        return [
            'id' => $attendance->id,
            'date' => $attendance->date?->toDateString(),
            'status' => $attendance->status,
            'check_in_at' => $attendance->check_in_at?->toIso8601String(),
            'check_in_time' => $attendance->check_in_at?->format('H:i'),
            'check_in_lat' => $attendance->check_in_lat,
            'check_in_lng' => $attendance->check_in_lng,
            'check_in_distance' => $attendance->check_in_distance,
            'check_in_photo_url' => $attendance->check_in_photo_url,
            'check_out_at' => $attendance->check_out_at?->toIso8601String(),
            'check_out_time' => $attendance->check_out_at?->format('H:i'),
            'check_out_lat' => $attendance->check_out_lat,
            'check_out_lng' => $attendance->check_out_lng,
            'check_out_distance' => $attendance->check_out_distance,
            'check_out_photo_url' => $attendance->check_out_photo_url,
            'notes' => $attendance->notes,
            'attachment_url' => $attendance->attachment_url,
        ];
    }
}
