@extends('layouts.admin')

@section('title', 'Kelola Sekolah')
@section('page_title', 'Kelola Sekolah Partner')

@section('content')
    <div class="space-y-5">
        {{-- Electric Royal Blue Hero Header --}}
        <section class="bg-[#0A74FF] rounded-[28px] p-5 sm:p-6 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3.5">
                <div class="w-11 h-11 rounded-2xl bg-[#2183FF] text-[#C8FF3E] flex items-center justify-center shrink-0">
                    <x-ui.icon name="school" class="w-5 h-5" />
                </div>
                <div>
                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#005EE0] text-[#C8FF3E] text-[10px] font-extrabold uppercase">Master Data</span>
                    <h2 class="text-xl sm:text-2xl font-black tracking-tight leading-tight mt-1">
                        Kelola Sekolah Partner
                    </h2>
                    <p class="text-xs sm:text-sm text-[#EAF2FF] mt-0.5">
                        Daftar SMK/instansi mitra PKL yang tampil di formulir registrasi web & mobile.
                    </p>
                </div>
            </div>

            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#C8FF3E] text-[#121316] text-xs font-extrabold shrink-0 self-start sm:self-auto">
                <x-ui.icon name="school" class="w-4 h-4" />
                <span class="gs-tabular">{{ $schools->count() }} Sekolah Partner</span>
            </div>
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            <div class="lg:col-span-4 bg-white rounded-[26px] p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-extrabold text-ink-950">Tambah Sekolah</h3>
                    <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-ink-600 text-[10px] font-bold uppercase tracking-wider">Baru</span>
                </div>
                <form method="POST" action="{{ route('admin.schools.store') }}" class="space-y-3.5 text-sm">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Sekolah *</label>
                        <input type="text" name="name" required placeholder="SMKN 1 Pejawaran"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8F9FC] border border-slate-200 focus:bg-white focus:border-brand-500 outline-none text-sm font-medium transition">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Alamat</label>
                        <input type="text" name="address" placeholder="Kecamatan, Kabupaten"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8F9FC] border border-slate-200 focus:bg-white focus:border-brand-500 outline-none text-sm transition">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Guru Pembimbing / PIC</label>
                        <input type="text" name="contact_person" placeholder="Nama pembimbing sekolah"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8F9FC] border border-slate-200 focus:bg-white focus:border-brand-500 outline-none text-sm transition">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">No. Telepon</label>
                        <div class="relative">
                            <x-ui.icon name="phone" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
                            <input type="text" name="phone" placeholder="0812xxxxxxxx"
                                   class="w-full pl-10 pr-3.5 py-2.5 rounded-xl bg-[#F8F9FC] border border-slate-200 focus:bg-white focus:border-brand-500 outline-none text-sm transition">
                        </div>
                    </div>
                    <div class="pt-1">
                        <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-full bg-brand-600 hover:bg-brand-700 text-white text-sm font-bold shadow-sm transition cursor-pointer">
                            <x-ui.icon name="plus" class="w-4 h-4" strokeWidth="2.4" />
                            <span>Simpan Sekolah</span>
                        </button>
                    </div>
                </form>
            </div>

            <div class="lg:col-span-8 bg-white rounded-[24px] border border-slate-200/80 overflow-hidden h-fit">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="text-sm font-extrabold text-ink-950">Daftar Sekolah Partner</h3>
                    <span class="text-xs font-semibold text-ink-500 gs-tabular">Total {{ $schools->count() }} sekolah</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b border-slate-100 bg-[#F8F9FC]/60 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                <th class="py-3.5 px-6">Sekolah</th>
                                <th class="py-3.5 px-4">PIC / Kontak</th>
                                <th class="py-3.5 px-4 text-center">Jumlah Siswa</th>
                                <th class="py-3.5 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($schools as $sc)
                                <tr class="hover:bg-[#F8F9FC]/70 transition">
                                    <td class="py-4 px-6">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-full bg-brand-50 text-brand-700 font-extrabold text-xs flex items-center justify-center shrink-0">
                                                {{ strtoupper(substr($sc->name, 0, 1)) }}
                                            </div>
                                            <div class="min-w-0">
                                                <div class="font-bold text-ink-950">{{ $sc->name }}</div>
                                                <div class="text-xs text-ink-500">{{ $sc->address ?? 'Partner Griyasoft' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 text-xs text-ink-600">
                                        <div class="font-semibold text-ink-800">{{ $sc->contact_person ?? 'Belum diatur' }}</div>
                                        @if ($sc->phone)
                                            <div class="text-slate-400">{{ $sc->phone }}</div>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        <span class="inline-flex items-center justify-center min-w-[32px] px-2.5 py-1 rounded-full bg-brand-50 text-brand-700 text-xs font-extrabold gs-tabular">
                                            {{ $sc->students_count }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-right">
                                        <form method="POST" action="{{ route('admin.schools.destroy', $sc) }}" onsubmit="return confirm('Hapus sekolah ini?')" class="inline-block">
                                            @csrf @method('DELETE')
                                            <button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-bold transition cursor-pointer">
                                                <x-ui.icon name="trash" class="w-3.5 h-3.5" />
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4"><x-ui.empty-state character="register_school" title="Belum ada data sekolah" subtitle="Tambahkan sekolah SMK partner PKL." size="w-24 h-24" /></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
