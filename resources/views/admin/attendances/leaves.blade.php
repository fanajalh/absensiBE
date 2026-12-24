@extends('layouts.admin')

@section('title', 'Izin & Sakit Siswa')

@section('content')
    <x-ui.page-hero
        title="Izin & Sakit Siswa"
        subtitle="Daftar seluruh pengajuan izin dan sakit siswa PKL beserta alasan dan lampiran surat dokter."
    >
        <x-slot:actions>
            <div class="flex items-center gap-1 p-1 rounded-full bg-[#005EE0] text-xs font-extrabold">
                @foreach (['' => 'Semua', 'IZIN' => 'Izin', 'SAKIT' => 'Sakit'] as $key => $label)
                    <a href="{{ route('admin.leaves.index', array_filter(['status' => $key, 'month' => $month])) }}"
                       class="px-3.5 py-1.5 rounded-full transition {{ $status === $key ? 'bg-[#C8FF3E] text-[#121316]' : 'text-white hover:bg-[#0A74FF]' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </x-slot:actions>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <x-ui.kpi-tile label="Total Pengajuan" :value="$izinTotal + $sakitTotal" tone="lime" />
            <x-ui.kpi-tile label="Pengajuan Izin" :value="$izinTotal" tone="white" value-color="text-[#0A74FF]" />
            <x-ui.kpi-tile label="Pengajuan Sakit" :value="$sakitTotal" tone="dark" value-color="text-[#FB7185]" />
        </div>
    </x-ui.page-hero>

    <div class="bg-white rounded-[26px] border border-[#E2E8F0] overflow-hidden">
        <div class="px-6 py-4 bg-[#F8FAFC] border-b border-[#E2E8F0] flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <div class="text-sm font-black text-[#121316] mr-2">Daftar Pengajuan Izin &amp; Sakit</div>
                @foreach (['' => 'Semua', 'week' => 'Mingguan', 'month' => 'Bulanan'] as $key => $label)
                    <a href="{{ route('admin.leaves.index', array_filter(['status' => $status, 'period' => $key, 'search' => $search])) }}"
                       class="px-3 py-1 rounded-full text-[11px] font-extrabold transition {{ $period === $key ? 'bg-[#121316] text-[#C8FF3E]' : 'bg-white border border-[#E2E8F0] text-[#475569] hover:border-[#121316]' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
            <form method="GET" action="{{ route('admin.leaves.index') }}" class="flex flex-wrap items-center gap-2">
                @if ($status !== '') <input type="hidden" name="status" value="{{ $status }}"> @endif
                @if ($period !== '') <input type="hidden" name="period" value="{{ $period }}"> @endif
                <div class="relative">
                    <x-ui.icon name="search" class="w-3.5 h-3.5 text-[#94A3B8] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                    <input type="search" name="search" value="{{ $search }}" placeholder="Cari nama siswa / alasan..."
                           class="pl-8 pr-3 py-2 rounded-full bg-white border border-[#E2E8F0] text-xs font-semibold text-[#121316] w-52 focus:border-[#0A74FF] outline-none">
                </div>
                <input type="month" name="month" value="{{ $month }}" onchange="this.form.submit()"
                       class="px-3.5 py-2 rounded-full bg-white border border-[#E2E8F0] text-xs font-bold text-[#121316]">
                <button type="submit" class="px-3.5 py-2 rounded-full bg-[#121316] text-[#C8FF3E] text-xs font-extrabold cursor-pointer">Cari</button>
                @if ($month !== '' || $search !== '' || $period !== '')
                    <a href="{{ route('admin.leaves.index', array_filter(['status' => $status])) }}"
                       class="px-3 py-2 rounded-full bg-[#E2E8F0] text-[#121316] text-xs font-bold">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-[#64748B] bg-white whitespace-nowrap">
                        <th class="py-3.5 px-5">Siswa</th>
                        <th class="py-3.5 px-4">Tanggal</th>
                        <th class="py-3.5 px-4">Jenis</th>
                        <th class="py-3.5 px-4">Alasan</th>
                        <th class="py-3.5 px-4">Lampiran</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F1F5F9]">
                    @forelse ($leaves as $row)
                        <tr class="hover:bg-[#F8FAFC] transition">
                            <td class="py-3.5 px-5">
                                <div class="flex items-center gap-3 min-w-0">
                                    <x-ui.avatar :user="$row->student?->user" size="w-9 h-9" rounded="rounded-xl" />
                                    <div class="min-w-0">
                                        <div class="font-extrabold text-[#121316] truncate">{{ $row->student?->user?->name ?? '-' }}</div>
                                        <div class="text-[11px] font-semibold text-[#64748B] truncate">{{ $row->student?->school?->name ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <x-ui.date-cell :date="$row->date" :highlight="true" />
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if ($row->status === 'SAKIT')
                                    <x-ui.badge tone="danger" class="whitespace-nowrap">SAKIT</x-ui.badge>
                                @else
                                    <x-ui.badge tone="brand" class="whitespace-nowrap">IZIN</x-ui.badge>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-xs text-[#334155] max-w-sm">
                                {{ $row->notes ?: '-' }}
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if ($row->attachment_url)
                                    <button type="button"
                                            data-photo-url="{{ $row->attachment_url }}" data-photo-title="Lampiran {{ $row->status }}" data-photo-caption="{{ $row->student?->user?->name ?? 'Siswa' }} · {{ $row->date?->format('d/m/Y') }}" onclick="window.openGsPhotoModal('admin-leave-photo', this.dataset.photoUrl, this.dataset.photoTitle, this.dataset.photoCaption)"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#0A74FF] hover:bg-[#0558CC] text-white text-xs font-bold cursor-pointer transition">
                                        <x-ui.icon name="image" class="w-3.5 h-3.5" />
                                        <span>Lihat Lampiran</span>
                                    </button>
                                @else
                                    <span class="text-xs font-semibold text-[#94A3B8]">Tanpa lampiran</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                <form method="POST" action="{{ route('admin.leaves.destroy', $row) }}" class="inline-block"
                                      onsubmit="return confirm('Hapus data pengajuan izin/sakit ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1.5 rounded-full bg-[#E11D48] hover:bg-[#BE123C] text-white text-xs font-bold cursor-pointer transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-sm font-semibold text-[#64748B]">
                                Belum ada pengajuan izin atau sakit.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($leaves->hasPages())
            <div class="px-6 py-4 border-t border-[#E2E8F0]">
                {{ $leaves->links() }}
            </div>
        @endif
    </div>

    <x-ui.photo-modal id="admin-leave-photo" default-title="Lampiran Izin / Sakit" />
@endsection
