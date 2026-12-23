<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Mentor;
use App\Models\School;
use App\Models\Student;
use App\Models\WorkSchedule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $studentCounts = Student::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalStudents = (int) $studentCounts->sum();
        $totalApproved = (int) ($studentCounts['APPROVED'] ?? 0);
        $pendingApproval = (int) ($studentCounts['PENDING'] ?? 0);

        $sevenDayStart = today()->subDays(6)->toDateString();
        $todayStr = today()->toDateString();

        $weeklyRows = Attendance::query()
            ->whereBetween('date', [$sevenDayStart, $todayStr])
            ->whereIn('status', ['HADIR', 'TERLAMBAT'])
            ->selectRaw('date, status, count(*) as total')
            ->groupBy('date', 'status')
            ->get();

        $countsByDate = [];
        $hadirToday = 0;
        $lateToday = 0;
        foreach ($weeklyRows as $row) {
            $dateKey = $row->date instanceof \DateTimeInterface
                ? $row->date->format('Y-m-d')
                : substr((string) $row->date, 0, 10);
            $cnt = (int) $row->total;
            $countsByDate[$dateKey] = ($countsByDate[$dateKey] ?? 0) + $cnt;
            if ($dateKey === $todayStr) {
                if ($row->status === 'HADIR') {
                    $hadirToday += $cnt;
                } elseif ($row->status === 'TERLAMBAT') {
                    $lateToday += $cnt;
                }
            }
        }
        $presentToday = $hadirToday + $lateToday;

        $stats = [
            'total_students' => $totalStudents,
            'approved_students' => $totalApproved,
            'total_mentors' => Mentor::query()->where('is_active', true)->count(),
            'pending_approval' => $pendingApproval,
            'total_schools' => School::query()->count(),
            'present_today' => $presentToday,
            'hadir_today' => $hadirToday,
            'late_today' => $lateToday,
            'attendance_rate' => $totalApproved > 0 ? (int) round(($presentToday / $totalApproved) * 100) : 0,
        ];

        // 7-day attendance analytics from single grouped query
        $dayLabels = ['S', 'M', 'T', 'W', 'T', 'F', 'S'];
        $weeklyBars = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = today()->subDays($i);
            $count = $countsByDate[$day->toDateString()] ?? 0;

            $pct = $totalApproved > 0 ? min(100, (int) round(($count / $totalApproved) * 100)) : 0;
            $weeklyBars[] = [
                'label' => $dayLabels[$day->dayOfWeek],
                'date' => $day->format('d/m'),
                'count' => $count,
                'pct' => $pct,
                'is_today' => $i === 0,
                'is_weekend' => in_array($day->dayOfWeekIso, [1, 2], true),
            ];
        }

        $recentStudents = Student::query()
            ->with(['user', 'school', 'major', 'mentor', 'todayAttendance'])
            ->latest()
            ->take(4)
            ->get();

        $topSchools = School::query()
            ->withCount('students')
            ->orderByDesc('students_count')
            ->take(5)
            ->get();

        $schedule = WorkSchedule::active();

        return view('admin.dashboard', compact('stats', 'weeklyBars', 'recentStudents', 'topSchools', 'schedule'));
    }
}
