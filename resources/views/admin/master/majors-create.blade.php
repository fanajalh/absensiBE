@extends('layouts.admin')

@section('title', 'Tambah Program Keahlian')
@section('page_title', 'Tambah Program Keahlian')

@section('content')
    <x-ui.form-page
        badge="Master Data"
        title="Tambah Program Keahlian"
        subtitle="Tambahkan jurusan kompetensi keahlian untuk pendaftaran siswa PKL"
        :back-url="route('admin.majors.index')"
        back-label="Kembali ke Program Keahlian"
    >
        <form method="POST" action="{{ route('admin.majors.store') }}" class="space-y-4 text-sm">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Nama Jurusan *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="PENGEMBANGAN PERANGKAT LUNAK DAN GIM"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none font-medium">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Kode Singkatan</label>
                    <input type="text" name="code" value="{{ old('code') }}" placeholder="PPLG"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none font-mono uppercase">
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-4 border-t border-[#E2E8F0]">
                <a href="{{ route('admin.majors.index') }}" class="px-5 py-2.5 rounded-full bg-[#F1F5F9] hover:bg-[#E2E8F0] text-[#121316] text-xs font-bold transition">Batal</a>
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[#121316] hover:bg-[#0A74FF] text-[#C8FF3E] hover:text-white text-xs font-extrabold transition cursor-pointer">
                    <x-ui.icon name="plus" class="w-4 h-4" strokeWidth="2.4" />
                    <span>Simpan Jurusan</span>
                </button>
            </div>
        </form>
    </x-ui.form-page>
@endsection
