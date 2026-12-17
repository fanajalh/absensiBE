@extends('layouts.admin')

@section('title', 'Kelola Galeri')

@section('content')
    <div>
        <h1 class="text-2xl font-extrabold text-ink-950 gs-display">Kelola Galeri</h1>
        <p class="text-xs text-ink-500 mt-0.5">Dokumentasi foto kegiatan PKL dan proyek Griyasoft</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <x-ui.card class="h-fit">
            <h3 class="text-base font-bold text-ink-950 mb-4">Tambah Foto Galeri</h3>
            <form method="POST" action="{{ route('admin.galleries.store') }}" enctype="multipart/form-data" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-ink-500 mb-1">Judul *</label>
                    <input type="text" name="title" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-brand-600 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-ink-500 mb-1">Kategori</label>
                    <select name="category" class="w-full px-3.5 py-2 text-sm">
                        <option value="Kegiatan">Kegiatan</option>
                        <option value="PKL">PKL</option>
                        <option value="Workshop">Workshop</option>
                        <option value="Kantor">Kantor</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-ink-500 mb-1">Keterangan</label>
                    <textarea name="description" rows="2" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-brand-600 outline-none"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-ink-500 mb-1">File Foto</label>
                    <input type="file" name="image" accept="image/*" class="w-full text-xs text-ink-500">
                </div>
                <x-ui.button type="submit" variant="primary" class="w-full">Upload Galeri</x-ui.button>
            </form>
        </x-ui.card>

        <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4">
            @forelse ($galleries as $item)
                <x-ui.card padding="p-4" class="flex flex-col justify-between">
                    <div>
                        <div class="aspect-video rounded-2xl bg-surface-soft overflow-hidden mb-3 flex items-center justify-center text-xs text-ink-500">
                            @if ($item->image_url)
                                <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                            @else
                                <span>Tanpa Foto</span>
                            @endif
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <h4 class="font-bold text-sm text-ink-950 truncate">{{ $item->title }}</h4>
                            <x-ui.badge tone="brand">{{ $item->category }}</x-ui.badge>
                        </div>
                        <p class="text-xs text-ink-500 mt-1">{{ $item->description ?? '-' }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.galleries.destroy', $item) }}" class="mt-3 text-right" onsubmit="return confirm('Hapus foto ini?')">
                        @csrf @method('DELETE')
                        <button class="px-3 py-1 rounded-full bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-bold">Hapus</button>
                    </form>
                </x-ui.card>
            @empty
                <div class="sm:col-span-2 bg-white rounded-bento border border-slate-200/80 py-10 text-center text-ink-500 text-xs">Belum ada foto galeri.</div>
            @endforelse
        </div>
    </div>
    <div>{{ $galleries->links() }}</div>
@endsection
