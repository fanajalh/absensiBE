@extends('layouts.student')

@section('title', 'Izin & Sakit')

@section('content')
@php
    $groupedLeaves = [];
    $sortedLeaves = $leaves->sortByDesc(fn ($l) => ($l->date?->format('Y-m-d') ?? '').'_'.$l->id)->values();
    foreach ($sortedLeaves as $row) {
        $placed = false;
        if (! empty($groupedLeaves) && $row->date) {
            $lastIdx = count($groupedLeaves) - 1;
            $prev = end($groupedLeaves[$lastIdx]);
            $diffDays = $prev->date ? abs($prev->date->diffInDays($row->date)) : 99;
            if (
                $diffDays <= 1 &&
                $row->status === $prev->status &&
                trim((string) $row->notes) === trim((string) $prev->notes) &&
                (string) $row->attachment === (string) $prev->attachment
            ) {
                $groupedLeaves[$lastIdx][] = $row;
                $placed = true;
            }
        }
        if (! $placed) {
            $groupedLeaves[] = [$row];
        }
    }
@endphp
<div class="space-y-4">
    <x-student.page-header title="Izin & Sakit">
        <div class="p-[14px] rounded-[24px] bg-[#C8FF3E] text-[#121316] flex items-center gap-3">
            <div class="w-[52px] h-[52px] p-1 rounded-[16px] bg-white shrink-0 flex items-center justify-center">
                <img src="/images/characters/leave.svg" alt="Izin" class="w-full h-full object-contain">
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[17px] font-black leading-tight tracking-tight">{{ count($groupedLeaves) }} Pengajuan</div>
                <div class="text-[12px] font-semibold text-[#121316] mt-0.5 truncate">
                    {{ $leaves->count() }} hari tercatat
                </div>
            </div>
            <button type="button"
                    onclick="openLeaveSheet()"
                    class="px-3.5 py-2 rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-xs font-extrabold whitespace-nowrap cursor-pointer transition shrink-0">
                + Ajukan
            </button>
        </div>
    </x-student.page-header>

    {{-- Search & Filter Bar --}}
    <div class="px-4 lg:px-0 space-y-2.5">
        <form method="GET" action="{{ route('student.leave.index') }}" class="flex items-center gap-2">
            @if ($period !== '')
                <input type="hidden" name="period" value="{{ $period }}">
            @endif
            @if ($status !== '')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <div class="relative flex-1">
                <x-ui.icon name="search" class="w-4 h-4 text-[#94A3B8] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                <input type="search" name="search" value="{{ $search }}" placeholder="Cari alasan atau tanggal..."
                       class="w-full pl-10 pr-4 py-2.5 rounded-full bg-white border border-[#E2E8F0] text-xs font-semibold text-[#121316] focus:border-[#0A74FF] outline-none">
            </div>
            <button type="submit" class="px-4 py-2.5 rounded-full bg-[#121316] hover:bg-[#0A74FF] text-[#C8FF3E] hover:text-white text-xs font-extrabold cursor-pointer transition shrink-0">Cari</button>
            @if ($search !== '' || $period !== '' || $status !== '')
                <a href="{{ route('student.leave.index') }}" class="px-3.5 py-2.5 rounded-full bg-[#E2E8F0] hover:bg-[#CBD5E1] text-[#121316] text-xs font-extrabold shrink-0">Reset</a>
            @endif
        </form>

        <div class="flex flex-wrap items-center gap-1.5">
            @foreach (['' => 'Semua Periode', 'week' => 'Mingguan', 'month' => 'Bulanan'] as $key => $label)
                <a href="{{ route('student.leave.index', array_filter(['period' => $key, 'status' => $status, 'search' => $search])) }}"
                   class="px-3 py-1.5 rounded-full text-[11px] font-extrabold transition {{ $period === $key ? 'bg-[#121316] text-[#C8FF3E]' : 'bg-white border border-[#E2E8F0] text-[#475569] hover:border-[#121316]' }}">
                    {{ $label }}
                </a>
            @endforeach
            <span class="w-px h-4 bg-[#CBD5E1] mx-0.5"></span>
            @foreach (['' => 'Semua Jenis', 'IZIN' => 'Izin', 'SAKIT' => 'Sakit'] as $key => $label)
                <a href="{{ route('student.leave.index', array_filter(['period' => $period, 'status' => $key, 'search' => $search])) }}"
                   class="px-3 py-1.5 rounded-full text-[11px] font-extrabold transition {{ $status === $key ? 'bg-[#0A74FF] text-white' : 'bg-white border border-[#E2E8F0] text-[#475569] hover:border-[#0A74FF]' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="px-4 lg:px-0 space-y-3">
        @forelse ($groupedLeaves as $group)
            @php
                $item = $group[0]; // newest date
                $earliest = end($group); // oldest date
                $dayCount = count($group);
                $isMultiDay = $dayCount > 1;
                $isSick = $item->status === 'SAKIT';
                $dateLabel = $isMultiDay
                    ? $earliest->date?->translatedFormat('d M Y').' – '.$item->date?->translatedFormat('d M Y')
                    : $item->date?->translatedFormat('d M Y');
            @endphp
            <div class="bg-white rounded-[24px] p-4 space-y-2.5">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#121316] text-[#C8FF3E] text-[10.5px] font-extrabold gs-tabular">
                                {{ $dateLabel }}
                            </span>
                            @if ($isMultiDay)
                                <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#C8FF3E] text-[#121316] text-[10.5px] font-black gs-tabular">
                                    {{ $dayCount }} Hari
                                </span>
                            @endif
                        </div>
                        <h3 class="text-[14.5px] font-extrabold text-[#121316] mt-1.5">{{ $item->status }}</h3>
                    </div>
                    <span class="px-3 py-1 rounded-full text-[10px] font-extrabold shrink-0 {{ $isSick ? 'bg-[#E11D48] text-white' : 'bg-[#0A74FF] text-white' }}">
                        {{ $item->status }}
                    </span>
                </div>
                <p class="text-[13px] text-[#334155] leading-relaxed">{{ $item->notes ?: 'Tanpa catatan tambahan.' }}</p>
                <div class="pt-2.5 border-t border-[#F1F5F9] flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        @if (! $isMultiDay)
                            <button type="button"
                                    onclick="openEditLeaveSheet({{ $item->id }}, @js($item->status), @js($item->date?->toDateString() ?? today()->toDateString()), @js($item->notes ?? ''))"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-[#0A74FF] hover:bg-[#0558CC] text-white text-xs font-extrabold cursor-pointer transition">
                                <x-ui.icon name="edit" class="w-3.5 h-3.5" strokeWidth="2.3" />
                                <span>Edit</span>
                            </button>
                        @endif
                        <form method="POST" action="{{ route('student.leave.destroy', $item) }}" onsubmit="return confirm('Hapus pengajuan izin/sakit tanggal {{ $item->date?->format('d M Y') }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-[#E11D48] hover:bg-[#BE123C] text-white text-xs font-extrabold cursor-pointer transition">
                                <x-ui.icon name="trash" class="w-3.5 h-3.5" strokeWidth="2.3" />
                                <span>{{ $isMultiDay ? 'Hapus ('.($item->date?->format('d/m')).')' : 'Hapus' }}</span>
                            </button>
                        </form>
                    </div>
                    @if ($item->attachment_url)
                        <button type="button"
                                data-photo-url="{{ $item->attachment_url }}" data-photo-title="Lampiran {{ $item->status }}" data-photo-caption="{{ $dateLabel }}" onclick="window.openGsPhotoModal('student-leave-photo', this.dataset.photoUrl, this.dataset.photoTitle, this.dataset.photoCaption)"
                                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#121316] hover:bg-[#0A74FF] text-[#C8FF3E] hover:text-white text-xs font-extrabold cursor-pointer transition ml-auto">
                            <x-ui.icon name="image" class="w-3.5 h-3.5" />
                            <span>Lihat Lampiran</span>
                        </button>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white rounded-[26px] p-8 text-center space-y-3">
                <div class="w-32 h-32 mx-auto rounded-[24px] bg-[#EAF2FF] p-3 flex items-center justify-center">
                    <img src="/images/characters/leave.svg" alt="Kosong" class="w-full h-full object-contain">
                </div>
                <div class="text-[15.5px] font-black text-[#121316]">Belum ada pengajuan izin</div>
                <p class="text-xs text-[#475569] max-w-xs mx-auto leading-relaxed">
                    Ajukan izin atau sakit dengan menyertakan alasan dan surat keterangan jika diperlukan.
                </p>
                <button type="button"
                        onclick="openLeaveSheet()"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-xs font-extrabold cursor-pointer transition">
                    <span>Buat Pengajuan</span>
                    <span>&rarr;</span>
                </button>
            </div>
        @endforelse
    </div>
</div>

{{-- Bottom Sheet / Modal Form Pengajuan Izin / Sakit --}}
<div id="leaveFormSheet"
     onclick="if (event.target === this) closeLeaveSheet();"
     class="hidden fixed inset-0 z-50 bg-[#121316]/75 backdrop-blur-sm flex items-end sm:items-center justify-center p-0 sm:p-4">
    <div class="bg-white w-full max-w-[520px] rounded-t-[28px] sm:rounded-[28px] px-5 pt-3 pb-7 space-y-4 max-h-[90vh] overflow-y-auto"
         onclick="event.stopPropagation()">
        <div class="w-10 h-1 rounded-full bg-[#E2E8F2] mx-auto sm:hidden"></div>
        <div class="flex items-center justify-between gap-2">
            <div>
                <h2 id="leaveSheetTitle" class="text-[17px] font-black text-[#121316]">Pengajuan Izin / Sakit</h2>
                <p id="leaveSheetSub" class="text-xs text-[#475569]">Laporkan jika berhalangan hadir hari ini.</p>
            </div>
            <button type="button"
                    onclick="closeLeaveSheet()"
                    class="w-8 h-8 rounded-full bg-[#F1F5F9] hover:bg-[#E2E8F0] text-[#121316] font-black flex items-center justify-center cursor-pointer">
                &times;
            </button>
        </div>

        <form id="leaveForm" method="POST" action="{{ route('student.leave') }}" enctype="multipart/form-data" class="space-y-3 text-xs">
            @csrf
            <input type="hidden" name="_method" id="leaveFormMethod" value="POST">
            <div>
                <label class="block text-[11px] font-bold text-[#475569] mb-1">Jenis Pengajuan *</label>
                <select id="leaveStatusInput" name="status" class="w-full px-4 py-3 rounded-2xl bg-[#F7F9FD] text-[13px] font-bold text-[#121316]">
                    <option value="IZIN">IZIN</option>
                    <option value="SAKIT">SAKIT</option>
                </select>
            </div>
            <div id="leaveRangeWrap" class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-[11px] font-bold text-[#475569] mb-1">Tanggal Mulai *</label>
                    <input id="leaveStartInput" type="date" name="start_date" value="{{ today()->toDateString() }}" required
                           class="w-full px-3.5 py-2.5 rounded-2xl bg-[#F7F9FD] text-[12.5px] font-semibold text-[#121316]">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#475569] mb-1">Tanggal Selesai *</label>
                    <input id="leaveEndInput" type="date" name="end_date" value="{{ today()->toDateString() }}" required
                           class="w-full px-3.5 py-2.5 rounded-2xl bg-[#F7F9FD] text-[12.5px] font-semibold text-[#121316]">
                </div>
            </div>
            <div id="leaveSingleDateWrap" class="hidden">
                <label class="block text-[11px] font-bold text-[#475569] mb-1">Tanggal *</label>
                <input id="leaveDateInput" type="date" name="date" value="{{ today()->toDateString() }}" disabled
                       class="w-full px-3.5 py-2.5 rounded-2xl bg-[#F7F9FD] text-[12.5px] font-semibold text-[#121316]">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-[#475569] mb-1">Alasan *</label>
                <textarea id="leaveNotesInput" name="notes" rows="3" required placeholder="Tuliskan alasan izin atau sakit..."
                          class="w-full px-4 py-3 rounded-2xl bg-[#F7F9FD] text-[13px] font-medium text-[#121316] focus:outline-none focus:ring-2 focus:ring-[#0A74FF]"></textarea>
            </div>
            <div>
                <label class="block text-[11px] font-bold text-[#475569] mb-1">Lampiran Surat Dokter / Bukti (Opsional)</label>
                <input type="file" name="attachment" accept="image/*"
                       class="w-full text-xs file:mr-3 file:py-2 file:px-3.5 file:rounded-full file:border-0 file:bg-[#121316] file:text-[#C8FF3E] file:font-bold">
            </div>
            <button id="leaveSubmitBtn" type="submit" class="w-full h-[50px] rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-[13.5px] font-extrabold cursor-pointer transition">
                Kirim Pengajuan
            </button>
        </form>
    </div>
</div>

<script>
    const leaveStoreUrl = @js(route('student.leave'));
    const leaveUpdateTpl = @js(route('student.leave.update', ['attendance' => '__ID__']));
    const leaveToday = @js(today()->toDateString());

    function openLeaveSheet() {
        document.getElementById('leaveForm').action = leaveStoreUrl;
        document.getElementById('leaveFormMethod').value = 'POST';
        document.getElementById('leaveSheetTitle').textContent = 'Pengajuan Izin / Sakit';
        document.getElementById('leaveSheetSub').textContent = 'Laporkan jika berhalangan hadir hari ini.';
        document.getElementById('leaveSubmitBtn').textContent = 'Kirim Pengajuan';
        const statusSelect = document.getElementById('leaveStatusInput');
        statusSelect.value = 'IZIN';
        statusSelect.dispatchEvent(new Event('change', { bubbles: true }));
        document.getElementById('leaveStartInput').value = leaveToday;
        document.getElementById('leaveEndInput').value = leaveToday;
        document.getElementById('leaveStartInput').disabled = false;
        document.getElementById('leaveEndInput').disabled = false;
        document.getElementById('leaveRangeWrap').classList.remove('hidden');
        document.getElementById('leaveSingleDateWrap').classList.add('hidden');
        document.getElementById('leaveDateInput').disabled = true;
        document.getElementById('leaveNotesInput').value = '';
        document.getElementById('leaveFormSheet').classList.remove('hidden');
    }
    function openEditLeaveSheet(id, status, date, notes) {
        document.getElementById('leaveForm').action = leaveUpdateTpl.replace('__ID__', id);
        document.getElementById('leaveFormMethod').value = 'PUT';
        document.getElementById('leaveSheetTitle').textContent = 'Edit Pengajuan Izin / Sakit';
        document.getElementById('leaveSheetSub').textContent = 'Perbarui jenis, tanggal, atau alasan pengajuan.';
        document.getElementById('leaveSubmitBtn').textContent = 'Simpan Perubahan';
        const statusSelect = document.getElementById('leaveStatusInput');
        statusSelect.value = status;
        statusSelect.dispatchEvent(new Event('change', { bubbles: true }));
        document.getElementById('leaveRangeWrap').classList.add('hidden');
        document.getElementById('leaveStartInput').disabled = true;
        document.getElementById('leaveEndInput').disabled = true;
        document.getElementById('leaveSingleDateWrap').classList.remove('hidden');
        document.getElementById('leaveDateInput').disabled = false;
        document.getElementById('leaveDateInput').value = date;
        document.getElementById('leaveNotesInput').value = notes;
        document.getElementById('leaveFormSheet').classList.remove('hidden');
    }
    function closeLeaveSheet() {
        document.getElementById('leaveFormSheet').classList.add('hidden');
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeLeaveSheet();
    });

    (function () {
        const lForm = document.getElementById('leaveForm');
        const lBtn = document.getElementById('leaveSubmitBtn');
        let lBusy = false;
        lForm.addEventListener('submit', function (e) {
            if (lBusy) { e.preventDefault(); return; }
            lBusy = true;
            lBtn.disabled = true;
            lBtn.classList.add('opacity-60', 'cursor-not-allowed');
            lBtn.textContent = 'Mengirim...';
        });
    })();
</script>

<x-ui.photo-modal id="student-leave-photo" default-title="Lampiran Izin / Sakit" />
@endsection
