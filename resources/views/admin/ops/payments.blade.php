@extends('layouts.admin')

@section('title', 'Pembayaran Siswa')

@section('content')
    <x-ui.page-hero
        title="Pembayaran Siswa"
        subtitle="Tagihan PKL otomatis per bulan dikelompokkan per siswa, ubah Kos ↔ PP tiap bulan dalam 1 klik, cetak kwitansi, dan verifikasi pelunasan."
    >
        <x-slot:actions>
            <form method="POST" action="{{ route('admin.payments.generate') }}" class="inline-block">
                @csrf
                <button type="submit"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-[#121316] hover:bg-[#1E293B] text-white text-xs font-extrabold transition cursor-pointer">
                    <x-ui.icon name="refresh" class="w-4 h-4" strokeWidth="2.2" />
                    <span>Sinkron Tagihan PKL</span>
                </button>
            </form>
            <a href="{{ route('admin.payments.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-xs font-extrabold transition">
                <x-ui.icon name="plus" class="w-4 h-4" strokeWidth="2.4" />
                <span>Tambah Tagihan</span>
            </a>
        </x-slot:actions>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <x-ui.kpi-tile label="Total Sudah Lunas" :value="'Rp ' . number_format($totalLunas, 0, ',', '.')" tone="lime" />
            <x-ui.kpi-tile label="Total Belum Lunas" :value="'Rp ' . number_format($totalBelum, 0, ',', '.')" tone="dark" />
        </div>
    </x-ui.page-hero>

    {{-- Search & Filter Bar --}}
    <div class="bg-white rounded-[24px] border border-[#E2E8F0] p-4 space-y-3">
        <div class="flex flex-wrap items-center gap-1.5">
            @foreach (['' => 'Semua Status', 'BELUM' => 'Belum Lunas', 'WAITING' => 'Menunggu Verifikasi', 'LUNAS' => 'Lunas'] as $key => $label)
                <a href="{{ route('admin.payments.index', array_filter(['status' => $key, 'mode' => $mode, 'student_status' => $studentStatus, 'month' => $month, 'search' => $search])) }}"
                   class="px-3.5 py-1.5 rounded-full text-xs font-extrabold transition {{ $status === $key ? 'bg-[#121316] text-[#C8FF3E]' : 'bg-[#F1F5F9] text-[#475569] hover:bg-[#E2E8F0]' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.payments.index') }}" class="grid grid-cols-1 md:grid-cols-[minmax(0,1fr)_140px_140px_165px_auto] gap-2.5 items-center">
            @if ($status !== '') <input type="hidden" name="status" value="{{ $status }}"> @endif
            <div class="relative">
                <x-ui.icon name="search" class="w-4 h-4 text-[#94A3B8] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                <input type="search" name="search" value="{{ $search }}" placeholder="Cari nama siswa, sekolah, atau nama tagihan..."
                       class="w-full pl-10 pr-4 py-2.5 rounded-full bg-[#F8FAFC] border border-[#E2E8F0] text-xs font-semibold text-[#121316] focus:bg-white focus:border-[#0A74FF] outline-none">
            </div>
            <select name="mode" onchange="this.form.submit()" class="px-3.5 py-2.5 rounded-full bg-[#F8FAFC] border border-[#E2E8F0] text-xs font-bold text-[#121316] outline-none">
                <option value="">Semua Paket</option>
                <option value="KOS" @selected($mode === 'KOS')>Boarding (Kos)</option>
                <option value="PP" @selected($mode === 'PP')>PP (Laju)</option>
            </select>
            <select name="student_status" onchange="this.form.submit()" class="px-3.5 py-2.5 rounded-full bg-[#F8FAFC] border border-[#E2E8F0] text-xs font-bold text-[#121316] outline-none">
                <option value="">Semua Siswa</option>
                <option value="APPROVED" @selected($studentStatus === 'APPROVED')>Siswa Aktif</option>
                <option value="COMPLETED" @selected($studentStatus === 'COMPLETED')>Alumni</option>
            </select>
            <input type="month" name="month" value="{{ $month }}" onchange="this.form.submit()"
                   class="px-3.5 py-2.5 rounded-full bg-[#F8FAFC] border border-[#E2E8F0] text-xs font-bold text-[#121316] outline-none">
            <div class="flex items-center gap-2 justify-end">
                <button type="submit" class="px-4 py-2.5 rounded-full bg-[#121316] hover:bg-[#0A74FF] text-[#C8FF3E] hover:text-white text-xs font-extrabold cursor-pointer transition">Cari</button>
                @if ($hasFilter)
                    <a href="{{ route('admin.payments.index') }}" class="px-3.5 py-2.5 rounded-full bg-[#E2E8F0] hover:bg-[#CBD5E1] text-[#121316] text-xs font-extrabold">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="space-y-4">
        @forelse ($students as $student)
            @php
                $bills = $student->payments;
                $studentLunas = (int) $bills->where('status', 'LUNAS')->sum('amount');
                $studentBelum = (int) $bills->where('status', '!=', 'LUNAS')->sum('amount');
                $lunasCount = $bills->where('status', 'LUNAS')->count();
                $waitingCount = $bills->where('status', 'WAITING')->count();
                $totalCount = $bills->count();
                $isAllPaid = $totalCount > 0 && $lunasCount === $totalCount;
            @endphp
            <details @if($loop->first || $hasFilter) open @endif class="group bg-white rounded-[24px] border border-[#E2E8F0] overflow-hidden">
                <summary class="flex flex-wrap items-center justify-between gap-4 px-6 py-4 cursor-pointer list-none select-none bg-[#F8FAFC] hover:bg-[#F1F5F9] border-b border-[#E2E8F0] transition">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <x-ui.avatar :user="$student->user" size="w-10 h-10" rounded="rounded-2xl" />
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-sm font-extrabold text-[#121316] truncate">{{ $student->user?->name ?? '-' }}</h2>
                                @if ($student->status === 'COMPLETED')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-[#121316] text-white">ALUMNI</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-[#0A74FF] text-white">AKTIF</span>
                                @endif
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $student->is_boarding ? 'bg-[#059669] text-white' : 'bg-[#64748B] text-white' }}">
                                    Default: {{ $student->is_boarding ? 'Kos' : 'PP' }}
                                </span>
                            </div>
                            <p class="text-[11px] font-semibold text-[#64748B] mt-0.5 truncate">
                                {{ $student->school?->name ?? 'Sekolah belum diisi' }}
                                @if ($student->start_date && $student->end_date)
                                    · {{ $student->start_date->format('d M Y') }} – {{ $student->end_date->format('d M Y') }} ({{ $student->duration_label }})
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                        @if ($waitingCount > 0)
                            <div class="px-3 py-1.5 rounded-xl bg-[#0A74FF] text-white text-xs font-extrabold">
                                {{ $waitingCount }} Bukti Baru
                            </div>
                        @endif
                        <div class="px-3 py-1.5 rounded-xl bg-white border border-[#E2E8F0] text-xs font-extrabold text-[#121316]">
                            {{ $lunasCount }}/{{ $totalCount }} Bulan Lunas
                        </div>
                        @if ($studentBelum > 0)
                            <div class="px-3 py-1.5 rounded-xl bg-[#D97706] text-white text-xs font-extrabold">
                                Sisa: Rp {{ number_format($studentBelum, 0, ',', '.') }}
                            </div>
                        @elseif ($isAllPaid)
                            <div class="px-3 py-1.5 rounded-xl bg-[#059669] text-white text-xs font-extrabold">
                                Lunas Semua
                            </div>
                        @endif
                        <div class="w-8 h-8 rounded-xl bg-white border border-[#E2E8F0] flex items-center justify-center text-[#121316] transition-transform duration-200 group-open:rotate-180">
                            <x-ui.icon name="chevron-down" class="w-4 h-4" strokeWidth="2.2" />
                        </div>
                    </div>
                </summary>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-[#64748B] bg-white whitespace-nowrap">
                                <th class="py-3 px-5">Bulan / Tagihan</th>
                                <th class="py-3 px-4">Jatuh Tempo</th>
                                <th class="py-3 px-4">Paket Tinggal</th>
                                <th class="py-3 px-4">Nominal</th>
                                <th class="py-3 px-4">Bukti Kwitansi</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F1F5F9]">
                            @forelse ($bills as $p)
                                @php
                                    $isPp = str_contains(strtoupper((string) $p->period_type), 'PP') || (int) $p->amount <= 100000;
                                @endphp
                                <tr class="hover:bg-[#F8FAFC] transition">
                                    <td class="py-3.5 px-5 min-w-[170px]">
                                        <div class="font-extrabold text-[#121316] whitespace-nowrap">{{ $p->title }}</div>
                                        @if ($p->notes)
                                            <div class="text-[11px] font-medium text-[#64748B] truncate max-w-[200px]" title="{{ $p->notes }}">{{ $p->notes }}</div>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        @if ($p->due_date)
                                            <x-ui.date-cell :date="$p->due_date" />
                                        @else
                                            <span class="text-xs font-semibold text-[#94A3B8]">-</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        @if ($p->status === 'LUNAS')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold whitespace-nowrap {{ $isPp ? 'bg-[#121316] text-white' : 'bg-[#0A74FF] text-white' }}">
                                                {{ $isPp ? 'PP (LAJU)' : 'BOARDING (KOS)' }}
                                            </span>
                                        @else
                                            <form method="POST" action="{{ route('admin.payments.toggle-mode', $p) }}" class="inline-block">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        title="Klik untuk ganti antara Boarding (Kos) Rp 300.000 dan PP (Laju) Rp 100.000"
                                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold whitespace-nowrap transition cursor-pointer {{ $isPp ? 'bg-[#121316] hover:bg-[#334155] text-white' : 'bg-[#0A74FF] hover:bg-[#0558CC] text-white' }}">
                                                    <span>{{ $isPp ? 'PP (LAJU)' : 'BOARDING (KOS)' }}</span>
                                                    <x-ui.icon name="refresh" class="w-3 h-3 shrink-0" strokeWidth="2.4" />
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 font-extrabold text-[#121316] whitespace-nowrap">
                                        Rp {{ number_format($p->amount, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        @if ($p->proof_url)
                                            <button type="button"
                                                    data-photo-url="{{ $p->proof_url }}" data-photo-title="{{ $student->user?->name ?? 'Siswa' }} — {{ $p->title }}" data-photo-caption="Bukti Kwitansi · Rp {{ number_format($p->amount, 0, ',', '.') }}" onclick="window.openGsPhotoModal('proof-modal', this.dataset.photoUrl, this.dataset.photoTitle, this.dataset.photoCaption)"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#0A74FF] hover:bg-[#0558CC] text-white text-xs font-bold whitespace-nowrap transition cursor-pointer">
                                                <x-ui.icon name="image" class="w-3.5 h-3.5 shrink-0" />
                                                <span>Lihat Bukti</span>
                                            </button>
                                        @else
                                            <span class="text-xs font-semibold text-[#94A3B8]">Belum upload</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        @if ($p->status === 'LUNAS')
                                            <x-ui.badge variant="success" class="whitespace-nowrap">LUNAS</x-ui.badge>
                                            @if ($p->paid_at)
                                                <div class="text-[10px] font-semibold text-[#64748B] mt-1">{{ $p->paid_at->format('d M Y') }}</div>
                                            @endif
                                        @elseif ($p->status === 'WAITING')
                                            <x-ui.badge variant="info" class="whitespace-nowrap">MENUNGGU VERIFIKASI</x-ui.badge>
                                        @else
                                            <x-ui.badge variant="warning" class="whitespace-nowrap">BELUM LUNAS</x-ui.badge>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center justify-end gap-1.5 flex-nowrap">
                                            <a href="{{ route('admin.payments.receipt', $p) }}" target="_blank"
                                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#121316] hover:bg-[#1E293B] text-white text-xs font-bold whitespace-nowrap transition">
                                                <x-ui.icon name="printer" class="w-3.5 h-3.5 shrink-0" />
                                                <span>Kwitansi</span>
                                            </a>
                                            @if ($p->status !== 'LUNAS')
                                                <form method="POST" action="{{ route('admin.payments.paid', $p) }}" class="inline-block"
                                                      onsubmit="return confirm('Verifikasi dana sudah masuk dan ubah status menjadi LUNAS?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-[#059669] hover:bg-[#047857] text-white text-xs font-bold whitespace-nowrap transition cursor-pointer">
                                                        <x-ui.icon name="check" class="w-3.5 h-3.5 shrink-0" strokeWidth="2.4" />
                                                        <span>Lunasi</span>
                                                    </button>
                                                </form>
                                            @endif
                                            <a href="{{ route('admin.payments.edit', $p) }}"
                                               class="px-3 py-1.5 rounded-full bg-[#F1F5F9] hover:bg-[#E2E8F0] text-[#121316] text-xs font-bold whitespace-nowrap transition">
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('admin.payments.destroy', $p) }}" class="inline-block"
                                                  onsubmit="return confirm('Hapus tagihan ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-3 py-1.5 rounded-full bg-[#E11D48] hover:bg-[#BE123C] text-white text-xs font-bold whitespace-nowrap transition cursor-pointer">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-xs font-semibold text-[#64748B]">
                                        Belum ada tagihan untuk siswa ini. Pastikan tanggal mulai & selesai PKL sudah diisi lalu klik "Sinkron Tagihan PKL".
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </details>
        @empty
            <div class="bg-white rounded-[24px] border border-[#E2E8F0] py-16 text-center text-sm font-semibold text-[#64748B]">
                {{ $hasFilter ? 'Tidak ada data pembayaran yang cocok dengan filter atau pencarian.' : 'Belum ada siswa aktif maupun tagihan pembayaran.' }}
            </div>
        @endforelse
    </div>

    <x-ui.photo-modal id="proof-modal" default-title="Bukti Kwitansi Siswa" />
@endsection
