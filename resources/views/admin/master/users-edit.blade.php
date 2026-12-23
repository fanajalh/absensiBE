@extends('layouts.admin')

@section('title', 'Edit Akun Operasional')
@section('page_title', 'Edit Akun Operasional')

@section('content')
    <x-ui.form-page
        title="Edit Akun Operasional"
        subtitle="Perbarui nama, email, role (Admin/Mentor), atau password akun"
        :back-url="route('admin.users.index')"
        back-label="Kembali ke Management Operasional"
    >
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-4 text-sm">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Nama Lengkap *</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none font-medium">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Email *</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Password Baru (Opsional)</label>
                    <input type="password" name="password" placeholder="Kosongkan jika tidak diubah"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Role Operasional *</label>
                    <select name="role" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1]">
                        <option value="mentor" @selected(old('role', $user->role) === 'mentor')>Mentor</option>
                        <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-4 border-t border-[#E2E8F0]">
                <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 rounded-full bg-[#F1F5F9] hover:bg-[#E2E8F0] text-[#121316] text-xs font-bold transition">Batal</a>
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[#121316] hover:bg-[#0A74FF] text-[#C8FF3E] hover:text-white text-xs font-extrabold transition cursor-pointer">
                    <x-ui.icon name="check" class="w-4 h-4" strokeWidth="2.4" />
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </x-ui.form-page>
@endsection
