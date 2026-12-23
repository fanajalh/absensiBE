<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Student;
use App\Support\SecurityHelper;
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
        $attendances = $query->paginate(20)->withQueryString();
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
            ->whereBetween('date', $monthRange)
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
}
