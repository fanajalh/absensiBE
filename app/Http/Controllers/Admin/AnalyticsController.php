<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Cashbook;
use App\Models\Journal;
use App\Models\Major;
use App\Models\Mentor;
use App\Models\Project;
use App\Models\School;
use App\Models\Student;
use App\Models\StudentPayment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function index(Request $request): View
    {
        $range = $request->string('range')->toString();
        if (! in_array($range, ['7', '14', '30', 'month'], true)) {
            $range = '30';
        }

        $endDate = today();
        $startDate = match ($range) {
            '7' => today()->subDays(6),
            '14' => today()->subDays(13),
            'month' => today()->startOfMonth(),
            default => today()->subDays(29),
        };

        $studentStatusCounts = Student::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalStudents = (int) $studentStatusCounts->sum();
        $approvedStudents = (int) ($studentStatusCounts['APPROVED'] ?? 0);
        $pendingStudents = (int) ($studentStatusCounts['PENDING'] ?? 0);
        $completedStudents = (int) ($studentStatusCounts['COMPLETED'] ?? 0);

        // Attendance summary in selected range (single grouped query)
        $attendanceBase = Attendance::query()->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()]);
        $attendanceStatusCounts = (clone $attendanceBase)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $hadirCount = (int) ($attendanceStatusCounts['HADIR'] ?? 0);
        $terlambatCount = (int) ($attendanceStatusCounts['TERLAMBAT'] ?? 0);
        $izinCount = (int) ($attendanceStatusCounts['IZIN'] ?? 0);
        $sakitCount = (int) ($attendanceStatusCounts['SAKIT'] ?? 0);
        $totalLogs = $hadirCount + $terlambatCount + $izinCount + $sakitCount;

        $presentCount = $hadirCount + $terlambatCount;
        $attendanceRate = $totalLogs > 0 ? (int) round(($presentCount / $totalLogs) * 100) : 0;
        $onTimeRate = $presentCount > 0 ? (int) round(($hadirCount / $presentCount) * 100) : 0;

        // Average check-in time in range
        $checkInMinutes = (clone $attendanceBase)
            ->whereNotNull('check_in_at')
            ->get(['check_in_at'])
            ->map(fn ($a) => ($a->check_in_at->hour * 60) + $a->check_in_at->minute);

        $avgCheckInFormatted = '-';
        if ($checkInMinutes->isNotEmpty()) {
            $avgMin = (int) round($checkInMinutes->avg());
            $avgCheckInFormatted = sprintf('%02d:%02d', intdiv($avgMin, 60), $avgMin % 60);
        }

        // Daily attendance trend (max 14 bars for clean visual, or 7/14/30)
        $daysCount = $startDate->diffInDays($endDate) + 1;
        $dailyTrend = [];
        $groupedByDate = (clone $attendanceBase)
            ->get(['date', 'status'])
            ->groupBy(fn ($item) => $item->date->format('Y-m-d'));

        for ($i = 0; $i < $daysCount; $i++) {
            $day = $startDate->copy()->addDays($i);
            $key = $day->format('Y-m-d');
            $dayRows = $groupedByDate->get($key, collect());

            $hadir = $dayRows->where('status', 'HADIR')->count();
            $late = $dayRows->where('status', 'TERLAMBAT')->count();
            $excused = $dayRows->whereIn('status', ['IZIN', 'SAKIT'])->count();
            $total = $hadir + $late + $excused;

            $dailyTrend[] = [
                'date' => $day->format('d/m'),
                'day' => $day->translatedFormat('D'),
                'hadir' => $hadir,
                'late' => $late,
                'excused' => $excused,
                'total' => $total,
                'is_weekend' => in_array($day->dayOfWeekIso, [1, 2], true),
                'is_today' => $day->isToday(),
            ];
        }

        $maxDailyTotal = max(1, collect($dailyTrend)->max('total') ?? 1);

        // Schools & Majors distribution
        $schoolStats = School::query()
            ->withCount('students')
            ->orderByDesc('students_count')
            ->take(6)
            ->get();

        $majorStats = Major::query()
            ->withCount('students')
            ->orderByDesc('students_count')
            ->take(6)
            ->get();

        // Mentor load & student attendance performance (N+1 eliminated via single grouped query)
        $mentors = Mentor::query()
            ->withCount('students')
            ->with(['students' => fn ($q) => $q->where('status', 'APPROVED')->select(['id', 'mentor_id'])])
            ->orderByDesc('students_count')
            ->get();

        $allMentorStudentIds = $mentors->flatMap(fn (Mentor $m) => $m->students->pluck('id'))->unique()->values();
        $attendanceByStudent = $allMentorStudentIds->isEmpty()
            ? collect()
            : Attendance::query()
                ->whereIn('student_id', $allMentorStudentIds)
                ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
                ->whereIn('status', ['HADIR', 'TERLAMBAT'])
                ->selectRaw('student_id, status, count(*) as total')
                ->groupBy('student_id', 'status')
                ->get()
                ->groupBy('student_id');

        $mentorStats = $mentors->map(function (Mentor $mentor) use ($attendanceByStudent) {
            $present = 0;
            $late = 0;
            foreach ($mentor->students as $st) {
                foreach ($attendanceByStudent->get($st->id, collect()) as $row) {
                    $cnt = (int) $row->total;
                    $present += $cnt;
                    if ($row->status === 'TERLAMBAT') {
                        $late += $cnt;
                    }
                }
            }

            return [
                'name' => $mentor->name,
                'division' => $mentor->division ?: 'Umum',
                'students_count' => $mentor->students_count,
                'present_count' => $present,
                'late_count' => $late,
                'is_active' => $mentor->is_active,
            ];
        });

        // Top disciplined students & students needing attention
        $studentAttendance = Student::query()
            ->where('status', 'APPROVED')
            ->with(['user', 'school', 'mentor'])
            ->withCount([
                'attendances as hadir_count' => fn ($q) => $q
                    ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
                    ->where('status', 'HADIR'),
                'attendances as late_count' => fn ($q) => $q
                    ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
                    ->where('status', 'TERLAMBAT'),
                'attendances as excused_count' => fn ($q) => $q
                    ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
                    ->whereIn('status', ['IZIN', 'SAKIT']),
            ])
            ->get();

        $topDisciplined = $studentAttendance
            ->sortByDesc(fn ($s) => ($s->hadir_count * 3) - ($s->late_count * 2))
            ->take(5)
            ->values();

        $needsAttention = $studentAttendance
            ->filter(fn ($s) => $s->late_count > 0 || ($s->hadir_count + $s->late_count) === 0)
            ->sortByDesc('late_count')
            ->take(5)
            ->values();

        // Operations, Journals & Finance summary (single grouped query per table)
        $projectStatusCounts = Project::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $projectStats = [
            'total' => (int) $projectStatusCounts->sum(),
            'planning' => (int) ($projectStatusCounts['PLANNING'] ?? 0),
            'ongoing' => (int) ($projectStatusCounts['ONGOING'] ?? 0),
            'completed' => (int) ($projectStatusCounts['COMPLETED'] ?? 0),
        ];

        $paymentSums = StudentPayment::query()
            ->selectRaw('status, sum(amount) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $paymentStats = [
            'lunas' => (int) ($paymentSums['LUNAS'] ?? 0),
            'belum' => (int) (($paymentSums['BELUM'] ?? 0) + ($paymentSums['PENDING'] ?? 0) + ($paymentSums['WAITING'] ?? 0)),
        ];

        $cashSums = Cashbook::query()
            ->selectRaw('type, sum(amount) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        $cashIn = (int) ($cashSums['MASUK'] ?? 0);
        $cashOut = (int) ($cashSums['KELUAR'] ?? 0);
        $cashStats = [
            'masuk' => $cashIn,
            'keluar' => $cashOut,
            'saldo' => $cashIn - $cashOut,
        ];

        $journalCount = Journal::query()
            ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
            ->count();

        return view('admin.analytics.index', compact(
            'range',
            'startDate',
            'endDate',
            'totalStudents',
            'approvedStudents',
            'pendingStudents',
            'completedStudents',
            'hadirCount',
            'terlambatCount',
            'izinCount',
            'sakitCount',
            'totalLogs',
            'presentCount',
            'attendanceRate',
            'onTimeRate',
            'avgCheckInFormatted',
            'dailyTrend',
            'maxDailyTotal',
            'schoolStats',
            'majorStats',
            'mentorStats',
            'topDisciplined',
            'needsAttention',
            'projectStats',
            'paymentStats',
            'cashStats',
            'journalCount',
        ));
    }
}
