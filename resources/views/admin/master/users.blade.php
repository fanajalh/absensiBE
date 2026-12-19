@extends('layouts.admin')

@section('title', 'Manajemen User')
@section('page_title', 'Manajemen User')

@section('content')
    <section class="bg-[#0A74FF] rounded-[28px] p-5 sm:p-6 text-white flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#005EE0] text-[#C8FF3E] text-[10px] font-extrabold uppercase">Pengaturan</span>
            <h1 class="text-2xl font-black tracking-tight mt-1">Manajemen User</h1>
            <p class="text-xs sm:text-sm text-[#EAF2FF] mt-0.5">Kelola akun login Admin, Mentor, dan Siswa PKL</p>
        </div>
        <span class="px-4 py-2 rounded-full bg-[#C8FF3E] text-[#121316] text-xs font-extrabold gs-tabular">{{ $users->total() }} User</span>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="bg-white rounded-[26px] p-6 h-fit">
            <h3 class="text-base font-black text-[#121316] mb-4">Tambah User</h3>
            <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-[#475569] mb-1">Nama *</label>
                    <input type="text" name="name" required class="w-full px-4 py-2.5 rounded-2xl bg-[#F7F9FD] font-semibold focus:outline-none focus:ring-2 focus:ring-[#0A74FF]">
                </div>
                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-[#475569] mb-1">Email *</label>
                    <input type="email" name="email" required class="w-full px-4 py-2.5 rounded-2xl bg-[#F7F9FD] font-semibold focus:outline-none focus:ring-2 focus:ring-[#0A74FF]">
                </div>
                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-[#475569] mb-1">Password *</label>
                    <input type="password" name="password" required class="w-full px-4 py-2.5 rounded-2xl bg-[#F7F9FD] font-semibold focus:outline-none focus:ring-2 focus:ring-[#0A74FF]">
                </div>
                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-[#475569] mb-1">Role *</label>
                    <select name="role" class="w-full px-4 py-2.5 rounded-2xl bg-[#F7F9FD] font-semibold">
                        <option value="admin">Admin</option>
                        <option value="mentor">Mentor</option>
                        <option value="siswa">Siswa</option>
                    </select>
                </div>
                <button type="submit" class="w-full h-[46px] rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-xs font-extrabold cursor-pointer transition">Simpan User</button>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white rounded-[26px] overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold uppercase text-slate-400">
                        <th class="py-4 px-5">User</th>
                        <th class="py-4 px-4">Role</th>
                        <th class="py-4 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($users as $u)
                        <tr>
                            <td class="py-3.5 px-5">
                                <div class="font-bold text-slate-900">{{ $u->name }}</div>
                                <div class="text-xs text-slate-400">{{ $u->email }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase {{ $u->role === 'admin' ? 'bg-indigo-50 text-indigo-700' : ($u->role === 'mentor' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-700') }}">
                                    {{ $u->role }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                @if ($u->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Hapus user ini?')">
                                        @csrf @method('DELETE')
                                        <button class="px-3 py-1 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-bold">Hapus</button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400">Aktif</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $users->links() }}</div>
@endsection
