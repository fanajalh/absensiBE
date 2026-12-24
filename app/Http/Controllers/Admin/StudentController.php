<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Major;
use App\Models\Mentor;
use App\Models\School;
use App\Models\Student;
use App\Models\StudentPayment;
use App\Models\User;
use App\Models\UserNotification;
use App\Support\SecurityHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        Student::autoGraduateExpired();

        $tab = $request->string('tab')->toString() ?: 'all';
        $search = trim($request->string('search')->toString());

        $query = Student::query()
            ->with(['user', 'school', 'major', 'mentor', 'todayAttendance'])
            ->where('status', '!=', 'COMPLETED')
            ->latest();

        match ($tab) {
            'pending' => $query->where('status', 'PENDING'),
            'need_mentor' => $query->whereNull('mentor_id')->where('status', 'APPROVED'),
            'active' => $query->where('status', 'APPROVED'),
            default => null,
        };

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))
                    ->orWhereHas('school', fn ($s) => $s->where('name', 'like', "%{$search}%"));
            });
        }

        $students = $query->paginate(15)->withQueryString();
        $mentors = Mentor::query()->where('is_active', true)->orderBy('name')->get();
        $schools = School::query()->orderBy('name')->get();
        $majors = Major::query()->orderBy('name')->get();

        return view('admin.students.index', compact('students', 'mentors', 'schools', 'majors', 'tab', 'search'));
    }

    public function create(): View
    {
        $mentors = Mentor::query()->where('is_active', true)->orderBy('name')->get();
        $schools = School::query()->orderBy('name')->get();
        $majors = Major::query()->orderBy('name')->get();

        return view('admin.students.create', compact('mentors', 'schools', 'majors'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'phone' => ['nullable', 'string', 'max:30'],
            'nis' => ['nullable', 'string', 'max:50'],
            'gender' => ['required', 'in:LAKI-LAKI,PEREMPUAN'],
            'school_id' => ['nullable', 'exists:schools,id'],
            'major_id' => ['nullable', 'exists:majors,id'],
            'mentor_id' => ['nullable', 'exists:mentors,id'],
            'has_laptop' => ['nullable', 'boolean'],
            'is_boarding' => ['nullable', 'boolean'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'in:PENDING,APPROVED,REJECTED,COMPLETED'],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $user = User::query()->create([
                'name' => trim($validated['name']),
                'email' => strtolower(trim($validated['email'])),
                'password' => Hash::make($validated['password']),
                'role' => 'siswa',
                'phone' => $validated['phone'] ?? null,
            ]);

            $student = Student::query()->create([
                'user_id' => $user->id,
                'school_id' => $validated['school_id'] ?? null,
                'major_id' => $validated['major_id'] ?? null,
                'mentor_id' => $validated['mentor_id'] ?? null,
                'nis' => $validated['nis'] ?? null,
                'gender' => $validated['gender'],
                'phone' => $validated['phone'] ?? null,
                'has_laptop' => $request->boolean('has_laptop'),
                'is_boarding' => $request->boolean('is_boarding'),
                'start_date' => $validated['start_date'] ?? null,
                'end_date' => $validated['end_date'] ?? null,
                'status' => $validated['status'],
            ]);

            StudentPayment::syncMonthlyBillsForStudent($student);
        });

        SecurityHelper::forgetAdminCounts();

        return redirect()->route('admin.students.index')->with('success', 'Data siswa PKL berhasil ditambahkan.');
    }

    public function show(Student $student): View
    {
        $student->load(['user', 'school', 'major', 'mentor']);

        $attendanceCounts = \App\Models\Attendance::query()
            ->where('student_id', $student->id)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $recentAttendances = \App\Models\Attendance::query()
            ->where('student_id', $student->id)
            ->latest('date')
            ->latest('id')
            ->take(5)
            ->get();

        $recentJournals = \App\Models\Journal::query()
            ->where('student_id', $student->id)
            ->latest('date')
            ->latest('id')
            ->take(5)
            ->get();

        $payments = StudentPayment::query()
            ->where('student_id', $student->id)
            ->orderByRaw('COALESCE(due_date, created_at) asc')
            ->orderBy('id')
            ->get();

        $summary = [
            'hadir' => (int) ($attendanceCounts['HADIR'] ?? 0),
            'terlambat' => (int) ($attendanceCounts['TERLAMBAT'] ?? 0),
            'izin_sakit' => (int) (($attendanceCounts['IZIN'] ?? 0) + ($attendanceCounts['SAKIT'] ?? 0)),
            'unpaid_amount' => (int) $payments->whereIn('status', ['BELUM', 'PENDING', 'WAITING'])->sum('amount'),
        ];

        return view('admin.students.show', compact('student', 'summary', 'recentAttendances', 'recentJournals', 'payments'));
    }

    public function edit(Student $student): View
    {
        $student->load('user');
        $mentors = Mentor::query()->where('is_active', true)->orderBy('name')->get();
        $schools = School::query()->orderBy('name')->get();
        $majors = Major::query()->orderBy('name')->get();

        return view('admin.students.edit', compact('student', 'mentors', 'schools', 'majors'));
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,'.$student->user_id],
            'password' => ['nullable', 'string', 'min:6'],
            'phone' => ['nullable', 'string', 'max:30'],
            'nis' => ['nullable', 'string', 'max:50'],
            'gender' => ['required', 'in:LAKI-LAKI,PEREMPUAN'],
            'school_id' => ['nullable', 'exists:schools,id'],
            'major_id' => ['nullable', 'exists:majors,id'],
            'mentor_id' => ['nullable', 'exists:mentors,id'],
            'has_laptop' => ['nullable', 'boolean'],
            'is_boarding' => ['nullable', 'boolean'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'in:PENDING,APPROVED,REJECTED,COMPLETED'],
        ]);

        DB::transaction(function () use ($validated, $request, $student) {
            $userPayload = [
                'name' => trim($validated['name']),
                'email' => strtolower(trim($validated['email'])),
                'phone' => $validated['phone'] ?? null,
            ];
            if (! empty($validated['password'])) {
                $userPayload['password'] = Hash::make($validated['password']);
            }
            $student->user?->update($userPayload);

            $student->update([
                'school_id' => $validated['school_id'] ?? null,
                'major_id' => $validated['major_id'] ?? null,
                'mentor_id' => $validated['mentor_id'] ?? null,
                'nis' => $validated['nis'] ?? null,
                'gender' => $validated['gender'],
                'phone' => $validated['phone'] ?? null,
                'has_laptop' => $request->boolean('has_laptop'),
                'is_boarding' => $request->boolean('is_boarding'),
                'start_date' => $validated['start_date'] ?? null,
                'end_date' => $validated['end_date'] ?? null,
                'status' => $validated['status'],
            ]);

            StudentPayment::syncMonthlyBillsForStudent($student->fresh());
        });

        SecurityHelper::forgetAdminCounts();

        return redirect()->route('admin.students.index')->with('success', 'Data siswa '.$validated['name'].' berhasil diperbarui.');
    }

    public function updateMentor(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'mentor_id' => ['nullable', 'exists:mentors,id'],
        ]);

        $student->update(['mentor_id' => $validated['mentor_id']]);

        return back()->with('success', 'Mentor untuk '.$student->user->name.' berhasil diperbarui.');
    }

    public function updateBoarding(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'is_boarding' => ['required', 'boolean'],
        ]);

        $student->update(['is_boarding' => (bool) $validated['is_boarding']]);
        $label = $student->is_boarding ? 'Boarding (Kos)' : 'PP (Laju)';

        return back()->with('success', 'Status tinggal '.$student->user?->name.' diubah menjadi '.$label.'.');
    }

    public function updateStatus(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:PENDING,APPROVED,REJECTED,COMPLETED'],
        ]);

        $student->update(['status' => $validated['status']]);

        if ($validated['status'] === 'REJECTED') {
            $student->user?->tokens()->delete();
        }

        if ($validated['status'] === 'APPROVED') {
            StudentPayment::syncMonthlyBillsForStudent($student->fresh());

            UserNotification::notifyUser(
                $student->user_id,
                'student_approved',
                'Akun PKL Disetujui!',
                'Selamat! Pendaftaran PKL kamu sudah disetujui Admin. Kamu sudah bisa absen & mengisi jurnal.',
                ['student_id' => $student->id]
            );
        }

        SecurityHelper::forgetAdminCounts();

        return back()->with('success', 'Status '.$student->user->name.' diubah menjadi '.$validated['status'].'.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $name = $student->user?->name ?? 'Siswa';
        $student->user?->tokens()->delete();
        $student->user?->delete();

        SecurityHelper::forgetAdminCounts();

        return back()->with('success', "Data {$name} berhasil dihapus.");
    }

    public function recap(Request $request): View
    {
        Student::autoGraduateExpired();

        $students = $this->recapQuery($request)->get();
        $groupedStudents = $students
            ->groupBy(fn (Student $s) => $s->school?->name ?? 'Tanpa Sekolah')
            ->sortKeys();
        $schools = School::query()->orderBy('name')->get();
        $majors = Major::query()->orderBy('name')->get();

        return view('admin.students.recap', compact('students', 'groupedStudents', 'schools', 'majors'));
    }

    public function exportRecap(Request $request): StreamedResponse
    {
        $students = $this->recapQuery($request)->get();
        $filename = 'rekap-peserta-pkl-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($students) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['No', 'Nama Peserta', 'Email', 'Gender', 'Asal Sekolah', 'Program Keahlian', 'Periode', 'Durasi', 'Mentor', 'Status']);

            foreach ($students as $i => $student) {
                $periode = ($student->start_date && $student->end_date)
                    ? $student->start_date->format('d/m/y').' - '.$student->end_date->format('d/m/y')
                    : '-';

                fputcsv($out, SecurityHelper::sanitizeCsvRow([
                    $i + 1,
                    $student->user?->name ?? '-',
                    $student->user?->email ?? '-',
                    $student->gender,
                    $student->school?->name ?? '-',
                    $student->major?->name ?? '-',
                    $periode,
                    $student->duration_label,
                    $student->mentor?->name ?? 'Belum Ada',
                    $student->status,
                ]));
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function recapQuery(Request $request)
    {
        $query = Student::query()
            ->with(['user', 'school', 'major', 'mentor'])
            ->latest();

        if ($request->filled('school_id')) {
            $query->where('school_id', $request->integer('school_id'));
        }

        if ($request->filled('major_id')) {
            $query->where('major_id', $request->integer('major_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        return $query;
    }
}
