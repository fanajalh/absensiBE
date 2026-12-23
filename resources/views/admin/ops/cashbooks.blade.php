@extends('layouts.admin')

@section('title', 'Pembukuan Kas')

@section('content')
    <x-ui.page-hero
        badge="Operasional & Kas"
        title="Pembukuan Kas"
        subtitle="Arus kas masuk, pengeluaran operasional, dan saldo akhir Griyasoft"
    >
        <x-slot:actions>
            <a href="{{ route('admin.cashbooks.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-xs font-extrabold transition">
                <x-ui.icon name="plus" class="w-4 h-4" strokeWidth="2.4" />
                <span>Catat Transaksi</span>
            </a>
        </x-slot:actions>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <x-ui.kpi-tile label="Total Kas Masuk" :value="'Rp ' . number_format($totalMasuk, 0, ',', '.')" tone="white" value-color="text-[#059669]" />
            <x-ui.kpi-tile label="Total Kas Keluar" :value="'Rp ' . number_format($totalKeluar, 0, ',', '.')" tone="white" value-color="text-[#E11D48]" />
            <x-ui.kpi-tile label="Saldo Akhir" :value="'Rp ' . number_format($saldo, 0, ',', '.')" tone="lime" />
        </div>
    </x-ui.page-hero>

    <div class="bg-white rounded-[26px] border border-[#E2E8F0] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-[#E2E8F0] text-[11px] font-bold uppercase text-[#64748B]">
                        <th class="py-4 px-6">Tanggal &amp; Deskripsi</th>
                        <th class="py-4 px-4">Jenis</th>
                        <th class="py-4 px-4 text-right">Nominal</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F1F5F9]">
                    @forelse ($entries as $c)
                        <tr class="hover:bg-[#F8FAFC] transition">
                            <td class="py-3.5 px-6">
                                <div class="font-bold text-[#121316]">{{ $c->description }}</div>
                                <div class="text-xs text-[#475569]">{{ $c->date?->format('d/m/Y') }} · {{ $c->category }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <x-ui.badge :tone="$c->type === 'MASUK' ? 'success' : 'danger'">{{ $c->type }}</x-ui.badge>
                            </td>
                            <td class="py-3.5 px-4 text-right font-bold gs-tabular {{ $c->type === 'MASUK' ? 'text-[#059669]' : 'text-[#E11D48]' }}">
                                {{ $c->type === 'MASUK' ? '+' : '-' }} Rp {{ number_format($c->amount, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-6 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.cashbooks.edit', $c) }}"
                                       class="px-3 py-1 rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-xs font-bold transition">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.cashbooks.destroy', $c) }}" onsubmit="return confirm('Hapus transaksi kas?')">
                                        @csrf @method('DELETE')
                                        <button class="px-3 py-1 rounded-full bg-[#E11D48] text-white hover:bg-[#BE123C] text-xs font-bold cursor-pointer">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><x-ui.empty-state character="payments" title="Belum ada transaksi kas" subtitle="Klik tombol Catat Transaksi di kanan atas untuk mencatat pemasukan atau pengeluaran." size="w-24 h-24" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div>{{ $entries->links() }}</div>
@endsection
