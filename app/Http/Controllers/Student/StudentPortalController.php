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
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StudentPortalController extends Controller
{
    private function resolveStudent(): Student
    {
        $user = auth()->user();

        return Student::query()
            ->with(['user', 'school', 'major', 'mentor'])
            ->firstOrCreate(
                ['user_id' => $user->id],
                ['status' => 'PENDING']
            );
    }

    private function storeBase64OrFilePhoto(Request $request, string $folder): ?string
    {
        if ($request->hasFile('photo')) {
            return $request->file('photo')->store($folder, 'public');
        }

        $dataUrl = $request->input('photo_data');
        if (is_string($dataUrl) && str_starts_with($dataUrl, 'data:image/')) {
            [$meta, $encoded] = explode(',', $dataUrl, 2) + [null, null];
            if ($encoded) {
                $ext = str_contains((string) $meta, 'png') ? 'png' : 'jpg';
                $binary = base64_decode($encoded, true);
                if ($binary !== false) {
                    $path = $folder.'/'.Str::random(32).'.'.$ext;
                    Storage::disk('public')->put($path, $binary);

                    return $path;
                }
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

        $projectsCount = Project::query()->where('student_id', $student->id)->count();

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
            'projectsCount',
            'recentAttendances',
        ));
    }

    public function camera(): View|RedirectResponse
    {
        $student = $this->resolveStudent();
        if ($student->status !== 'APPROVED') {
            return redirect()->route('student.dashboard')->withErrors([
                'approval' => 'Akun Anda masih menunggu persetujuan Admin sebelum dapat melakukan absensi.',
            ]);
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
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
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

        $schedule = WorkSchedule::active();
        $distance = $schedule->distanceMeters((float) $validated['latitude'], (float) $validated['longitude']);

        if ($distance > $schedule->radius_meters) {
            return back()->withErrors([
                'gps' => "Anda berada di luar radius kantor ({$distance}m dari batas {$schedule->radius_meters}m).",
            ]);
        }

        $photoPath = $this->storeBase64OrFilePhoto($request, 'attendances/'.now()->format('Y-m'));
        if (! $photoPath) {
            return back()->withErrors(['photo' => 'Foto selfie wajib diambil sebelum absen masuk.']);
        }

        $now = now();
        $lateCutoff = Carbon::parse($now->toDateString().' '.$schedule->late_after);
        $status = $now->greaterThan($lateCutoff) ? 'TERLAMBAT' : 'HADIR';

        Attendance::query()->updateOrCreate(
            ['student_id' => $student->id, 'date' => today()->toDateString()],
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
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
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
        $distance = $schedule->distanceMeters((float) $validated['latitude'], (float) $validated['longitude']);

        if ($distance > $schedule->radius_meters) {
            return back()->withErrors([
                'gps' => "Anda berada di luar radius kantor ({$distance}m dari batas {$schedule->radius_meters}m).",
            ]);
        }

        $photoPath = $this->storeBase64OrFilePhoto($request, 'attendances/'.now()->format('Y-m'));
        if (! $photoPath) {
            return back()->withErrors(['photo' => 'Foto selfie wajib diambil sebelum absen pulang.']);
        }

        $attendance->update([
            'check_out_at' => now(),
            'check_out_lat' => $validated['latitude'],
            'check_out_lng' => $validated['longitude'],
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
            'notes' => ['required', 'string', 'max:500'],
        ]);

        Attendance::query()->updateOrCreate(
            ['student_id' => $student->id, 'date' => today()->toDateString()],
            [
                'status' => $validated['status'],
                'notes' => $validated['notes'],
            ]
        );

        return redirect()->route('student.dashboard')->with('success', 'Pengajuan '.$validated['status'].' hari ini berhasil dikirim.');
    }

    public function attendances(): View
    {
        $student = $this->resolveStudent();
        $attendances = Attendance::query()
            ->where('student_id', $student->id)
            ->latest('date')
            ->paginate(20);

        return view('student.attendances', compact('student', 'attendances'));
    }

    public function journals(): View
    {
        $student = $this->resolveStudent();
        $journals = Journal::query()
            ->where('student_id', $student->id)
            ->latest('date')
            ->latest()
            ->paginate(15);

        return view('student.journals', compact('student', 'journals'));
    }

    public function storeJournal(Request $request): RedirectResponse
    {
        $student = $this->resolveStudent();
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'title' => ['required', 'string', 'max:255'],
            'activity' => ['required', 'string'],
            'obstacles' => ['nullable', 'string'],
            'progress' => ['nullable', 'integer', 'min:0', 'max:100'],
        ]);

        Journal::query()->create([
            'student_id' => $student->id,
            'date' => $validated['date'],
            'title' => $validated['title'],
            'activity' => $validated['activity'],
            'obstacles' => $validated['obstacles'] ?? null,
            'progress' => $validated['progress'] ?? null,
            'status' => 'SUBMITTED',
        ]);

        return back()->with('success', 'Jurnal harian berhasil disimpan.');
    }

    public function payments(): View
    {
        $student = $this->resolveStudent();
        $payments = StudentPayment::query()
            ->where('student_id', $student->id)
            ->latest()
            ->get();

        return view('student.payments', compact('student', 'payments'));
    }

    public function uploadPaymentProof(Request $request, StudentPayment $payment): RedirectResponse
    {
        $student = $this->resolveStudent();
        if ($payment->student_id !== $student->id) {
            abort(403);
        }

        $request->validate([
            'proof_photo' => ['required', 'image', 'max:5120'],
        ]);

        $path = $request->file('proof_photo')->store('payments/'.now()->format('Y-m'), 'public');
        $payment->update([
            'proof_photo' => $path,
            'status' => 'WAITING',
            'paid_at' => today()->toDateString(),
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah dan menunggu verifikasi.');
    }

    public function paymentReceipt(StudentPayment $payment): View
    {
        $student = $this->resolveStudent();
        if ($payment->student_id !== $student->id) {
            abort(403, 'Anda tidak memiliki akses ke kwitansi ini.');
        }

        if ($payment->status !== 'LUNAS') {
            abort(403, 'Kwitansi hanya tersedia untuk tagihan yang sudah LUNAS.');
        }

        $payment->load(['student.user', 'student.school', 'student.major']);

        return view('receipts.payment', compact('payment'));
    }

    public function projects(): View
    {
        $student = $this->resolveStudent();
        $projects = Project::query()
            ->where('student_id', $student->id)
            ->latest()
            ->get();

        return view('student.projects', compact('student', 'projects'));
    }

    public function storeProject(Request $request): RedirectResponse
    {
        $student = $this->resolveStudent();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:50'],
            'project_url' => ['nullable', 'url', 'max:500'],
            'description' => ['required', 'string', 'max:3000'],
            'file' => ['nullable', 'file', 'max:10240'],
        ]);

        $filePath = $request->hasFile('file')
            ? $request->file('file')->store('projects/'.now()->format('Y-m'), 'public')
            : null;

        Project::query()->create([
            'student_id' => $student->id,
            'name' => $validated['name'],
            'client' => $student->user?->name,
            'category' => $validated['category'] ?: 'Portofolio PKL',
            'status' => 'ONGOING',
            'project_url' => $validated['project_url'] ?? null,
            'file_path' => $filePath,
            'description' => $validated['description'],
            'start_date' => today(),
        ]);

        return back()->with('success', 'Proyek PKL berhasil diunggah.');
    }

    public function profile(): View
    {
        $student = $this->resolveStudent();

        return view('student.profile', compact('student'));
    }

    public function storeTestimonial(Request $request): RedirectResponse
    {
        $student = $this->resolveStudent();
        $validated = $request->validate([
            'quote' => ['required', 'string', 'max:500'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        Testimonial::query()->create([
            'name' => $student->user?->name ?? 'Siswa PKL',
            'school' => $student->school?->name,
            'major' => $student->major?->name,
            'quote' => $validated['quote'],
            'rating' => $validated['rating'],
            'is_featured' => false,
        ]);

        return back()->with('success', 'Terima kasih! Testimoni Anda telah dikirim.');
    }
}
