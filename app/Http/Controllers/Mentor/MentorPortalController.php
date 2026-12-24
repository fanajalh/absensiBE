<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Journal;
use App\Models\Mentor;
use App\Models\Student;
use App\Models\UserNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MentorPortalController extends Controller
{
    private function resolveMentor(): Mentor
    {
        $user = auth()->user();

        $mentor = Mentor::query()
            ->where('user_id', $user->id)
            ->orWhere('email', $user->email)
            ->first();

        if ($mentor) {
            if (! $mentor->user_id) {
                $mentor->update(['user_id' => $user->id]);
            }

            return $mentor;
        }

        return Mentor::query()->create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'is_active' => true,
        ]);
    }

    public function dashboard(): View
    {
        $mentor = $this->resolveMentor();
        $mentorStudents = Student::query()
            ->where('mentor_id', $mentor->id)
            ->get(['id', 'status']);
        $studentIds = $mentorStudents->pluck('id');

        $totalStudents = $mentorStudents->count();
        $approvedStudents = $mentorStudents->where('status', 'APPROVED')->count();

        $todayCounts = $studentIds->isEmpty()
            ? collect()
            : Attendance::query()
                ->whereIn('student_id', $studentIds)
                ->whereDate('date', today())
                ->whereIn('status', ['HADIR', 'TERLAMBAT'])
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');

        $hadirToday = (int) ($todayCounts['HADIR'] ?? 0);
        $lateToday = (int) ($todayCounts['TERLAMBAT'] ?? 0);

        $presentToday = $hadirToday + $lateToday;
        $attendanceRate = $approvedStudents > 0 ? (int) round(($presentToday / $approvedStudents) * 100) : 0;

        $pendingJournals = Journal::query()
            ->whereIn('student_id', $studentIds)
            ->where(function ($q) {
                $q->whereNull('status')->orWhereIn('status', ['PENDING', 'SUBMITTED']);
            })
            ->count();

        $students = Student::query()
            ->where('mentor_id', $mentor->id)
            ->with(['user', 'school', 'major', 'todayAttendance'])
            ->latest()
            ->take(8)
            ->get();

        $recentJournals = Journal::query()
            ->whereIn('student_id', $studentIds)
            ->with(['student.user'])
            ->latest('date')
            ->take(5)
            ->get();

        $stats = [
            'total_students' => $totalStudents,
            'approved_students' => $approvedStudents,
            'present_today' => $presentToday,
            'late_today' => $lateToday,
            'attendance_rate' => $attendanceRate,
            'pending_journals' => $pendingJournals,
        ];

        return view('mentor.dashboard', compact('mentor', 'stats', 'students', 'recentJournals'));
    }

    public function students(Request $request): View
    {
        $mentor = $this->resolveMentor();
        $search = $request->string('search')->trim()->toString();

        $allStudents = Student::query()
            ->where('mentor_id', $mentor->id)
            ->with(['user', 'school', 'major', 'todayAttendance'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))
                        ->orWhereHas('school', fn ($s) => $s->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->get();

        $activeStudents = $allStudents->where('status', '!=', 'COMPLETED')->values();
        $completedStudents = $allStudents->where('status', 'COMPLETED')->values();

        return view('mentor.students.index', compact('mentor', 'activeStudents', 'completedStudents', 'search'));
    }

    public function attendances(Request $request): View
    {
        $mentor = $this->resolveMentor();
        $studentIds = Student::query()->where('mentor_id', $mentor->id)->pluck('id');

        $date = $request->string('date')->toString();
        $status = $request->string('status')->toString();

        $attendances = Attendance::query()
            ->whereIn('student_id', $studentIds)
            ->with(['student.user', 'student.school'])
            ->when($date !== '', fn ($q) => $q->whereDate('date', $date))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest('date')
            ->latest('check_in_at')
            ->paginate(20)
            ->withQueryString();

        return view('mentor.attendances.index', compact('mentor', 'attendances', 'date', 'status'));
    }

    public function leaves(Request $request): View
    {
        $mentor = $this->resolveMentor();
        $studentIds = Student::query()->where('mentor_id', $mentor->id)->pluck('id');

        $status = strtoupper($request->string('status')->toString());
        $month = $request->string('month')->toString();
        $period = strtolower($request->string('period')->trim()->toString());
        $search = $request->string('search')->trim()->toString();

        $query = Attendance::query()
            ->whereIn('student_id', $studentIds)
            ->whereIn('status', ['IZIN', 'SAKIT'])
            ->with(['student.user', 'student.school'])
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
            $range = \App\Support\SecurityHelper::parseMonthRange($month);
            if ($range !== null) {
                $query->whereDate('date', '>=', $range[0])
                    ->whereDate('date', '<=', $range[1]);
            }
        }

        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $sub->where('notes', 'like', "%{$search}%")
                    ->orWhereHas('student.user', fn ($u) => $u->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('student.school', fn ($s) => $s->where('name', 'like', "%{$search}%"));
            });
        }

        $leaves = $query->paginate(20)->withQueryString();

        $counts = Attendance::query()
            ->whereIn('student_id', $studentIds)
            ->whereIn('status', ['IZIN', 'SAKIT'])
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $izinTotal = (int) ($counts['IZIN'] ?? 0);
        $sakitTotal = (int) ($counts['SAKIT'] ?? 0);

        return view('mentor.leaves.index', compact('mentor', 'leaves', 'status', 'month', 'period', 'search', 'izinTotal', 'sakitTotal'));
    }

    public function journals(Request $request): View
    {
        $mentor = $this->resolveMentor();
        $studentIds = Student::query()->where('mentor_id', $mentor->id)->pluck('id');
        $status = $request->string('status')->toString();
        $period = strtolower($request->string('period')->trim()->toString());
        $search = $request->string('search')->trim()->toString();

        $allJournals = Journal::query()
            ->whereIn('student_id', $studentIds)
            ->with(['student.user', 'student.school'])
            ->when($period === 'week', fn ($q) => $q->whereDate('date', '>=', now()->startOfWeek()->toDateString())->whereDate('date', '<=', now()->endOfWeek()->toDateString()))
            ->when($period === 'month', fn ($q) => $q->whereDate('date', '>=', now()->startOfMonth()->toDateString())->whereDate('date', '<=', now()->endOfMonth()->toDateString()))
            ->when($status !== '', function ($q) use ($status) {
                if ($status === 'PENDING') {
                    $q->where(function ($sub) {
                        $sub->whereNull('status')->orWhereIn('status', ['PENDING', 'SUBMITTED']);
                    });
                } elseif ($status === 'APPROVED') {
                    $q->whereIn('status', ['APPROVED', 'REVIEWED']);
                } else {
                    $q->where('status', $status);
                }
            })
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('activity', 'like', "%{$search}%")
                        ->orWhereHas('student.user', fn ($u) => $u->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('student.school', fn ($s) => $s->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest('date')
            ->latest('id')
            ->get();

        $groupedJournals = $allJournals
            ->groupBy('student_id')
            ->map(function ($items) {
                $first = $items->first();
                $pendingCount = $items->filter(fn (Journal $j) => in_array($j->status, [null, '', 'PENDING', 'SUBMITTED'], true))->count();

                return [
                    'student' => $first->student,
                    'journals' => $items->values(),
                    'pending_count' => $pendingCount,
                    'latest_date' => $first->date?->format('Y-m-d') ?? '0000-00-00',
                ];
            })
            ->sortByDesc(fn (array $g) => ($g['pending_count'] > 0 ? '1_' : '0_').$g['latest_date'])
            ->values();

        return view('mentor.journals.index', compact('mentor', 'groupedJournals', 'status', 'period', 'search'));
    }

    public function reviewJournal(Request $request, Journal $journal): RedirectResponse
    {
        $mentor = $this->resolveMentor();

        if ($journal->student?->mentor_id !== $mentor->id) {
            abort(403, 'Anda tidak memiliki akses ke jurnal siswa ini.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:APPROVED,REVISION'],
            'mentor_note' => ['nullable', 'string', 'max:500'],
        ]);

        $journal->update($validated);

        $approved = $validated['status'] === 'APPROVED';
        UserNotification::notifyUser(
            $journal->student?->user_id,
            $approved ? 'journal_approved' : 'journal_revision',
            $approved ? 'Jurnal PKL Diverifikasi' : 'Jurnal PKL Perlu Revisi',
            $approved
                ? 'Jurnal "' . ($journal->title ?: 'Harian') . '" telah diverifikasi oleh mentor.'
                : 'Mentor meminta revisi pada jurnal "' . ($journal->title ?: 'Harian') . '".',
            ['journal_id' => $journal->id, 'status' => $validated['status']]
        );

        return back()->with('success', 'Review jurnal siswa berhasil disimpan.');
    }
}
