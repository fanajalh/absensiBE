<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi GS/PAY/{{ $payment->id }}/{{ ($payment->paid_at ?? now())->format('Y') }} | Griyasoft</title>
    <x-ui.head />
    <style>
        body { background-color: #F3F6FB; color: #091A32; }
        @media print {
            @page { margin: 14mm; size: A4 portrait; }
            body { background-color: #FFFFFF !important; padding: 0 !important; }
            .no-print { display: none !important; }
            .kwitansi-paper {
                box-shadow: none !important;
                border: none !important;
                margin: 0 !important;
                padding: 0 !important;
                max-width: 100% !important;
            }
        }
    </style>
</head>
<body id="gs-site-no-shadows" class="min-h-screen py-6 px-4 sm:py-10 antialiased">
@php
    $paidDate = $payment->paid_at ?? $payment->updated_at ?? now();
    $invoiceNo = 'GS/PAY/' . $payment->id . '/' . $paidDate->format('Y');
    $student = $payment->student;
    $user = $student?->user;
    $isLunasDisplay = (bool) ($displayAsLunas ?? ($payment->status === 'LUNAS'));
@endphp

    {{-- Floating Action Bar (Hidden on Print) --}}
    <div class="no-print max-w-[760px] mx-auto mb-5 flex flex-wrap items-center justify-between gap-2">
        <button type="button" onclick="window.history.length > 1 ? window.history.back() : window.close()"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white text-[#121316] text-xs font-extrabold cursor-pointer">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            <span>Kembali</span>
        </button>

        <button type="button" onclick="window.print()"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-xs font-extrabold cursor-pointer transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            <span>Unduh / Print Kwitansi</span>
        </button>
    </div>

    {{-- Clean Minimal Printable Receipt Paper (1:1 Reference) --}}
    <div class="kwitansi-paper max-w-[760px] mx-auto bg-white border border-slate-200 px-8 sm:px-12 py-10 sm:py-12">
        {{-- Header Row: Logo + Griyasoft Left | KWITANSI + No Right --}}
        <div class="flex items-start justify-between gap-4 pb-5 border-b border-slate-200">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo-icon.png') }}" alt="Griyasoft" class="w-10 h-10 object-contain shrink-0">
                <div class="text-xl font-black tracking-tight leading-none">
                    <span class="text-[#091A32]">Griya</span><span class="text-[#0A74FF]">soft</span>
                </div>
            </div>
            <div class="text-right">
                <div class="text-base sm:text-lg font-black tracking-tight text-[#091A32]">KWITANSI</div>
                <div class="text-[11px] font-bold text-[#091A32] mt-1 gs-tabular">No: {{ $invoiceNo }}</div>
            </div>
        </div>

        {{-- Structured Label-Value Table --}}
        <div class="mt-6 space-y-3.5 text-xs sm:text-[13px]">
            <div class="grid grid-cols-12 gap-3 items-baseline">
                <div class="col-span-4 font-extrabold uppercase tracking-wide text-[#091A32]">DITERIMA DARI</div>
                <div class="col-span-8 font-bold text-[#091A32]">{{ $user?->name ?? 'Siswa PKL' }}</div>
            </div>
            <div class="grid grid-cols-12 gap-3 items-baseline">
                <div class="col-span-4 font-extrabold uppercase tracking-wide text-[#091A32]">SEKOLAH/INSTANSI</div>
                <div class="col-span-8 font-bold text-[#091A32]">{{ $student?->school?->name ?? '-' }}</div>
            </div>
            <div class="grid grid-cols-12 gap-3 items-baseline">
                <div class="col-span-4 font-extrabold uppercase tracking-wide text-[#091A32]">UNTUK PEMBAYARAN</div>
                <div class="col-span-8 font-bold text-[#091A32]">
                    Biaya Administrasi &amp; Fasilitas PKL Periode {{ $payment->title }}
                </div>
            </div>
            <div class="grid grid-cols-12 gap-3 items-baseline">
                <div class="col-span-4 font-extrabold uppercase tracking-wide text-[#091A32]">STATUS</div>
                @if ($isLunasDisplay)
                    <div class="col-span-8 font-extrabold text-[#1D4ED8]">LUNAS (Terverifikasi)</div>
                @elseif ($payment->status === 'WAITING')
                    <div class="col-span-8 font-extrabold text-[#D97706]">MENUNGGU VERIFIKASI ADMIN</div>
                @else
                    <div class="col-span-8 font-extrabold text-[#E11D48]">BELUM LUNAS</div>
                @endif
            </div>
        </div>

        {{-- Total Payment Strip --}}
        <div class="mt-7 py-3 px-4 rounded-xl bg-[#F8FAFC] flex items-center gap-4">
            <span class="text-xs font-extrabold uppercase tracking-wide text-[#091A32]">JUMLAH PEMBAYARAN</span>
            <span class="text-lg sm:text-xl font-black text-[#091A32] gs-tabular">
                Rp {{ number_format($payment->amount, 0, ',', '.') }},-
            </span>
        </div>

        {{-- Date Right Aligned --}}
        <div class="mt-7 text-right text-xs font-bold text-[#091A32]">
            Banjarnegara, {{ $paidDate->translatedFormat('d F Y') }}
        </div>

        {{-- Footer Note Left & Signature Right --}}
        <div class="mt-8 flex flex-col sm:flex-row sm:items-end justify-between gap-8">
            <div class="text-[10.5px] text-slate-600 space-y-2 max-w-sm leading-relaxed">
                @if ($isLunasDisplay)
                    <p>* Kwitansi ini adalah bukti pembayaran yang sah dan diterbitkan secara elektronik oleh sistem Griyasoft.</p>
                @else
                    <p>* Dokumen ini merupakan kwitansi awal untuk konfirmasi pembayaran. Status akan diubah menjadi <strong>LUNAS</strong> setelah dana diverifikasi masuk oleh Admin Griyasoft.</p>
                @endif
                <div class="pt-1 text-slate-700 font-semibold">
                    <div>Griyasoft - Software House &amp; Internship Center</div>
                    <div>hansa.griyasoft@gmail.com | 0812 6227 0465</div>
                </div>
            </div>

            <div class="text-center self-end shrink-0">
                <div class="w-48 border-t-[1.5px] border-[#091A32] pt-2">
                    <div class="text-xs font-black text-[#091A32]">Administrator Griyasoft</div>
                    <div class="text-[11px] font-semibold text-slate-600 mt-0.5">Finance Department</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
