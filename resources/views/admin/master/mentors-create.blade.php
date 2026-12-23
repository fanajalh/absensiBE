@extends('layouts.admin')

@section('title', 'Tambah Mentor')
@section('page_title', 'Tambah Mentor')

@section('content')
    <x-ui.form-page
        badge="Master Data"
        title="Tambah Mentor Pembimbing"
        subtitle="Buat akun dan profil mentor pembimbing lapangan PKL"
        :back-url="route('admin.mentors.index')"
        back-label="Kembali ke Daftar Mentor"
    >
        <form method="POST" action="{{ route('admin.mentors.store') }}" class="space-y-4 text-sm">
            @csrf
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Nama Mentor *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama lengkap mentor"
                       class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none font-medium">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Email *</label>
                    <div class="relative">
                        <x-ui.icon name="mail" class="w-4 h-4 text-[#64748B] absolute left-3.5 top-1/2 -translate-y-1/2" />
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="mentor@griyasoft.id"
                               class="w-full pl-10 pr-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">No. HP</label>
                    <div class="relative">
                        <x-ui.icon name="phone" class="w-4 h-4 text-[#64748B] absolute left-3.5 top-1/2 -translate-y-1/2" />
                        <input type="text" name="phone" value="{{ old('phone') }}" placeholder="0812xxxxxxxx"
                               class="w-full pl-10 pr-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Divisi</label>
                    <input type="text" name="division" value="{{ old('division') }}" list="mentor-division-list" placeholder="Software Engineering"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none">
                    <datalist id="mentor-division-list">
                        <option value="Software Engineering"></option>
                        <option value="Mobile Development"></option>
                        <option value="UI/UX & Production"></option>
                        <option value="Network & Infrastructure"></option>
                        <option value="Digital Marketing"></option>
                    </datalist>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Password Login (Opsional)</label>
                    <input type="password" name="password" placeholder="Kosongkan untuk generate otomatis"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none">
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-4 border-t border-[#E2E8F0]">
                <a href="{{ route('admin.mentors.index') }}" class="px-5 py-2.5 rounded-full bg-[#F1F5F9] hover:bg-[#E2E8F0] text-[#121316] text-xs font-bold transition">Batal</a>
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[#121316] hover:bg-[#0A74FF] text-[#C8FF3E] hover:text-white text-xs font-extrabold transition cursor-pointer">
                    <x-ui.icon name="plus" class="w-4 h-4" strokeWidth="2.4" />
                    <span>Simpan Mentor</span>
                </button>
            </div>
        </form>
    </x-ui.form-page>
@endsection
