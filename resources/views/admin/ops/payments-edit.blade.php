@extends('layouts.admin')

@section('title', 'Edit Pembayaran Siswa')

@section('content')
    <x-ui.form-page
        title="Edit Tagihan Pembayaran"
        subtitle="Ubah nominal, tipe Boarding/PP, jatuh tempo, atau status pembayaran siswa"
        :back-url="route('admin.payments.index')"
        back-label="Kembali ke Pembayaran Siswa"
    >
        <form method="POST" action="{{ route('admin.payments.update', $payment) }}" class="space-y-4 text-sm">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Siswa PKL *</label>
                    <select name="student_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1]">
                        @foreach ($students as $st)
                            <option value="{{ $st->id }}" @selected(old('student_id', $payment->student_id) == $st->id)>{{ $st->user?->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Bulan / Periode Tagihan *</label>
                    <input type="text" name="title" value="{{ old('title', $payment->title) }}" required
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
                            class="py-2.5 px-4 rounded-xl bg-[#0A74FF] text-white text-xs font-extrabold cursor-pointer hover:bg-[#005EE0] transition">
                        PP / Laju · Rp 100.000
                    </button>
                </div>
                <input type="hidden" name="period_type" id="payPeriodType" value="{{ old('period_type', $payment->period_type ?? 'PERIODE BULANAN') }}">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Nominal (Rp) *</label>
                    <input type="number" name="amount" id="payAmountInput" value="{{ old('amount', $payment->amount) }}" required min="0"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none gs-tabular">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Jatuh Tempo</label>
                    <input type="date" name="due_date" value="{{ old('due_date', $payment->due_date?->toDateString()) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Status</label>
                    <select name="status" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1]">
                        @foreach (['BELUM', 'WAITING', 'LUNAS'] as $st)
                            <option value="{{ $st }}" @selected(old('status', $payment->status) === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-4 border-t border-[#E2E8F0]">
                <a href="{{ route('admin.payments.index') }}" class="px-5 py-2.5 rounded-full bg-[#F1F5F9] hover:bg-[#E2E8F0] text-[#121316] text-xs font-bold transition">Batal</a>
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[#121316] hover:bg-[#0A74FF] text-[#C8FF3E] hover:text-white text-xs font-extrabold transition cursor-pointer">
                    <x-ui.icon name="check" class="w-4 h-4" strokeWidth="2.4" />
                    <span>Simpan Perubahan</span>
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
