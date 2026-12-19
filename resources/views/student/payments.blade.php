@extends('layouts.student')

@section('title', 'Tagihan')

@section('content')
@php
    $unpaidTotal = (int) $payments->whereIn('status', ['BELUM', 'PENDING'])->sum('amount');
    $paidCount = $payments->where('status', 'LUNAS')->count();
@endphp

<div class="space-y-4">
    <section class="bg-[#0A74FF] rounded-b-[32px] lg:rounded-[30px] px-4 sm:px-5 pt-5 pb-6 text-white">
        <div class="flex items-center justify-between mb-3.5">
            <h1 class="text-[22px] font-black tracking-tight">Tagihan PKL</h1>
            <a href="{{ route('student.dashboard') }}" class="px-3 py-1 rounded-full bg-[#005EE0] text-xs font-bold">Kembali</a>
        </div>

        <div class="p-[15px] rounded-[24px] bg-[#C8FF3E] text-[#121316] flex items-center gap-3">
            <div class="w-[54px] h-[54px] p-1 rounded-[16px] bg-white shrink-0 flex items-center justify-center">
                <img src="/images/characters/payments.svg" alt="Tagihan" class="w-full h-full object-contain">
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[17px] font-black leading-tight tracking-tight gs-tabular">
                    Rp {{ number_format($unpaidTotal, 0, ',', '.') }}
                </div>
                <div class="text-[12px] font-semibold text-[#121316]/80 mt-0.5">
                    Belum lunas · {{ $paidCount }} tagihan sudah lunas
                </div>
            </div>
        </div>
    </section>

    <div class="px-4 lg:px-0 grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse ($payments as $payment)
            <div class="bg-white rounded-[24px] p-5 space-y-3">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <div class="text-[10.5px] font-extrabold text-[#0A74FF] uppercase">{{ $payment->period_type ?? 'TAGIHAN' }}</div>
                        <h3 class="text-[15px] font-extrabold text-[#121316] mt-0.5">{{ $payment->title }}</h3>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold {{ $payment->status === 'LUNAS' ? 'bg-[#ECFDF5] text-[#059669]' : ($payment->status === 'WAITING' ? 'bg-[#EAF2FF] text-[#0A74FF]' : 'bg-[#FFF1F2] text-[#E11D48]') }}">
                        {{ $payment->status }}
                    </span>
                </div>

                <div class="text-[22px] font-black {{ $payment->status === 'LUNAS' ? 'text-[#059669]' : 'text-[#121316]' }} gs-tabular">
                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                </div>

                @if ($payment->status === 'LUNAS')
                    <div class="pt-3 border-t border-[#E2E8F2] space-y-2.5">
                        <div class="flex items-center justify-between text-[11px]">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#ECFDF5] text-[#059669] font-extrabold">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                <span>TERVERIFIKASI ADMIN</span>
                            </span>
                            @if ($payment->paid_at)
                                <span class="text-[#475569] font-bold gs-tabular">{{ $payment->paid_at->format('d M Y') }}</span>
                            @endif
                        </div>
                        <a href="{{ route('student.payments.receipt', $payment) }}" target="_blank"
                           class="w-full h-[46px] rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-xs font-extrabold flex items-center justify-center gap-2 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span>Unduh Kwitansi</span>
                        </a>
                    </div>
                @else
                    <form method="POST" action="{{ route('student.payments.proof', $payment) }}" enctype="multipart/form-data" class="pt-3 border-t border-[#E2E8F2] space-y-2.5">
                        @csrf
                        <input type="file" name="proof_photo" accept="image/*" required class="w-full text-xs file:mr-3 file:py-2 file:px-3.5 file:rounded-full file:border-0 file:bg-[#EAF2FF] file:text-[#0A74FF] file:font-bold">
                        <button type="submit" class="w-full h-[46px] rounded-full bg-[#121316] text-[#C8FF3E] text-xs font-extrabold cursor-pointer">
                            Upload Bukti Pembayaran
                        </button>
                    </form>
                @endif
            </div>
        @empty
            <div class="md:col-span-2 bg-white rounded-[24px] p-8 text-center space-y-2">
                <img src="/images/characters/payments.svg" alt="Kosong" class="w-28 h-28 mx-auto object-contain">
                <div class="text-sm font-extrabold text-[#121316]">Tidak Ada Tagihan</div>
                <p class="text-xs text-[#475569]">Semua administrasi PKL Anda dalam kondisi aman.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
