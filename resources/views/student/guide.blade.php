@extends('layouts.student')

@section('title', 'Panduan Aplikasi')

@section('content')
@php
    $guides = [
        [
            'title' => 'Absen Masuk & Pulang',
            'steps' => [
                'Buka tab Home lalu tekan tombol Absen Masuk Sekarang atau Absen Pulang Sekarang.',
                'Pastikan GPS aktif dan berada dalam radius kantor (kecuali saat Admin menonaktifkan wajib GPS untuk shift atau WFH).',
                'Ambil foto selfie secara langsung, lalu kirim hingga muncul konfirmasi berhasil.',
            ],
        ],
        [
            'title' => 'Jam Kerja & Hari Libur Griyasoft',
            'steps' => [
                'Jam masuk, batas terlambat, dan jam pulang mengikuti jadwal aktif yang tampil di Dashboard.',
                'Hari libur operasional Griyasoft adalah setiap hari Senin dan Selasa (Sabtu & Minggu tetap masuk seperti biasa).',
            ],
        ],
        [
            'title' => 'Jurnal & Logbook Harian',
            'steps' => [
                'Buka tab Jurnal di navigasi bawah, lalu tekan tombol + Isi Jurnal.',
                'Tuliskan aktivitas hari ini, kendala bila ada, dan simpan agar mentor dapat memverifikasi.',
            ],
        ],
        [
            'title' => 'Pengajuan Izin & Sakit',
            'steps' => [
                'Pilih tab Izin di navigasi bawah (sebelah kanan tombol kamera).',
                'Tentukan jenis pengajuan (Izin atau Sakit), rentang tanggal, alasan, dan foto surat dokter jika diperlukan.',
            ],
        ],
        [
            'title' => 'Tagihan Bulanan & Kwitansi',
            'steps' => [
                'Buka menu Tagihan untuk melihat rincian biaya PKL per bulan (Kos atau PP).',
                'Upload foto bukti transfer; setelah Admin memverifikasi menjadi LUNAS, kwitansi resmi siap diunduh.',
            ],
        ],
        [
            'title' => 'Status Alumni & Keamanan',
            'steps' => [
                'Dilarang menggunakan Fake GPS atau Mock Location karena sistem otomatis menolak presensi.',
                'Saat masa PKL berakhir, akun otomatis berpindah menjadi Alumni (akses absen ditutup, namun Riwayat, Jurnal, Tagihan & Testimoni tetap terbuka).',
            ],
        ],
    ];
@endphp

<div class="space-y-4">
    <x-student.page-header
        title="Panduan Aplikasi"
        subtitle="Panduan lengkap penggunaan presensi, jadwal libur, jurnal harian, izin, dan pembayaran PKL Griyasoft."
        :back-url="route('student.profile')"
    />

    <div class="px-4 lg:px-0 space-y-3">
        @foreach ($guides as $g)
            <div class="bg-white rounded-[22px] p-5 space-y-2.5">
                <h2 class="text-[15px] font-black text-[#121316] tracking-tight">{{ $g['title'] }}</h2>
                <div class="border-t border-[#F1F5F9] pt-2.5 space-y-2">
                    @foreach ($g['steps'] as $i => $step)
                        <div class="flex items-start gap-2.5 text-[13px] text-[#334155] leading-relaxed">
                            <span class="font-black text-[#0A74FF] gs-tabular w-5 shrink-0">{{ $i + 1 }}.</span>
                            <span>{{ $step }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
