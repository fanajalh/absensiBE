@extends('layouts.admin')

@section('title', 'Rekap Absensi')
@section('page_title', 'Rekap Absensi')

@section('content')
    <div class="bg-white rounded-2xl p-6 border border-slate-200/70 shadow-sm flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-blue-600">Rekap Absensi Siswa PKL</h2>
            <p class="text-sm text-slate-500 mt-0.5">Pantau jam masuk/pulang, foto verifikasi kamera, dan jarak GPS dari kantor</p>
        </div>
        <a href="{{ route('admin.attendances.export', request()->query()) }}" class="no-print px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-sm transition">
            ⬇️ Unduh Excel (CSV)
        </a>
    </div>

    {{-- Summary --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-sm">
            <div class="text-xs font-bold uppercase text-slate-400">Hadir Tepat Waktu</div>
            <div class="mt-1 text-2xl font-extrabold text-emerald-600">{{ $summary['hadir'] }}</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-sm">
            <div class="text-xs font-bold uppercase text-slate-400">Terlambat</div>
            <div class="mt-1 text-2xl font-extrabold text-amber-600">{{ $summary['terlambat'] }}</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-sm">
            <div class="text-xs font-bold uppercase text-slate-400">Izin / Sakit</div>
            <div class="mt-1 text-2xl font-extrabold text-blue-600">{{ $summary['izin_sakit'] }}</div>
        </div>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('admin.attendances.index') }}" class="no-print bg-white rounded-2xl p-5 border border-slate-200/70 shadow-sm grid grid-cols-1 md:grid-cols-5 gap-3 items-end">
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
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm overflow-x-auto">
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
                                <div class="flex items-center gap-2.5">
                                    @if ($row->check_in_photo_url)
                                        <a href="{{ $row->check_in_photo_url }}" target="_blank">
                                            <img src="{{ $row->check_in_photo_url }}" class="w-9 h-9 rounded-full object-cover border border-blue-300" alt="In">
                                        </a>
                                    @endif
                                    <div>
                                        <div class="font-bold text-slate-800">{{ $row->check_in_at->format('H:i') }} WIB</div>
                                        <div class="text-[11px] text-slate-400">{{ $row->check_in_distance ?? 0 }}m dari kantor</div>
                                    </div>
                                </div>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="py-4 px-4">
                            @if ($row->check_out_at)
                                <div class="flex items-center gap-2.5">
                                    @if ($row->check_out_photo_url)
                                        <a href="{{ $row->check_out_photo_url }}" target="_blank">
                                            <img src="{{ $row->check_out_photo_url }}" class="w-9 h-9 rounded-full object-cover border border-emerald-300" alt="Out">
                                        </a>
                                    @endif
                                    <div>
                                        <div class="font-bold text-slate-800">{{ $row->check_out_at->format('H:i') }} WIB</div>
                                        <div class="text-[11px] text-slate-400">{{ $row->check_out_distance ?? 0 }}m dari kantor</div>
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
                        <td colspan="6" class="py-10 text-center text-slate-400">Belum ada data absensi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $attendances->links() }}</div>
@endsection
