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
            Project::deletePrivateFile($project->file_path);
        }
        $project->delete();

        return back()->with('success', 'Data proyek berhasil dihapus.');
    }

    public function payments(Request $request): View
    {
        StudentPayment::syncAllMonthlyBills();

        $search = $request->string('search')->trim()->toString();
        $status = strtoupper($request->string('status')->trim()->toString());
        $mode = strtoupper($request->string('mode')->trim()->toString());
        $studentStatus = strtoupper($request->string('student_status')->trim()->toString());
        $month = $request->string('month')->trim()->toString();
        $hasFilter = $search !== '' || $status !== '' || $mode !== '' || $studentStatus !== '' || $month !== '';

        $billFilter = function ($q) use ($status, $mode, $month) {
            if ($status === 'BELUM') {
                $q->whereIn('status', ['BELUM', 'PENDING']);
            } elseif (in_array($status, ['WAITING', 'LUNAS'], true)) {
                $q->where('status', $status);
            }

            if ($mode === 'PP') {
                $q->where(function ($sub) {
                    $sub->where('period_type', 'like', '%PP%')
                        ->orWhere('amount', '<=', 100000);
                });
            } elseif ($mode === 'KOS') {
                $q->where('period_type', 'not like', '%PP%')
                    ->where('amount', '>', 100000);
            }

            if ($month !== '') {
                $range = \App\Support\SecurityHelper::parseMonthRange($month);
                if ($range !== null) {
                    $q->whereDate('due_date', '>=', $range[0])
                        ->whereDate('due_date', '<=', $range[1]);
                }
            }
        };

        $students = Student::query()
            ->where(function ($q) use ($studentStatus) {
                if (in_array($studentStatus, ['APPROVED', 'COMPLETED'], true)) {
                    $q->where('status', $studentStatus);
                } else {
                    $q->whereIn('status', ['APPROVED', 'COMPLETED'])
                        ->orWhereHas('payments');
                }
            })
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))
                        ->orWhereHas('school', fn ($s) => $s->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('payments', fn ($p) => $p->where('title', 'like', "%{$search}%")->orWhere('notes', 'like', "%{$search}%"));
                });
            })
            ->when($status !== '' || $mode !== '' || $month !== '', fn ($q) => $q->whereHas('payments', $billFilter))
            ->with([
                'user:id,name,avatar',
                'school:id,name',
                'payments' => fn ($q) => $billFilter($q->orderByRaw('COALESCE(due_date, created_at) asc')->orderBy('id')),
            ])
            ->get()
            ->sortBy(fn (Student $s) => ($s->status === 'APPROVED' ? '0_' : '1_').strtolower($s->user?->name ?? ''))
            ->values();

        $sums = StudentPayment::query()
            ->selectRaw('status, sum(amount) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalLunas = (int) ($sums['LUNAS'] ?? 0);
        $totalBelum = (int) (($sums['BELUM'] ?? 0) + ($sums['PENDING'] ?? 0) + ($sums['WAITING'] ?? 0));

        return view('admin.ops.payments', compact(
            'students',
            'totalLunas',
            'totalBelum',
            'search',
            'status',
            'mode',
            'studentStatus',
            'month',
            'hasFilter',
        ));
    }

    public function generateMonthlyPayments(): RedirectResponse
    {
        $created = StudentPayment::syncAllMonthlyBills();

        $msg = $created > 0
            ? $created.' tagihan bulanan PKL berhasil digenerate.'
            : 'Semua tagihan bulanan siswa PKL sudah lengkap.';

        return back()->with('success', $msg);
    }

    public function createPayment(): View
    {
        $students = Student::query()
            ->select(['id', 'user_id'])
            ->with('user:id,name')
            ->get()
            ->sortBy(fn ($s) => $s->user?->name);

        return view('admin.ops.payments-create', compact('students'));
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
            $this->recordCashbookIfMissing($payment);
            UserNotification::notifyUser(
                $payment->student?->user_id,
                'payment_verified',
                'Pembayaran Diverifikasi (LUNAS)',
                'Tagihan "'.$payment->title.'" telah diverifikasi. Kwitansi siap diunduh.',
                ['payment_id' => $payment->id]
            );
        }

        return redirect()->route('admin.payments.index')->with('success', 'Data pembayaran siswa berhasil dicatat.');
    }

    public function editPayment(StudentPayment $payment): View
    {
        $students = Student::query()
            ->select(['id', 'user_id'])
            ->with('user:id,name')
            ->get()
            ->sortBy(fn ($s) => $s->user?->name);

        return view('admin.ops.payments-edit', compact('payment', 'students'));
    }

    public function updatePayment(Request $request, StudentPayment $payment): RedirectResponse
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
            $validated['period_type'] = $payment->period_type ?? 'PERIODE BULANAN';
        }
        if ($validated['status'] === 'LUNAS' && empty($validated['paid_at'])) {
            $validated['paid_at'] = today()->toDateString();
        }

        $wasPaid = $payment->status === 'LUNAS';
        $payment->update($validated);
        if (! $wasPaid && $payment->status === 'LUNAS') {
            $this->recordCashbookIfMissing($payment->fresh());
        }

        return redirect()->route('admin.payments.index')->with('success', 'Data tagihan berhasil diperbarui.');
    }

    public function togglePaymentMode(StudentPayment $payment): RedirectResponse
    {
        if ($payment->status === 'LUNAS') {
            return back()->with('error', 'Tagihan yang sudah LUNAS tidak dapat diubah paketnya.');
        }

        $isCurrentlyPp = str_contains(strtoupper((string) $payment->period_type), 'PP')
            || (int) $payment->amount <= StudentPayment::PP_AMOUNT;

        if ($isCurrentlyPp) {
            $payment->update([
                'period_type' => StudentPayment::BOARDING_LABEL,
                'amount' => StudentPayment::BOARDING_AMOUNT,
            ]);
            $modeLabel = 'BOARDING (KOS) · Rp 300.000';
        } else {
            $payment->update([
                'period_type' => StudentPayment::PP_LABEL,
                'amount' => StudentPayment::PP_AMOUNT,
            ]);
            $modeLabel = 'PP (LAJU) · Rp 100.000';
        }

        return back()->with('success', 'Tagihan "'.$payment->title.'" diubah ke '.$modeLabel.'.');
    }

    public function markPaymentPaid(StudentPayment $payment): RedirectResponse
    {
        $wasPaid = $payment->status === 'LUNAS';
        $payment->update([
            'status' => 'LUNAS',
            'paid_at' => today()->toDateString(),
        ]);

        if (! $wasPaid) {
            $this->recordCashbookIfMissing($payment->fresh());
        }

        UserNotification::notifyUser(
            $payment->student?->user_id,
            'payment_verified',
            'Pembayaran Diverifikasi (LUNAS)',
            'Pembayaran "'.$payment->title.'" sudah lunas. Kamu bisa unduh kwitansi sekarang.',
            ['payment_id' => $payment->id]
        );

        return back()->with('success', 'Pembayaran ditandai LUNAS dan otomatis tercatat ke Pembukuan Kas.');
    }

    private function recordCashbookIfMissing(StudentPayment $payment): void
    {
        if ((int) $payment->amount <= 0) {
            return;
        }

        $payment->loadMissing('student.user');
        $studentName = $payment->student?->user?->name ?? 'Siswa PKL';
        $desc = 'Pembayaran PKL #'.$payment->id.' - '.$studentName.' ('.$payment->title.')';

        $exists = Cashbook::query()->where('description', $desc)->exists();
        if (! $exists) {
            Cashbook::query()->create([
                'date' => $payment->paid_at?->toDateString() ?? today()->toDateString(),
                'type' => 'MASUK',
                'category' => 'Pembayaran PKL',
                'description' => $desc,
                'amount' => (int) $payment->amount,
            ]);
        }
    }

    public function paymentReceipt(Request $request, StudentPayment $payment): View
    {
        $isAdmin = (bool) $request->user()?->isAdmin();
        if (! $isAdmin && $payment->status !== 'LUNAS') {
            abort(403, 'Kwitansi hanya dapat dicetak setelah pembayaran diverifikasi LUNAS.');
        }

        $payment->load(['student.user', 'student.school', 'student.major']);
        $displayAsLunas = $isAdmin || $payment->status === 'LUNAS';

        return view('receipts.payment', compact('payment', 'displayAsLunas'));
    }

    public function destroyPayment(StudentPayment $payment): RedirectResponse
    {
        $oldPath = $payment->proof_photo;
        $payment->delete();
        StudentPayment::deleteUnusedProof($oldPath);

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

    public function createCashbook(): View
    {
        return view('admin.ops.cashbooks-create');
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

        return redirect()->route('admin.cashbooks.index')->with('success', 'Transaksi kas berhasil dicatat.');
    }

    public function editCashbook(Cashbook $cashbook): View
    {
        return view('admin.ops.cashbooks-edit', compact('cashbook'));
    }

    public function updateCashbook(Request $request, Cashbook $cashbook): RedirectResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'type' => ['required', 'in:MASUK,KELUAR'],
            'category' => ['required', 'string', 'max:60'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'integer', 'min:1'],
        ]);

        $cashbook->update($validated);

        return redirect()->route('admin.cashbooks.index')->with('success', 'Transaksi kas berhasil diperbarui.');
    }

    public function destroyCashbook(Cashbook $cashbook): RedirectResponse
    {
        $cashbook->delete();

        return back()->with('success', 'Transaksi kas berhasil dihapus.');
    }

    public function alumni(): View
    {
        Student::autoGraduateExpired();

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

    public function activateStudent(Student $student): RedirectResponse
    {
        $student->update(['status' => 'APPROVED']);
        SecurityHelper::forgetAdminCounts();

        return back()->with('success', ($student->user?->name ?? 'Alumni').' berhasil diaktifkan kembali menjadi Siswa PKL.');
    }

    public function exportAlumni(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $rows = Student::query()
            ->with(['user', 'school', 'major', 'mentor'])
            ->where('status', 'COMPLETED')
            ->latest('updated_at')
            ->get()
            ->map(fn (Student $al) => [
                $al->user?->name ?? '-',
                $al->user?->email ?? '-',
                $al->school?->name ?? '-',
                $al->major?->name ?? '-',
                $al->start_date?->format('Y-m-d') ?? '-',
                $al->end_date?->format('Y-m-d') ?? '-',
                $al->mentor?->name ?? '-',
                $al->is_boarding ? 'KOS' : 'PP',
            ])
            ->all();

        return \App\Support\SimpleExcel::download(
            'data-alumni-pkl-'.now()->format('Ymd').'.xlsx',
            ['Nama', 'Email', 'Sekolah', 'Jurusan', 'Tanggal Mulai', 'Tanggal Selesai', 'Mentor', 'Paket'],
            $rows,
        );
    }
}
