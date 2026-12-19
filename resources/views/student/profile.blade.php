@extends('layouts.student')

@section('title', 'Setting & Profil')

@section('content')
@php
    $gender = strtoupper((string) ($student->gender ?? ''));
    $defaultAvatar = str_contains($gender, 'PEREMPUAN') ? '/images/avatars/female_1.svg' : '/images/avatars/male_1.svg';
@endphp

<div class="space-y-4">
    <section class="bg-[#0A74FF] rounded-b-[32px] lg:rounded-[30px] px-4 sm:px-5 pt-5 pb-6 text-white">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-[22px] font-black tracking-tight">Setting & Profil</h1>
            <span class="px-3 py-1 rounded-full bg-[#C8FF3E] text-[#121316] text-[10.5px] font-extrabold">{{ $student->status }}</span>
        </div>

        <div class="p-4 rounded-[24px] bg-[#2183FF] flex items-center gap-3.5">
            <img data-student-avatar src="{{ $defaultAvatar }}" alt="Avatar"
                 class="w-[56px] h-[56px] rounded-full border-[2.5px] border-[#C8FF3E] bg-white object-cover shrink-0">
            <div class="min-w-0 flex-1">
                <div class="text-[16px] font-black text-white truncate">{{ $student->user?->name }}</div>
                <div class="text-[12px] text-[#EAF2FF] truncate">{{ $student->user?->email }}</div>
                <div class="text-[11px] font-bold text-[#C8FF3E] mt-0.5 truncate">{{ $student->school?->name ?? 'Peserta PKL' }}</div>
            </div>
        </div>
    </section>

    <div class="px-4 lg:px-0 grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
        {{-- Informasi PKL & Pilih Avatar --}}
        <div class="lg:col-span-6 space-y-4">
            <div class="bg-white rounded-[24px] p-5 space-y-3">
                <h2 class="text-[15px] font-black text-[#121316]">Informasi Peserta PKL</h2>
                <div class="divide-y divide-[#E2E8F2] text-xs">
                    <div class="py-2.5 flex justify-between gap-2">
                        <span class="text-[#475569] font-semibold">Sekolah</span>
                        <span class="font-extrabold text-[#121316] text-right">{{ $student->school?->name ?? '-' }}</span>
                    </div>
                    <div class="py-2.5 flex justify-between gap-2">
                        <span class="text-[#475569] font-semibold">Program Keahlian</span>
                        <span class="font-extrabold text-[#121316] text-right">{{ $student->major?->name ?? '-' }}</span>
                    </div>
                    <div class="py-2.5 flex justify-between gap-2">
                        <span class="text-[#475569] font-semibold">Mentor Pembimbing</span>
                        <span class="font-extrabold text-[#0A74FF] text-right">{{ $student->mentor?->name ?? 'Belum ditentukan' }}</span>
                    </div>
                    <div class="py-2.5 flex justify-between gap-2">
                        <span class="text-[#475569] font-semibold">Periode PKL</span>
                        <span class="font-extrabold text-[#121316] text-right gs-tabular">
                            {{ $student->start_date?->format('d/m/Y') ?? '-' }} – {{ $student->end_date?->format('d/m/Y') ?? '-' }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Avatar Picker --}}
            <div class="bg-white rounded-[24px] p-5 space-y-3">
                <h3 class="text-[14.5px] font-black text-[#121316]">Pilih Karakter Avatar</h3>
                <div class="grid grid-cols-4 gap-2.5">
                    @foreach (['female_1', 'female_2', 'female_3', 'female_4', 'male_1', 'male_2', 'male_3', 'male_4'] as $av)
                        <button type="button" onclick="pickAvatar('/images/avatars/{{ $av }}.svg')"
                                class="p-1.5 rounded-2xl bg-[#F3F6FB] hover:bg-[#ECFFAD] border-2 border-transparent hover:border-[#121316] transition cursor-pointer">
                            <img src="/images/avatars/{{ $av }}.svg" alt="{{ $av }}" class="w-full aspect-square rounded-full object-cover">
                        </button>
                    @endforeach
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full h-[50px] rounded-full bg-[#FFF1F2] hover:bg-[#E11D48] text-[#E11D48] hover:text-white text-xs font-extrabold cursor-pointer transition">
                    Keluar dari Akun (Logout)
                </button>
            </form>
        </div>

        {{-- Kirim Testimoni --}}
        <div id="testimoni" class="lg:col-span-6 bg-white rounded-[24px] p-5 space-y-4">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 p-1.5 rounded-2xl bg-[#FFFBEB] shrink-0">
                    <img src="/images/characters/testimonial.svg" alt="Testimoni" class="w-full h-full object-contain">
                </div>
                <div>
                    <h3 class="text-[15.5px] font-black text-[#121316]">Kirim Testimoni PKL</h3>
                    <p class="text-xs text-[#475569]">Bagikan pengalaman PKL Anda di Griyasoft.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('student.testimonials.store') }}" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold text-[#475569] mb-1">Rating</label>
                    <select name="rating" class="w-full px-4 py-3 rounded-2xl bg-[#F7F9FD] text-[13px] font-bold">
                        <option value="5">★★★★★ — Sangat Baik</option>
                        <option value="4">★★★★ — Baik</option>
                        <option value="3">★★★ — Cukup</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#475569] mb-1">Kesan & Pesan *</label>
                    <textarea name="quote" rows="4" required placeholder="Ceritakan pengalaman PKL Anda..."
                              class="w-full px-4 py-3 rounded-2xl bg-[#F7F9FD] text-[13px] font-medium focus:outline-none focus:ring-2 focus:ring-[#0A74FF]"></textarea>
                </div>
                <button type="submit" class="w-full h-[50px] rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-[13.5px] font-extrabold cursor-pointer transition">
                    Kirim Testimoni
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    (function () {
        const saved = localStorage.getItem('griyasoft_student_avatar');
        if (saved) document.querySelectorAll('[data-student-avatar]').forEach(img => img.src = saved);
    })();
    function pickAvatar(path) {
        localStorage.setItem('griyasoft_student_avatar', path);
        document.querySelectorAll('[data-student-avatar]').forEach(img => img.src = path);
    }
</script>
@endsection
