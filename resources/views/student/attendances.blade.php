@extends('layouts.student')

@section('title', 'Riwayat Absensi')

@section('content')
@php
    $hadirTotal = $attendances->getCollection()->where('status', 'HADIR')->count();
    $lateTotal = $attendances->getCollection()->where('status', 'TERLAMBAT')->count();
@endphp

<div class="space-y-4">
    <section class="bg-[#0A74FF] rounded-b-[32px] lg:rounded-[30px] px-4 sm:px-5 pt-5 pb-6 text-white">
        <div class="flex items-center justify-between mb-3.5">
            <h1 class="text-[22px] font-black tracking-tight">Riwayat Absensi</h1>
            <a href="{{ route('student.camera') }}" class="px-3.5 py-1.5 rounded-full bg-[#C8FF3E] text-[#121316] text-xs font-extrabold">
                Absen
            </a>
        </div>

        <div class="p-[15px] rounded-[24px] bg-[#C8FF3E] text-[#121316] flex items-center gap-3">
            <div class="w-[54px] h-[54px] p-1 rounded-[16px] bg-white shrink-0 flex items-center justify-center">
                <img src="/images/characters/selfie.svg" alt="Absensi" class="w-full h-full object-contain">
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[17.5px] font-black leading-tight tracking-tight">{{ $attendances->total() }} Total Presensi</div>
                <div class="text-[12px] font-semibold text-[#121316]/80 mt-0.5">
                    {{ $hadirTotal }} tepat waktu · {{ $lateTotal }} terlambat
                </div>
            </div>
        </div>
    </section>

    <div class="px-4 lg:px-0 space-y-3">
        @forelse ($attendances as $row)
            <div class="bg-white rounded-[24px] p-4 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="flex items-center shrink-0">
                        @if ($row->check_in_photo_url)
                            <button type="button" onclick="openHistoryPhoto('{{ e($row->check_in_photo_url) }}', 'Foto Masuk · {{ $row->date?->format('d/m/Y') }}', '{{ $row->check_in_at?->format('H:i') }} WIB')"
                                    class="w-11 h-11 rounded-[14px] overflow-hidden border-2 border-[#059669] cursor-pointer">
                                <img src="{{ $row->check_in_photo_url }}" alt="IN" class="w-full h-full object-cover">
                            </button>
                        @else
                            <div class="w-11 h-11 rounded-[14px] bg-[#F3F6FB] text-[#0A74FF] font-extrabold text-[11px] flex items-center justify-center">IN</div>
                        @endif

                        @if ($row->check_out_photo_url)
                            <button type="button" onclick="openHistoryPhoto('{{ e($row->check_out_photo_url) }}', 'Foto Pulang · {{ $row->date?->format('d/m/Y') }}', '{{ $row->check_out_at?->format('H:i') }} WIB')"
                                    class="w-11 h-11 rounded-[14px] overflow-hidden border-2 border-[#0A74FF] -ml-3 cursor-pointer">
                                <img src="{{ $row->check_out_photo_url }}" alt="OUT" class="w-full h-full object-cover">
                            </button>
                        @endif
                    </div>

                    <div class="min-w-0">
                        <div class="text-[14px] font-extrabold text-[#121316]">{{ $row->date?->translatedFormat('l, d M Y') }}</div>
                        <div class="text-[12px] text-[#475569] gs-tabular mt-0.5">
                            IN <span class="font-bold text-[#121316]">{{ $row->check_in_at?->format('H:i') ?? '--:--' }}</span>
                            · OUT <span class="font-bold text-[#121316]">{{ $row->check_out_at?->format('H:i') ?? '--:--' }}</span>
                        </div>
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full text-[10.5px] font-extrabold shrink-0 {{ $row->status === 'HADIR' ? 'bg-[#ECFDF5] text-[#059669]' : ($row->status === 'TERLAMBAT' ? 'bg-[#FFFBEB] text-[#D97706]' : 'bg-[#EAF2FF] text-[#0A74FF]') }}">
                    {{ $row->status }}
                </span>
            </div>
        @empty
            <div class="bg-white rounded-[24px] p-8 text-center space-y-2">
                <img src="/images/characters/selfie.svg" alt="Kosong" class="w-28 h-28 mx-auto object-contain">
                <div class="text-sm font-extrabold text-[#121316]">Belum Ada Riwayat Absensi</div>
            </div>
        @endforelse

        <div>{{ $attendances->links() }}</div>
    </div>
</div>

<div id="histPhotoSheet" class="hidden fixed inset-0 z-50 bg-[#121316]/60 flex items-end sm:items-center justify-center p-0 sm:p-4" onclick="closeHistoryPhoto()">
    <div class="bg-white w-full max-w-[520px] rounded-t-[28px] sm:rounded-[28px] px-5 pt-3 pb-7 space-y-3" onclick="event.stopPropagation()">
        <div class="w-10 h-1 rounded-full bg-[#E2E8F2] mx-auto"></div>
        <div class="flex items-center justify-between">
            <h3 id="hpTitle" class="text-[16px] font-black text-[#121316]">Foto Presensi</h3>
            <span id="hpTime" class="px-2.5 py-1 rounded-full bg-[#C8FF3E] text-[#121316] text-xs font-extrabold gs-tabular"></span>
        </div>
        <div class="h-[260px] rounded-[20px] bg-[#F3F6FB] overflow-hidden">
            <img id="hpImg" src="" alt="Selfie" class="w-full h-full object-cover">
        </div>
        <button type="button" onclick="closeHistoryPhoto()" class="w-full h-[46px] rounded-full bg-[#121316] text-white text-xs font-extrabold cursor-pointer">Tutup</button>
    </div>
</div>

<script>
    function openHistoryPhoto(url, title, time) {
        document.getElementById('hpImg').src = url;
        document.getElementById('hpTitle').textContent = title;
        document.getElementById('hpTime').textContent = time;
        document.getElementById('histPhotoSheet').classList.remove('hidden');
    }
    function closeHistoryPhoto() {
        document.getElementById('histPhotoSheet').classList.add('hidden');
        document.getElementById('hpImg').src = '';
    }
</script>
@endsection
