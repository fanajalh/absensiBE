@extends('layouts.admin')

@section('title', 'Edit Foto Galeri')

@section('content')
    <x-ui.form-page
        title="Edit Foto Galeri"
        subtitle="Perbarui judul, kategori, keterangan, atau ganti foto dokumentasi"
        :back-url="route('admin.galleries.index')"
        back-label="Kembali ke Kelola Galeri"
    >
        <form method="POST" action="{{ route('admin.galleries.update', $gallery) }}" enctype="multipart/form-data" class="space-y-4 text-sm">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Judul *</label>
                    <input type="text" name="title" value="{{ old('title', $gallery->title) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none font-medium">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Kategori</label>
                    <select name="category" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1]">
                        @foreach (['Kegiatan', 'PKL', 'Workshop', 'Kantor'] as $cat)
                            <option value="{{ $cat }}" @selected(old('category', $gallery->category) === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Keterangan</label>
                <textarea name="description" rows="3" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none">{{ old('description', $gallery->description) }}</textarea>
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Ganti File Foto (Opsional)</label>
                <input type="file" name="image" accept="image/*">
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-4 border-t border-[#E2E8F0]">
                <a href="{{ route('admin.galleries.index') }}" class="px-5 py-2.5 rounded-full bg-[#F1F5F9] hover:bg-[#E2E8F0] text-[#121316] text-xs font-bold transition">Batal</a>
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[#121316] hover:bg-[#0A74FF] text-[#C8FF3E] hover:text-white text-xs font-extrabold transition cursor-pointer">
                    <x-ui.icon name="check" class="w-4 h-4" strokeWidth="2.4" />
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </x-ui.form-page>
@endsection
