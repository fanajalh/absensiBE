@extends('layouts.admin')

@section('title', 'Tambah Sekolah Partner')
@section('page_title', 'Tambah Sekolah Partner')

@section('content')
    <x-ui.form-page
        badge="Master Data"
        title="Tambah Sekolah Partner"
        subtitle="Tambahkan SMK atau instansi mitra baru untuk pendaftaran siswa PKL"
        :back-url="route('admin.schools.index')"
        back-label="Kembali ke Daftar Sekolah"
    >
        <form method="POST" action="{{ route('admin.schools.store') }}" class="space-y-4 text-sm">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Nama Sekolah *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="SMKN 1 Pejawaran"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none font-medium">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Alamat</label>
                    <input type="text" name="address" value="{{ old('address') }}" placeholder="Kecamatan, Kabupaten"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Guru Pembimbing / PIC</label>
                    <input type="text" name="contact_person" value="{{ old('contact_person') }}" placeholder="Nama pembimbing sekolah"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">No. Telepon</label>
                    <div class="relative">
                        <x-ui.icon name="phone" class="w-4 h-4 text-[#64748B] absolute left-3.5 top-1/2 -translate-y-1/2" />
                        <input type="text" name="phone" value="{{ old('phone') }}" placeholder="0812xxxxxxxx"
                               class="w-full pl-10 pr-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none">
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-4 border-t border-[#E2E8F0]">
                <a href="{{ route('admin.schools.index') }}" class="px-5 py-2.5 rounded-full bg-[#F1F5F9] hover:bg-[#E2E8F0] text-[#121316] text-xs font-bold transition">Batal</a>
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[#121316] hover:bg-[#0A74FF] text-[#C8FF3E] hover:text-white text-xs font-extrabold transition cursor-pointer">
                    <x-ui.icon name="plus" class="w-4 h-4" strokeWidth="2.4" />
                    <span>Simpan Sekolah</span>
                </button>
            </div>
        </form>
    </x-ui.form-page>
@endsection
