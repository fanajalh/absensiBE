@extends('layouts.student')

@section('title', 'Tagihan')

@section('content')
@php
    $unpaidTotal = (int) $payments->whereIn('status', ['BELUM', 'PENDING'])->sum('amount');
    $paidCount = $payments->where('status', 'LUNAS')->count();
@endphp

<div class="space-y-4">
    <x-student.page-header title="Tagihan PKL" :back-url="route('student.dashboard')">
        <div class="p-[15px] rounded-[24px] bg-[#C8FF3E] text-[#121316] flex items-center gap-3">
            <div class="w-[54px] h-[54px] p-1 rounded-[16px] bg-white shrink-0 flex items-center justify-center">
                <img src="/images/characters/payments.svg" alt="Tagihan" class="w-full h-full object-contain">
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[17px] font-black leading-tight tracking-tight gs-tabular">
                    Rp {{ number_format($unpaidTotal, 0, ',', '.') }}
                </div>
                <div class="text-[12px] font-semibold text-[#121316] mt-0.5">
                    Belum lunas · {{ $paidCount }} tagihan sudah lunas
                </div>
            </div>
        </div>
    </x-student.page-header>

    <div class="px-4 lg:px-0 grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse ($payments as $payment)
            @php
                $badgeCls = match($payment->status) {
                    'LUNAS' => 'bg-[#059669] text-white',
                    'WAITING' => 'bg-[#0A74FF] text-white',
                    default => 'bg-[#E11D48] text-white',
                };
            @endphp
            <div class="bg-white rounded-[24px] p-5 space-y-3">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <div class="text-[10.5px] font-extrabold text-[#0A74FF] uppercase">{{ $payment->period_type ?? 'TAGIHAN' }}</div>
                        <h3 class="text-[15px] font-extrabold text-[#121316] mt-0.5">{{ $payment->title }}</h3>
                    </div>
                    <span class="px-3 py-1 rounded-full text-[10px] font-extrabold shrink-0 {{ $badgeCls }}">
                        {{ $payment->status }}
                    </span>
                </div>

                <div class="text-[22px] font-black {{ $payment->status === 'LUNAS' ? 'text-[#059669]' : 'text-[#121316]' }} gs-tabular">
                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                </div>

                @if ($payment->status === 'LUNAS')
                    <div class="pt-3 border-t border-[#E2E8F2] space-y-2.5">
                        <div class="flex items-center justify-between text-[11px]">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#059669] text-white font-extrabold">
                                <x-ui.icon name="check" class="w-3.5 h-3.5" strokeWidth="2.4" />
                                <span>TERVERIFIKASI ADMIN</span>
                            </span>
                            @if ($payment->paid_at)
                                <span class="text-[#475569] font-bold gs-tabular">{{ $payment->paid_at->format('d M Y') }}</span>
                            @endif
                        </div>
                        <a href="{{ route('student.payments.receipt', $payment) }}" target="_blank"
                           class="w-full h-[46px] rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-xs font-extrabold flex items-center justify-center gap-2 transition">
                            <x-ui.icon name="download" class="w-4 h-4" />
                            <span>Unduh Kwitansi</span>
                        </a>
                    </div>
                @else
                    <div class="pt-3 border-t border-[#E2E8F2] space-y-2.5">
                        @if ($payment->status === 'WAITING')
                            <div class="flex items-center justify-between gap-2 px-3 py-2 rounded-2xl bg-[#0A74FF] text-white text-[11px] font-bold">
                                <span>Bukti terkirim · Menunggu verifikasi Admin</span>
                                @if ($payment->proof_url)
                                    <button type="button"
                                            data-photo-url="{{ $payment->proof_url }}" data-photo-title="Bukti Pembayaran" data-photo-caption="{{ $payment->title }}" onclick="window.openGsPhotoModal('student-proof-modal', this.dataset.photoUrl, this.dataset.photoTitle, this.dataset.photoCaption)"
                                            class="px-2.5 py-1 rounded-full bg-[#C8FF3E] text-[#121316] text-[10px] font-extrabold cursor-pointer shrink-0">
                                        Lihat Bukti
                                    </button>
                                @endif
                            </div>
                        @endif
                        <form method="POST" action="{{ route('student.payments.proof', $payment) }}" enctype="multipart/form-data" class="space-y-2.5">
                            @csrf
                            <input type="file" name="proof_photo" accept="image/*" required class="w-full text-xs file:mr-3 file:py-2 file:px-3.5 file:rounded-full file:border-0 file:bg-[#121316] file:text-[#C8FF3E] file:font-bold">
                            <button type="submit" class="w-full h-[46px] rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-xs font-extrabold cursor-pointer transition">
                                {{ $payment->status === 'WAITING' ? 'Upload Ulang Bukti Pembayaran' : 'Upload Bukti Pembayaran' }}
                            </button>
                        </form>
                    </div>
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

<x-ui.photo-modal id="student-proof-modal" default-title="Bukti Transfer Pembayaran" />
@endsection
