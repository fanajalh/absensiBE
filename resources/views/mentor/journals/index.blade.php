@extends('layouts.admin')

@section('title', 'Jurnal Siswa Bimbingan')
@section('page_title', 'Jurnal Siswa Bimbingan')

@section('content')
    <div class="space-y-5">
        <section class="bg-[#0A74FF] rounded-[28px] p-5 sm:p-6 text-white flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#005EE0] text-[#C8FF3E] text-[10px] font-extrabold uppercase">Panel Mentor</span>
                <h1 class="text-2xl font-black tracking-tight mt-1">Review Jurnal Harian</h1>
                <p class="text-xs sm:text-sm text-[#EAF2FF] mt-0.5">Periksa laporan aktivitas harian siswa bimbingan dan berikan catatan mentor.</p>
            </div>
            <div class="flex items-center gap-1 p-1 rounded-full bg-[#005EE0] text-xs font-extrabold">
                @foreach (['' => 'Semua', 'PENDING' => 'Menunggu', 'APPROVED' => 'Disetujui', 'REVISION' => 'Revisi'] as $key => $label)
                    <a href="{{ route('mentor.journals.index', array_filter(['status' => $key])) }}"
                       class="px-3.5 py-1.5 rounded-full transition {{ $status === $key ? 'bg-[#C8FF3E] text-[#121316]' : 'text-white/85 hover:text-white' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </section>

        <div class="space-y-4">
            @forelse ($journals as $journal)
                <div class="bg-white rounded-[26px] p-5 sm:p-6 space-y-3">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-[#EAF2FF] text-[#0A74FF] font-black flex items-center justify-center shrink-0">
                                {{ strtoupper(substr($journal->student?->user?->name ?? 'S', 0, 1)) }}
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-extrabold text-[#121316]">{{ $journal->student?->user?->name }}</span>
                                    <span class="px-2 py-0.5 rounded-full bg-[#F3F6FB] text-[10.5px] font-bold text-[#475569] gs-tabular">{{ $journal->date?->format('d M Y') }}</span>
                                </div>
                                <h3 class="text-sm font-extrabold text-[#0A74FF] mt-0.5">{{ $journal->title ?: 'Kegiatan Harian PKL' }}</h3>
                            </div>
                        </div>
                        @php
                            $jBadge = match($journal->status) {
                                'APPROVED' => 'bg-[#C8FF3E] text-[#121316]',
                                'REVISION' => 'bg-[#FFFBEB] text-[#D97706]',
                                default => 'bg-[#EAF2FF] text-[#0A74FF]',
                            };
                        @endphp
                        <span class="px-3 py-1 rounded-full text-[10.5px] font-extrabold {{ $jBadge }}">
                            {{ $journal->status ?: 'SUBMITTED' }}
                        </span>
                    </div>

                    <p class="text-[13px] text-[#475569] leading-relaxed">{{ $journal->activity }}</p>

                    @if ($journal->photo_url)
                        <a href="{{ $journal->photo_url }}" target="_blank" class="inline-block rounded-2xl overflow-hidden max-w-[240px]">
                            <img src="{{ $journal->photo_url }}" alt="Foto Jurnal" class="w-full h-36 object-cover">
                        </a>
                    @endif

                    @if ($journal->obstacles)
                        <div class="p-3 rounded-2xl bg-[#FFFBEB] text-xs text-[#D97706] font-semibold">
                            Kendala: {{ $journal->obstacles }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('mentor.journals.review', $journal) }}" class="pt-3 border-t border-[#E2E8F2] flex flex-wrap items-center gap-2.5 text-xs">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="mentor_note" value="{{ $journal->mentor_note }}" placeholder="Tulis catatan mentor (opsional)..."
                               class="flex-1 min-w-[220px] px-4 py-2.5 rounded-full bg-[#F7F9FD] font-semibold focus:outline-none focus:ring-2 focus:ring-[#0A74FF]">
                        <button type="submit" name="status" value="APPROVED" class="px-5 py-2.5 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] font-extrabold cursor-pointer transition">
                            Setujui
                        </button>
                        <button type="submit" name="status" value="REVISION" class="px-5 py-2.5 rounded-full bg-[#121316] hover:bg-[#23262E] text-white font-extrabold cursor-pointer transition">
                            Minta Revisi
                        </button>
                    </form>
                </div>
            @empty
                <div class="bg-white rounded-[26px] p-10 text-center space-y-2">
                    <img src="/images/characters/journal_notes.svg" alt="Kosong" class="w-28 h-28 mx-auto object-contain">
                    <div class="text-sm font-extrabold text-[#121316]">Belum Ada Jurnal</div>
                    <p class="text-xs text-[#475569]">Jurnal siswa bimbingan akan tampil di sini.</p>
                </div>
            @endforelse
        </div>

        <div>{{ $journals->links() }}</div>
    </div>
@endsection
