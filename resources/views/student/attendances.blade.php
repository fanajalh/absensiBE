@extends('layouts.student')

@section('title', 'Riwayat Absensi')

@section('content')
@php
    $hadirTotal = $attendances->getCollection()->where('status', 'HADIR')->count();
    $lateTotal = $attendances->getCollection()->where('status', 'TERLAMBAT')->count();
    $isAlumni = $student->status === 'COMPLETED';
@endphp

<div class="space-y-4">
    <x-student.page-header title="Riwayat Absensi">
        <x-slot:right>
            @if ($isAlumni)
                <span class="px-3.5 py-1.5 rounded-full bg-[#121316] text-[#C8FF3E] text-xs font-extrabold">ALUMNI</span>
            @else
                <a href="{{ route('student.camera') }}" class="px-4 py-2 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-xs font-extrabold transition">
                    Absen
                </a>
            @endif
        </x-slot:right>

        <div class="p-[15px] rounded-[24px] bg-[#C8FF3E] text-[#121316] flex items-center gap-3">
            <div class="w-[54px] h-[54px] p-1 rounded-[16px] bg-white shrink-0 flex items-center justify-center">
                <img src="/images/characters/selfie.svg" alt="Absensi" class="w-full h-full object-contain">
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[17.5px] font-black leading-tight tracking-tight">{{ $attendances->total() }} Total Presensi</div>
                <div class="text-[12px] font-semibold text-[#121316] mt-0.5">
                    {{ $hadirTotal }} tepat waktu · {{ $lateTotal }} terlambat
                </div>
            </div>
        </div>
    </x-student.page-header>

    <div class="px-4 lg:px-0 space-y-3">
        @forelse ($attendances as $row)
            @php
                $badgeCls = match($row->status) {
                    'HADIR' => 'bg-[#C8FF3E] text-[#121316]',
                    'TERLAMBAT' => 'bg-[#D97706] text-white',
                    'IZIN', 'SAKIT' => 'bg-[#0A74FF] text-white',
                    default => 'bg-[#E11D48] text-white',
                };
            @endphp
            <div class="bg-white rounded-[24px] p-4 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="flex items-center shrink-0">
                        @if ($row->check_in_photo_url)
                            <button type="button" data-photo-url="{{ $row->check_in_photo_url }}" data-photo-title="Foto Absen Masuk" data-photo-caption="{{ $row->date?->format('d/m/Y') }} · {{ $row->check_in_at?->format('H:i') }} WIB" onclick="window.openGsPhotoModal('hist-photo-modal', this.dataset.photoUrl, this.dataset.photoTitle, this.dataset.photoCaption)"
                                    class="w-11 h-11 rounded-[14px] overflow-hidden border-2 border-[#059669] cursor-pointer">
                                <img src="{{ $row->check_in_photo_url }}" alt="IN" class="w-full h-full object-cover">
                            </button>
                        @else
                            <div class="w-11 h-11 rounded-[14px] bg-[#F3F6FB] text-[#0A74FF] font-extrabold text-[11px] flex items-center justify-center">IN</div>
                        @endif

                        @if ($row->check_out_photo_url)
                            <button type="button" data-photo-url="{{ $row->check_out_photo_url }}" data-photo-title="Foto Absen Pulang" data-photo-caption="{{ $row->date?->format('d/m/Y') }} · {{ $row->check_out_at?->format('H:i') }} WIB" onclick="window.openGsPhotoModal('hist-photo-modal', this.dataset.photoUrl, this.dataset.photoTitle, this.dataset.photoCaption)"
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
                <span class="px-3 py-1 rounded-full text-[10.5px] font-extrabold shrink-0 {{ $badgeCls }}">
                    {{ $row->status === 'HADIR' ? 'Tepat Waktu' : $row->status }}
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

<x-ui.photo-modal id="hist-photo-modal" default-title="Foto Presensi" />
@endsection
