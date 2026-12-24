@extends('layouts.admin')

@section('title', 'Program Keahlian')
@section('page_title', 'Program Keahlian')

@section('content')
    <div class="space-y-5">
        <x-ui.page-hero
            badge="Master Data"
            title="Program Keahlian & Jurusan"
            subtitle="Kelola daftar jurusan kompetensi keahlian untuk pendaftaran dan pengelompokan siswa PKL"
        >
            <x-slot:actions>
                <x-ui.excel-toolbar
                    id="importMajorsModal"
                    title="Import Program Keahlian"
                    :export-url="route('admin.majors.export')"
                    :import-url="route('admin.majors.import')"
                    :columns="['Nama Jurusan', 'Kode']"
                />
                <a href="{{ route('admin.majors.create') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-xs font-extrabold transition">
                    <x-ui.icon name="plus" class="w-4 h-4" strokeWidth="2.4" />
                    <span>Tambah Jurusan</span>
                </a>
            </x-slot:actions>
        </x-ui.page-hero>

        <div class="bg-white rounded-[26px] border border-[#E2E8F0] overflow-hidden">
            <div class="px-6 py-4 bg-[#F8FAFC] border-b border-[#E2E8F0] flex items-center justify-between">
                <h3 class="text-sm font-black text-[#121316]">Daftar Program Keahlian</h3>
                <span class="px-3 py-1 rounded-full bg-[#121316] text-[#C8FF3E] text-[11px] font-extrabold gs-tabular">
                    Total {{ $majors->count() }} Jurusan
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-[#64748B]">
                            <th class="py-3.5 px-6">Program Keahlian</th>
                            <th class="py-3.5 px-4">Kode</th>
                            <th class="py-3.5 px-4 text-center">Jumlah Siswa</th>
                            <th class="py-3.5 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F1F5F9]">
                        @forelse ($majors as $mj)
                            <tr class="hover:bg-[#F8FAFC] transition">
                                <td class="py-4 px-6 font-bold text-[#121316]">{{ $mj->name }}</td>
                                <td class="py-4 px-4">
                                    <x-ui.badge tone="brand">{{ $mj->code ?? '-' }}</x-ui.badge>
                                </td>
                                <td class="py-4 px-4 text-center">
                                    <x-ui.badge tone="slate" class="gs-tabular">{{ $mj->students_count }} Siswa</x-ui.badge>
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('admin.majors.edit', $mj) }}"
                                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-xs font-bold transition">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.majors.destroy', $mj) }}" onsubmit="return confirm('Hapus jurusan ini?')" class="inline-block">
                                            @csrf @method('DELETE')
                                            <button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#E11D48] text-white hover:bg-[#BE123C] text-xs font-bold transition cursor-pointer">
                                                <x-ui.icon name="trash" class="w-3.5 h-3.5" />
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4"><x-ui.empty-state character="register_school" title="Belum ada program keahlian" subtitle="Klik tombol Tambah Jurusan di kanan atas untuk menambahkan kompetensi keahlian." size="w-24 h-24" /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
