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

        {{-- Mode Ringkas (Default): Kalender grid horizontal (Sen - Min ke kanan) --}}
        <div id="attSimpleWrap" class="p-4 sm:p-5 overflow-x-auto">
            @php
                $leadingEmpty = max(0, $currentMonth->dayOfWeekIso - 1);
                $totalCells = $leadingEmpty + $days->count();
                $trailingEmpty = (7 - ($totalCells % 7)) % 7;
                $dayHeaders = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
            @endphp

            <div class="min-w-[600px]">
            <div class="grid grid-cols-7 gap-2 mb-2">
                @foreach ($dayHeaders as $idx => $dh)
                    <div class="text-center text-[11px] font-extrabold uppercase tracking-wider py-1.5 rounded-xl {{ $idx < 2 ? 'text-[#94A3B8] bg-[#F8FAFC]' : 'text-[#0A74FF] bg-[#EFF6FF]' }}">
                        {{ $dh }}
                    </div>
                @endforeach
            </div>

            <div class="grid grid-cols-7 gap-2">
                @for ($i = 0; $i < $leadingEmpty; $i++)
                    <div class="min-h-[78px] rounded-2xl bg-[#F8FAFC]/50 border border-dashed border-[#E2E8F0]"></div>
                @endfor

                @foreach ($days as $day)
                    @php
                        $date = $day['date'];
                        $att = $day['attendance'];
                        $isWeekend = in_array($date->dayOfWeekIso, [1, 2], true);
                        $isToday = $date->isToday();
                        $inText = $att?->check_in_at?->format('H:i');
                        $outText = $att?->check_out_at?->format('H:i');
                        $specialStatus = (! $inText && $att && in_array($att->status, ['IZIN', 'SAKIT', 'ALPHA'], true)) ? $att->status : null;

                        $cellCls = $isToday
                            ? 'bg-[#EFF6FF] border-[#0A74FF] ring-1 ring-[#0A74FF]/30'
                            : ($att
                                ? ($att->status === 'TERLAMBAT'
                                    ? 'bg-[#FFFBEB] border-[#FDE68A]'
                                    : ($specialStatus === 'ALPHA'
                                        ? 'bg-[#FFF1F2] border-[#FECDD3]'
                                        : ($specialStatus
                                            ? 'bg-[#EFF6FF] border-[#BFDBFE]'
                                            : 'bg-white border-[#E2E8F0]')))
                                : ($isWeekend
                                    ? 'bg-[#F8FAFC] border-[#F1F5F9]'
                                    : 'bg-white border-[#F1F5F9]'));
                    @endphp
                    <div class="min-h-[78px] sm:min-h-[86px] rounded-2xl border p-2 sm:p-2.5 flex flex-col justify-between {{ $cellCls }}">
                        <div class="flex items-center justify-between gap-1">
                            <span class="text-[12px] font-black gs-tabular {{ $isToday ? 'w-6 h-6 rounded-full bg-[#0A74FF] text-white inline-flex items-center justify-center' : ($isWeekend && ! $att ? 'text-[#94A3B8]' : 'text-[#121316]') }}">
                                {{ $date->day }}
                            </span>
                            @if ($att && ($att->check_in_photo_url || $att->check_out_photo_url || $att->attachment_url || in_array($att->status, ['HADIR', 'TERLAMBAT'], true)))
                                <div class="inline-flex items-center shrink-0">
                                    @if ($att->check_in_photo_url)
                                        <button type="button"
                                                data-photo-url="{{ $att->check_in_photo_url }}"
                                                data-photo-title="Foto Absen Masuk"
                                                data-photo-caption="{{ $student->user?->name ?? 'Siswa' }} · {{ $date->format('d/m/Y') }} ({{ $inText ?? '--:--' }} WIB)"
                                                onclick="window.openGsPhotoModal('att-photo-modal', this.dataset.photoUrl, this.dataset.photoTitle, this.dataset.photoCaption)"
                                                title="Lihat foto absen masuk ({{ $inText ?? '' }})"
                                                class="w-7 h-7 rounded-full overflow-hidden border-2 {{ $att->status === 'TERLAMBAT' ? 'border-[#D97706]' : 'border-[#059669]' }} bg-white shadow-sm hover:scale-110 transition cursor-pointer relative z-10">
                                            <img src="{{ $att->check_in_photo_url }}" alt="Masuk" loading="lazy" class="w-full h-full object-cover object-top">
                                        </button>
                                    @elseif ($att->status === 'TERLAMBAT')
                                        <span class="w-3 h-3 rounded-full bg-[#D97706]" title="Terlambat (tanpa foto)"></span>
                                    @elseif ($att->status === 'HADIR')
                                        <span class="w-3 h-3 rounded-full bg-[#059669]" title="Hadir (tanpa foto)"></span>
                                    @endif

                                    @if ($att->check_out_photo_url)
                                        <button type="button"
                                                data-photo-url="{{ $att->check_out_photo_url }}"
                                                data-photo-title="Foto Absen Pulang"
                                                data-photo-caption="{{ $student->user?->name ?? 'Siswa' }} · {{ $date->format('d/m/Y') }} ({{ $outText ?? '--:--' }} WIB)"
                                                onclick="window.openGsPhotoModal('att-photo-modal', this.dataset.photoUrl, this.dataset.photoTitle, this.dataset.photoCaption)"
                                                title="Lihat foto absen pulang ({{ $outText ?? '' }})"
                                                class="w-7 h-7 rounded-full overflow-hidden border-2 border-[#0A74FF] bg-white shadow-sm hover:scale-110 hover:z-20 transition cursor-pointer {{ $att->check_in_photo_url ? '-ml-2' : '' }}">
                                            <img src="{{ $att->check_out_photo_url }}" alt="Pulang" loading="lazy" class="w-full h-full object-cover object-top">
                                        </button>
                                    @endif

                                    @if ($att->attachment_url && ! $att->check_in_photo_url)
                                        <button type="button"
                                                data-photo-url="{{ $att->attachment_url }}"
                                                data-photo-title="Lampiran {{ $att->status }}"
                                                data-photo-caption="{{ $student->user?->name ?? 'Siswa' }} · {{ $date->format('d/m/Y') }}"
                                                onclick="window.openGsPhotoModal('att-photo-modal', this.dataset.photoUrl, this.dataset.photoTitle, this.dataset.photoCaption)"
                                                title="Lihat lampiran {{ $att->status }}"
                                                class="w-3.5 h-3.5 rounded-full bg-[#121316] hover:bg-[#0A74FF] ring-2 ring-white shadow-sm hover:scale-125 transition cursor-pointer"></button>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <div class="mt-1.5 space-y-0.5 gs-tabular">
                            @if ($inText || $outText)
                                <div class="text-[11px] sm:text-[12px] font-bold leading-tight {{ $att->status === 'TERLAMBAT' ? 'text-[#B45309]' : 'text-[#121316]' }}">
                                    {{ $inText ?? '--:--' }}
                                </div>
                                <div class="text-[11px] sm:text-[12px] font-semibold leading-tight text-[#64748B]">
                                    {{ $outText ?? '--:--' }}
                                </div>
                            @elseif ($specialStatus)
                                <span class="inline-block px-1.5 py-0.5 rounded-md text-[9.5px] font-black {{ $specialStatus === 'ALPHA' ? 'bg-[#E11D48] text-white' : 'bg-[#0A74FF] text-white' }}">
                                    {{ $specialStatus }}
                                </span>
                            @elseif ($isWeekend)
                                <span class="text-[10px] font-semibold text-[#CBD5E1]">Libur</span>
                            @else
                                <span class="text-[11px] text-[#CBD5E1]">-</span>
                            @endif
                        </div>
                    </div>
                @endforeach

                @for ($i = 0; $i < $trailingEmpty; $i++)
                    <div class="min-h-[78px] rounded-2xl bg-[#F8FAFC]/50 border border-dashed border-[#E2E8F0]"></div>
                @endfor
            </div>
            </div>

            <div class="mt-3 pt-3 border-t border-[#F1F5F9] flex flex-wrap items-center gap-x-4 gap-y-1.5 text-[11px] font-semibold text-[#64748B]">
                <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-full border-2 border-[#059669] bg-white"></span> Preview Masuk (klik untuk perbesar)</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-full border-2 border-[#0A74FF] bg-white"></span> Preview Pulang</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-full border-2 border-[#D97706] bg-white"></span> Terlambat</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#121316]"></span> Lampiran Izin / Sakit</span>
            </div>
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
