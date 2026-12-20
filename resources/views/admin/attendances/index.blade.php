@extends('layouts.admin')

@section('title', 'Rekap Absensi')
@section('page_title', 'Rekap Absensi')

@section('content')
    <section class="bg-[#0A74FF] rounded-[28px] p-5 sm:p-6 text-white space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#005EE0] text-[#C8FF3E] text-[10px] font-extrabold uppercase">Panel Admin</span>
                <h2 class="text-2xl font-black tracking-tight mt-1">Rekap Absensi Siswa PKL</h2>
                <p class="text-xs sm:text-sm text-[#EAF2FF] mt-0.5">Pantau jam masuk/pulang, foto verifikasi kamera, dan jarak GPS dari kantor</p>
            </div>
            <a href="{{ route('admin.attendances.export', request()->query()) }}" class="no-print inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-xs font-extrabold transition">
                <x-ui.icon name="download" class="w-4 h-4" />
                <span>Unduh Excel (CSV)</span>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="bg-[#C8FF3E] text-[#121316] rounded-[22px] p-4">
                <div class="text-[11px] font-extrabold uppercase opacity-75">Hadir Tepat Waktu</div>
                <div class="mt-1 text-3xl font-black gs-tabular">{{ $summary['hadir'] }}</div>
            </div>
            <div class="bg-white text-[#121316] rounded-[22px] p-4">
                <div class="text-[11px] font-extrabold uppercase text-[#475569]">Terlambat</div>
                <div class="mt-1 text-3xl font-black text-[#D97706] gs-tabular">{{ $summary['terlambat'] }}</div>
            </div>
            <div class="bg-[#121316] text-white rounded-[22px] p-4">
                <div class="text-[11px] font-extrabold uppercase text-white/60">Izin / Sakit</div>
                <div class="mt-1 text-3xl font-black text-[#C8FF3E] gs-tabular">{{ $summary['izin_sakit'] }}</div>
            </div>
        </div>
    </section>

    {{-- Filter --}}
    <form method="GET" action="{{ route('admin.attendances.index') }}" class="no-print bg-white rounded-[24px] p-5 grid grid-cols-1 md:grid-cols-5 gap-3 items-end">
        <div>
            <label class="block text-[11px] font-bold uppercase text-slate-400 mb-1">Bulan</label>
            <input type="month" name="month" value="{{ $month }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm">
        </div>
        <div>
            <label class="block text-[11px] font-bold uppercase text-slate-400 mb-1">Atau Tanggal Spesifik</label>
            <input type="date" name="date" value="{{ $date }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm">
        </div>
        <div>
            <label class="block text-[11px] font-bold uppercase text-slate-400 mb-1">Siswa</label>
            <select name="student_id" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm bg-white">
                <option value="">Semua Siswa</option>
                @foreach ($students as $st)
                    <option value="{{ $st->id }}" @selected($studentId == $st->id)>{{ $st->user?->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-bold uppercase text-slate-400 mb-1">Status</label>
            <select name="status" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm bg-white">
                <option value="">Semua Status</option>
                @foreach (['HADIR', 'TERLAMBAT', 'IZIN', 'SAKIT', 'ALPHA'] as $s)
                    <option value="{{ $s }}" @selected($status === $s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="py-2.5 px-4 rounded-xl bg-[#0F1E36] text-white text-sm font-semibold hover:bg-slate-900">Filter</button>
    </form>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-slate-200/70 overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    <th class="py-4 px-5">Tanggal</th>
                    <th class="py-4 px-4">Siswa</th>
                    <th class="py-4 px-4">Absen Masuk</th>
                    <th class="py-4 px-4">Absen Pulang</th>
                    <th class="py-4 px-4 text-center">Status</th>
                    <th class="py-4 px-5">Catatan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse ($attendances as $row)
                    <tr>
                        <td class="py-4 px-5 font-semibold text-slate-700 whitespace-nowrap">{{ $row->date?->format('d/m/Y') }}</td>
                        <td class="py-4 px-4">
                            <div class="font-bold text-slate-900">{{ $row->student?->user?->name }}</div>
                            <div class="text-xs text-slate-400">{{ $row->student?->school?->name ?? '-' }}</div>
                        </td>
                        <td class="py-4 px-4">
                            @if ($row->check_in_at)
                                <div class="flex items-center gap-3">
                                    @if ($row->check_in_photo_url)
                                        <button type="button"
                                                data-photo-trigger="1"
                                                data-photo-url="{{ $row->check_in_photo_url }}"
                                                data-photo-title="Foto Absen Masuk — {{ $row->student?->user?->name ?? 'Siswa' }}"
                                                data-photo-meta="{{ $row->check_in_at->format('H:i') }} WIB · {{ $row->check_in_distance ?? 0 }}m dari kantor"
                                                class="group relative w-11 h-11 rounded-xl overflow-hidden border border-blue-200 bg-slate-100 shrink-0 cursor-pointer"
                                                title="Klik untuk perbesar foto masuk">
                                            <img src="{{ $row->check_in_photo_url }}" class="w-full h-full object-cover group-hover:scale-110 transition" alt="Foto Masuk">
                                        </button>
                                    @else
                                        <div class="w-11 h-11 rounded-xl bg-slate-100 border border-slate-200/80 text-slate-400 flex items-center justify-center shrink-0" title="Tidak ada foto masuk">
                                            <x-ui.icon name="image" class="w-4 h-4" />
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-bold text-slate-800">{{ $row->check_in_at->format('H:i') }} WIB</div>
                                        <div class="text-[11px] text-slate-400">{{ $row->check_in_distance ?? 0 }}m dari kantor</div>
                                        @if ($row->check_in_photo_url)
                                            <button type="button"
                                                    data-photo-trigger="1"
                                                    data-photo-url="{{ $row->check_in_photo_url }}"
                                                    data-photo-title="Foto Absen Masuk — {{ $row->student?->user?->name ?? 'Siswa' }}"
                                                    data-photo-meta="{{ $row->check_in_at->format('H:i') }} WIB · {{ $row->check_in_distance ?? 0 }}m dari kantor"
                                                    class="text-[11px] font-bold text-brand-600 hover:underline cursor-pointer">
                                                Lihat Foto Masuk
                                            </button>
                                        @else
                                            <span class="text-[10px] text-slate-400">Tanpa foto</span>
                                        @endif
                                    </div>
                                </div>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="py-4 px-4">
                            @if ($row->check_out_at)
                                <div class="flex items-center gap-3">
                                    @if ($row->check_out_photo_url)
                                        <button type="button"
                                                data-photo-trigger="1"
                                                data-photo-url="{{ $row->check_out_photo_url }}"
                                                data-photo-title="Foto Absen Pulang — {{ $row->student?->user?->name ?? 'Siswa' }}"
                                                data-photo-meta="{{ $row->check_out_at->format('H:i') }} WIB · {{ $row->check_out_distance ?? 0 }}m dari kantor"
                                                class="group relative w-11 h-11 rounded-xl overflow-hidden border border-emerald-200 bg-slate-100 shrink-0 cursor-pointer"
                                                title="Klik untuk perbesar foto pulang">
                                            <img src="{{ $row->check_out_photo_url }}" class="w-full h-full object-cover group-hover:scale-110 transition" alt="Foto Pulang">
                                        </button>
                                    @else
                                        <div class="w-11 h-11 rounded-xl bg-slate-100 border border-slate-200/80 text-slate-400 flex items-center justify-center shrink-0" title="Tidak ada foto pulang">
                                            <x-ui.icon name="image" class="w-4 h-4" />
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-bold text-slate-800">{{ $row->check_out_at->format('H:i') }} WIB</div>
                                        <div class="text-[11px] text-slate-400">{{ $row->check_out_distance ?? 0 }}m dari kantor</div>
                                        @if ($row->check_out_photo_url)
                                            <button type="button"
                                                    data-photo-trigger="1"
                                                    data-photo-url="{{ $row->check_out_photo_url }}"
                                                    data-photo-title="Foto Absen Pulang — {{ $row->student?->user?->name ?? 'Siswa' }}"
                                                    data-photo-meta="{{ $row->check_out_at->format('H:i') }} WIB · {{ $row->check_out_distance ?? 0 }}m dari kantor"
                                                    class="text-[11px] font-bold text-emerald-600 hover:underline cursor-pointer">
                                                Lihat Foto Pulang
                                            </button>
                                        @else
                                            <span class="text-[10px] text-slate-400">Tanpa foto</span>
                                        @endif
                                    </div>
                                </div>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-center">
                            @php
                                $badge = match($row->status) {
                                    'HADIR' => 'bg-emerald-50 text-emerald-700',
                                    'TERLAMBAT' => 'bg-amber-50 text-amber-700',
                                    'IZIN', 'SAKIT' => 'bg-blue-50 text-blue-700',
                                    default => 'bg-rose-50 text-rose-700',
                                };
                            @endphp
                            <span class="px-3 py-1 rounded-full text-[11px] font-bold {{ $badge }}">{{ $row->status }}</span>
                        </td>
                        <td class="py-4 px-5 text-xs text-slate-500 max-w-xs truncate">{{ $row->notes ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <x-ui.empty-state character="selfie" title="Belum ada data absensi" subtitle="Data check-in dan check-out siswa akan muncul di sini." size="w-28 h-28" />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $attendances->links() }}</div>

    {{-- Modal Preview Foto Masuk / Pulang --}}
    <div id="photoPreviewModal" class="hidden fixed inset-0 z-50 bg-slate-900/65 backdrop-blur-sm flex items-center justify-center p-4" onclick="closePhotoModal()">
        <div class="bg-white rounded-[24px] max-w-md w-full p-5 shadow-lg space-y-3" onclick="event.stopPropagation()">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 id="photoModalTitle" class="text-sm font-extrabold text-ink-950">Foto Presensi</h3>
                    <p id="photoModalMeta" class="text-xs text-ink-500 mt-0.5"></p>
                </div>
                <button type="button" onclick="closePhotoModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-ink-700 font-bold flex items-center justify-center cursor-pointer">&times;</button>
            </div>
            <div class="rounded-2xl overflow-hidden bg-slate-100 border border-slate-200/80">
                <img id="photoModalImg" src="" alt="Foto Presensi" class="w-full max-h-[65vh] object-contain mx-auto">
            </div>
            <div class="flex items-center justify-end gap-2">
                <a id="photoModalLink" href="#" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-brand-50 hover:bg-brand-100 text-brand-700 text-xs font-bold transition">
                    <span>Buka Tab Baru</span>
                    <x-ui.icon name="arrow-up-right" class="w-3.5 h-3.5" />
                </a>
                <button type="button" onclick="closePhotoModal()" class="px-4 py-2 rounded-full bg-ink-950 text-white text-xs font-bold cursor-pointer">Tutup</button>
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
        document.addEventListener('click', function (e) {
            const trigger = e.target.closest('[data-photo-trigger="1"]');
            if (!trigger) return;
            openPhotoModal(
                trigger.dataset.photoUrl || '',
                trigger.dataset.photoTitle || 'Foto Presensi',
                trigger.dataset.photoMeta || ''
            );
        });
    </script>
@endsection
