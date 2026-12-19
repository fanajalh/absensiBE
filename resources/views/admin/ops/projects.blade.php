@extends('layouts.admin')

@section('title', 'Data Proyek')

@section('content')
    <section class="bg-[#0A74FF] rounded-[28px] p-5 sm:p-6 text-white flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#005EE0] text-[#C8FF3E] text-[10px] font-extrabold uppercase">Operasional & Kas</span>
            <h1 class="text-2xl font-black tracking-tight mt-1">Data Proyek</h1>
            <p class="text-xs sm:text-sm text-[#EAF2FF] mt-0.5">Kelola proyek internal, klien, dan tugas produksi tim PKL</p>
        </div>
        <span class="px-4 py-2 rounded-full bg-[#C8FF3E] text-[#121316] text-xs font-extrabold gs-tabular">
            {{ $projects->count() }} Proyek
        </span>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
        <x-ui.card class="h-fit">
            <h3 class="text-base font-bold text-ink-950 mb-4">Tambah Proyek</h3>
            <form method="POST" action="{{ route('admin.projects.store') }}" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-ink-500 mb-1">Nama Proyek *</label>
                    <input type="text" name="name" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-brand-600 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-ink-500 mb-1">Klien / Instansi</label>
                    <input type="text" name="client" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-brand-600 outline-none">
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-xs font-semibold text-ink-500 mb-1">Kategori</label>
                        <select name="category" class="w-full px-3 py-2 text-sm">
                            <option value="Web App">Web App</option>
                            <option value="Mobile Flutter">Mobile Flutter</option>
                            <option value="UI/UX Design">UI/UX Design</option>
                            <option value="Content">Content</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink-500 mb-1">Status</label>
                        <select name="status" class="w-full px-3 py-2 text-sm">
                            <option value="PLANNING">PLANNING</option>
                            <option value="ONGOING" selected>ONGOING</option>
                            <option value="COMPLETED">COMPLETED</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-xs font-semibold text-ink-500 mb-1">Mulai</label>
                        <input type="date" name="start_date" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink-500 mb-1">Deadline</label>
                        <input type="date" name="due_date" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                    </div>
                </div>
                <x-ui.button type="submit" variant="primary" class="w-full">Simpan Proyek</x-ui.button>
            </form>
        </x-ui.card>

        <div class="lg:col-span-2 bg-white rounded-bento border border-slate-200/80 overflow-x-auto h-fit">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold uppercase text-slate-400">
                        <th class="py-4 px-5">Proyek</th>
                        <th class="py-4 px-4">Deadline</th>
                        <th class="py-4 px-4">Status</th>
                        <th class="py-4 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($projects as $pr)
                        <tr>
                            <td class="py-4 px-5">
                                <div class="font-bold text-ink-950">{{ $pr->name }}</div>
                                <div class="text-xs text-ink-500">{{ $pr->client ?? 'Internal' }} · {{ $pr->category }}</div>
                            </td>
                            <td class="py-4 px-4 text-xs font-semibold text-ink-700">{{ $pr->due_date?->format('d/m/Y') ?? '-' }}</td>
                            <td class="py-4 px-4">
                                <form method="POST" action="{{ route('admin.projects.status', $pr) }}" class="inline-flex items-center gap-1.5">
                                    @csrf @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="px-2.5 py-1 text-xs">
                                        @foreach (['PLANNING', 'ONGOING', 'COMPLETED'] as $st)
                                            <option value="{{ $st }}" @selected($pr->status === $st)>{{ $st }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="py-4 px-5 text-right">
                                <form method="POST" action="{{ route('admin.projects.destroy', $pr) }}" onsubmit="return confirm('Hapus proyek ini?')">
                                    @csrf @method('DELETE')
                                    <button class="px-3 py-1 rounded-full bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-bold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><x-ui.empty-state character="projects" title="Belum ada data proyek" subtitle="Proyek PKL yang ditambahkan admin atau siswa akan tampil di sini." size="w-24 h-24" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div>{{ $projects->links() }}</div>
@endsection
