@extends('layouts.admin')

@section('title', 'Kelola Produk')

@section('content')
    <section class="bg-[#0A74FF] rounded-[28px] p-5 sm:p-6 text-white flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#005EE0] text-[#C8FF3E] text-[10px] font-extrabold uppercase">Konten Website</span>
            <h1 class="text-2xl font-black tracking-tight mt-1">Kelola Produk</h1>
            <p class="text-xs sm:text-sm text-[#EAF2FF] mt-0.5">Katalog software, aplikasi, dan layanan Griyasoft</p>
        </div>
        <span class="px-4 py-2 rounded-full bg-[#C8FF3E] text-[#121316] text-xs font-extrabold gs-tabular">{{ $products->count() }} Produk</span>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
        <x-ui.card class="h-fit">
            <h3 class="text-base font-bold text-ink-950 mb-4">Tambah Produk</h3>
            <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-ink-500 mb-1">Nama Produk *</label>
                    <input type="text" name="name" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-brand-600 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-ink-500 mb-1">Kategori</label>
                    <select name="category" class="w-full px-3.5 py-2 text-sm">
                        <option value="MOBILE">MOBILE</option>
                        <option value="WEB">WEB</option>
                        <option value="API">API</option>
                        <option value="DESIGN">DESIGN</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-ink-500 mb-1">Harga (Rp)</label>
                    <input type="number" name="price" value="0" min="0" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-brand-600 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-ink-500 mb-1">Deskripsi</label>
                    <textarea name="description" rows="3" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-brand-600 outline-none"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-ink-500 mb-1">Gambar Produk</label>
                    <input type="file" name="image" accept="image/*" class="w-full text-xs text-ink-500">
                </div>
                <x-ui.button type="submit" variant="primary" class="w-full">Simpan Produk</x-ui.button>
            </form>
        </x-ui.card>

        <div class="lg:col-span-2 bg-white rounded-bento border border-slate-200/80 overflow-x-auto h-fit">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold uppercase text-slate-400">
                        <th class="py-4 px-5">Produk</th>
                        <th class="py-4 px-4">Kategori</th>
                        <th class="py-4 px-4">Harga</th>
                        <th class="py-4 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($products as $prod)
                        <tr>
                            <td class="py-3.5 px-5">
                                <div class="font-bold text-ink-950">{{ $prod->name }}</div>
                                <div class="text-xs text-ink-500">{{ $prod->description ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 px-4"><x-ui.badge tone="brand">{{ $prod->category }}</x-ui.badge></td>
                            <td class="py-3.5 px-4 font-semibold text-ink-950 gs-tabular">Rp {{ number_format($prod->price, 0, ',', '.') }}</td>
                            <td class="py-3.5 px-5 text-right">
                                <form method="POST" action="{{ route('admin.products.destroy', $prod) }}" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf @method('DELETE')
                                    <button class="px-3 py-1 rounded-full bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-bold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><x-ui.empty-state character="projects" title="Belum ada produk" subtitle="Tambahkan produk atau layanan Griyasoft." size="w-24 h-24" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div>{{ $products->links() }}</div>
@endsection
