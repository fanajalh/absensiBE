<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Mentor;
use App\Models\School;
use App\Models\Student;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $stats = [
            'students' => Student::query()->count(),
            'alumni' => Student::query()->where('status', 'COMPLETED')->count(),
            'mentors' => Mentor::query()->where('is_active', true)->count(),
            'schools' => School::query()->count(),
            'present_today' => Attendance::query()
                ->whereDate('date', today())
                ->whereIn('status', ['HADIR', 'TERLAMBAT'])
                ->count(),
            'projects' => 12,
        ];

        return view('landing.index', compact('stats'));
    }
}
