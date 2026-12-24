@extends('layouts.admin')

@section('title', 'Rekap Absensi')
@section('page_title', 'Rekap Absensi')

@section('content')
    <x-ui.page-hero
        badge="Panel Admin"
        title="Rekap Absensi Siswa PKL"
        subtitle="Pantau riwayat kehadiran siswa dan unduh rekap bulanan dalam satu panel"
    >
        <x-slot:actions>
            <a href="{{ route('admin.attendances.export', request()->query()) }}" class="no-print inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-xs font-extrabold transition">
                <x-ui.icon name="download" class="w-4 h-4" />
                <span>Unduh Excel (CSV)</span>
            </a>
        </x-slot:actions>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <x-ui.kpi-tile label="Hadir Tepat Waktu" :value="$summary['hadir']" tone="lime" />
            <x-ui.kpi-tile label="Terlambat" :value="$summary['terlambat']" tone="white" value-color="text-[#D97706]" />
            <x-ui.kpi-tile label="Izin / Sakit" :value="$summary['izin_sakit']" tone="dark" />
        </div>
    </x-ui.page-hero>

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
                    <th class="py-4 px-5">Siswa</th>
                    <th class="py-4 px-4">Terakhir Absen</th>
                    <th class="py-4 px-4 text-center">Status Terbaru</th>
                    <th class="py-4 px-4">Catatan</th>
                    <th class="py-4 px-5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse ($attendances as $row)
                    <tr class="hover:bg-[#F8FAFC] transition">
                        <td class="py-4 px-5">
                            <div class="flex items-center gap-3 min-w-0">
                                <x-ui.avatar :user="$row->student?->user" size="w-9 h-9" rounded="rounded-full" />
                                <div class="min-w-0">
                                    <div class="font-bold text-slate-900 truncate">{{ $row->student?->user?->name }}</div>
                                    <div class="text-xs text-slate-400 truncate">{{ $row->student?->school?->name ?? '-' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4 whitespace-nowrap">
                            <div class="font-bold text-slate-800 gs-tabular">{{ $row->date?->format('d/m/Y') }}</div>
                            @if ($row->check_in_at || $row->check_out_at)
                                <div class="text-[11px] font-semibold text-slate-400 gs-tabular">
                                    {{ $row->check_in_at?->format('H:i') ?? '--:--' }} – {{ $row->check_out_at?->format('H:i') ?? '--:--' }} WIB
                                </div>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-center">
                            @php
                                $badge = match($row->status) {
                                    'HADIR' => 'bg-[#059669] text-white',
                                    'TERLAMBAT' => 'bg-[#D97706] text-white',
                                    'IZIN', 'SAKIT' => 'bg-[#0A74FF] text-white',
                                    default => 'bg-[#E11D48] text-white',
                                };
                            @endphp
                            <span class="px-3 py-1 rounded-full text-[11px] font-bold {{ $badge }}">{{ $row->status }}</span>
                        </td>
                        <td class="py-4 px-4 text-xs text-slate-500 max-w-xs truncate">{{ $row->notes ?? '-' }}</td>
                        <td class="py-4 px-5 text-right whitespace-nowrap">
                            @if ($row->student)
                                <a href="{{ route('admin.attendances.student', ['student' => $row->student, 'month' => $month ?: now()->format('Y-m')]) }}"
                                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#0A74FF] hover:bg-[#005EE0] text-white text-xs font-extrabold transition">
                                    <x-ui.icon name="calendar" class="w-3.5 h-3.5" />
                                    <span>Riwayat 1 Bulan</span>
                                </a>
                            @else
                                <span class="text-slate-300">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <x-ui.empty-state character="selfie" title="Belum ada data absensi" subtitle="Data check-in dan check-out siswa akan muncul di sini." size="w-28 h-28" />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $attendances->links() }}</div>
@endsection
