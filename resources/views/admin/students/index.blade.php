@extends('layouts.admin')

@section('title', 'Data Siswa PKL')
@section('page_title', 'Data Siswa')

@section('content')
    {{-- Electric Royal Blue Hero Header --}}
    <section class="bg-[#0A74FF] rounded-[28px] p-5 sm:p-6 text-white flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black tracking-tight">Data Siswa PKL</h2>
            <p class="text-xs sm:text-sm text-[#EAF2FF] mt-0.5">Kelola pendaftaran, status approval, mentor, dan kehadiran hari ini</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.alumni.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-[#005EE0] hover:bg-[#004DB8] text-white text-xs font-extrabold transition">
                <x-ui.icon name="school" class="w-4 h-4" strokeWidth="2.2" />
                <span>Rekap Alumni</span>
            </a>
            <a href="{{ route('admin.students.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-xs font-extrabold transition">
                <x-ui.icon name="plus" class="w-4 h-4" strokeWidth="2.4" />
                <span>Tambah Siswa</span>
            </a>
        </div>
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
                    <th class="py-4 px-4 text-center">Status</th>
                    <th class="py-4 px-6 text-right">Aksi & Mentor</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse ($students as $student)
                    @php
                        $initial = strtolower(substr($student->user?->name ?? 's', 0, 1));
                    @endphp
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3.5">
                                <x-ui.avatar :user="$student->user" size="w-10 h-10" rounded="rounded-xl" />
                                <div>
                                    <a href="{{ route('admin.students.show', $student) }}" class="font-bold text-slate-900 hover:text-[#0A74FF] transition">
                                        {{ $student->user?->name }}
                                    </a>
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
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-[#0A74FF] text-white text-[10px] font-bold">
                                        <x-ui.icon name="laptop" class="w-3 h-3" />
                                        <span>LAPTOP</span>
                                    </span>
                                @endif
                                <form method="POST" action="{{ route('admin.students.boarding', $student) }}" class="inline">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="is_boarding" value="{{ $student->is_boarding ? '0' : '1' }}">
                                    <button type="submit"
                                            title="Klik untuk ubah status Boarding (Kos) ↔ PP (Laju)"
                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold cursor-pointer transition {{ $student->is_boarding ? 'bg-[#121316] text-[#C8FF3E] hover:opacity-85' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                        <x-ui.icon name="home" class="w-3 h-3" />
                                        <span>{{ $student->is_boarding ? 'KOS' : 'PP' }}</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                        <td class="py-4 px-4 text-center">
                            <span class="px-3 py-1 rounded-full text-[11px] font-bold {{ $student->status === 'APPROVED' ? 'bg-[#0A74FF] text-white' : ($student->status === 'PENDING' ? 'bg-[#D97706] text-white' : 'bg-[#E11D48] text-white') }}">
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
                                            <button class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-[#059669] text-white hover:bg-[#047857] text-[11px] font-bold transition cursor-pointer">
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
                                    <a href="{{ route('admin.students.show', $student) }}"
                                       title="Lihat detail lengkap siswa"
                                       class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-[#EAF2FF] hover:bg-[#0A74FF] text-[#0A74FF] hover:text-white text-[11px] font-bold transition shrink-0">
                                        <span>Detail</span>
                                    </a>
                                    <a href="{{ route('admin.attendances.student', $student) }}"
                                       title="Lihat riwayat absensi 1 bulan"
                                       class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-[#0A74FF] hover:bg-[#005EE0] text-white text-[11px] font-bold transition shrink-0">
                                        <x-ui.icon name="calendar" class="w-3.5 h-3.5" />
                                        <span>Absensi</span>
                                    </a>
                                    <a href="{{ route('admin.students.edit', $student) }}"
                                       title="Edit data siswa"
                                       class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-[11px] font-bold transition shrink-0">
                                        <span>Edit</span>
                                    </a>
                                    <form method="POST" action="{{ route('admin.students.destroy', $student) }}" onsubmit="return confirm('Hapus siswa ini?')">
                                        @csrf @method('DELETE')
                                        <button class="p-1.5 rounded-lg bg-[#E11D48] text-white hover:bg-[#BE123C] transition cursor-pointer" title="Hapus">
                                            <x-ui.icon name="trash" class="w-4 h-4" />
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">
                            <x-ui.empty-state character="register_profile" title="Belum ada data siswa PKL" subtitle="Tambahkan siswa baru atau tunggu pendaftaran dari aplikasi mobile." size="w-28 h-28" />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $students->links() }}</div>
@endsection
