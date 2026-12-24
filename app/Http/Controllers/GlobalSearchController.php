<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Journal;
use App\Models\Mentor;
use App\Models\School;
use App\Models\Student;
use App\Models\StudentPayment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GlobalSearchController extends Controller
{
    public function admin(Request $request): JsonResponse
    {
        $q = $request->string('q')->trim()->toString();
        if (mb_strlen($q) < 1) {
            return response()->json(['groups' => []]);
        }

        $groups = [];

        $students = Student::query()
            ->with(['user:id,name,email,avatar', 'school:id,name'])
            ->where(function ($sub) use ($q) {
                $sub->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"))
                    ->orWhereHas('school', fn ($s) => $s->where('name', 'like', "%{$q}%"));
            })
            ->limit(5)
            ->get()
            ->map(fn (Student $s) => [
                'title' => $s->user?->name ?? 'Siswa',
                'subtitle' => trim(($s->school?->name ?? '-').' · '.($s->status ?? '')),
                'url' => route('admin.students.show', $s),
                'badge' => $s->status === 'COMPLETED' ? 'Alumni' : 'Siswa',
                'secondary_label' => 'Absensi',
                'secondary_url' => route('admin.attendances.student', $s),
            ])
            ->values();
        if ($students->isNotEmpty()) {
            $groups[] = ['label' => 'Siswa PKL', 'items' => $students];
        }

        $payments = StudentPayment::query()
            ->with(['student.user:id,name'])
            ->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('notes', 'like', "%{$q}%")
                    ->orWhereHas('student.user', fn ($u) => $u->where('name', 'like', "%{$q}%"));
            })
            ->latest('id')
            ->limit(4)
            ->get()
            ->map(fn (StudentPayment $p) => [
                'title' => $p->title.' — '.($p->student?->user?->name ?? 'Siswa'),
                'subtitle' => 'Rp '.number_format((int) $p->amount, 0, ',', '.').' · '.$p->status,
                'url' => route('admin.payments.index', ['search' => $q]),
                'badge' => $p->status,
            ])
            ->values();
        if ($payments->isNotEmpty()) {
            $groups[] = ['label' => 'Pembayaran', 'items' => $payments];
        }

        $journals = Journal::query()
            ->with(['student.user:id,name'])
            ->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('activity', 'like', "%{$q}%")
                    ->orWhereHas('student.user', fn ($u) => $u->where('name', 'like', "%{$q}%"));
            })
            ->latest('date')
            ->limit(4)
            ->get()
            ->map(fn (Journal $j) => [
                'title' => $j->title ?: 'Jurnal Harian',
                'subtitle' => ($j->student?->user?->name ?? 'Siswa').' · '.($j->date?->format('d/m/Y') ?? '-'),
                'url' => route('admin.journals.index', ['search' => $q]),
                'badge' => $j->status === 'APPROVED' ? 'Disetujui' : ($j->status === 'REVISION' ? 'Revisi' : 'Menunggu'),
            ])
            ->values();
        if ($journals->isNotEmpty()) {
            $groups[] = ['label' => 'Jurnal Harian', 'items' => $journals];
        }

        $leaves = Attendance::query()
            ->with(['student.user:id,name'])
            ->whereIn('status', ['IZIN', 'SAKIT'])
            ->where(function ($sub) use ($q) {
                $sub->where('notes', 'like', "%{$q}%")
                    ->orWhereHas('student.user', fn ($u) => $u->where('name', 'like', "%{$q}%"));
            })
            ->latest('date')
            ->limit(4)
            ->get()
            ->map(fn (Attendance $a) => [
                'title' => ($a->student?->user?->name ?? 'Siswa').' · '.$a->status,
                'subtitle' => ($a->date?->format('d/m/Y') ?? '-').' · '.mb_strimwidth((string) ($a->notes ?? '-'), 0, 48, '...'),
                'url' => route('admin.leaves.index', ['search' => $q]),
                'badge' => $a->status,
            ])
            ->values();
        if ($leaves->isNotEmpty()) {
            $groups[] = ['label' => 'Izin & Sakit', 'items' => $leaves];
        }

        $schools = School::query()
            ->where('name', 'like', "%{$q}%")
            ->limit(3)
            ->get()
            ->map(fn (School $sc) => [
                'title' => $sc->name,
                'subtitle' => 'Sekolah mitra PKL',
                'url' => route('admin.schools.index'),
                'badge' => 'Sekolah',
            ])
            ->values();
        if ($schools->isNotEmpty()) {
            $groups[] = ['label' => 'Sekolah', 'items' => $schools];
        }

        $mentors = Mentor::query()
            ->where('name', 'like', "%{$q}%")
            ->limit(3)
            ->get()
            ->map(fn (Mentor $m) => [
                'title' => $m->name,
                'subtitle' => 'Mentor pembimbing PKL',
                'url' => route('admin.mentors.index'),
                'badge' => 'Mentor',
            ])
            ->values();
        if ($mentors->isNotEmpty()) {
            $groups[] = ['label' => 'Mentor', 'items' => $mentors];
        }

        return response()->json(['groups' => $groups]);
    }

    public function mentor(Request $request): JsonResponse
    {
        $q = $request->string('q')->trim()->toString();
        if (mb_strlen($q) < 1) {
            return response()->json(['groups' => []]);
        }

        $mentor = Mentor::query()->where('user_id', $request->user()->id)->first();
        if (! $mentor) {
            return response()->json(['groups' => []]);
        }

        $studentIds = Student::query()->where('mentor_id', $mentor->id)->pluck('id');
        $groups = [];

        $students = Student::query()
            ->whereIn('id', $studentIds)
            ->with(['user:id,name,email', 'school:id,name'])
            ->where(function ($sub) use ($q) {
                $sub->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"))
                    ->orWhereHas('school', fn ($s) => $s->where('name', 'like', "%{$q}%"));
            })
            ->limit(5)
            ->get()
            ->map(fn (Student $s) => [
                'title' => $s->user?->name ?? 'Siswa',
                'subtitle' => $s->school?->name ?? '-',
                'url' => route('mentor.students.index', ['search' => $q]),
                'badge' => 'Siswa',
            ])
            ->values();
        if ($students->isNotEmpty()) {
            $groups[] = ['label' => 'Siswa Bimbingan', 'items' => $students];
        }

        $journals = Journal::query()
            ->whereIn('student_id', $studentIds)
            ->with(['student.user:id,name'])
            ->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('activity', 'like', "%{$q}%")
                    ->orWhereHas('student.user', fn ($u) => $u->where('name', 'like', "%{$q}%"));
            })
            ->latest('date')
            ->limit(4)
            ->get()
            ->map(fn (Journal $j) => [
                'title' => $j->title ?: 'Jurnal Harian',
                'subtitle' => ($j->student?->user?->name ?? 'Siswa').' · '.($j->date?->format('d/m/Y') ?? '-'),
                'url' => route('mentor.journals.index', ['search' => $q]),
                'badge' => 'Jurnal',
            ])
            ->values();
        if ($journals->isNotEmpty()) {
            $groups[] = ['label' => 'Jurnal Bimbingan', 'items' => $journals];
        }

        $leaves = Attendance::query()
            ->whereIn('student_id', $studentIds)
            ->whereIn('status', ['IZIN', 'SAKIT'])
            ->with(['student.user:id,name'])
            ->where(function ($sub) use ($q) {
                $sub->where('notes', 'like', "%{$q}%")
                    ->orWhereHas('student.user', fn ($u) => $u->where('name', 'like', "%{$q}%"));
            })
            ->latest('date')
            ->limit(4)
            ->get()
            ->map(fn (Attendance $a) => [
                'title' => ($a->student?->user?->name ?? 'Siswa').' · '.$a->status,
                'subtitle' => ($a->date?->format('d/m/Y') ?? '-').' · '.mb_strimwidth((string) ($a->notes ?? '-'), 0, 48, '...'),
                'url' => route('mentor.leaves.index', ['search' => $q]),
                'badge' => $a->status,
            ])
            ->values();
        if ($leaves->isNotEmpty()) {
            $groups[] = ['label' => 'Izin & Sakit', 'items' => $leaves];
        }

        return response()->json(['groups' => $groups]);
    }
}
