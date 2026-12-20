@extends('layouts.admin')

@section('title', 'Kelola Mentor')
@section('page_title', 'Kelola Mentor')

@section('content')
    <div class="space-y-5">
        {{-- Electric Royal Blue Hero Header --}}
        <section class="bg-[#0A74FF] rounded-[28px] p-5 sm:p-6 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3.5">
                <div class="w-11 h-11 rounded-2xl bg-[#2183FF] text-[#C8FF3E] flex items-center justify-center shrink-0">
                    <x-ui.icon name="users" class="w-5 h-5" />
                </div>
                <div>
                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#005EE0] text-[#C8FF3E] text-[10px] font-extrabold uppercase">Master Data</span>
                    <h2 class="text-xl sm:text-2xl font-black tracking-tight leading-tight mt-1">
                        Kelola Mentor Pembimbing
                    </h2>
                    <p class="text-xs sm:text-sm text-[#EAF2FF] mt-0.5">
                        Atur daftar mentor pembimbing lapangan dan pantau jumlah siswa bimbingan tiap divisi.
                    </p>
                </div>
            </div>

            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#C8FF3E] text-[#121316] text-xs font-extrabold shrink-0 self-start sm:self-auto">
                <x-ui.icon name="shield" class="w-4 h-4" />
                <span class="gs-tabular">{{ $mentors->count() }} Mentor Terdaftar</span>
            </div>
        </section>

        {{-- 2-Column Content --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            {{-- Form Tambah Mentor --}}
            <div class="lg:col-span-4 bg-white rounded-[26px] p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-extrabold text-ink-950">Tambah Mentor</h3>
                    <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-ink-600 text-[10px] font-bold uppercase tracking-wider">Baru</span>
                </div>

                <form method="POST" action="{{ route('admin.mentors.store') }}" class="space-y-3.5 text-sm">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Mentor *</label>
                        <input type="text" name="name" required placeholder="Nama lengkap mentor"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8F9FC] border border-slate-200 focus:bg-white focus:border-brand-500 outline-none text-sm font-medium transition">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Email *</label>
                        <div class="relative">
                            <x-ui.icon name="mail" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
                            <input type="email" name="email" required placeholder="mentor@griyasoft.id"
                                   class="w-full pl-10 pr-3.5 py-2.5 rounded-xl bg-[#F8F9FC] border border-slate-200 focus:bg-white focus:border-brand-500 outline-none text-sm transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">No. HP</label>
                        <div class="relative">
                            <x-ui.icon name="phone" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
                            <input type="text" name="phone" placeholder="0812xxxxxxxx"
                                   class="w-full pl-10 pr-3.5 py-2.5 rounded-xl bg-[#F8F9FC] border border-slate-200 focus:bg-white focus:border-brand-500 outline-none text-sm transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Divisi</label>
                        <input type="text" name="division" list="mentor-division-list" placeholder="Software Engineering"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8F9FC] border border-slate-200 focus:bg-white focus:border-brand-500 outline-none text-sm transition">
                        <datalist id="mentor-division-list">
                            <option value="Software Engineering"></option>
                            <option value="Mobile Development"></option>
                            <option value="UI/UX & Production"></option>
                            <option value="Network & Infrastructure"></option>
                            <option value="Digital Marketing"></option>
                        </datalist>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Password Login (Opsional)</label>
                        <input type="password" name="password" placeholder="Kosongkan untuk generate otomatis"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8F9FC] border border-slate-200 focus:bg-white focus:border-brand-500 outline-none text-sm transition">
                    </div>

                    <div class="pt-1">
                        <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-full bg-brand-600 hover:bg-brand-700 text-white text-sm font-bold shadow-sm transition cursor-pointer">
                            <x-ui.icon name="plus" class="w-4 h-4" strokeWidth="2.4" />
                            <span>Simpan Mentor</span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Daftar Mentor --}}
            <div class="lg:col-span-8 bg-white rounded-[24px] border border-slate-200/80 overflow-hidden h-fit">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="text-sm font-extrabold text-ink-950">Daftar Mentor Aktif</h3>
                    <span class="text-xs font-semibold text-ink-500 gs-tabular">Total {{ $mentors->count() }} orang</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b border-slate-100 bg-[#F8F9FC]/60 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                <th class="py-3.5 px-6">Mentor</th>
                                <th class="py-3.5 px-4">Divisi</th>
                                <th class="py-3.5 px-4 text-center">Siswa Bimbingan</th>
                                <th class="py-3.5 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($mentors as $m)
                                <tr class="hover:bg-[#F8F9FC]/70 transition">
                                    <td class="py-4 px-6">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-full bg-brand-50 text-brand-700 font-extrabold text-xs flex items-center justify-center shrink-0">
                                                {{ strtoupper(substr($m->name, 0, 1)) }}
                                            </div>
                                            <div class="min-w-0">
                                                <div class="font-bold text-ink-950">{{ $m->name }}</div>
                                                <div class="text-xs text-ink-500">{{ $m->email }}{{ $m->phone ? ' · '.$m->phone : '' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4">
                                        @if ($m->division)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-100 text-ink-700 text-xs font-semibold">
                                                {{ $m->division }}
                                            </span>
                                        @else
                                            <span class="text-xs text-slate-400">Belum diatur</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        <span class="inline-flex items-center justify-center min-w-[32px] px-2.5 py-1 rounded-full bg-brand-50 text-brand-700 text-xs font-extrabold gs-tabular">
                                            {{ $m->students_count }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-right">
                                        <form method="POST" action="{{ route('admin.mentors.destroy', $m) }}" onsubmit="return confirm('Hapus mentor ini?')" class="inline-block">
                                            @csrf @method('DELETE')
                                            <button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-bold transition cursor-pointer" title="Hapus mentor">
                                                <x-ui.icon name="trash" class="w-3.5 h-3.5" />
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">
                                        <x-ui.empty-state character="profile" title="Belum ada data mentor" subtitle="Tambahkan mentor pembimbing siswa PKL melalui form di samping." size="w-24 h-24" />
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
