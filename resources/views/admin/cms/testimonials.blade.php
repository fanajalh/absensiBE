@extends('layouts.admin')

@section('title', 'Kelola Testimoni')

@section('content')
    <div>
        <h1 class="text-2xl font-extrabold text-ink-950 gs-display">Kelola Testimoni</h1>
        <p class="text-xs text-ink-500 mt-0.5">Ulasan alumni PKL dan mitra sekolah</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <x-ui.card class="h-fit">
            <h3 class="text-base font-bold text-ink-950 mb-4">Tambah Testimoni</h3>
            <form method="POST" action="{{ route('admin.testimonials.store') }}" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-ink-500 mb-1">Nama Alumni *</label>
                    <input type="text" name="name" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-brand-600 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-ink-500 mb-1">Sekolah</label>
                    <input type="text" name="school" placeholder="SMKN 1 Pejawaran" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-brand-600 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-ink-500 mb-1">Jurusan</label>
                    <input type="text" name="major" placeholder="PPLG" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-brand-600 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-ink-500 mb-1">Rating</label>
                    <select name="rating" class="w-full px-3.5 py-2 text-sm">
                        <option value="5">5 Bintang</option>
                        <option value="4">4 Bintang</option>
                        <option value="3">3 Bintang</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-ink-500 mb-1">Testimoni *</label>
                    <textarea name="quote" rows="3" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-brand-600 outline-none"></textarea>
                </div>
                <x-ui.button type="submit" variant="primary" class="w-full">Simpan Testimoni</x-ui.button>
            </form>
        </x-ui.card>

        <div class="lg:col-span-2 bg-white rounded-bento border border-slate-200/80 overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold uppercase text-slate-400">
                        <th class="py-4 px-5">Alumni</th>
                        <th class="py-4 px-4">Testimoni</th>
                        <th class="py-4 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($testimonials as $t)
                        <tr>
                            <td class="py-4 px-5 whitespace-nowrap">
                                <div class="font-bold text-ink-950">{{ $t->name }}</div>
                                <div class="text-xs text-ink-500">{{ $t->school ?? '-' }} {{ $t->major ? '· '.$t->major : '' }}</div>
                            </td>
                            <td class="py-4 px-4 text-xs text-ink-700">"{{ $t->quote }}"</td>
                            <td class="py-4 px-5 text-right">
                                <form method="POST" action="{{ route('admin.testimonials.destroy', $t) }}" onsubmit="return confirm('Hapus testimoni?')">
                                    @csrf @method('DELETE')
                                    <button class="px-3 py-1 rounded-full bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-bold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-8 text-center text-ink-500 text-xs">Belum ada testimoni.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div>{{ $testimonials->links() }}</div>
@endsection
