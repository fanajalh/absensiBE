@extends('layouts.student')

@section('title', 'Profil Siswa')

@section('content')
@php
    $gender = strtoupper((string) ($student->gender ?? ''));
    $isFemale = str_contains($gender, 'PEREMPUAN');
    $avatarUrl = $student->user?->avatar_url ?? ($isFemale ? '/avatars/female_1.svg' : '/avatars/male_1.svg');
    $statusVal = strtoupper((string) ($student->status ?? 'APPROVED'));
    $statusLabel = match($statusVal) {
        'APPROVED' => 'AKTIF',
        'COMPLETED' => 'ALUMNI',
        'REJECTED' => 'DITOLAK',
        default => 'PENDING',
    };
    $statusCls = match($statusVal) {
        'APPROVED' => 'bg-[#059669] text-white',
        'COMPLETED' => 'bg-[#121316] text-white',
        'REJECTED' => 'bg-[#E11D48] text-white',
        default => 'bg-[#D97706] text-white',
    };
@endphp

<div class="space-y-4">
    {{-- 1:1 Screenshot 5: Profil Siswa Header --}}
    <section class="bg-[#0A74FF] rounded-b-[32px] lg:rounded-[30px] px-4 sm:px-5 pt-4 pb-6 text-white">
        <div class="flex items-center gap-3 mb-4">
            <a href="{{ route('student.profile') }}"
               class="w-9 h-9 rounded-full bg-[#2183FF] hover:bg-[#338DFF] text-white flex items-center justify-center shrink-0">
                <x-ui.icon name="arrow-left" class="w-4 h-4" strokeWidth="2.4" />
            </a>
            <h1 class="text-[20px] font-black tracking-tight">Profil Siswa</h1>
        </div>

        <div class="p-4 rounded-[24px] bg-[#C8FF3E] flex items-center gap-3.5 text-[#121316]">
            <div class="relative shrink-0">
                <img data-student-avatar src="{{ $avatarUrl }}" alt="Avatar"
                     class="w-[62px] h-[62px] rounded-full border-[2.5px] border-white bg-white object-cover">
                <a href="#avatar-picker"
                   title="Ganti Avatar"
                   class="absolute -right-0.5 -bottom-0.5 w-6 h-6 rounded-full bg-[#0A74FF] border-2 border-white text-white flex items-center justify-center">
                    <x-ui.icon name="edit" class="w-3 h-3" strokeWidth="2.5" />
                </a>
            </div>
            <div class="min-w-0 flex-1 space-y-1">
                <div class="text-[16px] font-black text-[#121316] truncate">{{ $student->user?->name ?? 'Siswa PKL' }}</div>
                <div class="text-[12px] font-semibold text-[#121316] truncate">{{ $student->user?->email ?? '-' }}</div>
                <span class="inline-block px-3 py-0.5 rounded-full bg-[#121316] text-[#C8FF3E] text-[10px] font-extrabold">
                    STATUS {{ $statusLabel }}
                </span>
            </div>
        </div>
    </section>

    <div class="px-4 lg:px-0 space-y-4">
        {{-- BIODATA PKL --}}
        <div>
            <div class="px-1 pb-2 text-[11px] font-extrabold uppercase tracking-wider text-[#64748B]">Biodata PKL</div>
            <div class="bg-white rounded-[24px] p-5 divide-y divide-[#F1F5F9] text-xs">
                <div class="py-2.5 flex justify-between gap-2">
                    <span class="text-[#475569] font-semibold">Sekolah</span>
                    <span class="font-extrabold text-[#121316] text-right">{{ $student->school?->name ?? '-' }}</span>
                </div>
                <div class="py-2.5 flex justify-between gap-2">
                    <span class="text-[#475569] font-semibold">Jenis Kelamin</span>
                    <span class="font-extrabold text-[#121316] text-right">{{ $student->gender ?? '-' }}</span>
                </div>
                <div class="py-2.5 flex justify-between gap-2">
                    <span class="text-[#475569] font-semibold">Jurusan</span>
                    <span class="font-extrabold text-[#121316] text-right">{{ $student->major?->name ?? '-' }}</span>
                </div>
                <div class="py-2.5 flex justify-between gap-2">
                    <span class="text-[#475569] font-semibold">Masa PKL</span>
                    <span class="font-extrabold text-[#121316] text-right gs-tabular">
                        {{ $student->start_date?->format('d/m/Y') ?? '-' }} – {{ $student->end_date?->format('d/m/Y') ?? '-' }}
                    </span>
                </div>
                <div class="py-2.5 flex justify-between gap-2">
                    <span class="text-[#475569] font-semibold">Mentor</span>
                    <span class="font-extrabold text-[#121316] text-right">{{ $student->mentor?->name ?? 'Belum ditentukan' }}</span>
                </div>
                <div class="py-2.5 flex justify-between gap-2">
                    <span class="text-[#475569] font-semibold">Laptop</span>
                    <span class="font-extrabold text-[#0A74FF] text-right">{{ $student->has_laptop ? 'Bawa Sendiri' : 'Pinjam Kantor' }}</span>
                </div>
                <div class="py-2.5 flex justify-between gap-2">
                    <span class="text-[#475569] font-semibold">Tempat Tinggal</span>
                    <span class="font-extrabold text-[#121316] text-right">{{ $student->is_boarding ? 'Kos / Boarding' : 'Reguler / PP' }}</span>
                </div>
                <div class="py-2.5 flex justify-between gap-2">
                    <span class="text-[#475569] font-semibold">Lokasi Kantor</span>
                    <span class="font-extrabold text-[#121316] text-right">{{ $schedule?->name ?? 'Griyasoft HQ' }}</span>
                </div>
                <div class="py-2.5 flex justify-between gap-2 items-center">
                    <span class="text-[#475569] font-semibold">Status</span>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $statusCls }}">{{ $statusLabel }}</span>
                </div>
            </div>
        </div>

        {{-- Avatar Picker (Synced to Database users.avatar -> Admin, Mentor & Mobile) --}}
        <div id="avatar-picker" class="bg-white rounded-[24px] p-5 space-y-3">
            <div class="flex items-center justify-between gap-2">
                <h3 class="text-[14.5px] font-black text-[#121316]">Pilih Karakter Avatar</h3>
                <span class="text-[11px] font-bold text-[#0A74FF]">Tersinkron Otomatis</span>
            </div>
            <div class="grid grid-cols-4 gap-2.5">
                @foreach (['female_1', 'female_2', 'female_3', 'female_4', 'male_1', 'male_2', 'male_3', 'male_4'] as $av)
                    <form method="POST" action="{{ route('student.avatar.update') }}">
                        @csrf
                        <input type="hidden" name="preset" value="{{ $av }}">
                        <button type="submit"
                                class="w-full p-1.5 rounded-2xl transition cursor-pointer {{ $student->user?->avatar === $av ? 'bg-[#C8FF3E] ring-2 ring-[#121316]' : 'bg-[#F3F6FB] hover:bg-[#C8FF3E]' }}">
                            <img src="/avatars/{{ $av }}.svg" alt="{{ $av }}" class="w-full aspect-square rounded-full object-cover">
                        </button>
                    </form>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
