@extends('layouts.admin')

@section('title', 'Kelola Sekolah')
@section('page_title', 'Kelola Sekolah Partner')

@section('content')
    <div class="space-y-5">
        <x-ui.page-hero
            badge="Master Data"
            title="Kelola Sekolah Partner"
            subtitle="Daftar SMK dan instansi mitra PKL yang tampil di formulir registrasi web & mobile"
        >
            <x-slot:actions>
                <x-ui.excel-toolbar
                    id="importSchoolsModal"
                    title="Import Sekolah Partner"
                    :export-url="route('admin.schools.export')"
                    :import-url="route('admin.schools.import')"
                    :columns="['Nama Sekolah', 'Alamat', 'PIC / Kontak', 'Telepon']"
                />
                <a href="{{ route('admin.schools.create') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-xs font-extrabold transition">
                    <x-ui.icon name="plus" class="w-4 h-4" strokeWidth="2.4" />
                    <span>Tambah Sekolah</span>
                </a>
            </x-slot:actions>
        </x-ui.page-hero>

        <div class="bg-white rounded-[26px] border border-[#E2E8F0] overflow-hidden">
            <div class="px-6 py-4 bg-[#F8FAFC] border-b border-[#E2E8F0] flex items-center justify-between">
                <h3 class="text-sm font-black text-[#121316]">Daftar Sekolah Partner</h3>
                <span class="px-3 py-1 rounded-full bg-[#121316] text-[#C8FF3E] text-[11px] font-extrabold gs-tabular">
                    Total {{ $schools->count() }} Sekolah
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-[#64748B]">
                            <th class="py-3.5 px-6">Sekolah</th>
                            <th class="py-3.5 px-4">PIC / Kontak</th>
                            <th class="py-3.5 px-4 text-center">Jumlah Siswa</th>
                            <th class="py-3.5 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F1F5F9]">
                        @forelse ($schools as $sc)
                            <tr class="hover:bg-[#F8FAFC] transition">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-[#0A74FF] text-[#C8FF3E] font-black text-xs flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($sc->name, 0, 1)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <div class="font-bold text-[#121316]">{{ $sc->name }}</div>
                                            <div class="text-xs text-[#475569]">{{ $sc->address ?? 'Partner Griyasoft' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-xs">
                                    <div class="font-semibold text-[#121316]">{{ $sc->contact_person ?? 'Belum diatur' }}</div>
                                    @if ($sc->phone)
                                        <div class="text-[#475569]">{{ $sc->phone }}</div>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-center">
                                    <x-ui.badge tone="brand" class="gs-tabular">{{ $sc->students_count }} Siswa</x-ui.badge>
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('admin.schools.edit', $sc) }}"
                                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-xs font-bold transition">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.schools.destroy', $sc) }}" onsubmit="return confirm('Hapus sekolah ini?')" class="inline-block">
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
                            <tr><td colspan="4"><x-ui.empty-state character="register_school" title="Belum ada data sekolah" subtitle="Klik tombol Tambah Sekolah di kanan atas untuk menambahkan sekolah partner." size="w-24 h-24" /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
