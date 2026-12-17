@extends('layouts.admin')

@section('title', 'Pembukuan Kas')

@section('content')
    <div>
        <h1 class="text-2xl font-extrabold text-ink-950 gs-display">Pembukuan Kas</h1>
        <p class="text-xs text-ink-500 mt-0.5">Arus kas masuk, pengeluaran operasional, dan saldo akhir Griyasoft</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-bento p-5 border border-slate-200/80">
            <div class="text-[11px] font-bold uppercase text-ink-500">Total Kas Masuk</div>
            <div class="mt-1 text-2xl font-extrabold text-emerald-600 gs-tabular">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-bento p-5 border border-slate-200/80">
            <div class="text-[11px] font-bold uppercase text-ink-500">Total Kas Keluar</div>
            <div class="mt-1 text-2xl font-extrabold text-rose-600 gs-tabular">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</div>
        </div>
        <div class="rounded-bento p-5 bg-brand-600 text-white">
            <div class="text-[11px] font-bold uppercase text-brand-100">Saldo Akhir</div>
            <div class="mt-1 text-2xl font-extrabold gs-tabular">Rp {{ number_format($saldo, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <x-ui.card class="h-fit">
            <h3 class="text-base font-bold text-ink-950 mb-4">Catat Transaksi Kas</h3>
            <form method="POST" action="{{ route('admin.cashbooks.store') }}" class="space-y-3 text-sm">
                @csrf
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-xs font-semibold text-ink-500 mb-1">Tanggal *</label>
                        <input type="date" name="date" value="{{ today()->toDateString() }}" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink-500 mb-1">Jenis *</label>
                        <select name="type" class="w-full px-3 py-2 text-sm">
                            <option value="MASUK">MASUK</option>
                            <option value="KELUAR">KELUAR</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-ink-500 mb-1">Kategori</label>
                    <select name="category" class="w-full px-3.5 py-2 text-sm">
                        <option value="Operasional">Operasional</option>
                        <option value="Proyek">Proyek</option>
                        <option value="PKL">PKL</option>
                        <option value="Perlengkapan">Perlengkapan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-ink-500 mb-1">Deskripsi *</label>
                    <input type="text" name="description" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-ink-500 mb-1">Nominal (Rp) *</label>
                    <input type="number" name="amount" required min="1" class="w-full px-3.5 py-2 rounded-xl border border-slate-200">
                </div>
                <x-ui.button type="submit" variant="primary" class="w-full">Simpan Transaksi</x-ui.button>
            </form>
        </x-ui.card>

        <div class="lg:col-span-2 bg-white rounded-bento border border-slate-200/80 overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold uppercase text-slate-400">
                        <th class="py-4 px-5">Tanggal & Deskripsi</th>
                        <th class="py-4 px-4">Jenis</th>
                        <th class="py-4 px-4 text-right">Nominal</th>
                        <th class="py-4 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($entries as $c)
                        <tr>
                            <td class="py-3.5 px-5">
                                <div class="font-bold text-ink-950">{{ $c->description }}</div>
                                <div class="text-xs text-ink-500">{{ $c->date?->format('d/m/Y') }} · {{ $c->category }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <x-ui.badge :tone="$c->type === 'MASUK' ? 'success' : 'danger'">{{ $c->type }}</x-ui.badge>
                            </td>
                            <td class="py-3.5 px-4 text-right font-bold gs-tabular {{ $c->type === 'MASUK' ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $c->type === 'MASUK' ? '+' : '-' }} Rp {{ number_format($c->amount, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                <form method="POST" action="{{ route('admin.cashbooks.destroy', $c) }}" onsubmit="return confirm('Hapus transaksi kas?')">
                                    @csrf @method('DELETE')
                                    <button class="px-3 py-1 rounded-full bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-bold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-8 text-center text-ink-500 text-xs">Belum ada transaksi kas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div>{{ $entries->links() }}</div>
@endsection
