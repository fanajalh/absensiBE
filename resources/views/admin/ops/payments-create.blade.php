@extends('layouts.admin')

@section('title', 'Catat Pembayaran Siswa')

@section('content')
    <x-ui.form-page
        badge="Operasional & Kas"
        title="Catat Pembayaran & Tagihan Siswa"
        subtitle="Buat tagihan baru secara fleksibel (Boarding / Kos Rp 300rb atau PP / Laju Rp 100rb per bulan)"
        :back-url="route('admin.payments.index')"
        back-label="Kembali ke Pembayaran Siswa"
    >
        <form method="POST" action="{{ route('admin.payments.store') }}" class="space-y-4 text-sm">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Siswa PKL *</label>
                    <select name="student_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1]">
                        <option value="">Pilih siswa</option>
                        @foreach ($students as $st)
                            <option value="{{ $st->id }}" @selected(old('student_id') == $st->id)>{{ $st->user?->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Bulan / Periode Tagihan *</label>
                    <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Maret 2027"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none">
                </div>
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Tipe Bulan (Fleksibel Boarding / PP)</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <button type="button" onclick="setPaymentPreset('BOARDING (KOS)', 300000)"
                            class="py-2.5 px-4 rounded-xl bg-[#121316] text-[#C8FF3E] text-xs font-extrabold cursor-pointer hover:bg-[#23262E] transition">
                        Boarding (Kos) · Rp 300.000
                    </button>
                    <button type="button" onclick="setPaymentPreset('PP (LAJU)', 100000)"
                            class="py-2.5 px-4 rounded-xl bg-[#0A74FF] text-white border border-[#BFDBFE] text-xs font-extrabold cursor-pointer hover:bg-[#DBEAFE] transition">
                        PP / Laju · Rp 100.000
                    </button>
                </div>
                <input type="hidden" name="period_type" id="payPeriodType" value="{{ old('period_type', 'PERIODE BULANAN') }}">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Nominal (Rp) *</label>
                    <input type="number" name="amount" id="payAmountInput" value="{{ old('amount') }}" required min="0"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none gs-tabular">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Jatuh Tempo</label>
                    <input type="date" name="due_date" value="{{ old('due_date') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Status</label>
                    <select name="status" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1]">
                        <option value="BELUM" @selected(old('status') === 'BELUM')>BELUM</option>
                        <option value="LUNAS" @selected(old('status') === 'LUNAS')>LUNAS</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-4 border-t border-[#E2E8F0]">
                <a href="{{ route('admin.payments.index') }}" class="px-5 py-2.5 rounded-full bg-[#F1F5F9] hover:bg-[#E2E8F0] text-[#121316] text-xs font-bold transition">Batal</a>
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[#121316] hover:bg-[#0A74FF] text-[#C8FF3E] hover:text-white text-xs font-extrabold transition cursor-pointer">
                    <x-ui.icon name="plus" class="w-4 h-4" strokeWidth="2.4" />
                    <span>Simpan Tagihan</span>
                </button>
            </div>
        </form>
    </x-ui.form-page>

    <script>
        function setPaymentPreset(periodType, amount) {
            document.getElementById('payPeriodType').value = periodType;
            document.getElementById('payAmountInput').value = amount;
        }
    </script>
@endsection
