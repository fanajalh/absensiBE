@extends('layouts.admin')

@section('title', 'Pembayaran Siswa')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-ink-950 gs-display">Pembayaran Siswa</h1>
            <p class="text-xs text-ink-500 mt-0.5">Catat tagihan administrasi, kos, dan status pelunasan siswa PKL</p>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="bg-white rounded-bento p-5 border border-slate-200/80">
            <div class="text-[11px] font-bold uppercase text-ink-500">Total Sudah Lunas</div>
            <div class="mt-1 text-2xl font-extrabold text-emerald-600 gs-tabular">Rp {{ number_format($totalLunas, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-bento p-5 border border-slate-200/80">
            <div class="text-[11px] font-bold uppercase text-ink-500">Total Belum Lunas</div>
            <div class="mt-1 text-2xl font-extrabold text-amber-600 gs-tabular">Rp {{ number_format($totalBelum, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <x-ui.card class="h-fit">
            <h3 class="text-base font-bold text-ink-950 mb-4">Catat Pembayaran</h3>
            <form method="POST" action="{{ route('admin.payments.store') }}" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-ink-500 mb-1">Siswa PKL *</label>
                    <select name="student_id" required class="w-full px-3.5 py-2 text-sm">
                        <option value="">— Pilih Siswa —</option>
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

        <div class="lg:col-span-2 bg-white rounded-bento border border-slate-200/80 overflow-x-auto">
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
                                    <a href="{{ $pay->proof_url }}" target="_blank" class="inline-block mt-1 text-[11px] font-bold text-brand-600 hover:underline">Lihat Bukti Bayar ↗</a>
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
                                    @if ($pay->status !== 'LUNAS')
                                        <form method="POST" action="{{ route('admin.payments.paid', $pay) }}">
                                            @csrf @method('PATCH')
                                            <button class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 hover:bg-emerald-100 text-xs font-bold">Lunasi</button>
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
                        <tr><td colspan="4" class="py-8 text-center text-ink-500 text-xs">Belum ada data pembayaran siswa.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div>{{ $payments->links() }}</div>
@endsection
