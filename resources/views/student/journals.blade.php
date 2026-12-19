@extends('layouts.student')

@section('title', 'Jurnal PKL')

@section('content')
@php
    $approvedCount = $journals->getCollection()->where('status', 'APPROVED')->count();
    $pendingCount = $journals->getCollection()->count() - $approvedCount;
@endphp

<div class="space-y-4">
    {{-- 1:1 Flutter AppBlueHeader + Acid-Lime Summary Pill --}}
    <section class="bg-[#0A74FF] rounded-b-[32px] lg:rounded-[30px] px-4 sm:px-5 pt-5 pb-6 text-white">
        <div class="flex items-center justify-between mb-3.5">
            <h1 class="text-[22px] font-black tracking-tight">Jurnal PKL</h1>
            <button type="button" onclick="document.getElementById('journalFormCard').scrollIntoView({behavior:'smooth'})"
                    class="px-3.5 py-1.5 rounded-full bg-[#C8FF3E] text-[#121316] text-xs font-extrabold cursor-pointer">
                + Tulis Jurnal
            </button>
        </div>

        <div class="p-[15px] rounded-[24px] bg-[#C8FF3E] text-[#121316] flex items-center gap-3">
            <div class="w-[54px] h-[54px] p-1 rounded-[16px] bg-white shrink-0 flex items-center justify-center">
                <img src="/images/characters/journal_notes.svg" alt="Jurnal" class="w-full h-full object-contain">
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[17.5px] font-black leading-tight tracking-tight">{{ $approvedCount }} Disetujui</div>
                <div class="text-[12px] font-semibold text-[#121316]/80 mt-0.5">
                    {{ $pendingCount }} menunggu review · {{ $journals->total() }} total logbook
                </div>
            </div>
        </div>
    </section>

    <div class="px-4 lg:px-0 grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
        {{-- Daftar Jurnal --}}
        <div class="lg:col-span-7 space-y-3 order-2 lg:order-1">
            @forelse ($journals as $journal)
                <div class="bg-white rounded-[24px] p-4 space-y-2">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#F3F6FB] text-[#475569] text-[10.5px] font-bold">
                                {{ $journal->date?->translatedFormat('d M Y') }}
                            </span>
                            <h3 class="text-[14.5px] font-extrabold text-[#121316] mt-1.5">{{ $journal->title }}</h3>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold shrink-0 {{ $journal->status === 'APPROVED' ? 'bg-[#ECFDF5] text-[#059669]' : ($journal->status === 'REVISION' ? 'bg-[#FFFBEB] text-[#D97706]' : 'bg-[#EAF2FF] text-[#0A74FF]') }}">
                            {{ $journal->status ?: 'PENDING' }}
                        </span>
                    </div>
                    <p class="text-[13px] text-[#475569] leading-relaxed">{{ $journal->activity }}</p>
                    @if ($journal->photo_url)
                        <a href="{{ $journal->photo_url }}" target="_blank" class="inline-block rounded-2xl overflow-hidden max-w-[200px]">
                            <img src="{{ $journal->photo_url }}" alt="Foto Jurnal" class="w-full h-28 object-cover">
                        </a>
                    @endif
                    @if ($journal->obstacles)
                        <div class="p-3 rounded-2xl bg-[#FFFBEB] text-[11.5px] text-[#D97706] font-semibold">
                            Kendala: {{ $journal->obstacles }}
                        </div>
                    @endif
                    @if ($journal->mentor_note)
                        <div class="p-3 rounded-2xl bg-[#EAF2FF] text-[11.5px] text-[#0A74FF] font-semibold">
                            Catatan Mentor: {{ $journal->mentor_note }}
                        </div>
                    @endif
                </div>
            @empty
                <div class="bg-white rounded-[24px] p-8 text-center space-y-2">
                    <img src="/images/characters/journal.svg" alt="Kosong" class="w-28 h-28 mx-auto object-contain">
                    <div class="text-sm font-extrabold text-[#121316]">Belum Ada Jurnal PKL</div>
                    <p class="text-xs text-[#475569]">Mulai catat kegiatan harian PKL Anda lewat form di samping.</p>
                </div>
            @endforelse

            <div>{{ $journals->links() }}</div>
        </div>

        {{-- Form Tambah Jurnal --}}
        <div id="journalFormCard" class="lg:col-span-5 bg-white rounded-[24px] p-5 order-1 lg:order-2">
            <h2 class="text-[16px] font-black text-[#121316]">Tulis Jurnal Baru</h2>
            <p class="text-xs text-[#475569] mt-0.5 mb-4">Catat progres kegiatan harian PKL Anda.</p>

            <form method="POST" action="{{ route('student.journals.store') }}" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold text-[#475569] mb-1">Tanggal *</label>
                    <input type="date" name="date" value="{{ today()->toDateString() }}" required
                           class="w-full px-4 py-3 rounded-2xl bg-[#F7F9FD] text-[13px] font-semibold focus:outline-none focus:ring-2 focus:ring-[#0A74FF]">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#475569] mb-1">Judul Kegiatan *</label>
                    <input type="text" name="title" required placeholder="Contoh: Membuat Halaman Dashboard"
                           class="w-full px-4 py-3 rounded-2xl bg-[#F7F9FD] text-[13px] font-semibold focus:outline-none focus:ring-2 focus:ring-[#0A74FF]">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#475569] mb-1">Detail Aktivitas *</label>
                    <textarea name="activity" rows="3" required placeholder="Jelaskan apa yang dikerjakan hari ini..."
                              class="w-full px-4 py-3 rounded-2xl bg-[#F7F9FD] text-[13px] font-medium focus:outline-none focus:ring-2 focus:ring-[#0A74FF]"></textarea>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#475569] mb-1">Kendala (Opsional)</label>
                    <input type="text" name="obstacles" placeholder="Jika ada kendala..."
                           class="w-full px-4 py-3 rounded-2xl bg-[#F7F9FD] text-[13px] font-medium focus:outline-none focus:ring-2 focus:ring-[#0A74FF]">
                </div>
                <button type="submit" class="w-full h-[50px] rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-[13.5px] font-extrabold cursor-pointer transition">
                    Simpan Jurnal PKL
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
