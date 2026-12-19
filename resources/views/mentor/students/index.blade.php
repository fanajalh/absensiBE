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

        <div class="bg-white rounded-[26px] overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-[#E2E8F2] text-[10.5px] font-extrabold uppercase tracking-wider text-[#475569]">
                        <th class="py-4 px-6">Nama Siswa</th>
                        <th class="py-4 px-4">Sekolah & Jurusan</th>
                        <th class="py-4 px-4 text-center">Kehadiran Hari Ini (IN / OUT)</th>
                        <th class="py-4 px-6 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F2]">
                    @forelse ($students as $student)
                        @php
                            $today = $student->todayAttendance;
                            $initial = strtoupper(substr($student->user?->name ?? 'S', 0, 1));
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
                                @php
                                    $fallbackAvatar = str_contains(strtoupper((string) ($student->gender ?? '')), 'PEREMPUAN')
                                        ? '/images/avatars/female_1.svg'
                                        : '/images/avatars/male_1.svg';
                                @endphp
                                @if ($today && $today->check_in_at)
                                    <div class="inline-flex items-center justify-center gap-3">
                                        <div class="inline-flex flex-col items-center">
                                            <div class="relative">
                                                @if ($today->check_in_photo_url)
                                                    <button type="button"
                                                            onclick="openPhotoModal('{{ e($today->check_in_photo_url) }}', 'Foto Absen Masuk — {{ e($student->user?->name ?? 'Siswa') }}', '{{ $today->check_in_at->format('H:i') }} WIB')"
                                                            class="group block w-11 h-11 rounded-full overflow-hidden border-2 border-[#C8FF3E] bg-[#F3F6FB] cursor-pointer">
                                                        <img src="{{ $today->check_in_photo_url }}" alt="Foto Masuk" class="w-full h-full object-cover group-hover:scale-110 transition">
                                                    </button>
                                                @else
                                                    <img src="{{ $fallbackAvatar }}" alt="Belum ada foto selfie"
                                                         title="Belum ada foto selfie (data tanpa foto)"
                                                         class="w-11 h-11 rounded-full object-cover border-2 border-[#0A74FF] bg-[#EAF2FF]">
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
                                                                onclick="openPhotoModal('{{ e($today->check_out_photo_url) }}', 'Foto Absen Pulang — {{ e($student->user?->name ?? 'Siswa') }}', '{{ $today->check_out_at->format('H:i') }} WIB')"
                                                                class="group block w-11 h-11 rounded-full overflow-hidden border-2 border-[#0A74FF] bg-[#F3F6FB] cursor-pointer">
                                                            <img src="{{ $today->check_out_photo_url }}" alt="Foto Pulang" class="w-full h-full object-cover group-hover:scale-110 transition">
                                                        </button>
                                                    @else
                                                        <img src="{{ $fallbackAvatar }}" alt="Belum ada foto selfie pulang"
                                                             title="Belum ada foto selfie pulang"
                                                             class="w-11 h-11 rounded-full object-cover border-2 border-[#059669] bg-[#ECFDF5]">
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
                            <td colspan="4" class="py-10 text-center text-xs text-[#475569]">Tidak ada data siswa bimbingan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $students->links() }}</div>
    </div>

    {{-- Modal Preview Foto --}}
    <div id="photoPreviewModal" class="hidden fixed inset-0 z-50 bg-[#121316]/65 flex items-center justify-center p-4" onclick="closePhotoModal()">
        <div class="bg-white rounded-[28px] max-w-md w-full p-5 space-y-3" onclick="event.stopPropagation()">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 id="photoModalTitle" class="text-sm font-black text-[#121316]">Foto Presensi</h3>
                    <p id="photoModalMeta" class="text-xs text-[#475569] mt-0.5"></p>
                </div>
                <button type="button" onclick="closePhotoModal()" class="w-8 h-8 rounded-full bg-[#F3F6FB] text-[#121316] font-bold flex items-center justify-center cursor-pointer">&times;</button>
            </div>
            <div class="rounded-[20px] overflow-hidden bg-[#F3F6FB]">
                <img id="photoModalImg" src="" alt="Foto Presensi" class="w-full max-h-[65vh] object-contain mx-auto">
            </div>
            <div class="flex items-center justify-end gap-2">
                <a id="photoModalLink" href="#" target="_blank" class="px-4 py-2 rounded-full bg-[#EAF2FF] text-[#0A74FF] text-xs font-extrabold">Buka Tab Baru</a>
                <button type="button" onclick="closePhotoModal()" class="px-4 py-2 rounded-full bg-[#121316] text-[#C8FF3E] text-xs font-extrabold cursor-pointer">Tutup</button>
            </div>
        </div>
    </div>

    <script>
        function openPhotoModal(url, title, meta) {
            document.getElementById('photoModalImg').src = url;
            document.getElementById('photoModalTitle').textContent = title;
            document.getElementById('photoModalMeta').textContent = meta;
            document.getElementById('photoModalLink').href = url;
            document.getElementById('photoPreviewModal').classList.remove('hidden');
        }
        function closePhotoModal() {
            document.getElementById('photoPreviewModal').classList.add('hidden');
            document.getElementById('photoModalImg').src = '';
        }
    </script>
@endsection
