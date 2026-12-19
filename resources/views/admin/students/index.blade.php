@extends('layouts.admin')

@section('title', 'Data Siswa PKL')
@section('page_title', 'Data Siswa')

@section('content')
    {{-- Electric Royal Blue Hero Header --}}
    <section class="bg-[#0A74FF] rounded-[28px] p-5 sm:p-6 text-white flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#005EE0] text-[#C8FF3E] text-[10px] font-extrabold uppercase">Panel Admin</span>
            <h2 class="text-2xl font-black tracking-tight mt-1">Data Siswa PKL</h2>
            <p class="text-xs sm:text-sm text-[#EAF2FF] mt-0.5">Kelola pendaftaran, status approval, mentor, dan kehadiran hari ini</p>
        </div>
        <button onclick="document.getElementById('modalTambahSiswa').classList.remove('hidden')"
                class="px-5 py-2.5 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-xs font-extrabold transition cursor-pointer">
            + Tambah Siswa
        </button>
    </section>

    {{-- Tabs & Search --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="inline-flex bg-white p-1.5 rounded-full gap-1">
            @php
                $tabs = [
                    'all' => 'Semua Siswa',
                    'pending' => 'Menunggu Approval',
                    'need_mentor' => 'Butuh Mentor',
                    'active' => 'Aktif',
                ];
            @endphp
            @foreach ($tabs as $key => $label)
                <a href="{{ route('admin.students.index', ['tab' => $key, 'search' => $search]) }}"
                   class="px-4 py-2 rounded-full text-xs font-extrabold transition {{ $tab === $key ? 'bg-[#121316] text-[#C8FF3E]' : 'text-[#475569] hover:text-[#121316]' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.students.index') }}" class="flex gap-2">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, email, sekolah..."
                   class="px-4 py-2.5 rounded-full bg-white text-sm font-semibold w-64 focus:outline-none focus:ring-2 focus:ring-[#0A74FF]">
            <button type="submit" class="px-5 py-2.5 rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-xs font-extrabold cursor-pointer transition">Cari</button>
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-[26px] overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    <th class="py-4 px-6">Nama Siswa</th>
                    <th class="py-4 px-4">Sekolah & Jurusan</th>
                    <th class="py-4 px-4 text-center">Kehadiran Hari Ini</th>
                    <th class="py-4 px-4 text-center">Status</th>
                    <th class="py-4 px-6 text-right">Aksi & Mentor</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse ($students as $student)
                    @php
                        $today = $student->todayAttendance;
                        $initial = strtolower(substr($student->user?->name ?? 's', 0, 1));
                    @endphp
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3.5">
                                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 font-bold flex items-center justify-center shrink-0">
                                    {{ $initial }}
                                </div>
                                <div>
                                    <div class="font-bold text-slate-900">{{ $student->user?->name }}</div>
                                    <div class="text-xs text-slate-400">
                                        {{ $student->user?->email }}
                                        <span class="mx-1">·</span>
                                        <span class="font-bold {{ $student->gender === 'PEREMPUAN' ? 'text-pink-500' : 'text-blue-500' }}">{{ $student->gender }}</span>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <div class="font-bold text-slate-800">{{ $student->school?->name ?? '-' }}</div>
                            <div class="text-[11px] font-semibold text-blue-600 uppercase">{{ $student->major?->name ?? '-' }}</div>
                            <div class="flex items-center gap-1.5 mt-1.5">
                                @if ($student->has_laptop)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 text-[10px] font-bold">
                                        <x-ui.icon name="laptop" class="w-3 h-3" />
                                        <span>LAPTOP</span>
                                    </span>
                                @endif
                                @if ($student->is_boarding)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px] font-bold">
                                        <x-ui.icon name="home" class="w-3 h-3" />
                                        <span>KOS</span>
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td class="py-4 px-4 text-center">
                            @php
                                $fallbackAvatar = str_contains(strtoupper((string) ($student->gender ?? '')), 'PEREMPUAN')
                                    ? '/images/avatars/female_1.svg'
                                    : '/images/avatars/male_1.svg';
                            @endphp
                            @if ($today && $today->check_in_at)
                                <div class="inline-flex items-center justify-center gap-3">
                                    {{-- Foto & Jam Masuk (IN) --}}
                                    <div class="inline-flex flex-col items-center">
                                        <div class="relative">
                                            @if ($today->check_in_photo_url)
                                                <button type="button"
                                                        onclick="openPhotoModal('{{ e($today->check_in_photo_url) }}', 'Foto Absen Masuk — {{ e($student->user?->name ?? 'Siswa') }}', '{{ $today->check_in_at->format('H:i') }} WIB · {{ $today->check_in_distance ?? 0 }}m dari kantor')"
                                                        class="group block w-11 h-11 rounded-full overflow-hidden border-2 border-[#C8FF3E] bg-[#F3F6FB] cursor-pointer"
                                                        title="Klik untuk perbesar foto masuk">
                                                    <img src="{{ $today->check_in_photo_url }}" alt="Foto Masuk" class="w-full h-full object-cover group-hover:scale-110 transition">
                                                </button>
                                            @else
                                                <img src="{{ $fallbackAvatar }}" alt="Belum ada foto selfie"
                                                     title="Belum ada foto selfie (data tanpa foto)"
                                                     class="w-11 h-11 rounded-full object-cover border-2 border-[#0A74FF] bg-[#EAF2FF]">
                                            @endif
                                            <span class="absolute -top-1 -right-2 px-1.5 py-0.5 rounded-full text-[9px] font-extrabold text-white bg-[#0A74FF] pointer-events-none">
                                                IN
                                            </span>
                                        </div>
                                        <span class="text-[10px] font-bold text-[#475569] mt-1 gs-tabular">{{ $today->check_in_at->format('H:i') }}</span>
                                    </div>

                                    {{-- Foto & Jam Pulang (OUT) --}}
                                    @if ($today->check_out_at)
                                        <div class="inline-flex flex-col items-center">
                                            <div class="relative">
                                                @if ($today->check_out_photo_url)
                                                    <button type="button"
                                                            onclick="openPhotoModal('{{ e($today->check_out_photo_url) }}', 'Foto Absen Pulang — {{ e($student->user?->name ?? 'Siswa') }}', '{{ $today->check_out_at->format('H:i') }} WIB · {{ $today->check_out_distance ?? 0 }}m dari kantor')"
                                                            class="group block w-11 h-11 rounded-full overflow-hidden border-2 border-[#C8FF3E] bg-[#F3F6FB] cursor-pointer"
                                                            title="Klik untuk perbesar foto pulang">
                                                        <img src="{{ $today->check_out_photo_url }}" alt="Foto Pulang" class="w-full h-full object-cover group-hover:scale-110 transition">
                                                    </button>
                                                @else
                                                    <img src="{{ $fallbackAvatar }}" alt="Belum ada foto selfie pulang"
                                                         title="Belum ada foto selfie pulang"
                                                         class="w-11 h-11 rounded-full object-cover border-2 border-[#059669] bg-[#ECFDF5]">
                                                @endif
                                                <span class="absolute -top-1 -right-2 px-1.5 py-0.5 rounded-full text-[9px] font-extrabold text-[#121316] bg-[#C8FF3E] pointer-events-none">
                                                    OUT
                                                </span>
                                            </div>
                                            <span class="text-[10px] font-bold text-[#475569] mt-1 gs-tabular">{{ $today->check_out_at->format('H:i') }}</span>
                                        </div>
                                    @endif
                                </div>
                            @elseif ($today && in_array($today->status, ['IZIN', 'SAKIT']))
                                <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-[11px] font-bold">{{ $today->status }}</span>
                            @else
                                <span class="text-xs text-slate-400">Belum absen</span>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-center">
                            <span class="px-3 py-1 rounded-full text-[11px] font-bold {{ $student->status === 'APPROVED' ? 'bg-blue-50 text-blue-700' : ($student->status === 'PENDING' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700') }}">
                                {{ $student->status }}
                            </span>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex flex-col items-end gap-2">
                                <div class="flex items-center justify-end gap-2 w-full">
                                    @if ($student->status !== 'APPROVED')
                                        <form method="POST" action="{{ route('admin.students.status', $student) }}">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="APPROVED">
                                            <button class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 hover:bg-emerald-100 text-[11px] font-bold transition cursor-pointer">
                                                <x-ui.icon name="check" class="w-3.5 h-3.5" strokeWidth="2.4" />
                                                <span>Approve</span>
                                            </button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('admin.students.mentor', $student) }}" class="inline-flex items-center gap-1.5 bg-[#F8F9FC] px-2 py-1 rounded-xl border border-slate-200/80">
                                        @csrf @method('PATCH')
                                        <select name="mentor_id" aria-label="Pilih mentor"
                                                class="text-xs font-medium text-ink-800 bg-transparent border-0 focus:outline-none w-36 truncate cursor-pointer">
                                            <option value="">Pilih mentor</option>
                                            @foreach ($mentors as $m)
                                                <option value="{{ $m->id }}" @selected($student->mentor_id === $m->id)>{{ $m->name }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-[11px] font-bold shrink-0 transition cursor-pointer">Ubah</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.students.destroy', $student) }}" onsubmit="return confirm('Hapus siswa ini?')">
                                        @csrf @method('DELETE')
                                        <button class="p-1.5 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 transition cursor-pointer" title="Hapus">
                                            <x-ui.icon name="trash" class="w-4 h-4" />
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <x-ui.empty-state character="register_profile" title="Belum ada data siswa PKL" subtitle="Tambahkan siswa baru atau tunggu pendaftaran dari aplikasi mobile." size="w-28 h-28" />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $students->links() }}</div>

    {{-- Modal Tambah Siswa --}}
    <div id="modalTambahSiswa" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-xl w-full p-6 shadow-lg max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-slate-900">Tambah Siswa PKL</h3>
                <button onclick="document.getElementById('modalTambahSiswa').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 text-xl font-bold">&times;</button>
            </div>
            <form method="POST" action="{{ route('admin.students.store') }}" class="space-y-3 text-sm">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap *</label>
                        <input type="text" name="name" required class="w-full px-3 py-2 rounded-xl border border-slate-200">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Email (Login App) *</label>
                        <input type="email" name="email" required class="w-full px-3 py-2 rounded-xl border border-slate-200">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Password *</label>
                        <input type="password" name="password" value="password123" required class="w-full px-3 py-2 rounded-xl border border-slate-200">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Gender *</label>
                        <select name="gender" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                            <option value="LAKI-LAKI">LAKI-LAKI</option>
                            <option value="PEREMPUAN">PEREMPUAN</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Asal Sekolah</label>
                        <select name="school_id" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                            <option value="">Pilih sekolah</option>
                            @foreach ($schools as $sc)
                                <option value="{{ $sc->id }}">{{ $sc->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Program Keahlian</label>
                        <select name="major_id" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                            <option value="">Pilih jurusan</option>
                            @foreach ($majors as $mj)
                                <option value="{{ $mj->id }}">{{ $mj->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Mentor</label>
                        <select name="mentor_id" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                            <option value="">Pilih mentor</option>
                            @foreach ($mentors as $mt)
                                <option value="{{ $mt->id }}">{{ $mt->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
                        <select name="status" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                            <option value="APPROVED">APPROVED</option>
                            <option value="PENDING">PENDING</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Mulai</label>
                        <input type="date" name="start_date" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Selesai</label>
                        <input type="date" name="end_date" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                    </div>
                </div>
                <div class="flex items-center gap-6 pt-2">
                    <label class="flex items-center gap-2 text-xs font-semibold text-slate-700">
                        <input type="checkbox" name="has_laptop" value="1" checked class="rounded"> Bawa Laptop
                    </label>
                    <label class="flex items-center gap-2 text-xs font-semibold text-slate-700">
                        <input type="checkbox" name="is_boarding" value="1" class="rounded"> Tinggal di Kos
                    </label>
                </div>
                <div class="flex justify-end gap-2 pt-4 border-t border-slate-100">
                    <button type="button" onclick="document.getElementById('modalTambahSiswa').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-semibold">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold">Simpan Siswa</button>
                </div>
            </form>
        </div>
    </div>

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
                <a id="photoModalLink" href="#" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-brand-50 hover:bg-brand-100 text-brand-700 text-xs font-bold transition">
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
    </script>
@endsection
