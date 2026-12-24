@extends('layouts.admin')

@section('title', 'Kelola Mentor')
@section('page_title', 'Kelola Mentor')

@section('content')
    <div class="space-y-5">
        <x-ui.page-hero
            badge="Master Data"
            title="Kelola Mentor Pembimbing"
            subtitle="Atur daftar mentor pembimbing lapangan dan pantau jumlah siswa bimbingan tiap divisi"
        >
            <x-slot:actions>
                <x-ui.excel-toolbar
                    id="importMentorsModal"
                    title="Import Data Mentor"
                    :export-url="route('admin.mentors.export')"
                    :import-url="route('admin.mentors.import')"
                    :columns="['Nama', 'Email', 'Telepon', 'Divisi', 'Password (Opsional)']"
                />
                <a href="{{ route('admin.mentors.create') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-xs font-extrabold transition">
                    <x-ui.icon name="plus" class="w-4 h-4" strokeWidth="2.4" />
                    <span>Tambah Mentor</span>
                </a>
            </x-slot:actions>
        </x-ui.page-hero>

        {{-- Full-Width Daftar Mentor (zero asymmetric empty space) --}}
        <div class="bg-white rounded-[26px] border border-[#E2E8F0] overflow-hidden">
            <div class="px-6 py-4 bg-[#F8FAFC] border-b border-[#E2E8F0] flex items-center justify-between">
                <h3 class="text-sm font-black text-[#121316]">Daftar Mentor Aktif</h3>
                <span class="px-3 py-1 rounded-full bg-[#121316] text-[#C8FF3E] text-[11px] font-extrabold gs-tabular">
                    Total {{ $mentors->count() }} Orang
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-[#64748B]">
                            <th class="py-3.5 px-6">Mentor</th>
                            <th class="py-3.5 px-4">Divisi</th>
                            <th class="py-3.5 px-4 text-center">Siswa Bimbingan</th>
                            <th class="py-3.5 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F1F5F9]">
                        @forelse ($mentors as $m)
                            <tr class="hover:bg-[#F8FAFC] transition">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-[#0A74FF] text-[#C8FF3E] font-black text-xs flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($m->name, 0, 1)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <div class="font-bold text-[#121316]">{{ $m->name }}</div>
                                            <div class="text-xs text-[#475569]">{{ $m->email }}{{ $m->phone ? ' · ' . $m->phone : '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    @if ($m->division)
                                        <x-ui.badge tone="slate">{{ $m->division }}</x-ui.badge>
                                    @else
                                        <span class="text-xs font-semibold text-[#94A3B8]">Belum diatur</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-center">
                                    <x-ui.badge tone="brand" class="gs-tabular">{{ $m->students_count }} Siswa</x-ui.badge>
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('admin.mentors.edit', $m) }}"
                                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-xs font-bold transition">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.mentors.destroy', $m) }}" onsubmit="return confirm('Hapus mentor ini?')" class="inline-block">
                                            @csrf @method('DELETE')
                                            <button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#E11D48] text-white hover:bg-[#BE123C] text-xs font-bold transition cursor-pointer" title="Hapus mentor">
                                                <x-ui.icon name="trash" class="w-3.5 h-3.5" />
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <x-ui.empty-state character="profile" title="Belum ada data mentor" subtitle="Klik tombol Tambah Mentor di kanan atas untuk menambahkan pembimbing." size="w-24 h-24" />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
