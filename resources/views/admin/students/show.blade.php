@extends('layouts.admin')

@section('title', 'Detail Siswa - ' . ($student->user?->name ?? 'Siswa'))
@section('page_title', 'Detail Siswa')

@section('content')
@php
    $rawPhone = preg_replace('/\D+/', '', (string) ($student->phone ?: $student->user?->phone));
    $waPhone = $rawPhone !== ''
        ? (str_starts_with($rawPhone, '0') ? '62'.substr($rawPhone, 1) : $rawPhone)
        : null;
    $displayPhone = $student->phone ?: ($student->user?->phone ?: '-');
    $statusCls = match ($student->status) {
        'APPROVED' => 'bg-[#059669] text-white',
        'COMPLETED' => 'bg-[#121316] text-[#C8FF3E]',
        'PENDING' => 'bg-[#D97706] text-white',
        default => 'bg-[#E11D48] text-white',
    };
@endphp

<div class="space-y-5">
    {{-- Hero Profile Banner --}}
    <x-ui.page-hero
        badge="Detail Peserta PKL"
        :title="$student->user?->name ?? 'Siswa PKL'"
        :subtitle="($student->user?->email ?? '-') . ' · ' . ($student->school?->name ?? 'Sekolah belum diisi')"
    >
        <x-slot:actions>
            <a href="{{ route('admin.students.index') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#005EE0] hover:bg-[#004DB8] text-white text-xs font-extrabold transition">
                <x-ui.icon name="arrow-left" class="w-4 h-4" strokeWidth="2.4" />
                <span>Kembali</span>
            </a>
            <a href="{{ route('admin.attendances.student', $student) }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white text-[#121316] hover:bg-[#EAF2FF] text-xs font-extrabold transition">
                <x-ui.icon name="calendar" class="w-4 h-4" strokeWidth="2.2" />
                <span>Riwayat Absensi</span>
            </a>
            <a href="{{ route('admin.students.edit', $student) }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-xs font-extrabold transition">
                <x-ui.icon name="edit" class="w-4 h-4" strokeWidth="2.4" />
                <span>Edit Data</span>
            </a>
        </x-slot:actions>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            <x-ui.kpi-tile label="Total Hadir" :value="$summary['hadir']" tone="lime" />
            <x-ui.kpi-tile label="Terlambat" :value="$summary['terlambat']" tone="white" value-color="text-[#D97706]" />
            <x-ui.kpi-tile label="Izin / Sakit" :value="$summary['izin_sakit']" tone="white" value-color="text-[#0A74FF]" />
            <x-ui.kpi-tile label="Belum Lunas" :value="'Rp ' . number_format($summary['unpaid_amount'], 0, ',', '.')" tone="dark" value-color="text-[#FB7185]" />
        </div>
    </x-ui.page-hero>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        {{-- Left Column: Complete Biodata & Contact Info --}}
        <section class="lg:col-span-5 bg-white rounded-[26px] border border-[#E2E8F0] overflow-hidden">
            <div class="px-6 py-5 bg-[#F8FAFC] border-b border-[#E2E8F0] flex items-center gap-4">
                <x-ui.avatar :user="$student->user" size="w-16 h-16" rounded="rounded-2xl" />
                <div class="min-w-0 flex-1">
                    <h3 class="text-base font-black text-[#121316] truncate">{{ $student->user?->name ?? '-' }}</h3>
                    <p class="text-xs font-semibold text-[#64748B] truncate">{{ $student->user?->email ?? '-' }}</p>
                    <div class="mt-2 flex flex-wrap items-center gap-1.5">
                        <span class="px-2.5 py-0.5 rounded-full text-[10.5px] font-extrabold {{ $statusCls }}">{{ $student->status }}</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-[#EAF2FF] text-[#0A74FF] text-[10.5px] font-extrabold">{{ $student->gender ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <div class="p-6 divide-y divide-[#F1F5F9] text-xs">
                <div class="py-3 flex items-center justify-between gap-4">
                    <span class="text-[#64748B] font-semibold shrink-0">No. HP / WhatsApp</span>
                    <div class="text-right">
                        <div class="font-extrabold text-[#121316] gs-tabular">{{ $displayPhone }}</div>
                        @if ($waPhone)
                            <a href="https://wa.me/{{ $waPhone }}" target="_blank" rel="noopener"
                               class="inline-flex items-center gap-1 mt-1 px-2.5 py-0.5 rounded-full bg-[#059669] hover:bg-[#047857] text-white text-[10.5px] font-extrabold transition">
                                <x-ui.icon name="phone" class="w-3 h-3" />
                                <span>Chat WhatsApp</span>
                            </a>
                        @endif
                    </div>
                </div>

                <div class="py-3 flex items-start justify-between gap-4">
                    <span class="text-[#64748B] font-semibold shrink-0">Alamat Lengkap</span>
                    <span class="font-bold text-[#121316] text-right leading-relaxed">{{ $student->address ?: '-' }}</span>
                </div>

                <div class="py-3 flex items-center justify-between gap-4">
                    <span class="text-[#64748B] font-semibold shrink-0">NIS</span>
                    <span class="font-extrabold text-[#121316] text-right gs-tabular">{{ $student->nis ?: '-' }}</span>
                </div>

                <div class="py-3 flex items-center justify-between gap-4">
                    <span class="text-[#64748B] font-semibold shrink-0">Asal Sekolah</span>
                    <span class="font-extrabold text-[#121316] text-right">{{ $student->school?->name ?? '-' }}</span>
                </div>

                <div class="py-3 flex items-center justify-between gap-4">
                    <span class="text-[#64748B] font-semibold shrink-0">Program Keahlian</span>
                    <span class="font-extrabold text-[#0A74FF] text-right">{{ $student->major?->name ?? '-' }}</span>
                </div>

                <div class="py-3 flex items-center justify-between gap-4">
                    <span class="text-[#64748B] font-semibold shrink-0">Mentor Pembimbing</span>
                    <span class="font-extrabold text-[#121316] text-right">{{ $student->mentor?->name ?? 'Belum ditentukan' }}</span>
                </div>

                <div class="py-3 flex items-center justify-between gap-4">
                    <span class="text-[#64748B] font-semibold shrink-0">Fasilitas Laptop</span>
                    <span class="font-extrabold text-[#121316] text-right">{{ $student->has_laptop ? 'Bawa Sendiri' : 'Pinjam Kantor' }}</span>
                </div>

                <div class="py-3 flex items-center justify-between gap-4">
                    <span class="text-[#64748B] font-semibold shrink-0">Tempat Tinggal</span>
                    <span class="font-extrabold text-[#121316] text-right">{{ $student->is_boarding ? 'Kos / Boarding' : 'Reguler / PP (Laju)' }}</span>
                </div>

                <div class="py-3 flex items-center justify-between gap-4">
                    <span class="text-[#64748B] font-semibold shrink-0">Masa PKL</span>
                    <span class="font-extrabold text-[#121316] text-right gs-tabular">
                        {{ $student->start_date?->format('d/m/Y') ?? '-' }} – {{ $student->end_date?->format('d/m/Y') ?? '-' }}
                    </span>
                </div>

                <div class="py-3 flex items-center justify-between gap-4">
                    <span class="text-[#64748B] font-semibold shrink-0">Durasi</span>
                    <span class="font-extrabold text-[#121316] text-right">{{ $student->duration_label ?? '-' }}</span>
                </div>

                <div class="py-3 flex items-center justify-between gap-4">
                    <span class="text-[#64748B] font-semibold shrink-0">Tanggal Daftar</span>
                    <span class="font-bold text-[#475569] text-right gs-tabular">{{ $student->created_at?->translatedFormat('d M Y, H:i') ?? '-' }}</span>
                </div>
            </div>
        </section>

        {{-- Right Column: Recent Attendances, Journals & Payments --}}
        <div class="lg:col-span-7 space-y-5">
            {{-- Recent Attendances --}}
            <section class="bg-white rounded-[26px] border border-[#E2E8F0] overflow-hidden">
                <div class="px-6 py-4 bg-[#F8FAFC] border-b border-[#E2E8F0] flex items-center justify-between gap-2">
                    <h3 class="text-sm font-black text-[#121316]">Presensi Terakhir</h3>
                    <a href="{{ route('admin.attendances.student', $student) }}" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#EAF2FF] hover:bg-[#0A74FF] text-[#0A74FF] hover:text-white text-xs font-extrabold transition">
                        <span>Lihat 1 Bulan</span>
                        <x-ui.icon name="arrow-right" class="w-3.5 h-3.5" strokeWidth="2.4" />
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <tbody class="divide-y divide-[#F1F5F9]">
                            @forelse ($recentAttendances as $att)
                                <tr class="hover:bg-[#F8FAFC]">
                                    <td class="py-3 px-6 whitespace-nowrap font-bold text-[#121316] gs-tabular">{{ $att->date?->translatedFormat('d M Y') }}</td>
                                    <td class="py-3 px-4 whitespace-nowrap font-semibold text-[#475569] gs-tabular">
                                        IN {{ $att->check_in_at?->format('H:i') ?? '--:--' }} · OUT {{ $att->check_out_at?->format('H:i') ?? '--:--' }}
                                    </td>
                                    <td class="py-3 px-6 text-right whitespace-nowrap">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold {{ in_array($att->status, ['HADIR']) ? 'bg-[#059669] text-white' : ($att->status === 'TERLAMBAT' ? 'bg-[#D97706] text-white' : ($att->status === 'SAKIT' ? 'bg-[#E11D48] text-white' : 'bg-[#0A74FF] text-white')) }}">
                                            {{ $att->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-8 text-center text-[#64748B] font-semibold">Belum ada data presensi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- Recent Journals --}}
            <section class="bg-white rounded-[26px] border border-[#E2E8F0] overflow-hidden">
                <div class="px-6 py-4 bg-[#F8FAFC] border-b border-[#E2E8F0] flex items-center justify-between gap-2">
                    <h3 class="text-sm font-black text-[#121316]">Jurnal Harian Terakhir</h3>
                    <a href="{{ route('admin.journals.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#EAF2FF] hover:bg-[#0A74FF] text-[#0A74FF] hover:text-white text-xs font-extrabold transition">
                        <span>Semua Jurnal</span>
                        <x-ui.icon name="arrow-right" class="w-3.5 h-3.5" strokeWidth="2.4" />
                    </a>
                </div>
                <div class="divide-y divide-[#F1F5F9]">
                    @forelse ($recentJournals as $j)
                        <div class="px-6 py-3.5 flex items-start justify-between gap-3 text-xs">
                            <div class="min-w-0">
                                <div class="font-extrabold text-[#121316] truncate">{{ $j->title ?: 'Kegiatan Harian' }}</div>
                                <div class="text-[#64748B] mt-0.5 line-clamp-2">{{ $j->activity }}</div>
                                <div class="text-[11px] font-semibold text-[#94A3B8] mt-1 gs-tabular">{{ $j->date?->translatedFormat('d M Y') }}</div>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold shrink-0 {{ in_array(strtoupper((string) $j->status), ['APPROVED', 'REVIEWED']) ? 'bg-[#059669] text-white' : (strtoupper((string) $j->status) === 'REVISION' ? 'bg-[#D97706] text-white' : 'bg-[#0A74FF] text-white') }}">
                                {{ $j->status ?: 'SUBMITTED' }}
                            </span>
                        </div>
                    @empty
                        <div class="py-8 text-center text-xs text-[#64748B] font-semibold">Belum ada jurnal harian.</div>
                    @endforelse
                </div>
            </section>

            {{-- Payments Summary --}}
            <section class="bg-white rounded-[26px] border border-[#E2E8F0] overflow-hidden">
                <div class="px-6 py-4 bg-[#F8FAFC] border-b border-[#E2E8F0] flex items-center justify-between gap-2">
                    <h3 class="text-sm font-black text-[#121316]">Riwayat Tagihan &amp; Pembayaran</h3>
                    <a href="{{ route('admin.payments.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#EAF2FF] hover:bg-[#0A74FF] text-[#0A74FF] hover:text-white text-xs font-extrabold transition">
                        <span>Kelola Pembayaran</span>
                        <x-ui.icon name="arrow-right" class="w-3.5 h-3.5" strokeWidth="2.4" />
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <tbody class="divide-y divide-[#F1F5F9]">
                            @forelse ($payments as $p)
                                <tr class="hover:bg-[#F8FAFC]">
                                    <td class="py-3 px-6">
                                        <div class="font-extrabold text-[#121316]">{{ $p->title }}</div>
                                        <div class="text-[11px] text-[#64748B]">{{ $p->period_type }}</div>
                                    </td>
                                    <td class="py-3 px-4 font-extrabold text-[#121316] whitespace-nowrap gs-tabular">
                                        Rp {{ number_format((int) $p->amount, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 px-6 text-right whitespace-nowrap">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $p->status === 'LUNAS' ? 'bg-[#059669] text-white' : ($p->status === 'WAITING' ? 'bg-[#D97706] text-white' : 'bg-[#E11D48] text-white') }}">
                                            {{ $p->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-8 text-center text-[#64748B] font-semibold">Belum ada tagihan pembayaran.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
