@extends('layouts.admin')

@section('title', 'Edit Transaksi Kas')

@section('content')
    <x-ui.form-page
        title="Edit Transaksi Kas"
        subtitle="Perbarui tanggal, jenis, kategori, deskripsi, atau nominal transaksi kas"
        :back-url="route('admin.cashbooks.index')"
        back-label="Kembali ke Pembukuan Kas"
    >
        <form method="POST" action="{{ route('admin.cashbooks.update', $cashbook) }}" class="space-y-4 text-sm">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Tanggal *</label>
                    <input type="date" name="date" value="{{ old('date', $cashbook->date?->toDateString()) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Jenis *</label>
                    <select name="type" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1]">
                        <option value="MASUK" @selected(old('type', $cashbook->type) === 'MASUK')>MASUK</option>
                        <option value="KELUAR" @selected(old('type', $cashbook->type) === 'KELUAR')>KELUAR</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Kategori</label>
                    <select name="category" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1]">
                        @foreach (['Operasional', 'PKL', 'Perlengkapan', 'Lainnya'] as $cat)
                            <option value="{{ $cat }}" @selected(old('category', $cashbook->category) === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Deskripsi *</label>
                    <input type="text" name="description" value="{{ old('description', $cashbook->description) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Nominal (Rp) *</label>
                    <input type="number" name="amount" value="{{ old('amount', $cashbook->amount) }}" required min="1"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none gs-tabular">
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-4 border-t border-[#E2E8F0]">
                <a href="{{ route('admin.cashbooks.index') }}" class="px-5 py-2.5 rounded-full bg-[#F1F5F9] hover:bg-[#E2E8F0] text-[#121316] text-xs font-bold transition">Batal</a>
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[#121316] hover:bg-[#0A74FF] text-[#C8FF3E] hover:text-white text-xs font-extrabold transition cursor-pointer">
                    <x-ui.icon name="check" class="w-4 h-4" strokeWidth="2.4" />
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </x-ui.form-page>
@endsection
