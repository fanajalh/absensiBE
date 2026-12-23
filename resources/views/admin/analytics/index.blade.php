@extends('layouts.admin')

@section('title', 'Analitik Lengkap')
@section('page_title', 'Analitik Lengkap')

@section('content')
    <div class="space-y-6">
        {{-- Electric Royal Blue Hero Header + Period Filter + KPI Cards --}}
        <section class="bg-[#0A74FF] rounded-[28px] p-5 sm:p-6 text-white space-y-5">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight">Analitik Lengkap</h1>
                    <p class="text-xs sm:text-sm text-[#EAF2FF] mt-0.5">
                        Performa kehadiran, distribusi siswa, beban mentor &amp; kas ({{ $startDate->format('d M Y') }} – {{ $endDate->format('d M Y') }})
                    </p>
                </div>

                <div class="no-print flex flex-wrap items-center gap-2">
                    <div class="inline-flex items-center bg-[#005EE0] rounded-full p-1 text-xs font-extrabold">
                        @foreach (['7' => '7 Hari', '14' => '14 Hari', '30' => '30 Hari', 'month' => 'Bulan Ini'] as $key => $label)
                            <a href="{{ route('admin.analytics', ['range' => $key]) }}"
                               class="px-3.5 py-1.5 rounded-full transition {{ $range === $key ? 'bg-[#C8FF3E] text-[#121316]' : 'text-[#EAF2FF] hover:text-white' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>
                    <button type="button" onclick="window.print()"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#121316] hover:bg-[#23262E] text-white text-xs font-extrabold transition cursor-pointer">
                        <x-ui.icon name="printer" class="w-3.5 h-3.5 text-[#C8FF3E]" />
                        <span>Cetak</span>
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <div class="rounded-[22px] bg-[#C8FF3E] p-4 text-[#121316] flex flex-col justify-between min-h-[126px]">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-extrabold uppercase text-[#121316]">Tingkat Kehadiran</span>
                        <span class="px-2 py-0.5 rounded-full bg-[#121316] text-[#C8FF3E] text-[10px] font-extrabold">{{ $onTimeRate }}% Tepat</span>
                    </div>
                    <div class="mt-2">
                        <div class="text-3xl font-black gs-tabular">{{ $attendanceRate }}%</div>
                        <p class="text-[11px] font-bold text-[#365314] mt-1">{{ $presentCount }} dari {{ $totalLogs }} catatan</p>
                    </div>
                </div>

                <div class="rounded-[22px] bg-white p-4 text-[#121316] flex flex-col justify-between min-h-[126px]">
                    <span class="text-[11px] font-extrabold uppercase text-[#475569]">Rata-rata Jam Masuk</span>
                    <div class="mt-2">
                        <div class="text-3xl font-black gs-tabular">{{ $avgCheckInFormatted }} <span class="text-xs font-bold text-[#475569]">WIB</span></div>
                        <p class="text-[11px] text-[#475569] mt-1">
                            <span class="font-extrabold text-[#D97706]">{{ $terlambatCount }}</span> telat · <span class="font-extrabold">{{ $izinCount + $sakitCount }}</span> izin/sakit
                        </p>
                    </div>
                </div>

                <div class="rounded-[22px] bg-[#2183FF] p-4 text-white flex flex-col justify-between min-h-[126px]">
                    <span class="text-[11px] font-extrabold uppercase text-[#EAF2FF]">Populasi Siswa PKL</span>
                    <div class="mt-2">
                        <div class="text-3xl font-black gs-tabular">{{ $totalStudents }}</div>
                        <p class="text-[11px] text-[#EAF2FF] mt-1">
                            <span class="font-extrabold text-[#C8FF3E]">{{ $approvedStudents }}</span> aktif · {{ $pendingStudents }} pending · {{ $completedStudents }} alumni
                        </p>
                    </div>
                </div>

                <div class="rounded-[22px] bg-[#121316] p-4 text-white flex flex-col justify-between min-h-[126px]">
                    <span class="text-[11px] font-extrabold uppercase text-[#CBD5E1]">Saldo Kas Bersih</span>
                    <div class="mt-2">
                        <div class="text-2xl font-black text-[#C8FF3E] gs-tabular">
                            Rp {{ number_format($cashStats['saldo'], 0, ',', '.') }}
                        </div>
                        <p class="text-[11px] text-[#CBD5E1] mt-1">{{ $journalCount }} jurnal harian tercatat</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- ROW 2: Daily Attendance Trend + Attendance Status Breakdown --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            {{-- Daily Trend Bar Chart --}}
            <div class="lg:col-span-8 bg-white rounded-[24px] p-6 border border-slate-200/80">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                    <div>
                        <h3 class="text-base font-extrabold text-ink-950">Tren Kehadiran Harian</h3>
                        <p class="text-xs text-ink-500">Grafik jumlah presensi masuk (Hadir, Terlambat, Izin/Sakit) per hari.</p>
                    </div>
                    <div class="flex items-center gap-3 text-[11px] font-semibold text-ink-600">
                        <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-brand-600"></span> Hadir</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span> Terlambat</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-slate-300"></span> Izin/Sakit</span>
                    </div>
                </div>

                <div class="overflow-x-auto pb-2">
                    <div class="min-w-[540px] h-52 flex items-end gap-1.5 pt-6 border-b border-slate-100">
                        @foreach ($dailyTrend as $bar)
                            @php
                                $hHadir = (int) round(($bar['hadir'] / $maxDailyTotal) * 140);
                                $hLate = (int) round(($bar['late'] / $maxDailyTotal) * 140);
                                $hExcused = (int) round(($bar['excused'] / $maxDailyTotal) * 140);
                            @endphp
                            <div class="flex-1 flex flex-col items-center group" title="{{ $bar['date'] }}: {{ $bar['hadir'] }} Hadir, {{ $bar['late'] }} Terlambat, {{ $bar['excused'] }} Izin/Sakit">
                                <span class="text-[10px] font-bold text-ink-500 opacity-0 group-hover:opacity-100 transition mb-1 gs-tabular">{{ $bar['total'] }}</span>
                                <div class="w-full max-w-[26px] flex flex-col-reverse rounded-t-lg overflow-hidden bg-slate-50 {{ $bar['is_today'] ? 'ring-2 ring-brand-500 ring-offset-1' : '' }}">
                                    @if ($bar['hadir'] > 0)
                                        <div style="height: {{ max(4, $hHadir) }}px" class="w-full bg-brand-600"></div>
                                    @endif
                                    @if ($bar['late'] > 0)
                                        <div style="height: {{ max(4, $hLate) }}px" class="w-full bg-amber-400"></div>
                                    @endif
                                    @if ($bar['excused'] > 0)
                                        <div style="height: {{ max(4, $hExcused) }}px" class="w-full bg-slate-300"></div>
                                    @endif
                                    @if ($bar['total'] === 0)
                                        <div class="h-1 w-full {{ $bar['is_weekend'] ? 'bg-slate-200/70' : 'bg-slate-100' }}"></div>
                                    @endif
                                </div>
                                <span class="text-[9px] mt-1.5 font-semibold {{ $bar['is_today'] ? 'text-brand-600 font-extrabold' : 'text-slate-400' }}">
                                    {{ count($dailyTrend) <= 14 ? $bar['date'] : $loop->iteration }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Status Breakdown --}}
            <div class="lg:col-span-4 bg-white rounded-[24px] p-6 border border-slate-200/80 flex flex-col justify-between">
                <div>
                    <h3 class="text-base font-extrabold text-ink-950">Distribusi Status Presensi</h3>
                    <p class="text-xs text-ink-500 mb-5">Proporsi status kehadiran dalam periode terpilih.</p>

                    @php
                        $breakdown = [
                            ['label' => 'Hadir Tepat Waktu', 'count' => $hadirCount, 'color' => 'bg-brand-600', 'badge' => 'bg-[#0A74FF] text-white'],
                            ['label' => 'Terlambat', 'count' => $terlambatCount, 'color' => 'bg-amber-400', 'badge' => 'bg-[#D97706] text-white'],
                            ['label' => 'Izin', 'count' => $izinCount, 'color' => 'bg-indigo-400', 'badge' => 'bg-indigo-50 text-indigo-700'],
                            ['label' => 'Sakit', 'count' => $sakitCount, 'color' => 'bg-rose-400', 'badge' => 'bg-[#E11D48] text-white'],
                        ];
                    @endphp

                    <div class="space-y-4">
                        @foreach ($breakdown as $item)
                            @php $pct = $totalLogs > 0 ? round(($item['count'] / $totalLogs) * 100) : 0; @endphp
                            <div>
                                <div class="flex items-center justify-between text-xs mb-1.5">
                                    <span class="font-semibold text-ink-700">{{ $item['label'] }}</span>
                                    <span class="inline-flex items-center gap-1.5">
                                        <span class="font-bold text-ink-950 gs-tabular">{{ $item['count'] }}</span>
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-bold {{ $item['badge'] }} gs-tabular">{{ $pct }}%</span>
                                    </span>
                                </div>
                                <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full {{ $item['color'] }}" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-ink-500 font-medium">Total Log Presensi</span>
                    <span class="font-extrabold text-ink-950 gs-tabular">{{ $totalLogs }} catatan</span>
                </div>
            </div>
        </div>

        {{-- ROW 3: School & Major Distribution + Mentor Load --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            {{-- Sekolah & Jurusan --}}
            <div class="lg:col-span-5 bg-white rounded-[24px] p-6 border border-slate-200/80 space-y-6">
                <div>
                    <h3 class="text-base font-extrabold text-ink-950 mb-1">Sebaran Asal Sekolah</h3>
                    <p class="text-xs text-ink-500 mb-4">Sekolah partner dengan jumlah siswa PKL terbanyak.</p>
                    <div class="space-y-3">
                        @forelse ($schoolStats as $school)
                            @php $pct = $totalStudents > 0 ? round(($school->students_count / $totalStudents) * 100) : 0; @endphp
                            <div>
                                <div class="flex items-center justify-between text-xs mb-1">
                                    <span class="font-semibold text-ink-800 truncate pr-2">{{ $school->name }}</span>
                                    <span class="font-bold text-ink-950 gs-tabular shrink-0">{{ $school->students_count }} siswa</span>
                                </div>
                                <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-brand-600" style="width: {{ max(4, $pct) }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400">Belum ada data sekolah.</p>
                        @endforelse
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100">
                    <h4 class="text-sm font-extrabold text-ink-950 mb-3">Program Keahlian</h4>
                    <div class="flex flex-wrap gap-2">
                        @forelse ($majorStats as $major)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#F8F9FC] border border-slate-200/80 text-xs font-semibold text-ink-800">
                                <span>{{ $major->name }}</span>
                                <span class="px-1.5 py-0.5 rounded-full bg-brand-50 text-brand-700 text-[10px] font-extrabold gs-tabular">{{ $major->students_count }}</span>
                            </span>
                        @empty
                            <p class="text-xs text-slate-400">Belum ada data jurusan.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Performa & Beban Mentor --}}
            <div class="lg:col-span-7 bg-white rounded-[24px] border border-slate-200/80 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-extrabold text-ink-950">Beban & Kehadiran per Mentor</h3>
                        <p class="text-xs text-ink-500">Jumlah siswa bimbingan dan aktivitas presensi dalam periode ini.</p>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-brand-50 text-brand-700 text-[11px] font-bold gs-tabular">{{ $mentorStats->count() }} Mentor</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                <th class="py-3 px-6">Mentor</th>
                                <th class="py-3 px-4 text-center">Siswa</th>
                                <th class="py-3 px-4 text-center">Presensi Masuk</th>
                                <th class="py-3 px-6 text-center">Terlambat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($mentorStats as $m)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="py-3 px-6">
                                        <div class="font-bold text-ink-950">{{ $m['name'] }}</div>
                                        <div class="text-[11px] text-ink-400">{{ $m['division'] }}</div>
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <span class="px-2.5 py-0.5 rounded-full bg-[#0A74FF] text-white text-xs font-bold gs-tabular">{{ $m['students_count'] }}</span>
                                    </td>
                                    <td class="py-3 px-4 text-center font-bold text-emerald-600 gs-tabular">{{ $m['present_count'] }}</td>
                                    <td class="py-3 px-6 text-center font-bold {{ $m['late_count'] > 0 ? 'text-amber-600' : 'text-slate-400' }} gs-tabular">{{ $m['late_count'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-xs text-slate-400">Belum ada data mentor.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- ROW 4: Top Disciplined & Needs Attention + Operations & Finance --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            {{-- Siswa Paling Disiplin --}}
            <div class="lg:col-span-4 bg-white rounded-[24px] p-6 border border-slate-200/80">
                <h3 class="text-base font-extrabold text-ink-950 mb-1">Siswa Paling Disiplin</h3>
                <p class="text-xs text-ink-500 mb-4">Hadir tepat waktu terbanyak di periode ini.</p>
                <div class="space-y-3">
                    @forelse ($topDisciplined as $s)
                        <div class="flex items-center justify-between p-3 rounded-2xl bg-[#F8F9FC] border border-slate-200/60">
                            <div class="min-w-0 pr-2">
                                <div class="text-xs font-bold text-ink-950 truncate">{{ $s->user?->name }}</div>
                                <div class="text-[11px] text-ink-400 truncate">{{ $s->school?->name ?? '-' }}</div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-[#059669] text-white text-[11px] font-extrabold gs-tabular shrink-0">
                                {{ $s->hadir_count }}x Hadir
                            </span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">Belum ada data kehadiran siswa.</p>
                    @endforelse
                </div>
            </div>

            {{-- Perlu Perhatian --}}
            <div class="lg:col-span-4 bg-white rounded-[24px] p-6 border border-slate-200/80">
                <h3 class="text-base font-extrabold text-ink-950 mb-1">Perlu Perhatian</h3>
                <p class="text-xs text-ink-500 mb-4">Siswa dengan keterlambatan atau tanpa presensi.</p>
                <div class="space-y-3">
                    @forelse ($needsAttention as $s)
                        <div class="flex items-center justify-between p-3 rounded-2xl bg-rose-50/40 border border-rose-100">
                            <div class="min-w-0 pr-2">
                                <div class="text-xs font-bold text-ink-950 truncate">{{ $s->user?->name }}</div>
                                <div class="text-[11px] text-ink-400 truncate">Mentor: {{ $s->mentor?->name ?? 'Belum ada' }}</div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-[#D97706] text-white text-[11px] font-extrabold gs-tabular shrink-0">
                                {{ $s->late_count }}x Telat
                            </span>
                        </div>
                    @empty
                        <p class="text-xs text-emerald-600 font-semibold">Semua siswa aktif dalam kondisi baik.</p>
                    @endforelse
                </div>
            </div>

            {{-- Ringkasan Operasional & Keuangan --}}
            <div class="lg:col-span-4 bg-white rounded-[24px] p-6 border border-[#E2E8F0] space-y-4">
                <div class="flex items-center gap-2">
                    <x-ui.icon name="wallet" class="w-4 h-4 text-[#0A74FF]" />
                    <div>
                        <h3 class="text-base font-extrabold text-[#121316]">Operasional &amp; Keuangan</h3>
                        <p class="text-xs text-[#475569]">Ringkasan siswa aktif, alumni, pembayaran, dan kas.</p>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-2.5 text-center">
                    <div class="p-3 rounded-2xl bg-[#0A74FF] text-white">
                        <div class="text-lg font-black gs-tabular">{{ $approvedStudents }}</div>
                        <div class="text-[10px] font-extrabold text-[#C8FF3E] uppercase tracking-wider">Aktif</div>
                    </div>
                    <div class="p-3 rounded-2xl bg-[#C8FF3E] text-[#121316]">
                        <div class="text-lg font-black gs-tabular">{{ $completedStudents }}</div>
                        <div class="text-[10px] font-extrabold text-[#121316] uppercase tracking-wider">Alumni</div>
                    </div>
                    <div class="p-3 rounded-2xl bg-[#121316] text-white">
                        <div class="text-lg font-black text-[#C8FF3E] gs-tabular">{{ $journalCount }}</div>
                        <div class="text-[10px] font-extrabold text-white uppercase tracking-wider">Jurnal</div>
                    </div>
                </div>

                <div class="space-y-2.5 pt-2 border-t border-[#E2E8F0] text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-[#475569]">Pembayaran Lunas</span>
                        <span class="font-bold text-[#059669] gs-tabular">Rp {{ number_format($paymentStats['lunas'], 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[#475569]">Tagihan Belum Lunas</span>
                        <span class="font-bold text-[#D97706] gs-tabular">Rp {{ number_format($paymentStats['belum'], 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[#475569]">Kas Masuk</span>
                        <span class="font-bold text-[#121316] gs-tabular">Rp {{ number_format($cashStats['masuk'], 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[#475569]">Kas Keluar</span>
                        <span class="font-bold text-[#E11D48] gs-tabular">Rp {{ number_format($cashStats['keluar'], 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
