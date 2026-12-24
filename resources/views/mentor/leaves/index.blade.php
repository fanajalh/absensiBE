@extends('layouts.admin')

@section('title', 'Izin & Sakit Siswa Bimbingan')
@section('page_title', 'Izin & Sakit Siswa Bimbingan')

@section('content')
    <x-ui.page-hero
        title="Izin & Sakit Siswa"
        subtitle="Daftar pengajuan izin dan sakit siswa bimbingan Anda lengkap dengan alasan dan lampiran surat."
    >
        <x-slot:actions>
            <div class="flex items-center gap-1 p-1 rounded-full bg-[#005EE0] text-xs font-extrabold">
                @foreach (['' => 'Semua', 'IZIN' => 'Izin', 'SAKIT' => 'Sakit'] as $key => $label)
                    <a href="{{ route('mentor.leaves.index', array_filter(['status' => $key, 'month' => $month])) }}"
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
            <div class="text-sm font-black text-[#121316]">Daftar Izin &amp; Sakit Siswa Bimbingan</div>
            <form method="GET" action="{{ route('mentor.leaves.index') }}" class="flex items-center gap-2">
                @if ($status !== '')
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif
                <input type="month" name="month" value="{{ $month }}" onchange="this.form.submit()"
                       class="px-3.5 py-2 rounded-full bg-white border border-[#E2E8F0] text-xs font-bold text-[#121316]">
                @if ($month !== '')
                    <a href="{{ route('mentor.leaves.index', array_filter(['status' => $status])) }}"
                       class="px-3 py-2 rounded-full bg-[#121316] text-white text-xs font-bold">Reset</a>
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
                        <th class="py-3.5 px-5 text-right">Lampiran</th>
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
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                @if ($row->attachment_url)
                                    <button type="button"
                                            data-photo-url="{{ $row->attachment_url }}" data-photo-title="Lampiran {{ $row->status }}" data-photo-caption="{{ $row->student?->user?->name ?? 'Siswa' }} · {{ $row->date?->format('d/m/Y') }}" onclick="window.openGsPhotoModal('mentor-leave-photo', this.dataset.photoUrl, this.dataset.photoTitle, this.dataset.photoCaption)"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#0A74FF] hover:bg-[#0558CC] text-white text-xs font-bold cursor-pointer transition">
                                        <x-ui.icon name="image" class="w-3.5 h-3.5" />
                                        <span>Lihat Lampiran</span>
                                    </button>
                                @else
                                    <span class="text-xs font-semibold text-[#94A3B8]">Tanpa lampiran</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-sm font-semibold text-[#64748B]">
                                Belum ada pengajuan izin atau sakit dari siswa bimbingan Anda.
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

    <x-ui.photo-modal id="mentor-leave-photo" />
@endsection
