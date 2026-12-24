@extends('layouts.admin')

@section('title', 'Jurnal Siswa PKL')
@section('page_title', 'Jurnal Siswa PKL')

@section('content')
    <div class="space-y-5">
        <section class="bg-[#0A74FF] rounded-[28px] p-5 sm:p-6 text-white flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black tracking-tight">Pantauan Jurnal Harian Siswa</h1>
                <p class="text-xs sm:text-sm text-[#EAF2FF] mt-0.5">Seluruh jurnal PKL dikelompokkan per siswa (termasuk yang belum memiliki mentor).</p>
            </div>
            <div class="flex items-center gap-1 p-1 rounded-full bg-[#005EE0] text-xs font-extrabold">
                @foreach (['' => 'Semua', 'PENDING' => 'Menunggu', 'APPROVED' => 'Disetujui', 'REVISION' => 'Revisi'] as $key => $label)
                    <a href="{{ route('admin.journals.index', array_filter(['status' => $key, 'period' => $period, 'search' => $search])) }}"
                       class="px-3.5 py-1.5 rounded-full transition {{ $status === $key ? 'bg-[#C8FF3E] text-[#121316]' : 'text-white hover:bg-[#0A74FF]' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </section>

        <div class="bg-white rounded-[22px] border border-[#E2E8F0] px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-1.5">
                @foreach (['' => 'Semua Periode', 'week' => 'Mingguan', 'month' => 'Bulanan'] as $key => $label)
                    <a href="{{ route('admin.journals.index', array_filter(['status' => $status, 'period' => $key, 'search' => $search])) }}"
                       class="px-3 py-1.5 rounded-full text-xs font-extrabold transition {{ $period === $key ? 'bg-[#121316] text-[#C8FF3E]' : 'bg-[#F1F5F9] text-[#475569] hover:bg-[#E2E8F0]' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
            <form method="GET" action="{{ route('admin.journals.index') }}" class="flex items-center gap-2 flex-1 max-w-md justify-end">
                @if ($status !== '') <input type="hidden" name="status" value="{{ $status }}"> @endif
                @if ($period !== '') <input type="hidden" name="period" value="{{ $period }}"> @endif
                <div class="relative flex-1">
                    <x-ui.icon name="search" class="w-4 h-4 text-[#94A3B8] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                    <input type="search" name="search" value="{{ $search }}" placeholder="Cari siswa, sekolah, atau judul..."
                           class="w-full pl-9 pr-3 py-2 rounded-full bg-[#F8FAFC] border border-[#E2E8F0] text-xs font-semibold text-[#121316] focus:bg-white focus:border-[#0A74FF] outline-none">
                </div>
                <button type="submit" class="px-4 py-2 rounded-full bg-[#121316] hover:bg-[#0A74FF] text-[#C8FF3E] hover:text-white text-xs font-extrabold cursor-pointer transition">Cari</button>
                @if ($search !== '' || $period !== '' || $status !== '')
                    <a href="{{ route('admin.journals.index') }}" class="px-3 py-2 rounded-full bg-[#F1F5F9] text-[#334155] text-xs font-extrabold">Reset</a>
                @endif
            </form>
        </div>

        <div class="space-y-4">
            @forelse ($groupedJournals as $group)
                @php
                    $student = $group['student'];
                    $items = $group['journals'];
                    $pendingCount = $group['pending_count'];
                @endphp
                <details @if($loop->first) open @endif class="group bg-white rounded-[24px] border border-[#E2E8F0] overflow-hidden">
                    <summary class="flex flex-wrap items-center justify-between gap-4 px-6 py-4 cursor-pointer list-none select-none bg-[#F8FAFC] hover:bg-[#F1F5F9] border-b border-[#E2E8F0] transition">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <x-ui.avatar :user="$student?->user" size="w-10 h-10" rounded="rounded-2xl" />
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="text-sm font-extrabold text-[#121316] truncate">{{ $student?->user?->name ?? 'Siswa' }}</h2>
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#121316] text-white text-[10px] font-extrabold">
                                        {{ $items->count() }} Jurnal
                                    </span>
                                </div>
                                <p class="text-[11px] font-semibold text-[#64748B] mt-0.5 truncate">
                                    {{ $student?->school?->name ?? '-' }} &middot; Mentor: {{ $student?->mentor?->name ?? 'Belum ditentukan' }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2.5 shrink-0">
                            @if ($pendingCount > 0)
                                <span class="px-3 py-1.5 rounded-xl bg-[#0A74FF] text-white text-xs font-extrabold">
                                    {{ $pendingCount }} Menunggu
                                </span>
                            @else
                                <span class="px-3 py-1.5 rounded-xl bg-[#059669] text-white text-xs font-extrabold">
                                    Selesai Direview
                                </span>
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
                                    <th class="py-3 px-5">Tanggal</th>
                                    <th class="py-3 px-4">Kegiatan Harian</th>
                                    <th class="py-3 px-4">Foto</th>
                                    <th class="py-3 px-4">Status</th>
                                    <th class="py-3 px-5 text-right">Review</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F1F5F9]">
                                @foreach ($items as $journal)
                                    @php
                                        $statusUpper = strtoupper((string) ($journal->status ?: 'SUBMITTED'));
                                        $isApproved = in_array($statusUpper, ['APPROVED', 'REVIEWED'], true);
                                        $isRevision = $statusUpper === 'REVISION';
                                        $badgeTone = $isApproved ? 'success' : ($isRevision ? 'warning' : 'brand');
                                        $statusLabel = $isApproved ? 'DISETUJUI' : ($isRevision ? 'REVISI' : 'MENUNGGU');
                                    @endphp
                                    <tr class="hover:bg-[#F8FAFC] transition align-top">
                                        <td class="py-3.5 px-5 whitespace-nowrap">
                                            <x-ui.date-cell :date="$journal->date" :highlight="! $isApproved" />
                                        </td>
                                        <td class="py-3.5 px-4 max-w-md">
                                            <div class="font-extrabold text-[#121316]">{{ $journal->title ?: 'Kegiatan Harian PKL' }}</div>
                                            <p class="text-xs text-[#475569] mt-0.5 leading-relaxed">{{ $journal->activity }}</p>
                                            @if ($journal->obstacles)
                                                <div class="text-[11px] font-bold text-[#D97706] mt-1">Kendala: {{ $journal->obstacles }}</div>
                                            @endif
                                            @if ($journal->mentor_note)
                                                <div class="text-[11px] font-semibold text-[#059669] mt-1">Catatan: {{ $journal->mentor_note }}</div>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            @if ($journal->photo_url)
                                                <button type="button"
                                                        data-photo-url="{{ $journal->photo_url }}" data-photo-title="{{ $journal->title ?: 'Foto Jurnal' }}" data-photo-caption="{{ $student?->user?->name ?? 'Siswa' }} · {{ $journal->date?->format('d M Y') }}" onclick="window.openGsPhotoModal('admin-journal-photo-modal', this.dataset.photoUrl, this.dataset.photoTitle, this.dataset.photoCaption)"
                                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#0A74FF] hover:bg-[#0558CC] text-white text-xs font-bold transition cursor-pointer">
                                                    <x-ui.icon name="image" class="w-3.5 h-3.5" />
                                                    <span>Lihat Foto</span>
                                                </button>
                                            @else
                                                <span class="text-xs font-semibold text-[#94A3B8]">-</span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            <x-ui.badge :tone="$badgeTone" class="whitespace-nowrap">{{ $statusLabel }}</x-ui.badge>
                                        </td>
                                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                            <form method="POST" action="{{ route('admin.journals.review', $journal) }}" class="inline-flex items-center justify-end gap-1.5 flex-nowrap">
                                                @csrf
                                                @method('PATCH')
                                                <input type="text"
                                                       name="mentor_note"
                                                       value="{{ $journal->mentor_note }}"
                                                       placeholder="Catatan (opsional)..."
                                                       class="w-44 px-3 py-1.5 rounded-full bg-[#F8FAFC] border border-[#E2E8F0] text-xs font-medium text-[#121316] placeholder:text-[#94A3B8] focus:bg-white focus:border-[#0A74FF] outline-none transition">
                                                @if (! $isApproved)
                                                    <button type="submit" name="status" value="APPROVED"
                                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-[#059669] hover:bg-[#047857] text-white text-xs font-bold whitespace-nowrap transition cursor-pointer">
                                                        <x-ui.icon name="check" class="w-3.5 h-3.5" strokeWidth="2.4" />
                                                        <span>Setujui</span>
                                                    </button>
                                                @endif
                                                <button type="submit"
                                                        name="status"
                                                        value="REVISION"
                                                        class="px-3 py-1.5 rounded-full bg-[#121316] hover:bg-[#23262E] text-white text-xs font-bold whitespace-nowrap transition cursor-pointer">
                                                    Revisi
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </details>
            @empty
                <div class="bg-white rounded-[26px] border border-[#E2E8F0] p-10 text-center space-y-2">
                    <img src="/images/characters/journal_notes.svg" alt="Kosong" class="w-28 h-28 mx-auto object-contain">
                    <div class="text-sm font-extrabold text-[#121316]">Belum Ada Jurnal</div>
                    <p class="text-xs text-[#475569]">Jurnal harian siswa PKL akan tampil di sini.</p>
                </div>
            @endforelse
        </div>
    </div>

    <x-ui.photo-modal id="admin-journal-photo-modal" default-title="Foto Jurnal Harian" />
@endsection
