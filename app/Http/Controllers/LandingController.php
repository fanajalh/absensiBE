<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Mentor;
use App\Models\School;
use App\Models\Student;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class LandingController extends Controller
{
    private const APK_REPO = 'fanajalh/absensimobile';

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

        $apkUrl = 'https://github.com/' . self::APK_REPO . '/releases/latest/download/griyasoft-pkl.apk';
        $apkMeta = Cache::remember('griyasoft_apk_meta', now()->addMinutes(10), function () {
            try {
                $res = Http::timeout(2)
                    ->acceptJson()
                    ->get('https://github.com/' . self::APK_REPO . '/releases/latest/download/version.json');

                if ($res->successful() && is_array($res->json())) {
                    return $res->json();
                }
            } catch (\Throwable) {
                // Fallback gracefully when GitHub is unreachable
            }

            return null;
        });

        return view('landing.index', compact('stats', 'apkUrl', 'apkMeta'));
    }
}
