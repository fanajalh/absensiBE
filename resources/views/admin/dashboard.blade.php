@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
    {{-- Electric Royal Blue Hero Header + 4 Mobile-Style KPI Cards --}}
    <section class="bg-[#0A74FF] rounded-[28px] p-5 sm:p-6 text-white space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-black tracking-tight">Dashboard</h1>
                <p class="text-xs sm:text-sm text-[#EAF2FF] mt-0.5">
                    Pantau kehadiran siswa PKL, approval pendaftaran, dan performa mentoring dalam satu panel.
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.students.create') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-xs font-extrabold transition">
                    <x-ui.icon name="plus" class="w-3.5 h-3.5" strokeWidth="2.4" />
                    <span>Tambah Siswa</span>
                </a>
                <a href="{{ route('admin.students.recap.export') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-[#121316] hover:bg-[#23262E] text-white text-xs font-extrabold transition">
                    <x-ui.icon name="download" class="w-3.5 h-3.5 text-[#C8FF3E]" />
                    <span>Export Data</span>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <a href="{{ route('admin.students.index') }}" class="group rounded-[22px] bg-[#C8FF3E] p-4 text-[#121316] flex flex-col justify-between min-h-[132px] transition hover:-translate-y-0.5">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-extrabold uppercase text-[#121316]">Total Siswa PKL</span>
                    <span class="w-7 h-7 rounded-full bg-[#121316] text-[#C8FF3E] flex items-center justify-center">
                        <x-ui.icon name="arrow-up-right" class="w-3.5 h-3.5" strokeWidth="2.5" />
                    </span>
                </div>
                <div class="mt-2">
                    <div class="text-3xl font-black gs-tabular">{{ $stats['total_students'] }}</div>
                    <div class="text-[11px] font-bold text-[#365314] mt-1">{{ $stats['approved_students'] }} berstatus aktif</div>
                </div>
            </a>

            <a href="{{ route('admin.attendances.index') }}" class="group rounded-[22px] bg-white p-4 text-[#121316] flex flex-col justify-between min-h-[132px] transition hover:-translate-y-0.5">
                <span class="text-[11px] font-extrabold uppercase text-[#475569]">Hadir Hari Ini</span>
                <div class="mt-2">
                    <div class="text-3xl font-black gs-tabular">{{ $stats['present_today'] }}</div>
                    <div class="text-[11px] font-bold text-[#059669] mt-1">{{ $stats['attendance_rate'] }}% dari siswa aktif</div>
                </div>
            </a>

            <a href="{{ route('admin.mentors.index') }}" class="group rounded-[22px] bg-[#2183FF] p-4 text-white flex flex-col justify-between min-h-[132px] transition hover:-translate-y-0.5">
                <span class="text-[11px] font-extrabold uppercase text-[#EAF2FF]">Jumlah Mentor</span>
                <div class="mt-2">
                    <div class="text-3xl font-black gs-tabular">{{ $stats['total_mentors'] }}</div>
                    <div class="text-[11px] font-semibold text-[#EAF2FF] mt-1">{{ $stats['total_schools'] }} sekolah partner</div>
                </div>
            </a>

            <a href="{{ route('admin.students.index', ['tab' => 'pending']) }}" class="group rounded-[22px] bg-[#121316] p-4 text-white flex flex-col justify-between min-h-[132px] transition hover:-translate-y-0.5">
                <span class="text-[11px] font-extrabold uppercase text-[#CBD5E1]">Menunggu Approval</span>
                <div class="mt-2">
                    <div class="text-3xl font-black text-[#C8FF3E] gs-tabular">{{ $stats['pending_approval'] }}</div>
                    <div class="text-[11px] font-semibold text-[#CBD5E1] mt-1">Perlu verifikasi admin</div>
                </div>
            </a>
        </div>
    </section>

    {{-- ROW 2: Attendance Analytics (5) + Jam Kerja & GPS Reminder (3) + Sekolah Partner List (4) --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        {{-- 7-Day Pill Bar Chart --}}
        <div class="lg:col-span-5 bg-white rounded-[24px] p-6 border border-[#E2E8F0] flex flex-col justify-between">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-2">
                    <x-ui.icon name="calendar" class="w-4 h-4 text-[#0A74FF]" />
                    <h2 class="text-base font-bold text-[#121316]">Attendance Analytics</h2>
                </div>
                <x-ui.badge tone="slate">7 Hari Terakhir</x-ui.badge>
            </div>

            <div class="grid grid-cols-7 gap-2.5 items-end h-44 pt-6">
                @foreach ($weeklyBars as $bar)
                    @php
                        $heightPct = max(28, $bar['pct'] > 0 ? $bar['pct'] : ($bar['is_weekend'] ? 42 : 55));
                        $barClass = $bar['is_today']
                            ? 'bg-brand-600 shadow-md shadow-brand-600/25'
                            : ($bar['count'] > 0 ? 'bg-ink-950' : 'donezo-stripe border border-slate-200/70');
                    @endphp
                    <div class="flex flex-col items-center gap-2 h-full justify-end">
                        <div class="relative w-full max-w-[38px] rounded-full {{ $barClass }} transition-all" style="height: {{ $heightPct }}%">
                            @if ($bar['is_today'])
                                <span class="absolute -top-6 left-1/2 -translate-x-1/2 px-1.5 py-0.5 rounded-full bg-brand-50 text-brand-700 text-[10px] font-bold gs-tabular whitespace-nowrap">
                                    {{ $bar['pct'] }}%
                                </span>
                            @endif
                        </div>
                        <span class="text-xs font-semibold {{ $bar['is_today'] ? 'text-brand-600 font-bold' : 'text-ink-500' }}">{{ $bar['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Jam Kerja & GPS Card --}}
        <div class="lg:col-span-3 bg-white rounded-[24px] p-6 border border-[#E2E8F0] flex flex-col justify-between gap-4">
            <div class="space-y-3.5">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="w-8 h-8 rounded-xl bg-[#0A74FF] text-white flex items-center justify-center shrink-0">
                            <x-ui.icon name="clock" class="w-4 h-4" />
                        </span>
                        <h2 class="text-sm font-bold text-[#121316] truncate">Jam Kerja &amp; GPS</h2>
                    </div>
                    <x-ui.badge :tone="($schedule->gps_required ?? true) ? 'lime' : 'brand'" class="!text-[10px] !px-2.5 !py-0.5 whitespace-nowrap shrink-0">
                        {{ ($schedule->gps_required ?? true) ? 'GPS Aktif' : 'Mode WFH' }}
                    </x-ui.badge>
                </div>

                <div class="p-3 rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0] flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-[#0A74FF] text-[#C8FF3E] flex items-center justify-center shrink-0">
                        <x-ui.icon name="map-pin" class="w-4 h-4" />
                    </span>
                    <div class="min-w-0">
                        <div class="text-xs font-extrabold text-[#121316] truncate">{{ $schedule->name }}</div>
                        <div class="text-[11px] text-[#475569] truncate">{{ $schedule->office_address ?: 'Lokasi Kantor' }}</div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                    <div class="p-3 rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0]">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-[#64748B]">Jam Masuk</div>
                        <div class="mt-0.5 text-xs font-black text-[#121316] gs-tabular">
                            {{ substr((string)$schedule->check_in_start, 0, 5) }} – {{ substr((string)$schedule->late_after, 0, 5) }}
                        </div>
                    </div>
                    <div class="p-3 rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0]">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-[#64748B]">Radius</div>
                        <div class="mt-0.5 text-xs font-black text-[#0A74FF] gs-tabular">
                            {{ ($schedule->gps_required ?? true) ? $schedule->radius_meters . ' m' : 'Bebas' }}
                        </div>
                    </div>
                </div>
            </div>

            <a href="{{ route('admin.work-schedules.index') }}"
               class="w-full py-2.5 px-4 rounded-full bg-[#121316] hover:bg-[#0A74FF] text-[#C8FF3E] hover:text-white text-xs font-extrabold flex items-center justify-center gap-2 transition">
                <span>Atur Lokasi GPS</span>
                <x-ui.icon name="arrow-right" class="w-3.5 h-3.5" strokeWidth="2.4" />
            </a>
        </div>

        {{-- Sekolah Partner List --}}
        <div class="lg:col-span-4 bg-white rounded-[24px] p-6 border border-[#E2E8F0]">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <x-ui.icon name="school" class="w-4 h-4 text-[#0A74FF]" />
                    <h2 class="text-base font-bold text-[#121316]">Sekolah Partner</h2>
                </div>
                <a href="{{ route('admin.schools.index') }}" class="inline-flex items-center gap-1 px-3 py-1 rounded-full border border-[#CBD5E1] hover:border-[#0A74FF] text-xs font-semibold text-[#121316] transition">
                    <x-ui.icon name="plus" class="w-3 h-3" />
                    <span>Kelola</span>
                </a>
            </div>
            <div class="space-y-3">
                @php
                    $dotColors = ['bg-brand-600', 'bg-sky-500', 'bg-indigo-600', 'bg-amber-500', 'bg-emerald-500'];
                @endphp
                @forelse ($topSchools as $i => $sc)
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-8 h-8 rounded-xl {{ $dotColors[$i % count($dotColors)] }} text-white text-xs font-bold flex items-center justify-center shrink-0">
                                {{ strtoupper(substr($sc->name, 0, 1)) }}
                            </span>
                            <div class="min-w-0">
                                <div class="text-xs font-bold text-ink-950 truncate">{{ $sc->name }}</div>
                                <div class="text-[11px] text-ink-500 truncate">{{ $sc->address ?? 'Partner Griyasoft' }}</div>
                            </div>
                        </div>
                        <span class="text-xs font-bold text-ink-700 gs-tabular shrink-0">{{ $sc->students_count }} siswa</span>
                    </div>
                @empty
                    <p class="text-xs text-ink-500 py-4 text-center">Belum ada data sekolah.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ROW 3: Siswa PKL Terbaru --}}
    <div class="bg-white rounded-[24px] p-6 border border-[#E2E8F0]">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-2">
                <x-ui.icon name="users" class="w-4 h-4 text-[#0A74FF]" />
                <h2 class="text-base font-bold text-[#121316]">Siswa PKL Terbaru</h2>
            </div>
            <a href="{{ route('admin.students.index') }}" class="inline-flex items-center gap-1 px-3 py-1 rounded-full border border-[#CBD5E1] hover:border-[#0A74FF] text-xs font-semibold text-[#121316] transition">
                <x-ui.icon name="arrow-right" class="w-3 h-3" />
                <span>Lihat Semua</span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
            @forelse ($recentStudents as $st)
                @php
                    $todayAtt = $st->todayAttendance;
                    $pillTone = $todayAtt?->check_in_at ? 'success' : ($st->status === 'APPROVED' ? 'brand' : 'warning');
                    $pillLabel = $todayAtt?->check_in_at ? 'Hadir '.$todayAtt->check_in_at->format('H:i') : $st->status;
                @endphp
                <div class="flex items-center justify-between gap-3 p-3.5 rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0]">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-full bg-brand-50 text-brand-700 font-bold text-xs flex items-center justify-center shrink-0">
                            {{ strtoupper(substr($st->user?->name ?? 'S', 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-ink-950 truncate">{{ $st->user?->name }}</div>
                            <div class="text-[11px] text-ink-500 truncate">{{ $st->school?->name ?? '-' }} · {{ $st->major?->code ?? $st->major?->name ?? '-' }}</div>
                        </div>
                    </div>
                    <x-ui.badge :tone="$pillTone" class="!text-[10px] !px-2.5 !py-0.5 shrink-0">
                        {{ $pillLabel }}
                    </x-ui.badge>
                </div>
            @empty
                <div class="md:col-span-2 lg:col-span-3">
                    <x-ui.empty-state character="register_profile" title="Belum ada siswa terdaftar" subtitle="Data siswa PKL yang baru mendaftar akan tampil di sini." size="w-24 h-24" />
                </div>
            @endforelse
        </div>
    </div>
@endsection
