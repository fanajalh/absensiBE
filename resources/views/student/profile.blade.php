@extends('layouts.student')

@section('title', 'Pengaturan & Fitur')

@section('content')
@php
    $gender = strtoupper((string) ($student->gender ?? ''));
    $isFemale = str_contains($gender, 'PEREMPUAN');
    $avatarUrl = $student->user?->avatar_url ?? ($isFemale ? '/avatars/female_1.svg' : '/avatars/male_1.svg');
    $totalDays = ($student->start_date && $student->end_date)
        ? max(1, (int) $student->start_date->diffInDays($student->end_date))
        : 120;
    $elapsedDays = $student->start_date
        ? (int) max(0, min($totalDays, $student->start_date->diffInDays(now(), false)))
        : 0;
    $progressPct = (int) round(($elapsedDays / max(1, $totalDays)) * 100);
    $hadirCount = \App\Models\Attendance::query()->where('student_id', $student->id)->whereIn('status', ['HADIR', 'TERLAMBAT'])->count();
    $journalCount = \App\Models\Journal::query()->where('student_id', $student->id)->count();
@endphp

<div class="space-y-4">
    {{-- 1:1 Screenshot 4: Blue Header + Acid-Lime Profile Card --}}
    <section class="bg-[#0A74FF] rounded-b-[32px] lg:rounded-[30px] px-4 sm:px-5 pt-5 pb-6 text-white">
        <h1 class="text-[22px] font-black tracking-tight mb-4">Pengaturan &amp; Fitur</h1>

        <div class="p-4 rounded-[24px] bg-[#C8FF3E] flex items-center gap-3.5 text-[#121316]">
            <a href="{{ route('student.biodata') }}#avatar-picker" class="relative shrink-0">
                <img data-student-avatar src="{{ $avatarUrl }}" alt="Avatar"
                     class="w-[56px] h-[56px] rounded-full border-[2.5px] border-white bg-white object-cover">
                <span class="absolute -right-0.5 -bottom-0.5 w-6 h-6 rounded-full bg-[#0A74FF] border-2 border-white text-white flex items-center justify-center">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 11l6-6 3 3-6 6H9v-3z"/></svg>
                </span>
            </a>
            <div class="min-w-0 flex-1">
                <div class="text-[16px] font-black text-[#121316] truncate">{{ $student->user?->name ?? 'Siswa PKL' }}</div>
                <div class="text-[12px] font-semibold text-[#121316] truncate">{{ $student->school?->name ?? '-' }}</div>
            </div>
            <a href="{{ route('student.biodata') }}" class="px-3.5 py-2 rounded-full bg-[#121316] text-[#C8FF3E] text-xs font-extrabold whitespace-nowrap shrink-0">
                Profil &rsaquo;
            </a>
        </div>
    </section>

    <div class="px-4 lg:px-0 space-y-4">
        {{-- PKL Progress Card --}}
        <div class="bg-white rounded-[24px] p-5 space-y-4">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <div class="text-[11px] font-extrabold text-[#0A74FF]">PKL &middot; Periode PKL Aktif</div>
                    <div class="text-[17px] font-black text-[#121316] mt-0.5 gs-tabular">Hari ke-{{ $elapsedDays }} dari {{ $totalDays }} hari</div>
                    <div class="inline-flex items-center gap-1.5 mt-2 px-3 py-1 rounded-full bg-[#EAF2FF] text-[#121316] text-[11px] font-bold">
                        <span>Mentor: {{ $student->mentor?->name ?? 'Belum ditentukan' }}</span>
                    </div>
                </div>
                <div class="w-16 h-16 rounded-full border-[5px] border-[#E2E8F0] flex flex-col items-center justify-center shrink-0">
                    <span class="text-[13px] font-black text-[#121316] gs-tabular leading-none">{{ $progressPct }}%</span>
                    <span class="text-[8px] font-extrabold text-[#64748B] tracking-wider mt-0.5">PROGRES</span>
                </div>
            </div>

            <div class="pt-3 border-t border-[#F1F5F9] grid grid-cols-3 text-center divide-x divide-[#F1F5F9]">
                <div>
                    <div class="text-[18px] font-black text-[#121316] gs-tabular">{{ $hadirCount }}</div>
                    <div class="text-[11px] font-semibold text-[#64748B]">Hadir</div>
                </div>
                <div>
                    <div class="text-[18px] font-black text-[#121316] gs-tabular">{{ $journalCount }}</div>
                    <div class="text-[11px] font-semibold text-[#64748B]">Jurnal</div>
                </div>
                <div>
                    <div class="text-[18px] font-black text-[#121316] gs-tabular">#{{ $elapsedDays }}</div>
                    <div class="text-[11px] font-semibold text-[#64748B]">/{{ $totalDays }} Hari</div>
                </div>
            </div>
        </div>

        {{-- Grouped Menu: AKUN --}}
        <div>
            <div class="px-1 pb-2 text-[11px] font-extrabold uppercase tracking-wider text-[#64748B]">Akun</div>
            <div class="bg-white rounded-[24px] divide-y divide-[#F1F5F9] overflow-hidden">
                <a href="{{ route('student.biodata') }}" class="flex items-center justify-between gap-3 px-4 py-3.5 hover:bg-[#F8FAFC] transition">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-[#EAF2FF] text-[#0A74FF] flex items-center justify-center shrink-0">
                            <x-ui.icon name="users" class="w-4 h-4" />
                        </span>
                        <span class="text-[13.5px] font-extrabold text-[#121316]">Profil Saya</span>
                    </div>
                    <span class="text-[#64748B] font-bold">&rsaquo;</span>
                </a>
                <a href="{{ route('student.biodata') }}#avatar-picker" class="flex items-center justify-between gap-3 px-4 py-3.5 hover:bg-[#F8FAFC] transition">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-[#EAF2FF] text-[#0A74FF] flex items-center justify-center shrink-0">
                            <x-ui.icon name="image" class="w-4 h-4" />
                        </span>
                        <span class="text-[13.5px] font-extrabold text-[#121316]">Ganti Avatar / Foto Profil</span>
                    </div>
                    <span class="text-[#64748B] font-bold">&rsaquo;</span>
                </a>
                <a href="{{ route('student.guide') }}" class="flex items-center justify-between gap-3 px-4 py-3.5 hover:bg-[#F8FAFC] transition">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-[#EAF2FF] text-[#0A74FF] flex items-center justify-center shrink-0">
                            <x-ui.icon name="book" class="w-4 h-4" />
                        </span>
                        <span class="text-[13.5px] font-extrabold text-[#121316]">Panduan Aplikasi</span>
                    </div>
                    <span class="text-[#64748B] font-bold">&rsaquo;</span>
                </a>
            </div>
        </div>

        {{-- Grouped Menu: PRESENSI & AKTIVITAS --}}
        <div>
            <div class="px-1 pb-2 text-[11px] font-extrabold uppercase tracking-wider text-[#64748B]">Presensi &amp; Aktivitas</div>
            <div class="bg-white rounded-[24px] divide-y divide-[#F1F5F9] overflow-hidden">
                <a href="{{ route('student.attendances') }}" class="flex items-center justify-between gap-3 px-4 py-3.5 hover:bg-[#F8FAFC] transition">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-[#EAF2FF] text-[#0A74FF] flex items-center justify-center shrink-0">
                            <x-ui.icon name="calendar" class="w-4 h-4" />
                        </span>
                        <span class="text-[13.5px] font-extrabold text-[#121316]">Riwayat Presensi</span>
                    </div>
                    <span class="text-[#64748B] font-bold">&rsaquo;</span>
                </a>
                <a href="{{ route('student.journals') }}" class="flex items-center justify-between gap-3 px-4 py-3.5 hover:bg-[#F8FAFC] transition">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-[#EAF2FF] text-[#0A74FF] flex items-center justify-center shrink-0">
                            <x-ui.icon name="book" class="w-4 h-4" />
                        </span>
                        <span class="text-[13.5px] font-extrabold text-[#121316]">Jurnal &amp; Logbook Harian</span>
                    </div>
                    <span class="text-[#64748B] font-bold">&rsaquo;</span>
                </a>
                <a href="{{ route('student.payments') }}" class="flex items-center justify-between gap-3 px-4 py-3.5 hover:bg-[#F8FAFC] transition">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-[#EAF2FF] text-[#0A74FF] flex items-center justify-center shrink-0">
                            <x-ui.icon name="wallet" class="w-4 h-4" />
                        </span>
                        <span class="text-[13.5px] font-extrabold text-[#121316]">Tagihan &amp; Kwitansi</span>
                    </div>
                    <span class="text-[#64748B] font-bold">&rsaquo;</span>
                </a>
                <a href="{{ route('student.testimonials') }}" class="flex items-center justify-between gap-3 px-4 py-3.5 hover:bg-[#F8FAFC] transition">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-[#EAF2FF] text-[#0A74FF] flex items-center justify-center shrink-0">
                            <x-ui.icon name="star" class="w-4 h-4" />
                        </span>
                        <span class="text-[13.5px] font-extrabold text-[#121316]">Kirim Testimoni PKL</span>
                    </div>
                    <span class="text-[#64748B] font-bold">&rsaquo;</span>
                </a>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full h-[50px] rounded-full bg-[#E11D48] hover:bg-[#BE123C] text-white text-xs font-extrabold cursor-pointer transition">
                Keluar dari Akun (Logout)
            </button>
        </form>
    </div>
</div>
@endsection
