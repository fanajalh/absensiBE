@extends('layouts.admin')

@section('title', 'Data Alumni')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-ink-950 gs-display">Data Alumni PKL</h1>
            <p class="text-xs text-ink-500 mt-0.5">Arsip siswa yang telah menyelesaikan program PKL di Griyasoft</p>
        </div>

        <form method="POST" action="{{ route('admin.alumni.graduate') }}" class="flex items-center gap-2">
            @csrf
            <select name="student_id" required class="px-3.5 py-2 text-xs">
                <option value="">— Pilih Siswa Aktif untuk Diluluskan —</option>
                @foreach ($activeStudents as $st)
                    <option value="{{ $st->id }}">{{ $st->user?->name }} ({{ $st->school?->name ?? '-' }})</option>
                @endforeach
            </select>
            <x-ui.button type="submit" variant="primary" size="sm">Luluskan</x-ui.button>
        </form>
    </div>

    <div class="bg-white rounded-bento border border-slate-200/80 overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-100 text-[11px] font-bold uppercase text-slate-400">
                    <th class="py-4 px-5">Alumni</th>
                    <th class="py-4 px-4">Sekolah & Jurusan</th>
                    <th class="py-4 px-4">Periode PKL</th>
                    <th class="py-4 px-4">Mentor</th>
                    <th class="py-4 px-5 text-right">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($alumni as $al)
                    <tr>
                        <td class="py-4 px-5">
                            <div class="font-bold text-ink-950">{{ $al->user?->name }}</div>
                            <div class="text-xs text-ink-500">{{ $al->user?->email }}</div>
                        </td>
                        <td class="py-4 px-4">
                            <div class="font-semibold text-ink-950">{{ $al->school?->name ?? '-' }}</div>
                            <div class="text-xs text-brand-600">{{ $al->major?->name ?? '-' }}</div>
                        </td>
                        <td class="py-4 px-4 text-xs text-ink-700">
                            {{ $al->start_date?->format('d/m/y') ?? '-' }} - {{ $al->end_date?->format('d/m/y') ?? '-' }}
                        </td>
                        <td class="py-4 px-4 text-xs text-ink-700">{{ $al->mentor?->name ?? '-' }}</td>
                        <td class="py-4 px-5 text-right">
                            <x-ui.badge tone="success">ALUMNI</x-ui.badge>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-10 text-center text-ink-500 text-xs">Belum ada data alumni. Gunakan dropdown di atas untuk meluluskan siswa aktif.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $alumni->links() }}</div>
@endsection
