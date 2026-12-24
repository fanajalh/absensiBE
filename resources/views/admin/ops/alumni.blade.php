@extends('layouts.admin')

@section('title', 'Data Alumni')

@section('content')
    <section class="bg-[#0A74FF] rounded-[28px] p-5 sm:p-6 text-white flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black tracking-tight">Data Alumni PKL</h1>
            <p class="text-xs sm:text-sm text-[#EAF2FF] mt-0.5">Arsip siswa yang telah menyelesaikan program PKL (otomatis pindah saat tanggal selesai PKL lewat)</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <x-ui.excel-toolbar
                id="exportAlumniModal"
                :export-url="route('admin.alumni.export')"
            />
            <form method="POST" action="{{ route('admin.alumni.graduate') }}" class="flex flex-wrap items-center gap-2">
                @csrf
                <select name="student_id" required class="px-4 py-2.5 rounded-full bg-white text-[#121316] text-xs font-semibold">
                    <option value="">Pilih siswa aktif untuk diluluskan</option>
                    @foreach ($activeStudents as $st)
                        <option value="{{ $st->id }}">{{ $st->user?->name }} ({{ $st->school?->name ?? '-' }})</option>
                    @endforeach
                </select>
                <button type="submit" class="px-5 py-2.5 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-xs font-extrabold cursor-pointer transition">Luluskan</button>
            </form>
        </div>
    </section>

    <div class="bg-white rounded-[26px] overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-100 text-[11px] font-bold uppercase text-slate-400">
                    <th class="py-4 px-5">Alumni</th>
                    <th class="py-4 px-4">Sekolah & Jurusan</th>
                    <th class="py-4 px-4">Periode PKL</th>
                    <th class="py-4 px-4">Mentor</th>
                    <th class="py-4 px-4 text-center">Status</th>
                    <th class="py-4 px-5 text-right">Aksi</th>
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
                        <td class="py-4 px-4 text-center">
                            <x-ui.badge tone="success">ALUMNI</x-ui.badge>
                        </td>
                        <td class="py-4 px-5 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('admin.students.edit', $al) }}"
                                   class="px-3 py-1 rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-xs font-bold transition">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.alumni.activate', $al) }}" class="inline">
                                    @csrf @method('PATCH')
                                    <button class="px-3 py-1 rounded-full bg-[#059669] hover:bg-[#047857] text-white text-xs font-bold cursor-pointer transition">
                                        Aktifkan
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6"><x-ui.empty-state character="ready" title="Belum ada data alumni" subtitle="Gunakan dropdown di atas untuk meluluskan siswa aktif." size="w-28 h-28" /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $alumni->links() }}</div>
@endsection
