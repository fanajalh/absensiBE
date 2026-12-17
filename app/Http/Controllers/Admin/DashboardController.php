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
        $totalApproved = Student::query()->where('status', 'APPROVED')->count();
        $hadirToday = Attendance::query()->whereDate('date', today())->where('status', 'HADIR')->count();
        $lateToday = Attendance::query()->whereDate('date', today())->where('status', 'TERLAMBAT')->count();
        $presentToday = $hadirToday + $lateToday;

        $stats = [
            'total_students' => Student::query()->count(),
            'approved_students' => $totalApproved,
            'total_mentors' => Mentor::query()->where('is_active', true)->count(),
            'pending_approval' => Student::query()->where('status', 'PENDING')->count(),
            'total_schools' => School::query()->count(),
            'present_today' => $presentToday,
            'hadir_today' => $hadirToday,
            'late_today' => $lateToday,
            'attendance_rate' => $totalApproved > 0 ? (int) round(($presentToday / $totalApproved) * 100) : 0,
        ];

        // 7-day attendance analytics (Mon..Sun or last 7 days)
        $dayLabels = ['S', 'M', 'T', 'W', 'T', 'F', 'S'];
        $weeklyBars = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = today()->subDays($i);
            $count = Attendance::query()
                ->whereDate('date', $day)
                ->whereIn('status', ['HADIR', 'TERLAMBAT'])
                ->count();

            $pct = $totalApproved > 0 ? min(100, (int) round(($count / $totalApproved) * 100)) : 0;
            $weeklyBars[] = [
                'label' => $dayLabels[$day->dayOfWeek],
                'date' => $day->format('d/m'),
                'count' => $count,
                'pct' => $pct,
                'is_today' => $i === 0,
                'is_weekend' => $day->isWeekend(),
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
