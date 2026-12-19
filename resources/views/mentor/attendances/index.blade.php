@extends('layouts.admin')

@section('title', 'Absensi Siswa Bimbingan')
@section('page_title', 'Absensi Siswa Bimbingan')

@section('content')
    <div class="space-y-5">
        <section class="bg-[#0A74FF] rounded-[28px] p-5 sm:p-6 text-white flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#005EE0] text-[#C8FF3E] text-[10px] font-extrabold uppercase">Panel Mentor</span>
                <h1 class="text-2xl font-black tracking-tight mt-1">Riwayat Absensi Siswa</h1>
                <p class="text-xs sm:text-sm text-[#EAF2FF] mt-0.5">Rekap absensi masuk & pulang khusus siswa bimbingan Anda.</p>
            </div>
            <form method="GET" action="{{ route('mentor.attendances.index') }}" class="flex flex-wrap items-center gap-2 text-xs">
                <input type="date" name="date" value="{{ $date }}" class="px-3.5 py-2.5 rounded-full bg-white text-[#121316] font-semibold">
                <select name="status" class="px-3.5 py-2.5 rounded-full bg-white text-[#121316] font-semibold">
                    <option value="">Semua Status</option>
                    @foreach (['HADIR', 'TERLAMBAT', 'IZIN', 'SAKIT'] as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ $st }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-5 py-2.5 rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] font-extrabold cursor-pointer">Filter</button>
            </form>
        </section>

        <div class="bg-white rounded-[26px] overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-[#E2E8F2] text-[10.5px] font-extrabold uppercase tracking-wider text-[#475569]">
                        <th class="py-4 px-5">Tanggal</th>
                        <th class="py-4 px-4">Siswa</th>
                        <th class="py-4 px-4">Absen Masuk (IN)</th>
                        <th class="py-4 px-4">Absen Pulang (OUT)</th>
                        <th class="py-4 px-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F2]">
                    @forelse ($attendances as $row)
                        <tr class="hover:bg-[#F7F9FD] transition">
                            <td class="py-4 px-5 font-extrabold text-[#121316] whitespace-nowrap gs-tabular">{{ $row->date?->format('d/m/Y') }}</td>
                            <td class="py-4 px-4">
                                <div class="font-extrabold text-[#121316]">{{ $row->student?->user?->name }}</div>
                                <div class="text-xs text-[#475569]">{{ $row->student?->school?->name ?? '-' }}</div>
                            </td>
                            <td class="py-4 px-4">
                                @if ($row->check_in_at)
                                    <div class="flex items-center gap-3">
                                        @if ($row->check_in_photo_url)
                                            <button type="button"
                                                    onclick="openPhotoModal('{{ e($row->check_in_photo_url) }}', 'Foto Absen Masuk — {{ e($row->student?->user?->name ?? 'Siswa') }}', '{{ $row->check_in_at->format('H:i') }} WIB')"
                                                    class="w-11 h-11 rounded-[14px] overflow-hidden border-2 border-[#C8FF3E] bg-[#F3F6FB] shrink-0 cursor-pointer">
                                                <img src="{{ $row->check_in_photo_url }}" class="w-full h-full object-cover" alt="Foto Masuk">
                                            </button>
                                        @endif
                                        <div>
                                            <div class="font-extrabold text-[#121316] gs-tabular">{{ $row->check_in_at->format('H:i') }} WIB</div>
                                            <div class="text-[11px] text-[#475569]">{{ $row->check_in_distance ?? 0 }}m dari kantor</div>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-[#94A3B8]">-</span>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                @if ($row->check_out_at)
                                    <div class="flex items-center gap-3">
                                        @if ($row->check_out_photo_url)
                                            <button type="button"
                                                    onclick="openPhotoModal('{{ e($row->check_out_photo_url) }}', 'Foto Absen Pulang — {{ e($row->student?->user?->name ?? 'Siswa') }}', '{{ $row->check_out_at->format('H:i') }} WIB')"
                                                    class="w-11 h-11 rounded-[14px] overflow-hidden border-2 border-[#0A74FF] bg-[#F3F6FB] shrink-0 cursor-pointer">
                                                <img src="{{ $row->check_out_photo_url }}" class="w-full h-full object-cover" alt="Foto Pulang">
                                            </button>
                                        @endif
                                        <div>
                                            <div class="font-extrabold text-[#121316] gs-tabular">{{ $row->check_out_at->format('H:i') }} WIB</div>
                                            <div class="text-[11px] text-[#475569]">{{ $row->check_out_distance ?? 0 }}m dari kantor</div>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-[#94A3B8]">-</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center">
                                @php
                                    $badge = match($row->status) {
                                        'HADIR' => 'bg-[#C8FF3E] text-[#121316]',
                                        'TERLAMBAT' => 'bg-[#FFFBEB] text-[#D97706]',
                                        'IZIN' => 'bg-[#EAF2FF] text-[#0A74FF]',
                                        'SAKIT' => 'bg-[#FFF1F2] text-[#E11D48]',
                                        default => 'bg-[#F3F6FB] text-[#475569]',
                                    };
                                @endphp
                                <span class="px-3 py-1 rounded-full text-[10.5px] font-extrabold {{ $badge }}">{{ $row->status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-xs text-[#475569]">Belum ada data absensi siswa bimbingan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $attendances->links() }}</div>
    </div>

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
