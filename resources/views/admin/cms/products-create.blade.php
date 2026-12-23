@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')
    <x-ui.form-page
        badge="Konten Website"
        title="Tambah Produk & Layanan"
        subtitle="Tambahkan produk software, aplikasi, atau layanan Griyasoft ke katalog website"
        :back-url="route('admin.products.index')"
        back-label="Kembali ke Kelola Produk"
    >
        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="space-y-4 text-sm">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Nama Produk *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama produk"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none font-medium">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Kategori</label>
                    <select name="category" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1]">
                        <option value="MOBILE">MOBILE</option>
                        <option value="WEB">WEB</option>
                        <option value="API">API</option>
                        <option value="DESIGN">DESIGN</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Harga (Rp)</label>
                    <input type="number" name="price" value="{{ old('price', 0) }}" min="0"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none gs-tabular">
                </div>
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Deskripsi</label>
                <textarea name="description" rows="4" placeholder="Deskripsi singkat produk..."
                          class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Gambar Produk</label>
                <input type="file" name="image" accept="image/*">
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-4 border-t border-[#E2E8F0]">
                <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 rounded-full bg-[#F1F5F9] hover:bg-[#E2E8F0] text-[#121316] text-xs font-bold transition">Batal</a>
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[#121316] hover:bg-[#0A74FF] text-[#C8FF3E] hover:text-white text-xs font-extrabold transition cursor-pointer">
                    <x-ui.icon name="plus" class="w-4 h-4" strokeWidth="2.4" />
                    <span>Simpan Produk</span>
                </button>
            </div>
        </form>
    </x-ui.form-page>
@endsection
