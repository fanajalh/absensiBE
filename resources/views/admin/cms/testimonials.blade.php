@extends('layouts.admin')

@section('title', 'Kelola Testimoni')

@section('content')
    <div class="space-y-5">
        <x-ui.page-hero
            badge="Konten Website"
            title="Kelola Testimoni"
            subtitle="Ulasan alumni PKL dan mitra sekolah"
        >
            <x-slot:actions>
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#005EE0] text-white text-xs font-extrabold gs-tabular">
                    {{ $testimonials->total() }} Testimoni
                </span>
                <a href="{{ route('admin.testimonials.create') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-xs font-extrabold transition">
                    <x-ui.icon name="plus" class="w-4 h-4" strokeWidth="2.4" />
                    <span>Tambah Testimoni</span>
                </a>
            </x-slot:actions>
        </x-ui.page-hero>

        <div class="bg-white rounded-[26px] border border-[#E2E8F0] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-[#E2E8F0] text-[11px] font-bold uppercase text-[#64748B]">
                            <th class="py-4 px-6">Alumni</th>
                            <th class="py-4 px-4">Testimoni</th>
                            <th class="py-4 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F1F5F9]">
                        @forelse ($testimonials as $t)
                            <tr class="hover:bg-[#F8FAFC] transition">
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        @if ($t->photo_url)
                                            <img src="{{ $t->photo_url }}" alt="{{ $t->name }}" class="w-10 h-10 rounded-full object-cover border border-[#CBD5E1] shrink-0">
                                        @else
                                            <div class="w-10 h-10 rounded-full bg-[#0A74FF] text-white font-extrabold text-sm flex items-center justify-center shrink-0">
                                                {{ strtoupper(substr($t->name, 0, 1)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <div class="font-bold text-[#121316]">{{ $t->name }}</div>
                                            <div class="text-xs text-[#475569]">{{ $t->school ?? '-' }} {{ $t->major ? '· ' . $t->major : '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-xs text-[#334155]">"{{ $t->quote }}"</td>
                                <td class="py-4 px-6 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('admin.testimonials.edit', $t) }}"
                                           class="px-3 py-1 rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-xs font-bold transition">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.testimonials.destroy', $t) }}" onsubmit="return confirm('Hapus testimoni?')">
                                            @csrf @method('DELETE')
                                            <button class="px-3 py-1 rounded-full bg-[#E11D48] text-white hover:bg-[#BE123C] text-xs font-bold cursor-pointer">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3"><x-ui.empty-state character="testimonial" title="Belum ada testimoni" subtitle="Klik tombol Tambah Testimoni di kanan atas untuk menambahkan ulasan." size="w-24 h-24" /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div>{{ $testimonials->links() }}</div>
    </div>
@endsection
