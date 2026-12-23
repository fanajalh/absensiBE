@extends('layouts.admin')

@section('title', 'Kelola Galeri')

@section('content')
    <div class="space-y-5">
        <x-ui.page-hero
            badge="Konten Website"
            title="Kelola Galeri"
            subtitle="Dokumentasi foto kegiatan PKL dan proyek Griyasoft"
        >
            <x-slot:actions>
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#005EE0] text-white text-xs font-extrabold gs-tabular">
                    {{ $galleries->total() }} Foto
                </span>
                <a href="{{ route('admin.galleries.create') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-xs font-extrabold transition">
                    <x-ui.icon name="plus" class="w-4 h-4" strokeWidth="2.4" />
                    <span>Tambah Foto Galeri</span>
                </a>
            </x-slot:actions>
        </x-ui.page-hero>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse ($galleries as $item)
                <x-ui.card padding="p-4" class="flex flex-col justify-between">
                    <div>
                        <div class="aspect-video rounded-2xl bg-[#F2F6FC] overflow-hidden mb-3 flex items-center justify-center text-xs text-[#475569]">
                            @if ($item->image_url)
                                <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                            @else
                                <span>Tanpa Foto</span>
                            @endif
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <h4 class="font-bold text-sm text-[#121316] truncate">{{ $item->title }}</h4>
                            <x-ui.badge tone="brand">{{ $item->category }}</x-ui.badge>
                        </div>
                        <p class="text-xs text-[#475569] mt-1">{{ $item->description ?? '-' }}</p>
                    </div>
                    <div class="mt-3 flex items-center justify-end gap-1.5">
                        <a href="{{ route('admin.galleries.edit', $item) }}"
                           class="px-3 py-1 rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-xs font-bold transition">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('admin.galleries.destroy', $item) }}" onsubmit="return confirm('Hapus foto ini?')">
                            @csrf @method('DELETE')
                            <button class="px-3 py-1 rounded-full bg-[#E11D48] text-white hover:bg-[#BE123C] text-xs font-bold cursor-pointer">Hapus</button>
                        </form>
                    </div>
                </x-ui.card>
            @empty
                <div class="sm:col-span-2 lg:col-span-3 bg-white rounded-[26px] border border-[#E2E8F0]">
                    <x-ui.empty-state character="selfie" title="Belum ada foto galeri" subtitle="Klik tombol Tambah Foto Galeri di kanan atas untuk mengunggah dokumentasi." size="w-28 h-28" />
                </div>
            @endforelse
        </div>
        <div>{{ $galleries->links() }}</div>
    </div>
@endsection
