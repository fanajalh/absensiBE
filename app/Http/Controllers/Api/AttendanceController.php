<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\WorkSchedule;
use App\Support\SecurityHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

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
        $student = $this->resolveApprovedStudent($request, allowCompleted: true);
        if ($student instanceof JsonResponse) {
            return $student;
        }

        $attendance = Attendance::query()
            ->where('student_id', $student->id)
            ->whereDate('date', today())
            ->first();

        return response()->json([
            'date' => today()->toDateString(),
            'server_time' => now()->toIso8601String(),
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
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'gps_accuracy' => ['nullable', 'numeric', 'min:0', 'max:10000'],
            'is_mocked' => ['nullable', 'boolean'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'dimensions:min_width=160,min_height=160', 'max:5120'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $schedule = WorkSchedule::active();
        $gpsRequired = (bool) ($schedule->gps_required ?? true);
        $now = now();

        if ($windowError = $schedule->checkInWindowError($now)) {
            return response()->json([
                'message' => $windowError,
                'server_time' => $now->toIso8601String(),
            ], 422);
        }

        $lat = isset($validated['latitude']) ? (float) $validated['latitude'] : 0.0;
        $lng = isset($validated['longitude']) ? (float) $validated['longitude'] : 0.0;
        $distance = 0;

        if ($gpsRequired) {
            if (! isset($validated['latitude'], $validated['longitude'])) {
                return response()->json([
                    'message' => 'Koordinat GPS wajib dikirim saat validasi lokasi aktif.',
                ], 422);
            }

            if (! empty($validated['is_mocked'])) {
                return response()->json([
                    'message' => 'Fake GPS / Mock Location terdeteksi. Presensi ditolak.',
                ], 422);
            }

            if (isset($validated['gps_accuracy']) && (float) $validated['gps_accuracy'] > 120) {
                $acc = (int) round((float) $validated['gps_accuracy']);

                return response()->json([
                    'message' => "Akurasi GPS terlalu rendah (±{$acc}m). Pindah ke area terbuka lalu coba lagi.",
                ], 422);
            }

            if ($coordError = $schedule->coordinateError($lat, $lng)) {
                return response()->json(['message' => $coordError], 422);
            }

            $distance = $schedule->distanceMeters($lat, $lng);

            if ($distance > $schedule->radius_meters) {
                return response()->json([
                    'message' => "Anda berada di luar radius kantor ({$distance}m dari batas {$schedule->radius_meters}m).",
                    'distance_meters' => $distance,
                    'allowed_radius_meters' => $schedule->radius_meters,
                ], 422);
            }
        } elseif (isset($validated['latitude'], $validated['longitude']) && (abs($lat) >= 0.0001 || abs($lng) >= 0.0001)) {
            $distance = $schedule->distanceMeters($lat, $lng);
        }

        $lock = Cache::lock('attendance_checkin_'.$student->id, 5);
        if (! $lock->get()) {
            return response()->json(['message' => 'Permintaan absen sedang diproses. Tunggu sebentar.'], 429);
        }

        try {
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

            if ($existing && in_array($existing->status, ['IZIN', 'SAKIT'], true)) {
                return response()->json([
                    'message' => "Anda sudah tercatat {$existing->status} hari ini. Hapus pengajuan izin/sakit dulu jika ingin absen masuk.",
                ], 422);
            }

            $photoPath = $request->file('photo')->store('attendances/'.$now->format('Y-m'), 'local');
            $lateCutoff = Carbon::parse($now->toDateString().' '.$schedule->late_after);
            $status = $now->greaterThan($lateCutoff) ? 'TERLAMBAT' : 'HADIR';

            $attendance = Attendance::query()->updateOrCreate(
                [
                    'student_id' => $student->id,
                    'date' => today()->toDateString(),
                ],
                [
                    'check_in_at' => $now,
                    'check_in_lat' => $lat,
                    'check_in_lng' => $lng,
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
        } finally {
            $lock->release();
        }
    }

    public function checkOut(Request $request): JsonResponse
    {
        $student = $this->resolveApprovedStudent($request);
        if ($student instanceof JsonResponse) {
            return $student;
        }

        $validated = $request->validate([
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'gps_accuracy' => ['nullable', 'numeric', 'min:0', 'max:10000'],
            'is_mocked' => ['nullable', 'boolean'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'dimensions:min_width=160,min_height=160', 'max:5120'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $schedule = WorkSchedule::active();
        $gpsRequired = (bool) ($schedule->gps_required ?? true);
        $now = now();

        if ($windowError = $schedule->checkOutWindowError($now)) {
            return response()->json([
                'message' => $windowError,
                'server_time' => $now->toIso8601String(),
            ], 422);
        }

        $lat = isset($validated['latitude']) ? (float) $validated['latitude'] : 0.0;
        $lng = isset($validated['longitude']) ? (float) $validated['longitude'] : 0.0;
        $distance = 0;

        if ($gpsRequired) {
            if (! isset($validated['latitude'], $validated['longitude'])) {
                return response()->json([
                    'message' => 'Koordinat GPS wajib dikirim saat validasi lokasi aktif.',
                ], 422);
            }

            if (! empty($validated['is_mocked'])) {
                return response()->json([
                    'message' => 'Fake GPS / Mock Location terdeteksi. Presensi ditolak.',
                ], 422);
            }

            if (isset($validated['gps_accuracy']) && (float) $validated['gps_accuracy'] > 120) {
                $acc = (int) round((float) $validated['gps_accuracy']);

                return response()->json([
                    'message' => "Akurasi GPS terlalu rendah (±{$acc}m). Pindah ke area terbuka lalu coba lagi.",
                ], 422);
            }

            if ($coordError = $schedule->coordinateError($lat, $lng)) {
                return response()->json(['message' => $coordError], 422);
            }

            $distance = $schedule->distanceMeters($lat, $lng);

            if ($distance > $schedule->radius_meters) {
                return response()->json([
                    'message' => "Anda berada di luar radius kantor ({$distance}m dari batas {$schedule->radius_meters}m).",
                    'distance_meters' => $distance,
                    'allowed_radius_meters' => $schedule->radius_meters,
                ], 422);
            }
        } elseif (isset($validated['latitude'], $validated['longitude']) && (abs($lat) >= 0.0001 || abs($lng) >= 0.0001)) {
            $distance = $schedule->distanceMeters($lat, $lng);
        }

        $lock = Cache::lock('attendance_checkout_'.$student->id, 5);
        if (! $lock->get()) {
            return response()->json(['message' => 'Permintaan absen pulang sedang diproses. Tunggu sebentar.'], 429);
        }

        try {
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

            $photoPath = $request->file('photo')->store('attendances/'.$now->format('Y-m'), 'local');

            $attendance->update([
                'check_out_at' => $now,
                'check_out_lat' => $lat,
                'check_out_lng' => $lng,
                'check_out_distance' => $distance,
                'check_out_photo' => $photoPath,
                'notes' => $validated['notes'] ?? $attendance->notes,
            ]);

            return response()->json([
                'message' => 'Absen pulang berhasil tercatat.',
                'attendance' => self::formatAttendance($attendance->fresh()),
            ]);
        } finally {
            $lock->release();
        }
    }

    public function history(Request $request): JsonResponse
    {
        $student = $this->resolveApprovedStudent($request, allowCompleted: true);
        if ($student instanceof JsonResponse) {
            return $student;
        }

        $monthInput = $request->string('month')->trim()->toString();
        $monthRange = SecurityHelper::parseMonthRange($monthInput);
        if ($monthRange === null) {
            $month = now()->format('Y-m');
            $monthRange = SecurityHelper::parseMonthRange($month);
        } else {
            $month = $monthInput;
        }

        $perPage = min(50, max(5, (int) $request->input('per_page', 15)));

        $baseQuery = Attendance::query()
            ->where('student_id', $student->id)
            ->whereBetween('date', $monthRange);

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

    public function leaves(Request $request): JsonResponse
    {
        $student = $this->resolveApprovedStudent($request, allowCompleted: true);
        if ($student instanceof JsonResponse) {
            return $student;
        }

        $status = strtoupper($request->string('status')->trim()->toString());
        $period = strtolower($request->string('period')->trim()->toString());
        $month = $request->string('month')->trim()->toString();
        $search = $request->string('search')->trim()->toString();

        $query = Attendance::query()
            ->where('student_id', $student->id)
            ->whereIn('status', ['IZIN', 'SAKIT'])
            ->orderByDesc('date')
            ->orderByDesc('id');

        if (in_array($status, ['IZIN', 'SAKIT'], true)) {
            $query->where('status', $status);
        }

        if ($period === 'week') {
            $query->whereDate('date', '>=', now()->startOfWeek()->toDateString())
                ->whereDate('date', '<=', now()->endOfWeek()->toDateString());
        } elseif ($period === 'month') {
            $query->whereDate('date', '>=', now()->startOfMonth()->toDateString())
                ->whereDate('date', '<=', now()->endOfMonth()->toDateString());
        } elseif ($month !== '') {
            $range = SecurityHelper::parseMonthRange($month);
            if ($range !== null) {
                $query->whereDate('date', '>=', $range[0])
                    ->whereDate('date', '<=', $range[1]);
            }
        }

        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $sub->where('notes', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhere('date', 'like', "%{$search}%");
            });
        }

        $rows = $query->limit(200)->get();

        return response()->json([
            'summary' => [
                'total' => $rows->count(),
                'izin' => $rows->where('status', 'IZIN')->count(),
                'sakit' => $rows->where('status', 'SAKIT')->count(),
            ],
            'data' => $rows->map(fn (Attendance $a) => self::formatAttendance($a))->values(),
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
            'idempotency_key' => ['nullable', 'string', 'max:100'],
        ]);

        $idemKey = trim((string) ($request->header('X-Idempotency-Key') ?? $validated['idempotency_key'] ?? ''));
        $idemCacheKey = $idemKey !== '' ? "leave_idem_{$student->id}_{$idemKey}" : null;
        if ($idemCacheKey && ($cached = Cache::get($idemCacheKey))) {
            return response()->json($cached, 200);
        }

        $start = Carbon::parse($validated['start_date'] ?? $validated['date'] ?? today())->startOfDay();
        $end = isset($validated['end_date']) ? Carbon::parse($validated['end_date'])->startOfDay() : $start->copy();
        if ($end->lt($start)) {
            return response()->json([
                'message' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
            ], 422);
        }
        if ($start->lt(today()->subDays(3))) {
            return response()->json([
                'message' => 'Pengajuan izin/sakit tidak boleh mundur lebih dari 3 hari dari hari ini.',
            ], 422);
        }
        if ($start->diffInDays($end) > 14) {
            return response()->json([
                'message' => 'Rentang izin/sakit maksimal 14 hari per pengajuan.',
            ], 422);
        }

        $lock = Cache::lock('leave_submit_'.$student->id, 10);
        if (! $lock->get()) {
            return response()->json([
                'message' => 'Pengajuan izin/sakit sedang diproses. Jangan klik berulang kali, tunggu sebentar.',
            ], 429);
        }

        try {
            if ($idemCacheKey && ($cached = Cache::get($idemCacheKey))) {
                return response()->json($cached, 200);
            }

            $existingRows = Attendance::query()
                ->where('student_id', $student->id)
                ->whereDate('date', '>=', $start->toDateString())
                ->whereDate('date', '<=', $end->toDateString())
                ->orderBy('date')
                ->get();

            $checkedInDates = $existingRows->filter(fn (Attendance $a) => $a->check_in_at !== null)
                ->map(fn (Attendance $a) => $a->date?->format('d/m/Y'))
                ->filter()
                ->values();
            if ($checkedInDates->isNotEmpty()) {
                return response()->json([
                    'message' => 'Tanggal '.$checkedInDates->implode(', ').' sudah memiliki catatan presensi masuk, tidak bisa ditimpa izin/sakit.',
                ], 422);
            }

            $existingLeaveDates = $existingRows->filter(fn (Attendance $a) => in_array($a->status, ['IZIN', 'SAKIT'], true))
                ->map(fn (Attendance $a) => $a->date?->format('d/m/Y'))
                ->filter()
                ->values();
            if ($existingLeaveDates->isNotEmpty()) {
                return response()->json([
                    'message' => 'Sudah ada pengajuan izin/sakit pada tanggal '.$existingLeaveDates->implode(', ').'. Gunakan tombol Edit agar data tidak tertimpa.',
                ], 422);
            }

            $existingByDate = $existingRows->keyBy(fn (Attendance $a) => $a->date?->toDateString());

            $attachmentPath = $request->hasFile('attachment')
                ? $request->file('attachment')->store('leaves/'.now()->format('Y-m'), 'local')
                : null;

            $lastAttendance = null;
            $daysCount = 0;
            for ($cursor = $start->copy(); $cursor->lte($end); $cursor->addDay()) {
                $dateKey = $cursor->toDateString();
                $existingRow = $existingByDate->get($dateKey);
                if ($existingRow) {
                    // Only safe non-checked-in non-leave rows (e.g. ALPHA) reach here.
                    $existingRow->update([
                        'status' => $validated['status'],
                        'notes' => $validated['notes'],
                        'attachment' => $attachmentPath ?? $existingRow->attachment,
                    ]);
                    $lastAttendance = $existingRow;
                } else {
                    $lastAttendance = Attendance::query()->create([
                        'student_id' => $student->id,
                        'date' => $dateKey,
                        'status' => $validated['status'],
                        'notes' => $validated['notes'],
                        'attachment' => $attachmentPath,
                    ]);
                }
                $daysCount++;
            }

            $rangeLabel = $daysCount > 1
                ? " ({$daysCount} hari: {$start->format('d/m/Y')} s/d {$end->format('d/m/Y')})"
                : " ({$start->format('d/m/Y')})";

            $responsePayload = [
                'message' => 'Pengajuan '.$validated['status'].$rangeLabel.' berhasil disimpan.',
                'days_count' => $daysCount,
                'attendance' => $lastAttendance ? self::formatAttendance($lastAttendance) : null,
            ];

            if ($idemCacheKey) {
                Cache::put($idemCacheKey, $responsePayload, now()->addMinutes(2));
            }

            return response()->json($responsePayload, 201);
        } finally {
            $lock->release();
        }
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
        if ($attendance->date && $attendance->date->lt(today())) {
            return response()->json(['message' => 'Pengajuan izin/sakit pada tanggal yang sudah lewat tidak dapat diubah.'], 422);
        }

        $validated = $request->validate([
            'date' => ['nullable', 'date'],
            'status' => ['required', 'in:IZIN,SAKIT'],
            'notes' => ['required', 'string', 'max:500'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $targetDate = isset($validated['date'])
            ? Carbon::parse($validated['date'])->toDateString()
            : $attendance->date?->toDateString();

        if ($targetDate && $targetDate !== $attendance->date?->toDateString()) {
            $conflict = Attendance::query()
                ->where('student_id', $student->id)
                ->whereDate('date', $targetDate)
                ->whereKeyNot($attendance->id)
                ->exists();

            if ($conflict) {
                return response()->json([
                    'message' => 'Sudah ada catatan presensi/izin pada tanggal tersebut.',
                ], 422);
            }
        }

        $attachmentPath = $attendance->attachment;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('leaves/'.now()->format('Y-m'), 'local');
        }

        $attendance->update([
            'date' => $targetDate,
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
        if ($attendance->date && $attendance->date->lt(today())) {
            return response()->json(['message' => 'Pengajuan izin/sakit pada tanggal yang sudah lewat tidak dapat dihapus.'], 422);
        }

        if ($attendance->attachment) {
            Attendance::deletePrivateFile($attendance->attachment);
        }
        $attendance->delete();

        return response()->json(['message' => 'Pengajuan izin/sakit berhasil dihapus.']);
    }

    private function resolveApprovedStudent(Request $request, bool $allowCompleted = false): Student|JsonResponse
    {
        $student = $request->user()?->student;

        if (! $student) {
            return response()->json([
                'message' => 'Profil siswa PKL tidak ditemukan untuk akun ini.',
            ], 404);
        }

        $allowed = $allowCompleted ? ['APPROVED', 'COMPLETED'] : ['APPROVED'];
        if (! in_array($student->status, $allowed, true)) {
            $msg = $student->status === 'COMPLETED'
                ? 'Status Anda sudah Alumni. Fitur absensi sudah ditutup.'
                : 'Status siswa PKL belum APPROVED.';

            return response()->json(['message' => $msg], 403);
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
