<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Journal;
use App\Models\Project;
use App\Models\Student;
use App\Models\StudentPayment;
use App\Models\Testimonial;
use App\Models\UserNotification;
use App\Support\SecurityHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class StudentApiController extends Controller
{
    private const PROJECT_FILE_MIMES = 'pdf,zip,rar,png,jpg,jpeg,webp,doc,docx,ppt,pptx';

    private function resolveStudent(Request $request, bool $allowCompleted = false): Student|JsonResponse
    {
        $student = $request->user()?->student;
        if (! $student) {
            return response()->json(['message' => 'Profil siswa tidak ditemukan.'], 404);
        }

        $allowed = $allowCompleted ? ['APPROVED', 'COMPLETED'] : ['APPROVED'];
        if (! in_array($student->status, $allowed, true)) {
            return response()->json([
                'message' => 'Akses ditolak. Status akun PKL Anda: '.$student->status.'.',
            ], 403);
        }

        return $student;
    }

    public function journals(Request $request): JsonResponse
    {
        $student = $this->resolveStudent($request, allowCompleted: true);
        if ($student instanceof JsonResponse) {
            return $student;
        }

        $period = strtolower($request->string('period')->trim()->toString());
        $status = strtoupper($request->string('status')->trim()->toString());
        $search = $request->string('search')->trim()->toString();
        $month = $request->string('month')->trim()->toString();

        $query = Journal::query()
            ->where('student_id', $student->id)
            ->orderByDesc('date')
            ->orderByDesc('id');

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

        if ($status === 'PENDING') {
            $query->where(fn ($sub) => $sub->whereNull('status')->orWhereIn('status', ['PENDING', 'SUBMITTED']));
        } elseif ($status === 'APPROVED') {
            $query->whereIn('status', ['APPROVED', 'REVIEWED']);
        } elseif ($status === 'REVISION') {
            $query->where('status', 'REVISION');
        }

        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $sub->where('title', 'like', "%{$search}%")
                    ->orWhere('activity', 'like', "%{$search}%")
                    ->orWhere('obstacles', 'like', "%{$search}%")
                    ->orWhere('mentor_note', 'like', "%{$search}%");
            });
        }

        $items = $query->limit(150)
            ->get(['id', 'date', 'title', 'activity', 'obstacles', 'progress', 'photo', 'status', 'mentor_note'])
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
        $student = $this->resolveStudent($request);
        if ($student instanceof JsonResponse) {
            return $student;
        }

        $validated = $request->validate([
            'date' => ['nullable', 'date'],
            'title' => ['nullable', 'string', 'max:200'],
            'activity' => ['required', 'string', 'max:2000'],
            'obstacles' => ['nullable', 'string', 'max:1000'],
            'progress' => ['nullable', 'string', 'max:1000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'idempotency_key' => ['nullable', 'string', 'max:100'],
        ]);

        $idemKey = trim((string) ($request->header('X-Idempotency-Key') ?? $validated['idempotency_key'] ?? ''));
        $idemCacheKey = $idemKey !== '' ? "journal_idem_{$student->id}_{$idemKey}" : null;
        if ($idemCacheKey && ($cached = Cache::get($idemCacheKey))) {
            return response()->json($cached, 200);
        }

        $lock = Cache::lock('journal_submit_'.$student->id, 10);
        if (! $lock->get()) {
            return response()->json([
                'message' => 'Jurnal sedang disimpan. Jangan klik berulang kali, tunggu sebentar.',
            ], 429);
        }

        try {
            if ($idemCacheKey && ($cached = Cache::get($idemCacheKey))) {
                return response()->json($cached, 200);
            }

            $date = $validated['date'] ?? today()->toDateString();
            $title = trim((string) ($validated['title'] ?? ''));
            if ($title === '') {
                $title = Str::limit(trim($validated['activity']), 60);
            }

            // Bad-network duplicate guard (same content within 60 seconds).
            $recentDup = Journal::query()
                ->where('student_id', $student->id)
                ->whereDate('date', $date)
                ->where('title', $title)
                ->where('activity', $validated['activity'])
                ->where('created_at', '>=', now()->subSeconds(60))
                ->first();
            if ($recentDup) {
                return response()->json([
                    'message' => 'Jurnal PKL berhasil disimpan.',
                    'data' => [
                        'id' => $recentDup->id,
                        'date' => $recentDup->date?->toDateString(),
                        'title' => $recentDup->title,
                        'activity' => $recentDup->activity,
                        'obstacles' => $recentDup->obstacles,
                        'progress' => $recentDup->progress,
                        'photo_url' => $recentDup->photo_url,
                        'status' => $recentDup->status,
                    ],
                ], 200);
            }

            $photoPath = $request->hasFile('photo')
                ? $request->file('photo')->store('journals/'.now()->format('Y-m'), 'local')
                : null;

            $journal = Journal::query()->create([
                'student_id' => $student->id,
                'date' => $date,
                'title' => $title,
                'activity' => $validated['activity'],
                'obstacles' => $validated['obstacles'] ?? null,
                'progress' => $validated['progress'] ?? null,
                'photo' => $photoPath,
                'status' => 'SUBMITTED',
            ]);

            $payload = [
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
            ];

            if ($idemCacheKey) {
                Cache::put($idemCacheKey, $payload, now()->addMinutes(2));
            }

            return response()->json($payload, 201);
        } finally {
            $lock->release();
        }
    }

    public function updateJournal(Request $request, Journal $journal): JsonResponse
    {
        $student = $this->resolveStudent($request);
        if ($student instanceof JsonResponse) {
            return $student;
        }
        if ($journal->student_id !== $student->id) {
            return response()->json(['message' => 'Jurnal tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'date' => ['nullable', 'date'],
            'title' => ['nullable', 'string', 'max:200'],
            'activity' => ['required', 'string', 'max:2000'],
            'obstacles' => ['nullable', 'string', 'max:1000'],
            'progress' => ['nullable', 'string', 'max:1000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $photoPath = $journal->photo;
        if ($request->hasFile('photo')) {
            if ($photoPath) {
                Journal::deletePrivateFile($photoPath);
            }
            $photoPath = $request->file('photo')->store('journals/'.now()->format('Y-m'), 'local');
        }

        $title = trim((string) ($validated['title'] ?? ''));
        if ($title === '') {
            $title = Str::limit(trim($validated['activity']), 60);
        }

        $nextStatus = strtoupper((string) $journal->status) === 'REVISION'
            ? 'SUBMITTED'
            : $journal->status;

        $journal->update([
            'date' => $validated['date'] ?? $journal->date?->toDateString(),
            'title' => $title,
            'activity' => $validated['activity'],
            'obstacles' => $validated['obstacles'] ?? null,
            'progress' => $validated['progress'] ?? null,
            'photo' => $photoPath,
            'status' => $nextStatus,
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
        $student = $this->resolveStudent($request);
        if ($student instanceof JsonResponse) {
            return $student;
        }
        if ($journal->student_id !== $student->id) {
            return response()->json(['message' => 'Jurnal tidak ditemukan.'], 404);
        }

        if ($journal->photo) {
            Journal::deletePrivateFile($journal->photo);
        }
        $journal->delete();

        return response()->json(['message' => 'Jurnal PKL berhasil dihapus.']);
    }

    public function projects(Request $request): JsonResponse
    {
        $student = $this->resolveStudent($request, allowCompleted: true);
        if ($student instanceof JsonResponse) {
            return $student;
        }

        $myStudentId = $student->id;
        $projects = Project::query()
            ->where('student_id', $myStudentId)
            ->with(['student:id,user_id', 'student.user:id,name'])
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
                'is_owner' => $p->student_id === $myStudentId,
                'description' => $p->description,
            ]);

        return response()->json(['data' => $projects]);
    }

    public function storeProject(Request $request): JsonResponse
    {
        $student = $this->resolveStudent($request);
        if ($student instanceof JsonResponse) {
            return $student;
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:3000'],
            'category' => ['nullable', 'string', 'max:50'],
            'project_url' => ['nullable', 'url:http,https', 'max:500'],
            'file' => ['nullable', 'file', 'mimes:'.self::PROJECT_FILE_MIMES, 'max:10240'],
        ]);

        $filePath = $request->hasFile('file')
            ? $request->file('file')->store('projects/'.now()->format('Y-m'), 'local')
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
        $student = $this->resolveStudent($request);
        if ($student instanceof JsonResponse) {
            return $student;
        }
        if ($project->student_id !== $student->id) {
            return response()->json(['message' => 'Proyek tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:3000'],
            'category' => ['nullable', 'string', 'max:50'],
            'project_url' => ['nullable', 'url:http,https', 'max:500'],
            'file' => ['nullable', 'file', 'mimes:'.self::PROJECT_FILE_MIMES, 'max:10240'],
        ]);

        $filePath = $project->file_path;
        if ($request->hasFile('file')) {
            if ($filePath) {
                Project::deletePrivateFile($filePath);
            }
            $filePath = $request->file('file')->store('projects/'.now()->format('Y-m'), 'local');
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
        $student = $this->resolveStudent($request);
        if ($student instanceof JsonResponse) {
            return $student;
        }
        if ($project->student_id !== $student->id) {
            return response()->json(['message' => 'Proyek tidak ditemukan.'], 404);
        }

        if ($project->file_path) {
            Project::deletePrivateFile($project->file_path);
        }
        $project->delete();

        return response()->json(['message' => 'Proyek PKL berhasil dihapus.']);
    }

    public function payments(Request $request): JsonResponse
    {
        $student = $this->resolveStudent($request, allowCompleted: true);
        if ($student instanceof JsonResponse) {
            return $student;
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
                'student_name' => $request->user()?->name,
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
                    ? URL::signedRoute('payments.receipt.signed', ['payment' => $p->id])
                    : null,
                'notes' => $p->notes,
            ])->values(),
        ]);
    }

    public function uploadPaymentProof(Request $request, StudentPayment $payment): JsonResponse
    {
        $student = $this->resolveStudent($request, allowCompleted: true);
        if ($student instanceof JsonResponse) {
            return $student;
        }
        if ($payment->student_id !== $student->id) {
            return response()->json(['message' => 'Tagihan tidak ditemukan.'], 404);
        }
        if ($payment->status === 'LUNAS') {
            return response()->json(['message' => 'Tagihan ini sudah berstatus LUNAS dan tidak dapat diubah.'], 422);
        }

        $validated = $request->validate([
            'proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $oldPath = $payment->proof_photo;
        $path = $request->file('proof')->store('payment-proofs/'.now()->format('Y-m'), 'local');
        abort_unless($path, 500);

        $payment->update([
            'proof_photo' => $path,
            'status' => 'WAITING',
            'paid_at' => today()->toDateString(),
            'notes' => $validated['notes'] ?? $payment->notes,
        ]);
        StudentPayment::deleteUnusedProof($oldPath);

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
        $student = $this->resolveStudent($request, allowCompleted: true);
        if ($student instanceof JsonResponse) {
            return $student;
        }

        $validated = $request->validate([
            'proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $pending = StudentPayment::query()
            ->where('student_id', $student->id)
            ->whereIn('status', ['BELUM', 'PENDING'])
            ->get();

        if ($pending->isEmpty()) {
            return response()->json(['message' => 'Tidak ada tagihan pending yang perlu dibayar.'], 422);
        }

        $path = $request->file('proof')->store('payment-proofs/'.now()->format('Y-m'), 'local');
        abort_unless($path, 500);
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

    public function testimonials(Request $request): JsonResponse
    {
        $student = $this->resolveStudent($request, allowCompleted: true);
        if ($student instanceof JsonResponse) {
            return $student;
        }

        $user = $request->user();
        $baseHost = rtrim($request->getSchemeAndHttpHost(), '/');

        $items = Testimonial::query()
            ->where('name', $user->name)
            ->latest()
            ->limit(20)
            ->get()
            ->map(fn (Testimonial $t) => [
                'id' => $t->id,
                'name' => $t->name,
                'school' => $t->school,
                'major' => $t->major,
                'quote' => $t->quote,
                'rating' => (int) ($t->rating ?? 5),
                'photo_url' => $t->photo ? $baseHost.'/storage/'.ltrim($t->photo, '/') : null,
                'created_at' => $t->created_at?->toIso8601String(),
                'updated_at' => $t->updated_at?->toIso8601String(),
            ]);

        return response()->json(['data' => $items]);
    }

    public function storeTestimonial(Request $request): JsonResponse
    {
        $student = $this->resolveStudent($request, allowCompleted: true);
        if ($student instanceof JsonResponse) {
            return $student;
        }

        $user = $request->user()->load('student.school', 'student.major');

        $validated = $request->validate([
            'quote' => ['required', 'string', 'max:800'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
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

        SecurityHelper::forgetLandingHome();

        return response()->json([
            'message' => 'Testimoni berhasil dikirim. Terima kasih!',
            'data' => $testimonial,
        ], 201);
    }

    public function updateTestimonial(Request $request, Testimonial $testimonial): JsonResponse
    {
        $student = $this->resolveStudent($request, allowCompleted: true);
        if ($student instanceof JsonResponse) {
            return $student;
        }

        $user = $request->user();
        if ($testimonial->name !== $user->name) {
            return response()->json(['message' => 'Anda tidak memiliki akses untuk mengubah testimoni ini.'], 403);
        }

        $validated = $request->validate([
            'quote' => ['required', 'string', 'max:800'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $photoPath = $testimonial->photo;
        if ($request->hasFile('photo')) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $request->file('photo')->store('testimonials/'.now()->format('Y-m'), 'public');
        }

        $testimonial->update([
            'quote' => $validated['quote'],
            'rating' => $validated['rating'] ?? $testimonial->rating ?? 5,
            'photo' => $photoPath,
        ]);

        SecurityHelper::forgetLandingHome();

        return response()->json([
            'message' => 'Testimoni berhasil diperbarui!',
            'data' => $testimonial->fresh(),
        ]);
    }

    public function notifications(Request $request): JsonResponse
    {
        $userId = $request->user()->id;

        $items = UserNotification::query()
            ->where('user_id', $userId)
            ->latest()
            ->limit(30)
            ->get(['id', 'type', 'title', 'body', 'data', 'read_at', 'created_at'])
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
            ->where('user_id', $userId)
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

    public function updateAvatar(Request $request): JsonResponse
    {
        $presets = ['male_1', 'male_2', 'male_3', 'male_4', 'female_1', 'female_2', 'female_3', 'female_4'];

        $validated = $request->validate([
            'preset' => ['nullable', 'string', 'in:'.implode(',', $presets)],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $user = $request->user();

        if (! $request->hasFile('photo') && empty($validated['preset'])) {
            return response()->json(['message' => 'Pilih avatar preset atau unggah foto profil.'], 422);
        }

        if ($user->avatar && ! in_array($user->avatar, $presets, true)) {
            Storage::disk('public')->delete($user->avatar);
        }

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('avatars/'.now()->format('Y-m'), 'public');
            $user->update(['avatar' => $path]);
        } else {
            $user->update(['avatar' => $validated['preset']]);
        }

        $user->refresh();

        return response()->json([
            'message' => 'Foto profil berhasil diperbarui.',
            'avatar' => $user->avatar,
            'avatar_url' => $user->avatar_url,
        ]);
    }
}
