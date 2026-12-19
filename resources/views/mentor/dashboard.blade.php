@extends('layouts.admin')

@section('title', 'Dashboard Mentor')
@section('page_title', 'Dashboard Mentor')

@section('content')
    <div class="space-y-5">
        {{-- Electric Royal Blue Hero Header + Acid-Lime Summary Bar --}}
        <section class="bg-[#0A74FF] rounded-[28px] p-5 sm:p-6 text-white space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#005EE0] text-[#C8FF3E] text-[10px] font-extrabold uppercase tracking-wider">Panel Mentor</span>
                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight mt-1.5">Dashboard Mentor</h1>
                    <p class="text-xs sm:text-sm text-[#EAF2FF] mt-0.5">
                        Selamat datang, <span class="font-extrabold text-white">{{ $mentor->name }}</span> · {{ $mentor->division ?: 'Pembimbing Lapangan' }}
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('mentor.students.index') }}" class="px-4 py-2.5 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-xs font-extrabold transition">
                        Siswa Bimbingan
                    </a>
                    <a href="{{ route('mentor.journals.index') }}" class="px-4 py-2.5 rounded-full bg-[#121316] hover:bg-[#23262E] text-white text-xs font-extrabold transition">
                        Review Jurnal
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
                <a href="{{ route('mentor.students.index') }}" class="p-4 rounded-[22px] bg-[#C8FF3E] text-[#121316] transition hover:-translate-y-0.5">
                    <div class="text-[11px] font-extrabold uppercase opacity-75">Siswa Bimbingan</div>
                    <div class="text-3xl font-black gs-tabular mt-1">{{ $stats['total_students'] }}</div>
                    <div class="text-[11px] font-bold mt-1">{{ $stats['approved_students'] }} aktif</div>
                </a>
                <a href="{{ route('mentor.attendances.index') }}" class="p-4 rounded-[22px] bg-white text-[#121316] transition hover:-translate-y-0.5">
                    <div class="text-[11px] font-extrabold uppercase text-[#475569]">Hadir Hari Ini</div>
                    <div class="text-3xl font-black gs-tabular mt-1">{{ $stats['present_today'] }}</div>
                    <div class="text-[11px] font-bold text-[#059669] mt-1">{{ $stats['attendance_rate'] }}% hadir</div>
                </a>
                <div class="p-4 rounded-[22px] bg-[#2183FF] text-white">
                    <div class="text-[11px] font-extrabold uppercase text-[#EAF2FF]">Terlambat Hari Ini</div>
                    <div class="text-3xl font-black gs-tabular mt-1">{{ $stats['late_today'] }}</div>
                    <div class="text-[11px] font-semibold text-[#EAF2FF] mt-1">Melewati jam masuk</div>
                </div>
                <a href="{{ route('mentor.journals.index') }}" class="p-4 rounded-[22px] bg-[#121316] text-white transition hover:-translate-y-0.5">
                    <div class="text-[11px] font-extrabold uppercase text-white/60">Jurnal Menunggu</div>
                    <div class="text-3xl font-black text-[#C8FF3E] gs-tabular mt-1">{{ $stats['pending_journals'] }}</div>
                    <div class="text-[11px] font-semibold text-white/75 mt-1">Perlu direview</div>
                </a>
            </div>
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            {{-- Kehadiran Hari Ini Siswa Bimbingan --}}
            <div class="lg:col-span-7 bg-white rounded-[26px] overflow-hidden">
                <div class="px-6 py-4 border-b border-[#E2E8F2] flex items-center justify-between">
                    <h3 class="text-[15.5px] font-black text-[#121316]">Kehadiran Hari Ini</h3>
                    <a href="{{ route('mentor.students.index') }}" class="px-3 py-1 rounded-full bg-[#EAF2FF] text-[#0A74FF] text-[11px] font-extrabold">Lihat Semua</a>
                </div>
                <div class="divide-y divide-[#E2E8F2]">
                    @forelse ($students as $student)
                        @php $today = $student->todayAttendance; @endphp
                        <div class="px-6 py-3.5 flex items-center justify-between gap-4 hover:bg-[#F7F9FD] transition">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-full bg-[#EAF2FF] text-[#0A74FF] font-black text-sm flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($student->user?->name ?? 'S', 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <div class="font-extrabold text-sm text-[#121316] truncate">{{ $student->user?->name }}</div>
                                    <div class="text-xs text-[#475569] truncate">{{ $student->school?->name ?? '-' }} · {{ $student->major?->name ?? '-' }}</div>
                                </div>
                            </div>
                            <div class="shrink-0 flex items-center gap-2">
                                @if ($today && $today->check_in_at)
                                    <span class="px-2.5 py-1 rounded-full bg-[#C8FF3E] text-[#121316] text-[11px] font-extrabold gs-tabular">
                                        IN {{ $today->check_in_at->format('H:i') }}
                                    </span>
                                    @if ($today->check_out_at)
                                        <span class="px-2.5 py-1 rounded-full bg-[#0A74FF] text-white text-[11px] font-extrabold gs-tabular">
                                            OUT {{ $today->check_out_at->format('H:i') }}
                                        </span>
                                    @endif
                                @elseif ($today && in_array($today->status, ['IZIN', 'SAKIT']))
                                    <span class="px-2.5 py-1 rounded-full bg-[#FFFBEB] text-[#D97706] text-[11px] font-extrabold">{{ $today->status }}</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-[#F3F6FB] text-[#475569] text-[11px] font-bold">Belum absen</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-xs text-[#475569]">Belum ada siswa yang dibimbing.</div>
                    @endforelse
                </div>
            </div>

            {{-- Jurnal Terbaru --}}
            <div class="lg:col-span-5 bg-white rounded-[26px] overflow-hidden">
                <div class="px-6 py-4 border-b border-[#E2E8F2] flex items-center justify-between">
                    <h3 class="text-[15.5px] font-black text-[#121316]">Jurnal Terbaru</h3>
                    <a href="{{ route('mentor.journals.index') }}" class="px-3 py-1 rounded-full bg-[#121316] text-[#C8FF3E] text-[11px] font-extrabold">Kelola</a>
                </div>
                <div class="divide-y divide-[#E2E8F2]">
                    @forelse ($recentJournals as $journal)
                        <div class="px-6 py-3.5 hover:bg-[#F7F9FD] transition">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-extrabold text-[#121316] truncate">{{ $journal->student?->user?->name }}</span>
                                <span class="px-2 py-0.5 rounded-full bg-[#F3F6FB] text-[10px] font-bold text-[#475569] gs-tabular shrink-0">{{ $journal->date?->format('d/m/Y') }}</span>
                            </div>
                            <p class="text-xs text-[#475569] mt-1 line-clamp-2">{{ $journal->title ?: $journal->activity }}</p>
                        </div>
                    @empty
                        <div class="p-8 text-center text-xs text-[#475569]">Belum ada jurnal dari siswa bimbingan.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
