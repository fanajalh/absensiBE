@extends('layouts.admin')

@section('title', 'Data Siswa PKL')
@section('page_title', 'Data Siswa')

@section('content')
    {{-- Header Card --}}
    <div class="bg-white rounded-2xl p-6 border border-slate-200/70 shadow-sm flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-blue-600">Data Siswa PKL</h2>
            <p class="text-sm text-slate-500 mt-0.5">Kelola pendaftaran, status approval, mentor, dan kehadiran hari ini</p>
        </div>
        <button onclick="document.getElementById('modalTambahSiswa').classList.remove('hidden')"
                class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-sm transition">
            + Tambah Siswa
        </button>
    </div>

    {{-- Tabs & Search --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="inline-flex bg-white p-1.5 rounded-2xl border border-slate-200/70 shadow-sm gap-1">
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
                   class="px-4 py-2 rounded-xl text-xs font-semibold transition {{ $tab === $key ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.students.index') }}" class="flex gap-2">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, email, sekolah..."
                   class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-sm w-64 focus:border-blue-500 outline-none">
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-xs font-semibold hover:bg-slate-900">Cari</button>
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm overflow-x-auto">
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
                                    <span class="px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 text-[10px] font-bold">💻 LAPTOP</span>
                                @endif
                                @if ($student->is_boarding)
                                    <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px] font-bold">🏠 KOS</span>
                                @endif
                            </div>
                        </td>
                        <td class="py-4 px-4 text-center">
                            @if ($today && $today->check_in_at)
                                <div class="inline-flex flex-col items-center">
                                    <div class="relative">
                                        @if ($today->check_in_photo_url)
                                            <img src="{{ $today->check_in_photo_url }}" alt="Selfie" class="w-11 h-11 rounded-full object-cover border-2 border-blue-500">
                                        @else
                                            <div class="w-11 h-11 rounded-full bg-emerald-100 text-emerald-700 font-bold flex items-center justify-center text-xs border-2 border-emerald-400">
                                                {{ $today->check_in_at->format('H:i') }}
                                            </div>
                                        @endif
                                        <span class="absolute -top-1 -right-2 px-1.5 py-0.5 rounded-full text-[9px] font-extrabold text-white {{ $today->check_out_at ? 'bg-emerald-600' : 'bg-blue-600' }}">
                                            {{ $today->check_out_at ? 'OUT' : 'IN' }}
                                        </span>
                                    </div>
                                    <span class="text-[10px] text-slate-500 mt-1">{{ $today->check_in_at->format('H:i') }}</span>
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
                                <div class="flex items-center gap-1.5">
                                    @if ($student->status !== 'APPROVED')
                                        <form method="POST" action="{{ route('admin.students.status', $student) }}">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="APPROVED">
                                            <button class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 text-xs font-bold">Approve</button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('admin.students.destroy', $student) }}" onsubmit="return confirm('Hapus siswa ini?')">
                                        @csrf @method('DELETE')
                                        <button class="p-1.5 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                                <form method="POST" action="{{ route('admin.students.mentor', $student) }}" class="flex items-center gap-1.5 bg-slate-50 p-1.5 rounded-xl border border-slate-200/70">
                                    @csrf @method('PATCH')
                                    <span class="text-[10px] font-bold text-slate-400 uppercase pl-1">Mentor:</span>
                                    <select name="mentor_id" class="text-xs bg-white border border-slate-200 rounded-lg px-2 py-1 max-w-[140px]">
                                        <option value="">— Pilih —</option>
                                        @foreach ($mentors as $m)
                                            <option value="{{ $m->id }}" @selected($student->mentor_id === $m->id)>{{ $m->name }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-[11px] font-bold">UBAH</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-10 text-center text-slate-400 text-sm">Belum ada data siswa PKL.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $students->links() }}</div>

    {{-- Modal Tambah Siswa --}}
    <div id="modalTambahSiswa" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-xl w-full p-6 shadow-2xl max-h-[90vh] overflow-y-auto">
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
                            <option value="">— Pilih Sekolah —</option>
                            @foreach ($schools as $sc)
                                <option value="{{ $sc->id }}">{{ $sc->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Program Keahlian</label>
                        <select name="major_id" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                            <option value="">— Pilih Jurusan —</option>
                            @foreach ($majors as $mj)
                                <option value="{{ $mj->id }}">{{ $mj->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Mentor</label>
                        <select name="mentor_id" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                            <option value="">— Pilih Mentor —</option>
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
@endsection
