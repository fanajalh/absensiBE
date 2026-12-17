@extends('layouts.admin')

@section('title', 'Rekap Peserta PKL')
@section('page_title', 'Rekap Data Peserta PKL')

@section('content')
    {{-- Header --}}
    <div class="bg-white rounded-2xl p-6 border border-slate-200/70 shadow-sm flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-blue-600">Rekap Peserta PKL</h2>
            <p class="text-sm text-slate-500 mt-0.5">Laporan menyeluruh data pendaftaran dan status peserta</p>
        </div>
        <div class="no-print flex items-center gap-3">
            <button onclick="window.print()" class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-sm font-semibold transition">
                🖨️ Cetak PDF
            </button>
            <a href="{{ route('admin.students.recap.export', request()->query()) }}" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-sm transition">
                ⬇️ Unduh Excel (CSV)
            </a>
        </div>
    </div>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('admin.students.recap') }}" class="no-print bg-white rounded-2xl p-5 border border-slate-200/70 shadow-sm grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
        <div>
            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Asal Sekolah</label>
            <select name="school_id" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm bg-white">
                <option value="">Semua Sekolah</option>
                @foreach ($schools as $sc)
                    <option value="{{ $sc->id }}" @selected(request('school_id') == $sc->id)>{{ $sc->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Program Keahlian</label>
            <select name="major_id" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm bg-white">
                <option value="">Semua Jurusan</option>
                @foreach ($majors as $mj)
                    <option value="{{ $mj->id }}" @selected(request('major_id') == $mj->id)>{{ $mj->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Status Peserta</label>
            <select name="status" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm bg-white">
                <option value="">Semua Status</option>
                @foreach (['APPROVED', 'PENDING', 'REJECTED', 'COMPLETED'] as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#0F1E36] hover:bg-slate-900 text-white text-sm font-semibold transition">
            Filter Data
        </button>
    </form>

    {{-- Recap Table --}}
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    <th class="py-4 px-5 w-12">No</th>
                    <th class="py-4 px-4">Peserta</th>
                    <th class="py-4 px-4">Sekolah & Jurusan</th>
                    <th class="py-4 px-4">Periode</th>
                    <th class="py-4 px-4">Mentor</th>
                    <th class="py-4 px-5 text-right">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse ($students as $i => $student)
                    <tr>
                        <td class="py-4 px-5 text-slate-400 font-semibold">{{ $i + 1 }}</td>
                        <td class="py-4 px-4">
                            <div class="font-bold text-slate-900">{{ $student->user?->name }}</div>
                            <div class="text-xs text-slate-400">{{ $student->user?->email }}</div>
                            <div class="text-[10px] font-bold mt-0.5 {{ $student->gender === 'PEREMPUAN' ? 'text-pink-500' : 'text-blue-500' }}">{{ $student->gender }}</div>
                        </td>
                        <td class="py-4 px-4">
                            <div class="font-semibold text-slate-800">{{ $student->school?->name ?? '-' }}</div>
                            <div class="text-[11px] font-semibold text-blue-600 uppercase">{{ $student->major?->name ?? '-' }}</div>
                        </td>
                        <td class="py-4 px-4">
                            @if ($student->start_date && $student->end_date)
                                <div class="font-semibold text-slate-700">{{ $student->start_date->format('d/m/y') }} - {{ $student->end_date->format('d/m/y') }}</div>
                                <div class="text-xs text-slate-400 italic">{{ $student->duration_label }}</div>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="py-4 px-4">
                            @if ($student->mentor)
                                <div class="flex items-center gap-2">
                                    <span class="w-6 h-6 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold flex items-center justify-center">{{ strtoupper(substr($student->mentor->name, 0, 1)) }}</span>
                                    <span class="font-medium text-slate-700">{{ $student->mentor->name }}</span>
                                </div>
                            @else
                                <span class="text-xs text-slate-400">Belum ditentukan</span>
                            @endif
                        </td>
                        <td class="py-4 px-5 text-right">
                            <span class="px-3 py-1 rounded-full text-[11px] font-bold {{ $student->status === 'APPROVED' ? 'bg-blue-50 text-blue-700' : 'bg-amber-50 text-amber-700' }}">
                                {{ $student->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-slate-400">Tidak ada data peserta sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
