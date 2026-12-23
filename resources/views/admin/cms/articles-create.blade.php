@extends('layouts.admin')

@section('title', 'Tambah Berita')

@section('content')
    <x-ui.form-page
        badge="Konten Website"
        title="Tambah Berita & Artikel"
        subtitle="Publikasikan artikel atau informasi terbaru ke halaman utama website"
        :back-url="route('admin.articles.index')"
        back-label="Kembali ke Kelola Berita"
    >
        <form method="POST" action="{{ route('admin.articles.store') }}" enctype="multipart/form-data" class="space-y-4 text-sm">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Judul Berita *</label>
                    <input type="text" name="title" value="{{ old('title') }}" required placeholder="Judul artikel"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none font-medium">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Kategori</label>
                    <select name="category" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1]">
                        <option value="Berita">Berita</option>
                        <option value="Kegiatan">Kegiatan</option>
                        <option value="Produk">Produk</option>
                        <option value="Alumni">Alumni</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Ringkasan</label>
                <textarea name="excerpt" rows="2" placeholder="Ringkasan singkat artikel"
                          class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none">{{ old('excerpt') }}</textarea>
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Isi Artikel</label>
                <textarea name="content" rows="6" placeholder="Konten lengkap berita..."
                          class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none">{{ old('content') }}</textarea>
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Gambar Cover</label>
                <input type="file" name="image" accept="image/*">
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-4 border-t border-[#E2E8F0]">
                <a href="{{ route('admin.articles.index') }}" class="px-5 py-2.5 rounded-full bg-[#F1F5F9] hover:bg-[#E2E8F0] text-[#121316] text-xs font-bold transition">Batal</a>
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[#121316] hover:bg-[#0A74FF] text-[#C8FF3E] hover:text-white text-xs font-extrabold transition cursor-pointer">
                    <x-ui.icon name="plus" class="w-4 h-4" strokeWidth="2.4" />
                    <span>Publikasikan Berita</span>
                </button>
            </div>
        </form>
    </x-ui.form-page>
@endsection
