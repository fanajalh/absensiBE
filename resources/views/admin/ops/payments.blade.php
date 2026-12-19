@extends('layouts.admin')

@section('title', 'Pembayaran Siswa')

@section('content')
    <section class="bg-[#0A74FF] rounded-[28px] p-5 sm:p-6 text-white space-y-4">
        <div>
            <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#005EE0] text-[#C8FF3E] text-[10px] font-extrabold uppercase">Operasional & Kas</span>
            <h1 class="text-2xl font-black tracking-tight mt-1">Pembayaran Siswa</h1>
            <p class="text-xs sm:text-sm text-[#EAF2FF] mt-0.5">Catat tagihan administrasi, kos, dan status pelunasan siswa PKL</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div class="bg-[#C8FF3E] text-[#121316] rounded-[22px] p-4">
                <div class="text-[11px] font-extrabold uppercase opacity-75">Total Sudah Lunas</div>
                <div class="mt-1 text-2xl font-black gs-tabular">Rp {{ number_format($totalLunas, 0, ',', '.') }}</div>
            </div>
            <div class="bg-[#121316] text-white rounded-[22px] p-4">
                <div class="text-[11px] font-extrabold uppercase text-white/60">Total Belum Lunas</div>
                <div class="mt-1 text-2xl font-black text-[#C8FF3E] gs-tabular">Rp {{ number_format($totalBelum, 0, ',', '.') }}</div>
            </div>
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
        <x-ui.card class="h-fit">
            <h3 class="text-base font-bold text-ink-950 mb-4">Catat Pembayaran</h3>
            <form method="POST" action="{{ route('admin.payments.store') }}" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-ink-500 mb-1">Siswa PKL *</label>
                    <select name="student_id" required class="w-full px-3.5 py-2 text-sm">
                        <option value="">Pilih siswa</option>
                        @foreach ($students as $st)
                            <option value="{{ $st->id }}">{{ $st->user?->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-ink-500 mb-1">Bulan / Periode Tagihan *</label>
                    <input type="text" name="title" required placeholder="Contoh: Maret 2027" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-brand-600 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-ink-500 mb-1">Jatuh Tempo</label>
                    <input type="date" name="due_date" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:border-brand-600 outline-none">
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-xs font-semibold text-ink-500 mb-1">Nominal (Rp) *</label>
                        <input type="number" name="amount" required min="0" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink-500 mb-1">Status</label>
                        <select name="status" class="w-full px-3 py-2 text-sm">
                            <option value="BELUM">BELUM</option>
                            <option value="LUNAS">LUNAS</option>
                        </select>
                    </div>
                </div>
                <x-ui.button type="submit" variant="primary" class="w-full">Simpan Tagihan</x-ui.button>
            </form>
        </x-ui.card>

        <div class="lg:col-span-2 bg-white rounded-bento border border-slate-200/80 overflow-x-auto h-fit">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold uppercase text-slate-400">
                        <th class="py-4 px-5">Siswa & Tagihan</th>
                        <th class="py-4 px-4">Nominal</th>
                        <th class="py-4 px-4 text-center">Status</th>
                        <th class="py-4 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($payments as $pay)
                        <tr>
                            <td class="py-4 px-5">
                                <div class="font-bold text-ink-950">{{ $pay->student?->user?->name }}</div>
                                <div class="text-xs text-ink-500">
                                    {{ $pay->title }}
                                    @if ($pay->due_date) · Tempo {{ $pay->due_date->format('d M Y') }} @endif
                                </div>
                                @if ($pay->proof_url)
                                    <a href="{{ $pay->proof_url }}" target="_blank" class="inline-flex items-center gap-1 mt-1 text-[11px] font-bold text-brand-600 hover:underline">
                                        <span>Lihat Bukti Bayar</span>
                                        <x-ui.icon name="arrow-up-right" class="w-3 h-3" />
                                    </a>
                                @endif
                            </td>
                            <td class="py-4 px-4 font-bold text-ink-950 gs-tabular">Rp {{ number_format($pay->amount, 0, ',', '.') }}</td>
                            <td class="py-4 px-4 text-center">
                                <x-ui.badge :tone="$pay->status === 'LUNAS' ? 'success' : ($pay->status === 'WAITING' ? 'info' : 'warning')">
                                    {{ $pay->status === 'WAITING' ? 'MENUNGGU' : $pay->status }}
                                </x-ui.badge>
                            </td>
                            <td class="py-4 px-5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    @if ($pay->status === 'LUNAS')
                                        <a href="{{ route('admin.payments.receipt', $pay) }}" target="_blank"
                                           class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-xs font-extrabold transition">
                                            <x-ui.icon name="download" class="w-3.5 h-3.5" />
                                            <span>Kwitansi</span>
                                        </a>
                                    @else
                                        <form method="POST" action="{{ route('admin.payments.paid', $pay) }}">
                                            @csrf @method('PATCH')
                                            <button class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 hover:bg-emerald-100 text-xs font-bold cursor-pointer">Lunasi</button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('admin.payments.destroy', $pay) }}" onsubmit="return confirm('Hapus tagihan ini?')">
                                        @csrf @method('DELETE')
                                        <button class="px-3 py-1 rounded-full bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-bold">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><x-ui.empty-state character="payments" title="Belum ada data pembayaran siswa" subtitle="Buat tagihan baru atau tunggu pembayaran dari aplikasi mobile." size="w-24 h-24" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div>{{ $payments->links() }}</div>
@endsection
