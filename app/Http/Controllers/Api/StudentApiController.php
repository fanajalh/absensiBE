<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Journal;
use App\Models\Project;
use App\Models\StudentPayment;
use App\Models\Testimonial;
use App\Models\UserNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StudentApiController extends Controller
{
    public function journals(Request $request): JsonResponse
    {
        $student = $request->user()->student;
        if (! $student) {
            return response()->json(['message' => 'Profil siswa tidak ditemukan.'], 404);
        }

        $items = Journal::query()
            ->where('student_id', $student->id)
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->limit(50)
            ->get()
            ->map(fn (Journal $j) => [
                'id' => $j->id,
                'date' => $j->date?->toDateString(),
                'title' => $j->title,
                'activity' => $j->activity,
                'obstacles' => $j->obstacles,
                'progress' => $j->progress,
                'photo_url' => $j->photo_url,
                'status' => $j->status,
                'mentor_note' => $j->mentor_note,
            ]);

        return response()->json(['data' => $items]);
    }

    public function storeJournal(Request $request): JsonResponse
    {
        $student = $request->user()->student;
        if (! $student) {
            return response()->json(['message' => 'Profil siswa tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'date' => ['nullable', 'date'],
            'title' => ['nullable', 'string', 'max:200'],
            'activity' => ['required', 'string', 'max:2000'],
            'obstacles' => ['nullable', 'string', 'max:1000'],
            'progress' => ['nullable', 'string', 'max:1000'],
            'photo' => ['nullable', 'image', 'max:5120'],
        ]);

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('journals/'.now()->format('Y-m'), 'public')
            : null;

        $title = trim((string) ($validated['title'] ?? ''));
        if ($title === '') {
            $title = Str::limit(trim($validated['activity']), 60);
        }

        $journal = Journal::query()->create([
            'student_id' => $student->id,
            'date' => $validated['date'] ?? today()->toDateString(),
            'title' => $title,
            'activity' => $validated['activity'],
            'obstacles' => $validated['obstacles'] ?? null,
            'progress' => $validated['progress'] ?? null,
            'photo' => $photoPath,
            'status' => 'SUBMITTED',
        ]);

        return response()->json([
            'message' => 'Jurnal PKL berhasil disimpan.',
            'data' => [
                'id' => $journal->id,
                'date' => $journal->date?->toDateString(),
                'title' => $journal->title,
                'activity' => $journal->activity,
                'obstacles' => $journal->obstacles,
                'progress' => $journal->progress,
                'photo_url' => $journal->photo_url,
                'status' => $journal->status,
            ],
        ], 201);
    }

    public function updateJournal(Request $request, Journal $journal): JsonResponse
    {
        $student = $request->user()->student;
        if (! $student || $journal->student_id !== $student->id) {
            return response()->json(['message' => 'Jurnal tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'date' => ['nullable', 'date'],
            'title' => ['nullable', 'string', 'max:200'],
            'activity' => ['required', 'string', 'max:2000'],
            'obstacles' => ['nullable', 'string', 'max:1000'],
            'progress' => ['nullable', 'string', 'max:1000'],
            'photo' => ['nullable', 'image', 'max:5120'],
        ]);

        $photoPath = $journal->photo;
        if ($request->hasFile('photo')) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $request->file('photo')->store('journals/'.now()->format('Y-m'), 'public');
        }

        $title = trim((string) ($validated['title'] ?? ''));
        if ($title === '') {
            $title = Str::limit(trim($validated['activity']), 60);
        }

        $journal->update([
            'date' => $validated['date'] ?? $journal->date?->toDateString(),
            'title' => $title,
            'activity' => $validated['activity'],
            'obstacles' => $validated['obstacles'] ?? null,
            'progress' => $validated['progress'] ?? null,
            'photo' => $photoPath,
        ]);

        return response()->json([
            'message' => 'Jurnal PKL berhasil diperbarui.',
            'data' => [
                'id' => $journal->id,
                'date' => $journal->date?->toDateString(),
                'title' => $journal->title,
                'activity' => $journal->activity,
                'obstacles' => $journal->obstacles,
                'progress' => $journal->progress,
                'photo_url' => $journal->photo_url,
                'status' => $journal->status,
            ],
        ]);
    }

    public function destroyJournal(Request $request, Journal $journal): JsonResponse
    {
        $student = $request->user()->student;
        if (! $student || $journal->student_id !== $student->id) {
            return response()->json(['message' => 'Jurnal tidak ditemukan.'], 404);
        }

        if ($journal->photo) {
            Storage::disk('public')->delete($journal->photo);
        }
        $journal->delete();

        return response()->json(['message' => 'Jurnal PKL berhasil dihapus.']);
    }

    public function projects(Request $request): JsonResponse
    {
        $myStudentId = $request->user()?->student?->id;
        $projects = Project::query()
            ->with('student.user')
            ->latest()
            ->limit(30)
            ->get()
            ->map(fn (Project $p) => [
                'id' => $p->id,
                'name' => $p->name,
                'client' => $p->client,
                'category' => $p->category,
                'status' => $p->status,
                'start_date' => $p->start_date?->toDateString(),
                'due_date' => $p->due_date?->toDateString(),
                'project_url' => $p->project_url,
                'file_url' => $p->file_url,
                'student_name' => $p->student?->user?->name,
                'is_owner' => $myStudentId !== null && $p->student_id === $myStudentId,
                'description' => $p->description,
            ]);

        return response()->json(['data' => $projects]);
    }

    public function storeProject(Request $request): JsonResponse
    {
        $student = $request->user()->student;
        if (! $student) {
            return response()->json(['message' => 'Profil siswa tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:3000'],
            'category' => ['nullable', 'string', 'max:50'],
            'project_url' => ['nullable', 'url', 'max:500'],
            'file' => ['nullable', 'file', 'max:10240'],
        ]);

        $filePath = $request->hasFile('file')
            ? $request->file('file')->store('projects/'.now()->format('Y-m'), 'public')
            : null;

        $project = Project::query()->create([
            'student_id' => $student->id,
            'name' => $validated['name'],
            'client' => $request->user()->name,
            'category' => $validated['category'] ?? 'Portofolio PKL',
            'status' => 'ONGOING',
            'start_date' => today()->toDateString(),
            'project_url' => $validated['project_url'] ?? null,
            'file_path' => $filePath,
            'description' => $validated['description'],
        ]);

        return response()->json([
            'message' => 'Proyek PKL berhasil diunggah.',
            'data' => [
                'id' => $project->id,
                'name' => $project->name,
                'project_url' => $project->project_url,
                'file_url' => $project->file_url,
                'status' => $project->status,
            ],
        ], 201);
    }

    public function updateProject(Request $request, Project $project): JsonResponse
    {
        $student = $request->user()->student;
        if (! $student || $project->student_id !== $student->id) {
            return response()->json(['message' => 'Proyek tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:3000'],
            'category' => ['nullable', 'string', 'max:50'],
            'project_url' => ['nullable', 'url', 'max:500'],
            'file' => ['nullable', 'file', 'max:10240'],
        ]);

        $filePath = $project->file_path;
        if ($request->hasFile('file')) {
            if ($filePath) {
                Storage::disk('public')->delete($filePath);
            }
            $filePath = $request->file('file')->store('projects/'.now()->format('Y-m'), 'public');
        }

        $project->update([
            'name' => $validated['name'],
            'category' => $validated['category'] ?? $project->category,
            'project_url' => $validated['project_url'] ?? null,
            'file_path' => $filePath,
            'description' => $validated['description'],
        ]);

        return response()->json([
            'message' => 'Proyek PKL berhasil diperbarui.',
            'data' => [
                'id' => $project->id,
                'name' => $project->name,
                'project_url' => $project->project_url,
                'file_url' => $project->file_url,
                'status' => $project->status,
            ],
        ]);
    }

    public function destroyProject(Request $request, Project $project): JsonResponse
    {
        $student = $request->user()->student;
        if (! $student || $project->student_id !== $student->id) {
            return response()->json(['message' => 'Proyek tidak ditemukan.'], 404);
        }

        if ($project->file_path) {
            Storage::disk('public')->delete($project->file_path);
        }
        $project->delete();

        return response()->json(['message' => 'Proyek PKL berhasil dihapus.']);
    }

    public function payments(Request $request): JsonResponse
    {
        $student = $request->user()->student;
        if (! $student) {
            return response()->json(['message' => 'Profil siswa tidak ditemukan.'], 404);
        }

        $payments = StudentPayment::query()
            ->where('student_id', $student->id)
            ->orderByRaw('due_date IS NULL, due_date ASC')
            ->orderBy('id')
            ->get();

        $monthlyFee = (int) ($payments->firstWhere('amount', '>', 0)?->amount ?? ($student->is_boarding ? 300000 : 0));
        $pending = $payments->whereIn('status', ['BELUM', 'PENDING']);

        return response()->json([
            'summary' => [
                'is_boarding' => (bool) $student->is_boarding,
                'boarding_label' => $student->is_boarding ? 'Kos / Boarding' : 'Reguler / PP',
                'monthly_fee' => $monthlyFee,
                'total_lunas' => (int) $payments->where('status', 'LUNAS')->sum('amount'),
                'total_belum' => (int) $pending->sum('amount'),
                'total_waiting' => (int) $payments->where('status', 'WAITING')->sum('amount'),
                'pending_count' => $pending->count(),
            ],
            'data' => $payments->map(fn (StudentPayment $p) => [
                'id' => $p->id,
                'title' => $p->title,
                'period_type' => $p->period_type ?? 'PERIODE BULANAN',
                'due_date' => $p->due_date?->toDateString(),
                'amount' => $p->amount,
                'status' => $p->status,
                'paid_at' => $p->paid_at?->toDateString(),
                'proof_url' => $p->proof_url,
                'receipt_url' => $p->status === 'LUNAS'
                    ? \Illuminate\Support\Facades\URL::signedRoute('payments.receipt.signed', ['payment' => $p->id])
                    : null,
                'notes' => $p->notes,
            ])->values(),
        ]);
    }

    public function uploadPaymentProof(Request $request, StudentPayment $payment): JsonResponse
    {
        $student = $request->user()->student;
        if (! $student || $payment->student_id !== $student->id) {
            return response()->json(['message' => 'Tagihan tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'proof' => ['required', 'image', 'max:5120'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $path = $request->file('proof')->store('payments/'.now()->format('Y-m'), 'public');

        $payment->update([
            'proof_photo' => $path,
            'status' => 'WAITING',
            'paid_at' => today()->toDateString(),
            'notes' => $validated['notes'] ?? $payment->notes,
        ]);

        return response()->json([
            'message' => 'Bukti pembayaran berhasil diunggah. Menunggu konfirmasi admin.',
            'data' => [
                'id' => $payment->id,
                'status' => $payment->status,
                'paid_at' => $payment->paid_at?->toDateString(),
                'proof_url' => $payment->proof_url,
            ],
        ]);
    }

    public function payAllPayments(Request $request): JsonResponse
    {
        $student = $request->user()->student;
        if (! $student) {
            return response()->json(['message' => 'Profil siswa tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'proof' => ['required', 'image', 'max:5120'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $pending = StudentPayment::query()
            ->where('student_id', $student->id)
            ->whereIn('status', ['BELUM', 'PENDING'])
            ->get();

        if ($pending->isEmpty()) {
            return response()->json(['message' => 'Tidak ada tagihan pending yang perlu dibayar.'], 422);
        }

        $path = $request->file('proof')->store('payments/'.now()->format('Y-m'), 'public');
        $noteText = $validated['notes'] ?? 'Pelunasan sekaligus';

        StudentPayment::query()
            ->whereIn('id', $pending->pluck('id'))
            ->update([
                'proof_photo' => $path,
                'status' => 'WAITING',
                'paid_at' => today()->toDateString(),
                'notes' => $noteText,
            ]);

        return response()->json([
            'message' => 'Bukti pelunasan sekaligus untuk '.$pending->count().' tagihan berhasil diunggah.',
        ]);
    }

    public function storeTestimonial(Request $request): JsonResponse
    {
        $user = $request->user()->load('student.school', 'student.major');

        $validated = $request->validate([
            'quote' => ['required', 'string', 'max:800'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'photo' => ['nullable', 'image', 'max:5120'],
        ]);

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('testimonials/'.now()->format('Y-m'), 'public')
            : null;

        $testimonial = Testimonial::query()->create([
            'name' => $user->name,
            'school' => $user->student?->school?->name,
            'major' => $user->student?->major?->name,
            'quote' => $validated['quote'],
            'rating' => $validated['rating'] ?? 5,
            'photo' => $photoPath,
            'is_featured' => true,
        ]);

        return response()->json([
            'message' => 'Testimoni berhasil dikirim. Terima kasih!',
            'data' => $testimonial,
        ], 201);
    }

    public function notifications(Request $request): JsonResponse
    {
        $items = UserNotification::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->limit(30)
            ->get()
            ->map(fn (UserNotification $n) => [
                'id' => $n->id,
                'type' => $n->type,
                'title' => $n->title,
                'body' => $n->body,
                'data' => $n->data,
                'is_read' => $n->read_at !== null,
                'created_at' => $n->created_at?->toIso8601String(),
                'time_ago' => $n->created_at?->diffForHumans(),
            ]);

        $unreadCount = UserNotification::query()
            ->where('user_id', $request->user()->id)
            ->whereNull('read_at')
            ->count();

        return response()->json([
            'unread_count' => $unreadCount,
            'data' => $items,
        ]);
    }

    public function markNotificationsRead(Request $request): JsonResponse
    {
        UserNotification::query()
            ->where('user_id', $request->user()->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json(['message' => 'Semua notifikasi ditandai sudah dibaca.']);
    }
}
