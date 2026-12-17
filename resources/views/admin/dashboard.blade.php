@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
    {{-- Header Title + Action Pills (Donezo 1:1) --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-ink-950 gs-display">Dashboard</h1>
            <p class="text-xs sm:text-sm text-ink-500 mt-1">
                Pantau kehadiran siswa PKL, approval pendaftaran, dan performa mentoring dalam satu panel.
            </p>
        </div>
        <div class="flex items-center gap-2.5">
            <x-ui.button :href="route('admin.students.index')" variant="primary" size="md">
                + Tambah Siswa
            </x-ui.button>
            <x-ui.button :href="route('admin.students.recap.export')" variant="outline" size="md">
                Export Data
            </x-ui.button>
        </div>
    </div>

    {{-- ROW 1: 4 KPI Cards (First Card Featured Blue Gradient — Donezo 1:1) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Card 1: Featured Blue --}}
        <a href="{{ route('admin.students.index') }}" class="group rounded-[24px] bg-gradient-to-br from-[#1D5EFF] via-[#1449D6] to-[#0B2358] p-5 text-white shadow-lg shadow-brand-600/20 flex flex-col justify-between min-h-[152px] transition hover:-translate-y-0.5">
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold text-white/95">Total Siswa PKL</span>
                <span class="w-8 h-8 rounded-full bg-white text-ink-950 flex items-center justify-center group-hover:scale-105 transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9"/></svg>
                </span>
            </div>
            <div class="mt-3">
                <div class="text-4xl font-extrabold gs-tabular gs-display">{{ $stats['total_students'] }}</div>
                <div class="mt-2 inline-flex items-center gap-1.5 text-[11px] text-brand-100">
                    <span class="px-1.5 py-0.5 rounded bg-white/15 font-bold">{{ $stats['approved_students'] }}</span>
                    <span>Siswa berstatus aktif</span>
                </div>
            </div>
        </a>

        {{-- Card 2: White --}}
        <a href="{{ route('admin.attendances.index') }}" class="group rounded-[24px] bg-white p-5 border border-slate-200/70 flex flex-col justify-between min-h-[152px] gs-card-hover">
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold text-ink-950">Hadir Hari Ini</span>
                <x-ui.icon-arrow variant="light" class="!w-8 !h-8" />
            </div>
            <div class="mt-3">
                <div class="text-4xl font-extrabold text-ink-950 gs-tabular gs-display">{{ $stats['present_today'] }}</div>
                <div class="mt-2 inline-flex items-center gap-1.5 text-[11px] text-ink-500">
                    <span class="px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 font-bold">{{ $stats['attendance_rate'] }}%</span>
                    <span>Dari siswa aktif</span>
                </div>
            </div>
        </a>

        {{-- Card 3: White --}}
        <a href="{{ route('admin.mentors.index') }}" class="group rounded-[24px] bg-white p-5 border border-slate-200/70 flex flex-col justify-between min-h-[152px] gs-card-hover">
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold text-ink-950">Jumlah Mentor</span>
                <x-ui.icon-arrow variant="light" class="!w-8 !h-8" />
            </div>
            <div class="mt-3">
                <div class="text-4xl font-extrabold text-ink-950 gs-tabular gs-display">{{ $stats['total_mentors'] }}</div>
                <div class="mt-2 inline-flex items-center gap-1.5 text-[11px] text-ink-500">
                    <span class="px-1.5 py-0.5 rounded bg-brand-50 text-brand-700 font-bold">{{ $stats['total_schools'] }}</span>
                    <span>Sekolah partner aktif</span>
                </div>
            </div>
        </a>

        {{-- Card 4: White --}}
        <a href="{{ route('admin.students.index', ['tab' => 'pending']) }}" class="group rounded-[24px] bg-white p-5 border border-slate-200/70 flex flex-col justify-between min-h-[152px] gs-card-hover">
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold text-ink-950">Menunggu Approval</span>
                <x-ui.icon-arrow variant="light" class="!w-8 !h-8" />
            </div>
            <div class="mt-3">
                <div class="text-4xl font-extrabold text-ink-950 gs-tabular gs-display">{{ $stats['pending_approval'] }}</div>
                <div class="mt-2 text-[11px] font-medium text-amber-600">
                    Perlu verifikasi admin
                </div>
            </div>
        </a>
    </div>

    {{-- ROW 2: Attendance Analytics (5) + Jam Kerja & GPS Reminder (3) + Sekolah Partner List (4) --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        {{-- 7-Day Pill Bar Chart (Donezo Project Analytics 1:1) --}}
        <div class="lg:col-span-5 bg-white rounded-[24px] p-6 border border-slate-200/70 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-base font-bold text-ink-950">Attendance Analytics</h2>
                <span class="text-[11px] font-semibold text-ink-500">7 Hari Terakhir</span>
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

        {{-- Jam Kerja & GPS Card (Donezo Reminders 1:1) --}}
        <div class="lg:col-span-3 bg-white rounded-[24px] p-6 border border-slate-200/70 flex flex-col justify-between">
            <div>
                <h2 class="text-base font-bold text-ink-950">Jam Kerja & GPS</h2>
                <div class="mt-4">
                    <div class="text-lg font-extrabold text-brand-700 leading-snug gs-display">
                        {{ $schedule->name }}
                    </div>
                    <p class="mt-1.5 text-xs text-ink-500">
                        Jam Masuk: <strong class="text-ink-950">{{ substr((string)$schedule->check_in_start, 0, 5) }} – {{ substr((string)$schedule->late_after, 0, 5) }}</strong>
                    </p>
                    <p class="mt-0.5 text-xs text-ink-500">
                        Radius Geofence: <strong class="text-ink-950">{{ $schedule->radius_meters }} meter</strong>
                    </p>
                </div>
            </div>
            <div class="mt-6">
                <x-ui.button :href="route('admin.work-schedules.index')" variant="primary" size="md" class="w-full">
                    Atur Lokasi GPS
                </x-ui.button>
            </div>
        </div>

        {{-- Sekolah Partner List (Donezo Project List 1:1) --}}
        <div class="lg:col-span-4 bg-white rounded-[24px] p-6 border border-slate-200/70">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-ink-950">Sekolah Partner</h2>
                <a href="{{ route('admin.schools.index') }}" class="px-3 py-1 rounded-full border border-slate-200 hover:border-brand-500 text-xs font-semibold text-ink-700 transition">
                    + Kelola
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

    {{-- ROW 3: Siswa PKL Terbaru (5) + Tingkat Kehadiran Semi-Circle Gauge (4) + Live Clock (3) --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        {{-- Siswa PKL Terbaru (Donezo Team Collaboration 1:1) --}}
        <div class="lg:col-span-5 bg-white rounded-[24px] p-6 border border-slate-200/70">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-ink-950">Siswa PKL Terbaru</h2>
                <a href="{{ route('admin.students.index') }}" class="px-3 py-1 rounded-full border border-slate-200 hover:border-brand-500 text-xs font-semibold text-ink-700 transition">
                    + Lihat Semua
                </a>
            </div>

            <div class="space-y-3.5">
                @forelse ($recentStudents as $st)
                    @php
                        $todayAtt = $st->todayAttendance;
                        $pillTone = $todayAtt?->check_in_at ? 'success' : ($st->status === 'APPROVED' ? 'brand' : 'warning');
                        $pillLabel = $todayAtt?->check_in_at ? 'Hadir '.$todayAtt->check_in_at->format('H:i') : $st->status;
                    @endphp
                    <div class="flex items-center justify-between gap-3">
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
                    <p class="text-xs text-ink-500 py-6 text-center">Belum ada siswa terdaftar.</p>
                @endforelse
            </div>
        </div>

        {{-- Semi-Circle Attendance Progress Gauge (Donezo Project Progress 1:1) --}}
        @php
            $rate = $stats['attendance_rate'];
            $arcLen = 251.2; // pi * 80
            $dashOffset = $arcLen - ($arcLen * ($rate / 100));
        @endphp
        <div class="lg:col-span-4 bg-white rounded-[24px] p-6 border border-slate-200/70 flex flex-col justify-between">
            <h2 class="text-base font-bold text-ink-950">Tingkat Kehadiran</h2>

            <div class="relative flex flex-col items-center justify-center my-2">
                <svg viewBox="0 0 200 115" class="w-56 h-32">
                    <path d="M 20 100 A 80 80 0 0 1 180 100" fill="none" stroke="#E2E8F0" stroke-width="18" stroke-linecap="round" stroke-dasharray="4 6"/>
                    <path d="M 20 100 A 80 80 0 0 1 180 100" fill="none" stroke="#1D5EFF" stroke-width="18" stroke-linecap="round"
                          stroke-dasharray="{{ $arcLen }}" stroke-dashoffset="{{ $dashOffset }}"/>
                </svg>
                <div class="absolute bottom-2 text-center">
                    <div class="text-4xl font-extrabold text-ink-950 gs-tabular gs-display">{{ $rate }}%</div>
                    <div class="text-[11px] font-medium text-ink-500">Hadir Hari Ini</div>
                </div>
            </div>

            <div class="flex items-center justify-center gap-4 text-[11px] font-medium text-ink-500 pt-2">
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-brand-600"></span> Hadir ({{ $stats['hadir_today'] }})</span>
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-ink-950"></span> Terlambat ({{ $stats['late_today'] }})</span>
            </div>
        </div>

        {{-- Live Server Clock Card (Donezo Time Tracker 1:1 in Deep Blue) --}}
        <div class="lg:col-span-3 relative overflow-hidden rounded-[24px] bg-gradient-to-br from-[#071428] via-[#0E2854] to-[#1449D6] p-6 text-white flex flex-col justify-between shadow-lg">
            <div class="absolute -right-8 -top-8 w-36 h-36 rounded-full bg-brand-400/20 blur-2xl pointer-events-none"></div>
            <div class="relative z-10 flex items-center justify-between">
                <span class="text-sm font-semibold text-white/90">Live Clock</span>
                <span class="px-2 py-0.5 rounded-full bg-white/15 text-[10px] font-bold">WIB</span>
            </div>

            <div class="relative z-10 my-4 text-center">
                <div id="gs-live-clock" class="text-3xl font-extrabold tracking-wider gs-tabular">{{ now()->format('H:i:s') }}</div>
                <div class="text-[11px] text-brand-100 mt-1">{{ now()->format('d M Y') }}</div>
            </div>

            <div class="relative z-10 flex items-center justify-center gap-2">
                <a href="{{ route('admin.attendances.index') }}" class="px-4 py-2 rounded-full bg-white text-ink-950 hover:bg-brand-50 text-xs font-bold transition">
                    Pantau Absen
                </a>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const el = document.getElementById('gs-live-clock');
            if (!el) return;
            setInterval(() => {
                const now = new Date();
                const pad = n => String(n).padStart(2, '0');
                el.textContent = `${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`;
            }, 1000);
        })();
    </script>
@endsection
