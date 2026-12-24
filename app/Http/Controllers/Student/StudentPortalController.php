<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Journal;
use App\Models\Project;
use App\Models\Student;
use App\Models\StudentPayment;
use App\Models\Testimonial;
use App\Models\WorkSchedule;
use App\Support\SecurityHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StudentPortalController extends Controller
{
    private const PROJECT_FILE_MIMES = 'pdf,zip,rar,png,jpg,jpeg,webp,doc,docx,ppt,pptx';

    private function resolveStudent(): Student
    {
        Student::autoGraduateExpired();
        $user = auth()->user();

        return Student::query()
            ->with(['user', 'school', 'major', 'mentor'])
            ->firstOrCreate(
                ['user_id' => $user->id],
                ['status' => 'PENDING']
            );
    }

    private function ensureUnlocked(Student $student, bool $allowCompleted = true): ?RedirectResponse
    {
        $allowed = $allowCompleted ? ['APPROVED', 'COMPLETED'] : ['APPROVED'];
        if (in_array($student->status, $allowed, true)) {
            return null;
        }

        $msg = $student->status === 'COMPLETED'
            ? 'Anda sudah berstatus Alumni PKL. Akses absen & pengajuan izin sudah ditutup.'
            : 'Akun PKL Anda masih menunggu persetujuan Admin. Semua fitur akan aktif otomatis setelah disetujui.';

        return redirect()->route('student.dashboard')->withErrors(['approval' => $msg]);
    }

    private function storeBase64OrFilePhoto(Request $request, string $folder): ?string
    {
        if ($request->hasFile('photo')) {
            return $request->file('photo')->store($folder, 'local');
        }

        $dataUrl = $request->input('photo_data');
        if (is_string($dataUrl) && strlen($dataUrl) <= 7 * 1024 * 1024 && preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,([A-Za-z0-9+\/=\r\n]+)$/', $dataUrl, $matches) === 1) {
            $binary = base64_decode($matches[2], true);
            if ($binary !== false && strlen($binary) <= 5 * 1024 * 1024) {
                $imgInfo = @getimagesizefromstring($binary);
                $ext = match ($imgInfo[2] ?? null) {
                    IMAGETYPE_JPEG => 'jpg',
                    IMAGETYPE_PNG => 'png',
                    IMAGETYPE_WEBP => 'webp',
                    default => null,
                };
                if ($ext === null || ($imgInfo[0] ?? 0) < 160 || ($imgInfo[1] ?? 0) < 160) {
                    return null;
                }
                $path = $folder.'/'.Str::random(32).'.'.$ext;
                Storage::disk('local')->put($path, $binary);

                return $path;
            }
        }

        return null;
    }

    public function dashboard(): View
    {
        $student = $this->resolveStudent();
        $schedule = WorkSchedule::active();

        $today = Attendance::query()
            ->where('student_id', $student->id)
            ->whereDate('date', today())
            ->first();

        $journalsCount = Journal::query()->where('student_id', $student->id)->count();
        $hasTodayJournal = Journal::query()
            ->where('student_id', $student->id)
            ->whereDate('date', today())
            ->exists();

        $unpaidCount = StudentPayment::query()
            ->where('student_id', $student->id)
            ->whereIn('status', ['BELUM', 'PENDING'])
            ->count();

        $recentAttendances = Attendance::query()
            ->where('student_id', $student->id)
            ->latest('date')
            ->take(5)
            ->get();

        return view('student.dashboard', compact(
            'student',
            'schedule',
            'today',
            'journalsCount',
            'hasTodayJournal',
            'unpaidCount',
            'recentAttendances',
        ));
    }

    public function camera(): View|RedirectResponse
    {
        $student = $this->resolveStudent();
        if ($guard = $this->ensureUnlocked($student, allowCompleted: false)) {
            return $guard;
        }

        $schedule = WorkSchedule::active();
        $today = Attendance::query()
            ->where('student_id', $student->id)
            ->whereDate('date', today())
            ->first();

        return view('student.camera', compact('student', 'schedule', 'today'));
    }

    public function checkIn(Request $request): RedirectResponse
    {
        $student = $this->resolveStudent();
        if ($student->status !== 'APPROVED') {
            return back()->withErrors(['approval' => 'Akun Anda belum disetujui Admin.']);
        }

        $validated = $request->validate([
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'photo' => ['nullable', 'image', 'max:5120'],
            'photo_data' => ['nullable', 'string'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $existing = Attendance::query()
            ->where('student_id', $student->id)
            ->whereDate('date', today())
            ->first();

        if ($existing && $existing->check_in_at) {
            return redirect()->route('student.dashboard')->with('success', 'Anda sudah absen masuk hari ini.');
        }

        if ($existing && in_array($existing->status, ['IZIN', 'SAKIT'], true)) {
            return back()->withErrors(['checkin' => "Anda sudah tercatat {$existing->status} hari ini."]);
        }

        $schedule = WorkSchedule::active();
        $gpsRequired = (bool) ($schedule->gps_required ?? true);
        $now = now();

        if ($windowError = $schedule->checkInWindowError($now)) {
            return back()->withErrors(['time' => $windowError]);
        }

        $lat = isset($validated['latitude']) ? (float) $validated['latitude'] : 0.0;
        $lng = isset($validated['longitude']) ? (float) $validated['longitude'] : 0.0;
        $distance = 0;

        if ($gpsRequired) {
            if (! isset($validated['latitude'], $validated['longitude'])) {
                return back()->withErrors(['gps' => 'Koordinat GPS wajib aktif untuk absen masuk.']);
            }
            if ($coordError = $schedule->coordinateError($lat, $lng)) {
                return back()->withErrors(['gps' => $coordError]);
            }

            $distance = $schedule->distanceMeters($lat, $lng);

            if ($distance > $schedule->radius_meters) {
                return back()->withErrors([
                    'gps' => "Anda berada di luar radius kantor ({$distance}m dari batas {$schedule->radius_meters}m).",
                ]);
            }
        } elseif (isset($validated['latitude'], $validated['longitude']) && (abs($lat) >= 0.0001 || abs($lng) >= 0.0001)) {
            $distance = $schedule->distanceMeters($lat, $lng);
        }

        $photoPath = $this->storeBase64OrFilePhoto($request, 'attendances/'.$now->format('Y-m'));
        if (! $photoPath) {
            return back()->withErrors(['photo' => 'Foto selfie asli wajib diambil sebelum absen masuk.']);
        }

        $lateCutoff = Carbon::parse($now->toDateString().' '.$schedule->late_after);
        $status = $now->greaterThan($lateCutoff) ? 'TERLAMBAT' : 'HADIR';

        $existing = Attendance::query()
            ->where('student_id', $student->id)
            ->whereDate('date', today())
            ->first();
        if ($existing && $existing->check_in_at) {
            return back()->withErrors(['leave' => 'Anda sudah absen masuk hari ini, tidak bisa ditimpa dengan izin/sakit.']);
        }

        Attendance::query()->updateOrCreate(
            ['student_id' => $student->id, 'date' => today()->toDateString()],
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

        return redirect()->route('student.dashboard')->with('success', $status === 'TERLAMBAT'
            ? 'Absen masuk berhasil tercatat (Terlambat).'
            : 'Absen masuk berhasil tercatat.');
    }

    public function checkOut(Request $request): RedirectResponse
    {
        $student = $this->resolveStudent();
        if ($student->status !== 'APPROVED') {
            return back()->withErrors(['approval' => 'Akun Anda belum disetujui Admin.']);
        }

        $validated = $request->validate([
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'photo' => ['nullable', 'image', 'max:5120'],
            'photo_data' => ['nullable', 'string'],
        ]);

        $attendance = Attendance::query()
            ->where('student_id', $student->id)
            ->whereDate('date', today())
            ->first();

        if (! $attendance || ! $attendance->check_in_at) {
            return back()->withErrors(['checkout' => 'Anda belum melakukan absen masuk hari ini.']);
        }

        if ($attendance->check_out_at) {
            return redirect()->route('student.dashboard')->with('success', 'Anda sudah absen pulang hari ini.');
        }

        $schedule = WorkSchedule::active();
        $gpsRequired = (bool) ($schedule->gps_required ?? true);
        $now = now();

        if ($windowError = $schedule->checkOutWindowError($now)) {
            return back()->withErrors(['time' => $windowError]);
        }

        $lat = isset($validated['latitude']) ? (float) $validated['latitude'] : 0.0;
        $lng = isset($validated['longitude']) ? (float) $validated['longitude'] : 0.0;
        $distance = 0;

        if ($gpsRequired) {
            if (! isset($validated['latitude'], $validated['longitude'])) {
                return back()->withErrors(['gps' => 'Koordinat GPS wajib aktif untuk absen pulang.']);
            }
            if ($coordError = $schedule->coordinateError($lat, $lng)) {
                return back()->withErrors(['gps' => $coordError]);
            }

            $distance = $schedule->distanceMeters($lat, $lng);

            if ($distance > $schedule->radius_meters) {
                return back()->withErrors([
                    'gps' => "Anda berada di luar radius kantor ({$distance}m dari batas {$schedule->radius_meters}m).",
                ]);
            }
        } elseif (isset($validated['latitude'], $validated['longitude']) && (abs($lat) >= 0.0001 || abs($lng) >= 0.0001)) {
            $distance = $schedule->distanceMeters($lat, $lng);
        }

        $photoPath = $this->storeBase64OrFilePhoto($request, 'attendances/'.$now->format('Y-m'));
        if (! $photoPath) {
            return back()->withErrors(['photo' => 'Foto selfie asli wajib diambil sebelum absen pulang.']);
        }

        $attendance->update([
            'check_out_at' => $now,
            'check_out_lat' => $lat,
            'check_out_lng' => $lng,
            'check_out_distance' => $distance,
            'check_out_photo' => $photoPath,
        ]);

        return redirect()->route('student.dashboard')->with('success', 'Absen pulang berhasil tercatat.');
    }

    public function leave(Request $request): RedirectResponse
    {
        $student = $this->resolveStudent();
        if ($student->status !== 'APPROVED') {
            return back()->withErrors(['approval' => 'Akun Anda belum disetujui Admin.']);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:IZIN,SAKIT'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'notes' => ['required', 'string', 'max:500'],
            'attachment' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $start = ! empty($validated['start_date']) ? \Carbon\Carbon::parse($validated['start_date'])->startOfDay() : today();
        $end = ! empty($validated['end_date']) ? \Carbon\Carbon::parse($validated['end_date'])->startOfDay() : $start->copy();

        if ($start->diffInDays($end) > 14) {
            return back()->withErrors(['leave' => 'Rentang izin/sakit maksimal 14 hari per pengajuan.']);
        }

        $lock = Cache::lock('leave_submit_'.$student->id, 10);
        if (! $lock->get()) {
            return back()->withErrors(['leave' => 'Pengajuan sedang diproses. Jangan klik berulang kali.']);
        }

        try {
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
                return back()->withErrors(['leave' => 'Tanggal '.$checkedInDates->implode(', ').' sudah memiliki catatan presensi masuk, tidak bisa ditimpa izin/sakit.']);
            }

            $existingLeaveDates = $existingRows->filter(fn (Attendance $a) => in_array($a->status, ['IZIN', 'SAKIT'], true))
                ->map(fn (Attendance $a) => $a->date?->format('d/m/Y'))
                ->filter()
                ->values();
            if ($existingLeaveDates->isNotEmpty()) {
                return back()->withErrors(['leave' => 'Sudah ada pengajuan izin/sakit pada tanggal '.$existingLeaveDates->implode(', ').'. Gunakan tombol Edit agar data tidak tertimpa.']);
            }

            $existingByDate = $existingRows->keyBy(fn (Attendance $a) => $a->date?->toDateString());

            $attachmentPath = $request->hasFile('attachment')
                ? $request->file('attachment')->store('leaves/'.now()->format('Y-m'), 'local')
                : null;

            $daysCount = 0;
            $cursor = $start->copy();
            while ($cursor->lte($end)) {
                $dateKey = $cursor->toDateString();
                $existingRow = $existingByDate->get($dateKey);
                if ($existingRow) {
                    $existingRow->update([
                        'status' => $validated['status'],
                        'notes' => $validated['notes'],
                        'attachment' => $attachmentPath ?? $existingRow->attachment,
                    ]);
                } else {
                    Attendance::query()->create([
                        'student_id' => $student->id,
                        'date' => $dateKey,
                        'status' => $validated['status'],
                        'notes' => $validated['notes'],
                        'attachment' => $attachmentPath,
                    ]);
                }
                $daysCount++;
                $cursor->addDay();
            }

            $rangeLabel = $daysCount > 1
                ? " ({$daysCount} hari: {$start->format('d/m/Y')} s/d {$end->format('d/m/Y')})"
                : " ({$start->format('d/m/Y')})";

            return redirect()->route('student.leave.index')->with('success', 'Pengajuan '.$validated['status'].$rangeLabel.' berhasil dikirim.');
        } finally {
            $lock->release();
        }
    }

    public function updateLeave(Request $request, Attendance $attendance): RedirectResponse
    {
        $student = $this->resolveStudent();
        if ($guard = $this->ensureUnlocked($student, allowCompleted: false)) {
            return $guard;
        }
        if ($attendance->student_id !== $student->id || ! in_array($attendance->status, ['IZIN', 'SAKIT'], true)) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:IZIN,SAKIT'],
            'date' => ['required', 'date'],
            'notes' => ['required', 'string', 'max:500'],
            'attachment' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $attachmentPath = $attendance->attachment;
        if ($request->hasFile('attachment')) {
            if ($attachmentPath) {
                Attendance::deletePrivateFile($attachmentPath);
            }
            $attachmentPath = $request->file('attachment')->store('leaves/'.now()->format('Y-m'), 'local');
        }

        $attendance->update([
            'status' => $validated['status'],
            'date' => $validated['date'],
            'notes' => $validated['notes'],
            'attachment' => $attachmentPath,
        ]);

        return back()->with('success', 'Pengajuan izin/sakit berhasil diperbarui.');
    }

    public function destroyLeave(Attendance $attendance): RedirectResponse
    {
        $student = $this->resolveStudent();
        if ($guard = $this->ensureUnlocked($student, allowCompleted: false)) {
            return $guard;
        }
        if ($attendance->student_id !== $student->id || ! in_array($attendance->status, ['IZIN', 'SAKIT'], true)) {
            abort(403);
        }

        if ($attendance->attachment) {
            Attendance::deletePrivateFile($attendance->attachment);
        }
        $attendance->delete();

        return back()->with('success', 'Pengajuan izin/sakit berhasil dihapus.');
    }

    public function attendances(): View|RedirectResponse
    {
        $student = $this->resolveStudent();
        if ($guard = $this->ensureUnlocked($student)) {
            return $guard;
        }
        $attendances = Attendance::query()
            ->where('student_id', $student->id)
            ->latest('date')
            ->paginate(20);

        return view('student.attendances', compact('student', 'attendances'));
    }

    public function journals(Request $request): View|RedirectResponse
    {
        $student = $this->resolveStudent();
        if ($guard = $this->ensureUnlocked($student)) {
            return $guard;
        }
        $period = strtolower($request->string('period')->trim()->toString());
        $status = strtoupper($request->string('status')->trim()->toString());
        $search = $request->string('search')->trim()->toString();

        $query = Journal::query()
            ->where('student_id', $student->id)
            ->latest('date')
            ->latest();

        if ($period === 'week') {
            $query->whereDate('date', '>=', now()->startOfWeek()->toDateString())
                ->whereDate('date', '<=', now()->endOfWeek()->toDateString());
        } elseif ($period === 'month') {
            $query->whereDate('date', '>=', now()->startOfMonth()->toDateString())
                ->whereDate('date', '<=', now()->endOfMonth()->toDateString());
        }

        if ($status === 'PENDING') {
            $query->where(fn ($sub) => $sub->whereNull('status')->orWhereIn('status', ['PENDING', 'SUBMITTED']));
        } elseif ($status === 'APPROVED') {
            $query->whereIn('status', ['APPROVED', 'REVIEWED']);
        } elseif ($status === 'REVISION') {
            $query->where('status', 'REVISION');
        }

        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $sub->where('title', 'like', "%{$search}%")
                    ->orWhere('activity', 'like', "%{$search}%")
                    ->orWhere('obstacles', 'like', "%{$search}%")
                    ->orWhere('mentor_note', 'like', "%{$search}%");
            });
        }

        $journals = $query->paginate(15)->withQueryString();

        return view('student.journals', compact('student', 'journals', 'period', 'status', 'search'));
    }

    public function storeJournal(Request $request): RedirectResponse
    {
        $student = $this->resolveStudent();
        if ($student->status !== 'APPROVED') {
            return back()->withErrors(['approval' => 'Akun Anda belum disetujui Admin untuk mengisi jurnal.']);
        }

        $validated = $request->validate([
            'date' => ['required', 'date'],
            'title' => ['required', 'string', 'max:255'],
            'activity' => ['required', 'string', 'max:2000'],
            'obstacles' => ['nullable', 'string', 'max:1000'],
            'progress' => ['nullable', 'integer', 'min:0', 'max:100'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $lock = Cache::lock('journal_submit_'.$student->id, 10);
        if (! $lock->get()) {
            return back()->withErrors(['journal' => 'Jurnal sedang disimpan. Jangan klik berulang kali.']);
        }

        try {
            $recentDup = Journal::query()
                ->where('student_id', $student->id)
                ->whereDate('date', $validated['date'])
                ->where('title', $validated['title'])
                ->where('activity', $validated['activity'])
                ->where('created_at', '>=', now()->subSeconds(60))
                ->exists();
            if ($recentDup) {
                return back()->with('success', 'Jurnal harian berhasil disimpan.');
            }

            $photoPath = $request->hasFile('photo')
                ? $request->file('photo')->store('journals/'.now()->format('Y-m'), 'local')
                : null;

            Journal::query()->create([
                'student_id' => $student->id,
                'date' => $validated['date'],
                'title' => $validated['title'],
                'activity' => $validated['activity'],
                'obstacles' => $validated['obstacles'] ?? null,
                'progress' => $validated['progress'] ?? null,
                'photo' => $photoPath,
                'status' => 'SUBMITTED',
            ]);

            return back()->with('success', 'Jurnal harian berhasil disimpan.');
        } finally {
            $lock->release();
        }
    }

    public function updateJournal(Request $request, Journal $journal): RedirectResponse
    {
        $student = $this->resolveStudent();
        if ($student->status !== 'APPROVED') {
            return back()->withErrors(['approval' => 'Akun Anda belum aktif untuk mengubah jurnal.']);
        }
        if ($journal->student_id !== $student->id) {
            abort(403);
        }

        $validated = $request->validate([
            'date' => ['required', 'date'],
            'title' => ['required', 'string', 'max:255'],
            'activity' => ['required', 'string', 'max:2000'],
            'obstacles' => ['nullable', 'string', 'max:1000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $photoPath = $journal->photo;
        if ($request->hasFile('photo')) {
            if ($photoPath) {
            }
            $photoPath = $request->file('photo')->store('journals/'.now()->format('Y-m'), 'local');
        }

        $nextStatus = strtoupper((string) $journal->status) === 'REVISION'
            ? 'SUBMITTED'
            : $journal->status;

        $journal->update([
            'date' => $validated['date'],
            'title' => $validated['title'],
            'activity' => $validated['activity'],
            'obstacles' => $validated['obstacles'] ?? null,
            'photo' => $photoPath,
            'status' => $nextStatus,
        ]);

        return back()->with('success', 'Jurnal harian berhasil diperbarui.');
    }

    public function destroyJournal(Journal $journal): RedirectResponse
    {
        $student = $this->resolveStudent();
        if ($student->status !== 'APPROVED') {
            return back()->withErrors(['approval' => 'Akun Anda belum aktif untuk menghapus jurnal.']);
        }
        if ($journal->student_id !== $student->id) {
            abort(403);
        }

        if ($journal->photo) {
            Journal::deletePrivateFile($journal->photo);
        }
        $journal->delete();

        return back()->with('success', 'Jurnal harian berhasil dihapus.');
    }

    public function payments(): View|RedirectResponse
    {
        $student = $this->resolveStudent();
        if ($guard = $this->ensureUnlocked($student)) {
            return $guard;
        }
        $payments = StudentPayment::query()
            ->where('student_id', $student->id)
            ->latest()
            ->get();

        return view('student.payments', compact('student', 'payments'));
    }

    public function uploadPaymentProof(Request $request, StudentPayment $payment): RedirectResponse
    {
        $student = $this->resolveStudent();
        if (! in_array($student->status, ['APPROVED', 'COMPLETED'], true)) {
            return back()->withErrors(['approval' => 'Akun Anda belum disetujui Admin.']);
        }
        if ($payment->student_id !== $student->id) {
            abort(403);
        }
        if ($payment->status === 'LUNAS') {
            return back()->withErrors(['payment' => 'Tagihan ini sudah berstatus LUNAS dan tidak dapat diubah.']);
        }

        $request->validate([
            'proof_photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $oldPath = $payment->proof_photo;
        $path = $request->file('proof_photo')->store('payment-proofs/'.now()->format('Y-m'), 'local');
        abort_unless($path, 500);
        $payment->update([
            'proof_photo' => $path,
            'status' => 'WAITING',
            'paid_at' => today()->toDateString(),
        ]);

        StudentPayment::deleteUnusedProof($oldPath);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah dan menunggu verifikasi.');
    }

    public function paymentReceipt(StudentPayment $payment): View
    {
        $student = $this->resolveStudent();
        if ($payment->student_id !== $student->id) {
            abort(403, 'Anda tidak memiliki akses ke kwitansi ini.');
        }

        if ($payment->status !== 'LUNAS') {
            abort(403, 'Kwitansi hanya dapat dicetak setelah pembayaran diverifikasi LUNAS oleh Admin.');
        }

        $payment->load(['student.user', 'student.school', 'student.major']);

        return view('receipts.payment', compact('payment'));
    }

    public function projects(): View|RedirectResponse
    {
        $student = $this->resolveStudent();
        if ($guard = $this->ensureUnlocked($student)) {
            return $guard;
        }
        $projects = Project::query()
            ->where('student_id', $student->id)
            ->latest()
            ->get();

        return view('student.projects', compact('student', 'projects'));
    }

    public function storeProject(Request $request): RedirectResponse
    {
        $student = $this->resolveStudent();
        if ($student->status !== 'APPROVED') {
            return back()->withErrors(['approval' => 'Akun Anda belum disetujui Admin untuk mengunggah proyek.']);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:50'],
            'project_url' => ['nullable', 'url:http,https', 'max:500'],
            'description' => ['required', 'string', 'max:3000'],
            'file' => ['nullable', 'file', 'mimes:'.self::PROJECT_FILE_MIMES, 'max:10240'],
        ]);

        $filePath = $request->hasFile('file')
            ? $request->file('file')->store('projects/'.now()->format('Y-m'), 'local')
            : null;

        Project::query()->create([
            'student_id' => $student->id,
            'name' => $validated['name'],
            'client' => $student->user?->name,
            'category' => $validated['category'] ?? 'Portofolio PKL',
            'status' => 'ONGOING',
            'project_url' => $validated['project_url'] ?? null,
            'file_path' => $filePath,
            'description' => $validated['description'],
            'start_date' => today(),
        ]);

        return back()->with('success', 'Proyek PKL berhasil diunggah.');
    }

    public function leaveIndex(Request $request): View|RedirectResponse
    {
        $student = $this->resolveStudent();
        if ($guard = $this->ensureUnlocked($student, allowCompleted: false)) {
            return $guard;
        }

        $period = strtolower($request->string('period')->trim()->toString());
        $status = strtoupper($request->string('status')->trim()->toString());
        $search = $request->string('search')->trim()->toString();

        $query = Attendance::query()
            ->where('student_id', $student->id)
            ->whereIn('status', ['IZIN', 'SAKIT'])
            ->latest('date')
            ->latest('id');

        if (in_array($status, ['IZIN', 'SAKIT'], true)) {
            $query->where('status', $status);
        }

        if ($period === 'week') {
            $query->whereDate('date', '>=', now()->startOfWeek()->toDateString())
                ->whereDate('date', '<=', now()->endOfWeek()->toDateString());
        } elseif ($period === 'month') {
            $query->whereDate('date', '>=', now()->startOfMonth()->toDateString())
                ->whereDate('date', '<=', now()->endOfMonth()->toDateString());
        }

        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $sub->where('notes', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhere('date', 'like', "%{$search}%");
            });
        }

        $leaves = $query->get();

        return view('student.leave', compact('student', 'leaves', 'period', 'status', 'search'));
    }

    public function profile(): View
    {
        $student = $this->resolveStudent();

        return view('student.profile', compact('student'));
    }

    public function biodata(): View|RedirectResponse
    {
        $student = $this->resolveStudent();
        if ($guard = $this->ensureUnlocked($student)) {
            return $guard;
        }
        $schedule = WorkSchedule::active();

        return view('student.biodata', compact('student', 'schedule'));
    }

    public function updateAvatar(Request $request): RedirectResponse|JsonResponse
    {
        $student = $this->resolveStudent();
        if (! in_array($student->status, ['APPROVED', 'COMPLETED'], true)) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Akun Anda belum disetujui Admin.'], 403)
                : back()->withErrors(['approval' => 'Akun Anda belum disetujui Admin.']);
        }

        $presets = ['male_1', 'male_2', 'male_3', 'male_4', 'female_1', 'female_2', 'female_3', 'female_4'];
        $validated = $request->validate([
            'preset' => ['nullable', 'string', 'in:'.implode(',', $presets)],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        if (! $request->hasFile('photo') && empty($validated['preset'])) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Pilih karakter avatar atau unggah foto.'], 422)
                : back()->withErrors(['avatar' => 'Pilih karakter avatar atau unggah foto.']);
        }

        $user = auth()->user();
        if ($user->avatar && ! in_array($user->avatar, $presets, true)) {
            Storage::disk('public')->delete($user->avatar);
        }

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('avatars/'.now()->format('Y-m'), 'public');
            $user->update(['avatar' => $path]);
        } else {
            $user->update(['avatar' => $validated['preset']]);
        }
        $user->refresh();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Avatar berhasil disimpan.',
                'avatar' => $user->avatar,
                'avatar_url' => $user->avatar_url,
            ]);
        }

        return back()->with('success', 'Avatar profil berhasil diperbarui.');
    }

    public function guide(): View
    {
        $student = $this->resolveStudent();

        return view('student.guide', compact('student'));
    }

    public function testimonials(): View|RedirectResponse
    {
        $student = $this->resolveStudent();
        if ($guard = $this->ensureUnlocked($student)) {
            return $guard;
        }

        $testimonials = Testimonial::query()
            ->where('name', $student->user?->name)
            ->latest()
            ->get();

        return view('student.testimonials', compact('student', 'testimonials'));
    }

    public function storeTestimonial(Request $request): RedirectResponse
    {
        $student = $this->resolveStudent();
        if (! in_array($student->status, ['APPROVED', 'COMPLETED'], true)) {
            return back()->withErrors(['approval' => 'Akun Anda belum disetujui Admin.']);
        }

        $validated = $request->validate([
            'quote' => ['required', 'string', 'max:800'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        Testimonial::query()->create([
            'name' => $student->user?->name ?? 'Siswa PKL',
            'school' => $student->school?->name,
            'major' => $student->major?->name,
            'quote' => $validated['quote'],
            'rating' => $validated['rating'],
            'is_featured' => true,
        ]);

        SecurityHelper::forgetLandingHome();

        return back()->with('success', 'Terima kasih! Testimoni Anda telah dikirim.');
    }

    public function updateTestimonial(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $student = $this->resolveStudent();
        if (! in_array($student->status, ['APPROVED', 'COMPLETED'], true)) {
            return back()->withErrors(['approval' => 'Akun Anda belum disetujui Admin.']);
        }
        if ($testimonial->name !== $student->user?->name) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah testimoni ini.');
        }

        $validated = $request->validate([
            'quote' => ['required', 'string', 'max:800'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        $testimonial->update($validated);
        SecurityHelper::forgetLandingHome();

        return back()->with('success', 'Testimoni Anda berhasil diperbarui.');
    }
}
