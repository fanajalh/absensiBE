@extends('layouts.admin')

@section('title', 'Kelola Testimoni')

@section('content')
    <section class="bg-[#0A74FF] rounded-[28px] p-5 sm:p-6 text-white flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#005EE0] text-[#C8FF3E] text-[10px] font-extrabold uppercase">Konten Website</span>
            <h1 class="text-2xl font-black tracking-tight mt-1">Kelola Testimoni</h1>
            <p class="text-xs sm:text-sm text-[#EAF2FF] mt-0.5">Ulasan alumni PKL dan mitra sekolah</p>
        </div>
        <span class="px-4 py-2 rounded-full bg-[#C8FF3E] text-[#121316] text-xs font-extrabold gs-tabular">{{ $testimonials->count() }} Testimoni</span>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
        <x-ui.card class="h-fit">
            <h3 class="text-base font-bold text-ink-950 mb-4">Tambah Testimoni</h3>
            <form method="POST" action="{{ route('admin.testimonials.store') }}" enctype="multipart/form-data" class="space-y-3 text-sm">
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
                    <label class="block text-xs font-semibold text-ink-500 mb-1">Foto Profil (Opsional)</label>
                    <input type="file" name="photo" accept="image/*" class="w-full text-xs file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:bg-[#EAF2FF] file:text-[#0A74FF] file:font-bold">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-ink-500 mb-1">Testimoni *</label>
                    <textarea name="quote" rows="3" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-brand-600 outline-none"></textarea>
                </div>
                <x-ui.button type="submit" variant="primary" class="w-full">Simpan Testimoni</x-ui.button>
            </form>
        </x-ui.card>

        <div class="lg:col-span-2 bg-white rounded-bento border border-slate-200/80 overflow-x-auto h-fit">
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
                                <div class="flex items-center gap-3">
                                    @if ($t->photo_url)
                                        <img src="{{ $t->photo_url }}" alt="{{ $t->name }}" class="w-10 h-10 rounded-full object-cover border border-slate-200 shrink-0">
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-[#EAF2FF] text-[#0A74FF] font-extrabold text-sm flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($t->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-bold text-ink-950">{{ $t->name }}</div>
                                        <div class="text-xs text-ink-500">{{ $t->school ?? '-' }} {{ $t->major ? '· '.$t->major : '' }}</div>
                                    </div>
                                </div>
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
                        <tr><td colspan="3"><x-ui.empty-state character="testimonial" title="Belum ada testimoni" subtitle="Testimoni siswa dan alumni PKL akan tampil di sini." size="w-24 h-24" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div>{{ $testimonials->links() }}</div>
@endsection
