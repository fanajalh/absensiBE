<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cashbook;
use App\Models\Project;
use App\Models\Student;
use App\Models\StudentPayment;
use App\Models\UserNotification;
use App\Support\SecurityHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class OperationsController extends Controller
{
    public function projects(): View
    {
        $projects = Project::query()->latest()->paginate(15);

        return view('admin.ops.projects', compact('projects'));
    }

    public function storeProject(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'client' => ['nullable', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:50'],
            'status' => ['required', 'in:PLANNING,ONGOING,COMPLETED'],
            'start_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string'],
        ]);

        Project::query()->create($validated);

        return back()->with('success', 'Data proyek berhasil ditambahkan.');
    }

    public function updateProjectStatus(Request $request, Project $project): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:PLANNING,ONGOING,COMPLETED'],
        ]);

        $project->update($validated);

        return back()->with('success', 'Status proyek diperbarui.');
    }

    public function destroyProject(Project $project): RedirectResponse
    {
        if ($project->file_path) {
            Storage::disk('public')->delete($project->file_path);
        }
        $project->delete();

        return back()->with('success', 'Data proyek berhasil dihapus.');
    }

    public function payments(): View
    {
        $payments = StudentPayment::query()->with(['student.user', 'student.school'])->latest()->paginate(15);
        $students = Student::query()
            ->select(['id', 'user_id'])
            ->with('user:id,name')
            ->get()
            ->sortBy(fn ($s) => $s->user?->name);

        $sums = StudentPayment::query()
            ->selectRaw('status, sum(amount) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalLunas = (int) ($sums['LUNAS'] ?? 0);
        $totalBelum = (int) (($sums['BELUM'] ?? 0) + ($sums['PENDING'] ?? 0) + ($sums['WAITING'] ?? 0));

        return view('admin.ops.payments', compact('payments', 'students', 'totalLunas', 'totalBelum'));
    }

    public function storePayment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'title' => ['required', 'string', 'max:255'],
            'period_type' => ['nullable', 'string', 'max:40'],
            'due_date' => ['nullable', 'date'],
            'amount' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:BELUM,WAITING,LUNAS'],
            'paid_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        if (empty($validated['period_type'])) {
            $validated['period_type'] = 'PERIODE BULANAN';
        }

        if ($validated['status'] === 'LUNAS' && empty($validated['paid_at'])) {
            $validated['paid_at'] = today()->toDateString();
        }

        $payment = StudentPayment::query()->create($validated);

        if ($payment->status === 'LUNAS') {
            UserNotification::notifyUser(
                $payment->student?->user_id,
                'payment_verified',
                'Pembayaran Diverifikasi (LUNAS)',
                'Tagihan "' . $payment->title . '" telah diverifikasi. Kwitansi siap diunduh.',
                ['payment_id' => $payment->id]
            );
        }

        return back()->with('success', 'Data pembayaran siswa berhasil dicatat.');
    }

    public function markPaymentPaid(StudentPayment $payment): RedirectResponse
    {
        $payment->update([
            'status' => 'LUNAS',
            'paid_at' => today()->toDateString(),
        ]);

        UserNotification::notifyUser(
            $payment->student?->user_id,
            'payment_verified',
            'Pembayaran Diverifikasi (LUNAS)',
            'Pembayaran "' . $payment->title . '" sudah lunas. Kamu bisa unduh kwitansi sekarang.',
            ['payment_id' => $payment->id]
        );

        return back()->with('success', 'Pembayaran ditandai LUNAS.');
    }

    public function paymentReceipt(StudentPayment $payment): View
    {
        if ($payment->status !== 'LUNAS') {
            abort(403, 'Kwitansi hanya tersedia untuk tagihan yang sudah LUNAS.');
        }

        $payment->load(['student.user', 'student.school', 'student.major']);

        return view('receipts.payment', compact('payment'));
    }

    public function destroyPayment(StudentPayment $payment): RedirectResponse
    {
        if ($payment->proof_photo) {
            Storage::disk('public')->delete($payment->proof_photo);
        }
        $payment->delete();

        return back()->with('success', 'Data pembayaran berhasil dihapus.');
    }

    public function cashbooks(): View
    {
        $entries = Cashbook::query()->orderByDesc('date')->orderByDesc('id')->paginate(20);
        $sums = Cashbook::query()
            ->selectRaw('type, sum(amount) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        $totalMasuk = (int) ($sums['MASUK'] ?? 0);
        $totalKeluar = (int) ($sums['KELUAR'] ?? 0);
        $saldo = $totalMasuk - $totalKeluar;

        return view('admin.ops.cashbooks', compact('entries', 'totalMasuk', 'totalKeluar', 'saldo'));
    }

    public function storeCashbook(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'type' => ['required', 'in:MASUK,KELUAR'],
            'category' => ['required', 'string', 'max:60'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'integer', 'min:1'],
        ]);

        Cashbook::query()->create($validated);

        return back()->with('success', 'Transaksi kas berhasil dicatat.');
    }

    public function destroyCashbook(Cashbook $cashbook): RedirectResponse
    {
        $cashbook->delete();

        return back()->with('success', 'Transaksi kas berhasil dihapus.');
    }

    public function alumni(): View
    {
        $alumni = Student::query()
            ->with(['user', 'school', 'major', 'mentor'])
            ->where('status', 'COMPLETED')
            ->latest('updated_at')
            ->paginate(15);

        $activeStudents = Student::query()
            ->with(['user', 'school'])
            ->where('status', 'APPROVED')
            ->get();

        return view('admin.ops.alumni', compact('alumni', 'activeStudents'));
    }

    public function graduateStudent(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
        ]);

        Student::query()->whereKey($validated['student_id'])->update(['status' => 'COMPLETED']);
        SecurityHelper::forgetAdminCounts();

        return back()->with('success', 'Siswa berhasil diluluskan ke Data Alumni.');
    }
}
