@extends('layouts.admin')

@section('title', 'Siswa Bimbingan')
@section('page_title', 'Siswa Bimbingan')

@section('content')
    <div class="space-y-5">
        <section class="bg-[#0A74FF] rounded-[28px] p-5 sm:p-6 text-white flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#005EE0] text-[#C8FF3E] text-[10px] font-extrabold uppercase">Panel Mentor</span>
                <h1 class="text-2xl font-black tracking-tight mt-1">Siswa Bimbingan</h1>
                <p class="text-xs sm:text-sm text-[#EAF2FF] mt-0.5">Pantau kehadiran IN & OUT harian beserta foto selfie siswa bimbingan Anda.</p>
            </div>
            <form method="GET" action="{{ route('mentor.students.index') }}" class="flex items-center gap-2">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama atau sekolah..."
                       class="px-4 py-2.5 rounded-full bg-white text-[#121316] text-xs font-semibold focus:outline-none w-52 sm:w-64">
                <button type="submit" class="px-5 py-2.5 rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-xs font-extrabold cursor-pointer transition">Cari</button>
            </form>
        </section>

        {{-- Grup 1: Siswa Aktif --}}
        <details open class="group bg-white rounded-[26px] border border-[#E2E8F0] overflow-hidden">
            <summary class="flex flex-wrap items-center justify-between gap-3 px-6 py-4 bg-[#F8FAFC] hover:bg-[#F1F5F9] border-b border-[#E2E8F0] cursor-pointer list-none select-none transition">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-[#0A74FF] text-[#C8FF3E] flex items-center justify-center shrink-0">
                        <x-ui.icon name="users" class="w-4 h-4" />
                    </span>
                    <div>
                        <h2 class="text-sm font-black text-[#121316]">Siswa Bimbingan Aktif</h2>
                        <p class="text-[11px] font-semibold text-[#64748B]">Siswa yang masih menjalani masa PKL</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 rounded-full bg-[#C8FF3E] text-[#121316] text-[11px] font-black gs-tabular">
                        {{ $activeStudents->count() }} Aktif
                    </span>
                    <span class="w-8 h-8 rounded-xl bg-white border border-[#E2E8F0] flex items-center justify-center text-[#121316] transition-transform duration-200 group-open:rotate-180">
                        <x-ui.icon name="chevron-down" class="w-4 h-4" strokeWidth="2.2" />
                    </span>
                </div>
            </summary>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-[#E2E8F2] text-[10.5px] font-extrabold uppercase tracking-wider text-[#475569]">
                            <th class="py-4 px-6">Nama Siswa</th>
                            <th class="py-4 px-4">Sekolah &amp; Jurusan</th>
                            <th class="py-4 px-4 text-center">Kehadiran Hari Ini (IN / OUT)</th>
                            <th class="py-4 px-6 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F2]">
                        @forelse ($activeStudents as $student)
                            @php
                                $today = $student->todayAttendance;
                                $initial = strtoupper(substr($student->user?->name ?? 'S', 0, 1));
                                $fallbackAvatar = str_contains(strtoupper((string) ($student->gender ?? '')), 'PEREMPUAN')
                                    ? '/images/avatars/female_1.svg'
                                    : '/images/avatars/male_1.svg';
                            @endphp
                            <tr class="hover:bg-[#F7F9FD] transition">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3.5">
                                        <div class="w-10 h-10 rounded-full bg-[#EAF2FF] text-[#0A74FF] font-black flex items-center justify-center shrink-0">
                                            {{ $initial }}
                                        </div>
                                        <div>
                                            <div class="font-extrabold text-[#121316]">{{ $student->user?->name }}</div>
                                            <div class="text-xs text-[#475569]">{{ $student->user?->email }} · {{ $student->gender }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="font-extrabold text-[#121316]">{{ $student->school?->name ?? '-' }}</div>
                                    <div class="text-[11px] font-bold text-[#0A74FF] uppercase">{{ $student->major?->name ?? '-' }}</div>
                                </td>
                                <td class="py-4 px-4 text-center">
                                    @if ($today && $today->check_in_at)
                                        <div class="inline-flex items-center justify-center gap-3">
                                            <div class="inline-flex flex-col items-center">
                                                <div class="relative">
                                                    @if ($today->check_in_photo_url)
                                                        <button type="button"
                                                                data-photo-url="{{ $today->check_in_photo_url }}"
                                                                data-photo-title="Foto Absen Masuk"
                                                                data-photo-caption="{{ $student->user?->name ?? 'Siswa' }} · {{ $today->check_in_at->format('H:i') }} WIB"
                                                                onclick="window.openGsPhotoModal('mentor-student-photo-modal', this.dataset.photoUrl, this.dataset.photoTitle, this.dataset.photoCaption)"
                                                                class="group block w-11 h-11 rounded-full overflow-hidden border-2 border-[#059669] bg-[#F3F6FB] cursor-pointer">
                                                            <img src="{{ $today->check_in_photo_url }}" alt="Foto Masuk" class="w-full h-full object-cover object-top group-hover:scale-110 transition">
                                                        </button>
                                                    @else
                                                        <img src="{{ $fallbackAvatar }}" alt="Belum ada foto selfie"
                                                             title="Belum ada foto selfie (data tanpa foto)"
                                                             class="w-11 h-11 rounded-full object-cover border-2 border-[#059669] bg-[#EAF2FF]">
                                                    @endif
                                                    <span class="absolute -top-1 -right-2 px-1.5 py-0.5 rounded-full text-[9px] font-extrabold text-[#121316] bg-[#C8FF3E] pointer-events-none">IN</span>
                                                </div>
                                                <span class="text-[10px] font-bold text-[#475569] mt-1 gs-tabular">{{ $today->check_in_at->format('H:i') }}</span>
                                            </div>

                                            @if ($today->check_out_at)
                                                <div class="inline-flex flex-col items-center">
                                                    <div class="relative">
                                                        @if ($today->check_out_photo_url)
                                                            <button type="button"
                                                                    data-photo-url="{{ $today->check_out_photo_url }}"
                                                                    data-photo-title="Foto Absen Pulang"
                                                                    data-photo-caption="{{ $student->user?->name ?? 'Siswa' }} · {{ $today->check_out_at->format('H:i') }} WIB"
                                                                    onclick="window.openGsPhotoModal('mentor-student-photo-modal', this.dataset.photoUrl, this.dataset.photoTitle, this.dataset.photoCaption)"
                                                                    class="group block w-11 h-11 rounded-full overflow-hidden border-2 border-[#0A74FF] bg-[#F3F6FB] cursor-pointer">
                                                                <img src="{{ $today->check_out_photo_url }}" alt="Foto Pulang" class="w-full h-full object-cover object-top group-hover:scale-110 transition">
                                                            </button>
                                                        @else
                                                            <img src="{{ $fallbackAvatar }}" alt="Belum ada foto selfie pulang"
                                                                 title="Belum ada foto selfie pulang"
                                                                 class="w-11 h-11 rounded-full object-cover border-2 border-[#0A74FF] bg-[#ECFDF5]">
                                                        @endif
                                                        <span class="absolute -top-1 -right-2 px-1.5 py-0.5 rounded-full text-[9px] font-extrabold text-white bg-[#0A74FF] pointer-events-none">OUT</span>
                                                    </div>
                                                    <span class="text-[10px] font-bold text-[#475569] mt-1 gs-tabular">{{ $today->check_out_at->format('H:i') }}</span>
                                                </div>
                                            @endif
                                        </div>
                                    @elseif ($today && in_array($today->status, ['IZIN', 'SAKIT']))
                                        <span class="px-3 py-1 rounded-full bg-[#FFFBEB] text-[#D97706] text-[11px] font-extrabold">{{ $today->status }}</span>
                                    @else
                                        <span class="text-xs font-semibold text-[#94A3B8]">Belum absen</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <span class="px-3 py-1 rounded-full text-[11px] font-extrabold {{ $student->status === 'APPROVED' ? 'bg-[#C8FF3E] text-[#121316]' : 'bg-[#FFFBEB] text-[#D97706]' }}">
                                        {{ $student->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-10 text-center text-xs text-[#475569]">Tidak ada siswa bimbingan aktif.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </details>

        {{-- Grup 2: Selesai / Alumni (COMPLETED) --}}
        <details @if($activeStudents->isEmpty() || $search !== '') open @endif class="group bg-white rounded-[26px] border border-[#E2E8F0] overflow-hidden">
            <summary class="flex flex-wrap items-center justify-between gap-3 px-6 py-4 bg-[#F8FAFC] hover:bg-[#F1F5F9] border-b border-[#E2E8F0] cursor-pointer list-none select-none transition">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-[#121316] text-[#C8FF3E] flex items-center justify-center shrink-0">
                        <x-ui.icon name="check" class="w-4 h-4" strokeWidth="2.4" />
                    </span>
                    <div>
                        <h2 class="text-sm font-black text-[#121316]">Siswa Selesai PKL (Alumni)</h2>
                        <p class="text-[11px] font-semibold text-[#64748B]">Arsip siswa bimbingan yang sudah berstatus COMPLETED</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 rounded-full bg-[#121316] text-[#C8FF3E] text-[11px] font-black gs-tabular">
                        {{ $completedStudents->count() }} Selesai
                    </span>
                    <span class="w-8 h-8 rounded-xl bg-white border border-[#E2E8F0] flex items-center justify-center text-[#121316] transition-transform duration-200 group-open:rotate-180">
                        <x-ui.icon name="chevron-down" class="w-4 h-4" strokeWidth="2.2" />
                    </span>
                </div>
            </summary>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-[#E2E8F2] text-[10.5px] font-extrabold uppercase tracking-wider text-[#475569]">
                            <th class="py-4 px-6">Nama Siswa</th>
                            <th class="py-4 px-4">Sekolah &amp; Jurusan</th>
                            <th class="py-4 px-4 text-center">Periode PKL</th>
                            <th class="py-4 px-6 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F2]">
                        @forelse ($completedStudents as $student)
                            @php
                                $initial = strtoupper(substr($student->user?->name ?? 'S', 0, 1));
                            @endphp
                            <tr class="hover:bg-[#F7F9FD] transition">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3.5">
                                        <div class="w-10 h-10 rounded-full bg-[#121316] text-[#C8FF3E] font-black flex items-center justify-center shrink-0">
                                            {{ $initial }}
                                        </div>
                                        <div>
                                            <div class="font-extrabold text-[#121316]">{{ $student->user?->name }}</div>
                                            <div class="text-xs text-[#475569]">{{ $student->user?->email }} · {{ $student->gender }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="font-extrabold text-[#121316]">{{ $student->school?->name ?? '-' }}</div>
                                    <div class="text-[11px] font-bold text-[#0A74FF] uppercase">{{ $student->major?->name ?? '-' }}</div>
                                </td>
                                <td class="py-4 px-4 text-center text-xs font-semibold text-[#475569] gs-tabular">
                                    {{ $student->start_date?->format('d/m/Y') ?? '-' }} – {{ $student->end_date?->format('d/m/Y') ?? '-' }}
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <span class="px-3 py-1 rounded-full text-[11px] font-extrabold bg-[#121316] text-[#C8FF3E]">
                                        COMPLETED
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-10 text-center text-xs text-[#475569]">Belum ada siswa bimbingan yang selesai PKL.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </details>
    </div>

    <x-ui.photo-modal id="mentor-student-photo-modal" default-title="Foto Presensi" />
@endsection
