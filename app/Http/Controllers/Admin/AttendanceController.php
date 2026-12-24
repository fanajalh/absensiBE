<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Journal;
use App\Models\Student;
use App\Models\UserNotification;
use App\Support\SecurityHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $date = $request->string('date')->toString();
        $month = $request->string('month')->toString() ?: now()->format('Y-m');
        $status = $request->string('status')->toString();
        $studentId = $request->integer('student_id') ?: null;

        $query = $this->filteredQuery($date, $month, $status, $studentId);
        $students = Student::query()
            ->select(['id', 'user_id'])
            ->with('user:id,name')
            ->get()
            ->sortBy(fn ($s) => $s->user?->name);

        $statusCounts = (clone $query)
            ->reorder()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $summary = [
            'hadir' => (int) ($statusCounts['HADIR'] ?? 0),
            'terlambat' => (int) ($statusCounts['TERLAMBAT'] ?? 0),
            'izin_sakit' => (int) (($statusCounts['IZIN'] ?? 0) + ($statusCounts['SAKIT'] ?? 0)),
        ];

        // Show 1 row per student displaying only their latest attendance record matching the filter.
        $latestIds = (clone $query)
            ->reorder()
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get(['id', 'student_id'])
            ->unique('student_id')
            ->pluck('id')
            ->values();

        $attendances = Attendance::query()
            ->with(['student.user', 'student.school'])
            ->whereIn('id', $latestIds)
            ->orderByDesc('date')
            ->orderByDesc('check_in_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.attendances.index', compact('attendances', 'students', 'date', 'month', 'status', 'studentId', 'summary'));
    }

    public function studentMonthly(Request $request, Student $student): View
    {
        $student->load(['user', 'school', 'major', 'mentor']);

        $monthInput = $request->string('month')->trim()->toString();
        $monthRange = SecurityHelper::parseMonthRange($monthInput);
        if ($monthRange === null) {
            $month = now()->format('Y-m');
            $monthRange = SecurityHelper::parseMonthRange($month);
        } else {
            $month = $monthInput;
        }

        $currentMonth = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $prevMonth = $currentMonth->copy()->subMonth()->format('Y-m');
        $nextMonth = $currentMonth->copy()->addMonth()->format('Y-m');

        $records = Attendance::query()
            ->where('student_id', $student->id)
            ->whereDate('date', '>=', $monthRange[0])
            ->whereDate('date', '<=', $monthRange[1])
            ->orderBy('date')
            ->get()
            ->keyBy(fn (Attendance $a) => $a->date?->toDateString());

        $days = collect();
        $cursor = Carbon::parse($monthRange[0]);
        $end = Carbon::parse($monthRange[1]);
        while ($cursor->lte($end)) {
            $key = $cursor->toDateString();
            $days->push([
                'date' => $cursor->copy(),
                'attendance' => $records->get($key),
            ]);
            $cursor->addDay();
        }

        $summary = [
            'hadir' => $records->where('status', 'HADIR')->count(),
            'terlambat' => $records->where('status', 'TERLAMBAT')->count(),
            'izin' => $records->where('status', 'IZIN')->count(),
            'sakit' => $records->where('status', 'SAKIT')->count(),
            'alpha' => $records->where('status', 'ALPHA')->count(),
        ];

        return view('admin.attendances.student', compact(
            'student',
            'month',
            'currentMonth',
            'prevMonth',
            'nextMonth',
            'days',
            'summary',
        ));
    }

    public function export(Request $request): StreamedResponse
    {
        $date = $request->string('date')->toString();
        $month = $request->string('month')->toString() ?: now()->format('Y-m');
        $status = $request->string('status')->toString();
        $studentId = $request->integer('student_id') ?: null;

        $rows = $this->filteredQuery($date, $month, $status, $studentId)->get();
        $filename = 'rekap-absensi-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Tanggal', 'Nama Siswa', 'Sekolah', 'Jam Masuk', 'Jarak Masuk (m)', 'Jam Pulang', 'Jarak Pulang (m)', 'Status', 'Catatan']);

            foreach ($rows as $row) {
                fputcsv($out, SecurityHelper::sanitizeCsvRow([
                    $row->date?->format('Y-m-d'),
                    $row->student?->user?->name ?? '-',
                    $row->student?->school?->name ?? '-',
                    $row->check_in_at?->format('H:i:s') ?? '-',
                    $row->check_in_distance ?? '-',
                    $row->check_out_at?->format('H:i:s') ?? '-',
                    $row->check_out_distance ?? '-',
                    $row->status,
                    $row->notes ?? '-',
                ]));
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filteredQuery(string $date, string $month, string $status, ?int $studentId)
    {
        $query = Attendance::query()
            ->with(['student.user', 'student.school'])
            ->orderByDesc('date')
            ->orderByDesc('check_in_at');

        if ($date !== '') {
            $query->whereDate('date', $date);
        } elseif ($month !== '') {
            $range = SecurityHelper::parseMonthRange($month);
            if ($range !== null) {
                $query->whereBetween('date', $range);
            }
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($studentId) {
            $query->where('student_id', $studentId);
        }

        return $query;
    }

    public function leaves(Request $request): View
    {
        $status = strtoupper($request->string('status')->toString());
        $month = $request->string('month')->toString();
        $period = strtolower($request->string('period')->trim()->toString());
        $search = $request->string('search')->trim()->toString();

        $query = Attendance::query()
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
            $range = SecurityHelper::parseMonthRange($month);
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
            ->whereIn('status', ['IZIN', 'SAKIT'])
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $izinTotal = (int) ($counts['IZIN'] ?? 0);
        $sakitTotal = (int) ($counts['SAKIT'] ?? 0);

        return view('admin.attendances.leaves', compact('leaves', 'status', 'month', 'period', 'search', 'izinTotal', 'sakitTotal'));
    }

    public function destroyLeave(Attendance $attendance): RedirectResponse
    {
        if (! in_array($attendance->status, ['IZIN', 'SAKIT'], true)) {
            return back()->with('error', 'Data ini bukan pengajuan izin/sakit.');
        }

        if ($attendance->attachment) {
            Attendance::deletePrivateFile($attendance->attachment);
        }

        $attendance->delete();

        return back()->with('success', 'Data pengajuan izin/sakit berhasil dihapus.');
    }

    public function journals(Request $request): View
    {
        $status = strtoupper($request->string('status')->toString());
        $period = strtolower($request->string('period')->trim()->toString());
        $search = $request->string('search')->trim()->toString();

        $allJournals = Journal::query()
            ->with(['student.user', 'student.school', 'student.mentor'])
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
                $pendingCount = $items->filter(fn ($j) => in_array($j->status, [null, '', 'PENDING', 'SUBMITTED'], true))->count();

                return [
                    'student' => $first->student,
                    'journals' => $items->values(),
                    'pending_count' => $pendingCount,
                    'latest_date' => $first->date?->format('Y-m-d') ?? '0000-00-00',
                ];
            })
            ->sortByDesc(fn (array $g) => ($g['pending_count'] > 0 ? '1_' : '0_').$g['latest_date'])
            ->values();

        return view('admin.journals.index', compact('groupedJournals', 'status', 'period', 'search'));
    }

    public function reviewJournal(Request $request, Journal $journal): RedirectResponse
    {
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
                ? 'Jurnal "'.($journal->title ?: 'Harian').'" telah diverifikasi oleh Admin.'
                : 'Admin meminta revisi pada jurnal "'.($journal->title ?: 'Harian').'".',
            ['journal_id' => $journal->id, 'status' => $validated['status']]
        );

        return back()->with('success', 'Review jurnal siswa berhasil disimpan.');
    }
}
