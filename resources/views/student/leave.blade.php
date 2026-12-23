@extends('layouts.student')

@section('title', 'Izin & Sakit')

@section('content')
<div class="space-y-4">
    <x-student.page-header title="Izin & Sakit">
        <div class="p-[14px] rounded-[24px] bg-[#C8FF3E] text-[#121316] flex items-center gap-3">
            <div class="w-[52px] h-[52px] p-1 rounded-[16px] bg-white shrink-0 flex items-center justify-center">
                <img src="/images/characters/leave.svg" alt="Izin" class="w-full h-full object-contain">
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[17px] font-black leading-tight tracking-tight">{{ $leaves->count() }} Pengajuan</div>
                <div class="text-[12px] font-semibold text-[#121316] mt-0.5 truncate">
                    Riwayat izin &amp; sakit tercatat
                </div>
            </div>
            <button type="button"
                    onclick="openLeaveSheet()"
                    class="px-3.5 py-2 rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-xs font-extrabold whitespace-nowrap cursor-pointer transition shrink-0">
                + Ajukan
            </button>
        </div>
    </x-student.page-header>

    <div class="px-4 lg:px-0 space-y-3">
        @forelse ($leaves as $item)
            @php
                $isSick = $item->status === 'SAKIT';
            @endphp
            <div class="bg-white rounded-[24px] p-4 space-y-2">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#121316] text-[#C8FF3E] text-[10.5px] font-extrabold gs-tabular">
                            {{ $item->date?->translatedFormat('d M Y') }}
                        </span>
                        <h3 class="text-[14.5px] font-extrabold text-[#121316] mt-1.5">{{ $item->status }}</h3>
                    </div>
                    <span class="px-3 py-1 rounded-full text-[10px] font-extrabold shrink-0 {{ $isSick ? 'bg-[#E11D48] text-white' : 'bg-[#0A74FF] text-white' }}">
                        {{ $item->status }}
                    </span>
                </div>
                <p class="text-[13px] text-[#334155] leading-relaxed">{{ $item->notes ?: 'Tanpa catatan tambahan.' }}</p>
                @if ($item->attachment_url)
                    <button type="button"
                            onclick="window.openGsPhotoModal('student-leave-photo', '{{ $item->attachment_url }}', 'Lampiran {{ $item->status }}', '{{ $item->date?->format('d M Y') }}')"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#0A74FF] hover:bg-[#0558CC] text-white text-xs font-bold cursor-pointer transition">
                        <span>Lihat Lampiran</span>
                    </button>
                @endif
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
                <h2 class="text-[17px] font-black text-[#121316]">Pengajuan Izin / Sakit</h2>
                <p class="text-xs text-[#475569]">Laporkan jika berhalangan hadir hari ini.</p>
            </div>
            <button type="button"
                    onclick="closeLeaveSheet()"
                    class="w-8 h-8 rounded-full bg-[#F1F5F9] hover:bg-[#E2E8F0] text-[#121316] font-black flex items-center justify-center cursor-pointer">
                &times;
            </button>
        </div>

        <form method="POST" action="{{ route('student.leave') }}" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block text-[11px] font-bold text-[#475569] mb-1">Jenis Pengajuan *</label>
                <select name="status" class="w-full px-4 py-3 rounded-2xl bg-[#F7F9FD] text-[13px] font-bold text-[#121316]">
                    <option value="IZIN">IZIN</option>
                    <option value="SAKIT">SAKIT</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-bold text-[#475569] mb-1">Alasan *</label>
                <textarea name="notes" rows="4" required placeholder="Tuliskan alasan izin atau sakit..."
                          class="w-full px-4 py-3 rounded-2xl bg-[#F7F9FD] text-[13px] font-medium text-[#121316] focus:outline-none focus:ring-2 focus:ring-[#0A74FF]"></textarea>
            </div>
            <button type="submit" class="w-full h-[50px] rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-[13.5px] font-extrabold cursor-pointer transition">
                Kirim Pengajuan
            </button>
        </form>
    </div>
</div>

<script>
    function openLeaveSheet() {
        document.getElementById('leaveFormSheet').classList.remove('hidden');
    }
    function closeLeaveSheet() {
        document.getElementById('leaveFormSheet').classList.add('hidden');
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeLeaveSheet();
    });
</script>

<x-ui.photo-modal id="student-leave-photo" default-title="Lampiran Izin / Sakit" />
@endsection
