@extends('layouts.admin')

@section('title', 'Riwayat Absensi Bulanan | ' . ($student->user?->name ?? 'Siswa'))
@section('page_title', 'Riwayat Absensi Bulanan')

@section('content')
    @php
        $initial = strtoupper(substr($student->user?->name ?? 'S', 0, 1));
        $monthLabel = $currentMonth->copy()->locale('id')->translatedFormat('F Y');
        $isCurrentMonth = $month === now()->format('Y-m');
    @endphp

    <section class="bg-[#0A74FF] rounded-[28px] p-5 sm:p-6 text-white space-y-5">
        <div class="no-print flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('admin.attendances.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#005EE0] hover:bg-[#004EB8] text-[#C8FF3E] text-xs font-extrabold transition">
                <x-ui.icon name="arrow-left" class="w-3.5 h-3.5" strokeWidth="2.4" />
                <span>Kembali ke Rekap Absensi</span>
            </a>

            <div class="flex items-center gap-2">
                @if (! $isCurrentMonth)
                    <a href="{{ route('admin.attendances.student', ['student' => $student, 'month' => now()->format('Y-m')]) }}"
                       class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#005EE0] hover:bg-[#004EB8] text-white text-xs font-extrabold transition">
                        <x-ui.icon name="calendar" class="w-3.5 h-3.5 text-[#C8FF3E]" />
                        <span>Bulan Ini</span>
                    </a>
                @endif
                <button type="button" onclick="window.print()"
                        class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-xs font-extrabold transition cursor-pointer">
                    <x-ui.icon name="printer" class="w-3.5 h-3.5" />
                    <span>Cetak</span>
                </button>
            </div>
        </div>

        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex items-center gap-3.5 min-w-0">
                <div class="w-12 h-12 rounded-2xl bg-[#C8FF3E] text-[#121316] text-lg font-black flex items-center justify-center shrink-0">
                    {{ $initial }}
                </div>
                <div class="min-w-0">
                    <h2 class="text-xl sm:text-2xl font-black tracking-tight text-white truncate">{{ $student->user?->name ?? 'Siswa PKL' }}</h2>
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-[#EAF2FF] mt-0.5">
                        <span class="inline-flex items-center gap-1">
                            <x-ui.icon name="school" class="w-3.5 h-3.5 text-[#C8FF3E]" />
                            <span>{{ $student->school?->name ?? '-' }}</span>
                        </span>
                        @if ($student->major?->name)
                            <span class="px-2 py-0.5 rounded-full bg-[#005EE0] text-[10.5px] font-bold text-white">
                                {{ $student->major->name }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <x-ui.month-nav
                :action="route('admin.attendances.student', $student)"
                :month="$month"
                :prev-url="route('admin.attendances.student', ['student' => $student, 'month' => $prevMonth])"
                :next-url="route('admin.attendances.student', ['student' => $student, 'month' => $nextMonth])"
            />
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
            <x-ui.kpi-tile label="Hadir" :value="$summary['hadir']" tone="lime" />
            <x-ui.kpi-tile label="Terlambat" :value="$summary['terlambat']" tone="white" value-color="text-[#D97706]" />
            <x-ui.kpi-tile label="Izin" :value="$summary['izin']" tone="white" value-color="text-[#0A74FF]" />
            <x-ui.kpi-tile label="Sakit" :value="$summary['sakit']" tone="white" value-color="text-[#0284C7]" />
            <x-ui.kpi-tile label="Alpha" :value="$summary['alpha']" tone="dark" value-color="text-[#FB7185]" class="col-span-2 sm:col-span-1" />
        </div>
    </section>

    <div class="bg-white rounded-[26px] border border-[#E2E8F0] overflow-hidden">
        <div class="px-6 py-4 bg-[#F8FAFC] border-b border-[#E2E8F0] flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-[#0A74FF] text-white flex items-center justify-center shrink-0">
                    <x-ui.icon name="calendar" class="w-4 h-4" />
                </span>
                <h3 class="text-sm font-black text-[#121316]">Periode: {{ $monthLabel }}</h3>
            </div>
            <div class="flex items-center gap-2">
                <div class="no-print inline-flex items-center p-0.5 rounded-full bg-[#E2E8F0] text-[11px] font-extrabold">
                    <button type="button" id="btnModeSimple"
                            class="px-3 py-1 rounded-full bg-[#121316] text-[#C8FF3E] cursor-pointer transition">
                        Ringkas
                    </button>
                    <button type="button" id="btnModeDetail"
                            class="px-3 py-1 rounded-full text-[#475569] hover:text-[#121316] cursor-pointer transition">
                        Detail
                    </button>
                </div>
                <span class="px-3 py-1 rounded-full bg-[#121316] text-[#C8FF3E] text-[11px] font-extrabold gs-tabular">
                    {{ $days->count() }} Hari
                </span>
            </div>
        </div>

        {{-- Mode Ringkas (Default): Kalender simple 3 kolom (TANGGAL | DATANG | PULANG) --}}
        <div id="attSimpleWrap" class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[12px] font-extrabold uppercase tracking-wider text-[#0A74FF]">
                        <th class="py-3.5 px-6 w-1/3">Tanggal</th>
                        <th class="py-3.5 px-6 w-1/3">Datang</th>
                        <th class="py-3.5 px-6 w-1/3">Pulang</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F1F5F9] text-[14px] font-semibold text-[#334155] gs-tabular">
                    @foreach ($days as $day)
                        @php
                            $date = $day['date'];
                            $att = $day['attendance'];
                            $isWeekend = in_array($date->dayOfWeekIso, [1, 2], true);
                            $isToday = $date->isToday();
                            $rowClass = $isToday
                                ? 'bg-[#EFF6FF]'
                                : ($isWeekend && ! $att ? 'bg-[#F8FAFC]/80 text-[#94A3B8]' : 'hover:bg-[#F8FAFC]');
                            $inText = $att?->check_in_at?->format('H:i');
                            $outText = $att?->check_out_at?->format('H:i');
                            $specialStatus = (! $inText && $att && in_array($att->status, ['IZIN', 'SAKIT', 'ALPHA'], true)) ? $att->status : null;
                        @endphp
                        <tr class="{{ $rowClass }} transition">
                            <td class="py-3.5 px-6 {{ $isToday ? 'text-[#0A74FF] font-extrabold' : '' }}">
                                {{ $date->format('d/m') }}
                            </td>
                            <td class="py-3.5 px-6">
                                @if ($inText)
                                    <span class="{{ $att->status === 'TERLAMBAT' ? 'text-[#D97706] font-bold' : '' }}">{{ $inText }}</span>
                                @elseif ($specialStatus)
                                    <span class="text-xs font-extrabold {{ $specialStatus === 'ALPHA' ? 'text-[#E11D48]' : 'text-[#0A74FF]' }}">{{ $specialStatus }}</span>
                                @else
                                    <span class="text-[#CBD5E1]">-</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-6">
                                @if ($outText)
                                    {{ $outText }}
                                @else
                                    <span class="text-[#CBD5E1]">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Mode Detail (Opsional): Foto selfie, jarak, status badge, & catatan --}}
        <div id="attDetailWrap" class="hidden overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-[#64748B]">
                        <th class="py-3.5 px-5">Tanggal</th>
                        <th class="py-3.5 px-4">Absen Masuk</th>
                        <th class="py-3.5 px-4">Absen Pulang</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4">Foto Selfie / Bukti</th>
                        <th class="py-3.5 px-5">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F1F5F9]">
                    @foreach ($days as $day)
                        @php
                            $date = $day['date'];
                            $att = $day['attendance'];
                            $isWeekend = in_array($date->dayOfWeekIso, [1, 2], true);
                            $isToday = $date->isToday();
                            $rowClass = $isToday
                                ? 'bg-[#EFF6FF]'
                                : ($att ? 'bg-white' : ($isWeekend ? 'bg-[#F8FAFC]' : 'bg-white hover:bg-[#F8FAFC]'));
                        @endphp
                        <tr class="{{ $rowClass }} transition">
                            <td class="py-3 px-5">
                                <x-ui.date-cell :date="$date" :highlight="(bool) $att" />
                            </td>
                            <td class="py-3 px-4">
                                <x-ui.time-badge :time="$att?->check_in_at?->format('H:i')" :distance="$att?->check_in_at ? ($att->check_in_distance ?? 0) : null" tone="brand" />
                            </td>
                            <td class="py-3 px-4">
                                <x-ui.time-badge :time="$att?->check_out_at?->format('H:i')" :distance="$att?->check_out_at ? ($att->check_out_distance ?? 0) : null" tone="success" />
                            </td>
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                @if ($att)
                                    @php
                                        $badgeTone = match($att->status) {
                                            'HADIR' => 'success',
                                            'TERLAMBAT' => 'warning',
                                            'IZIN', 'SAKIT' => 'brand',
                                            default => 'danger',
                                        };
                                    @endphp
                                    <x-ui.badge :tone="$badgeTone">{{ $att->status }}</x-ui.badge>
                                @elseif ($isWeekend)
                                    <x-ui.badge tone="slate">Libur</x-ui.badge>
                                @else
                                    <span class="text-[11px] font-semibold text-[#94A3B8]">Belum ada data</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                @if ($att && ($att->check_in_at || $att->check_out_at || $att->check_in_photo_url || $att->check_out_photo_url || $att->attachment_url))
                                    <div class="inline-flex items-center gap-1.5 flex-nowrap">
                                        @if ($att->check_in_photo_url)
                                            <button type="button"
                                                    data-photo-url="{{ $att->check_in_photo_url }}" data-photo-title="Foto Absen Masuk" data-photo-caption="{{ $student->user?->name ?? 'Siswa' }} · {{ $date->format('d/m/Y') }} ({{ $att->check_in_at?->format('H:i') }} WIB)" onclick="window.openGsPhotoModal('att-photo-modal', this.dataset.photoUrl, this.dataset.photoTitle, this.dataset.photoCaption)"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#0A74FF] hover:bg-[#0558CC] text-white text-[11px] font-bold transition cursor-pointer">
                                                <x-ui.icon name="image" class="w-3 h-3" />
                                                <span>Masuk</span>
                                            </button>
                                        @elseif ($att->check_in_at)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-[#F1F5F9] text-[#64748B] text-[11px] font-bold">
                                                Masuk (Tanpa Foto)
                                            </span>
                                        @endif

                                        @if ($att->check_out_photo_url)
                                            <button type="button"
                                                    data-photo-url="{{ $att->check_out_photo_url }}" data-photo-title="Foto Absen Pulang" data-photo-caption="{{ $student->user?->name ?? 'Siswa' }} · {{ $date->format('d/m/Y') }} ({{ $att->check_out_at?->format('H:i') }} WIB)" onclick="window.openGsPhotoModal('att-photo-modal', this.dataset.photoUrl, this.dataset.photoTitle, this.dataset.photoCaption)"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#059669] hover:bg-[#047857] text-white text-[11px] font-bold transition cursor-pointer">
                                                <x-ui.icon name="image" class="w-3 h-3" />
                                                <span>Pulang</span>
                                            </button>
                                        @elseif ($att->check_out_at)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-[#F1F5F9] text-[#64748B] text-[11px] font-bold">
                                                Pulang (Tanpa Foto)
                                            </span>
                                        @endif

                                        @if ($att->attachment_url)
                                            <button type="button"
                                                    data-photo-url="{{ $att->attachment_url }}" data-photo-title="Lampiran {{ $att->status }}" data-photo-caption="{{ $student->user?->name ?? 'Siswa' }} · {{ $date->format('d/m/Y') }}" onclick="window.openGsPhotoModal('att-photo-modal', this.dataset.photoUrl, this.dataset.photoTitle, this.dataset.photoCaption)"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#121316] hover:bg-[#1E293B] text-white text-[11px] font-bold transition cursor-pointer">
                                                <x-ui.icon name="image" class="w-3 h-3" />
                                                <span>Lampiran</span>
                                            </button>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-xs font-semibold text-[#94A3B8]">-</span>
                                @endif
                            </td>
                            <td class="py-3 px-5 text-xs text-[#475569] max-w-xs truncate">{{ $att?->notes ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script>
        (function () {
            const btnSimple = document.getElementById('btnModeSimple');
            const btnDetail = document.getElementById('btnModeDetail');
            const simpleWrap = document.getElementById('attSimpleWrap');
            const detailWrap = document.getElementById('attDetailWrap');

            function setMode(mode) {
                const isDetail = mode === 'detail';
                simpleWrap.classList.toggle('hidden', isDetail);
                detailWrap.classList.toggle('hidden', !isDetail);
                btnDetail.classList.toggle('bg-[#121316]', isDetail);
                btnDetail.classList.toggle('text-[#C8FF3E]', isDetail);
                btnDetail.classList.toggle('text-[#475569]', !isDetail);
                btnSimple.classList.toggle('bg-[#121316]', !isDetail);
                btnSimple.classList.toggle('text-[#C8FF3E]', !isDetail);
                btnSimple.classList.toggle('text-[#475569]', isDetail);
                localStorage.setItem('gs_att_view_mode', mode);
            }

            btnSimple.addEventListener('click', () => setMode('simple'));
            btnDetail.addEventListener('click', () => setMode('detail'));

            if (localStorage.getItem('gs_att_view_mode') === 'detail') {
                setMode('detail');
            }
        })();
    </script>

    <x-ui.photo-modal id="att-photo-modal" default-title="Foto Presensi" />
@endsection
