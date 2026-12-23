@extends('layouts.admin')

@section('title', 'Kelola Produk')

@section('content')
    <div class="space-y-5">
        <x-ui.page-hero
            badge="Konten Website"
            title="Kelola Produk"
            subtitle="Katalog software, aplikasi, dan layanan Griyasoft"
        >
            <x-slot:actions>
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#005EE0] text-white text-xs font-extrabold gs-tabular">
                    {{ $products->total() }} Produk
                </span>
                <a href="{{ route('admin.products.create') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-xs font-extrabold transition">
                    <x-ui.icon name="plus" class="w-4 h-4" strokeWidth="2.4" />
                    <span>Tambah Produk</span>
                </a>
            </x-slot:actions>
        </x-ui.page-hero>

        <div class="bg-white rounded-[26px] border border-[#E2E8F0] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-[#E2E8F0] text-[11px] font-bold uppercase text-[#64748B]">
                            <th class="py-4 px-6">Produk</th>
                            <th class="py-4 px-4">Kategori</th>
                            <th class="py-4 px-4">Harga</th>
                            <th class="py-4 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F1F5F9]">
                        @forelse ($products as $prod)
                            <tr class="hover:bg-[#F8FAFC] transition">
                                <td class="py-3.5 px-6">
                                    <div class="font-bold text-[#121316]">{{ $prod->name }}</div>
                                    <div class="text-xs text-[#475569]">{{ $prod->description ?? '-' }}</div>
                                </td>
                                <td class="py-3.5 px-4"><x-ui.badge tone="brand">{{ $prod->category }}</x-ui.badge></td>
                                <td class="py-3.5 px-4 font-bold text-[#121316] gs-tabular">Rp {{ number_format($prod->price, 0, ',', '.') }}</td>
                                <td class="py-3.5 px-6 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('admin.products.edit', $prod) }}"
                                           class="px-3 py-1 rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-xs font-bold transition">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.products.destroy', $prod) }}" onsubmit="return confirm('Hapus produk ini?')">
                                            @csrf @method('DELETE')
                                            <button class="px-3 py-1 rounded-full bg-[#E11D48] text-white hover:bg-[#BE123C] text-xs font-bold cursor-pointer">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4"><x-ui.empty-state character="projects" title="Belum ada produk" subtitle="Klik tombol Tambah Produk di kanan atas untuk menambahkan produk atau layanan." size="w-24 h-24" /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div>{{ $products->links() }}</div>
    </div>
@endsection
