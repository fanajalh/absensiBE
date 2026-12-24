@extends('layouts.student')

@section('title', 'Jurnal PKL')

@section('content')
@php
    $approvedCount = $journals->getCollection()->filter(fn ($j) => in_array(strtoupper((string) $j->status), ['APPROVED', 'REVIEWED'], true))->count();
    $pendingCount = $journals->getCollection()->count() - $approvedCount;
@endphp

<div class="space-y-4">
    <x-student.page-header title="Jurnal PKL">
        <div class="p-[14px] rounded-[24px] bg-[#C8FF3E] text-[#121316] flex items-center gap-3">
            <div class="w-[52px] h-[52px] p-1 rounded-[16px] bg-white shrink-0 flex items-center justify-center">
                <img src="/images/characters/journal_notes.svg" alt="Jurnal" class="w-full h-full object-contain">
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[17px] font-black leading-tight tracking-tight">{{ $approvedCount }} Disetujui</div>
                <div class="text-[12px] font-semibold text-[#121316] mt-0.5 truncate">
                    {{ $pendingCount }} Menunggu review mentor
                </div>
            </div>
            <button type="button"
                    onclick="openJournalSheet()"
                    class="px-3.5 py-2 rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-xs font-extrabold whitespace-nowrap cursor-pointer transition shrink-0">
                + Isi Jurnal
            </button>
        </div>
    </x-student.page-header>

    {{-- Search & Filter Bar --}}
    <div class="px-4 lg:px-0 space-y-2.5">
        <form method="GET" action="{{ route('student.journals') }}" class="flex items-center gap-2">
            @if ($period !== '')
                <input type="hidden" name="period" value="{{ $period }}">
            @endif
            @if ($status !== '')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <div class="relative flex-1">
                <x-ui.icon name="search" class="w-4 h-4 text-[#94A3B8] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                <input type="search" name="search" value="{{ $search }}" placeholder="Cari judul, aktivitas, atau catatan..."
                       class="w-full pl-10 pr-4 py-2.5 rounded-full bg-white border border-[#E2E8F0] text-xs font-semibold text-[#121316] focus:border-[#0A74FF] outline-none">
            </div>
            <button type="submit" class="px-4 py-2.5 rounded-full bg-[#121316] hover:bg-[#0A74FF] text-[#C8FF3E] hover:text-white text-xs font-extrabold cursor-pointer transition shrink-0">Cari</button>
            @if ($search !== '' || $period !== '' || $status !== '')
                <a href="{{ route('student.journals') }}" class="px-3.5 py-2.5 rounded-full bg-[#E2E8F0] hover:bg-[#CBD5E1] text-[#121316] text-xs font-extrabold shrink-0">Reset</a>
            @endif
        </form>

        <div class="flex flex-wrap items-center gap-1.5">
            @foreach (['' => 'Semua Periode', 'week' => 'Mingguan', 'month' => 'Bulanan'] as $key => $label)
                <a href="{{ route('student.journals', array_filter(['period' => $key, 'status' => $status, 'search' => $search])) }}"
                   class="px-3 py-1.5 rounded-full text-[11px] font-extrabold transition {{ $period === $key ? 'bg-[#121316] text-[#C8FF3E]' : 'bg-white border border-[#E2E8F0] text-[#475569] hover:border-[#121316]' }}">
                    {{ $label }}
                </a>
            @endforeach
            <span class="w-px h-4 bg-[#CBD5E1] mx-0.5"></span>
            @foreach (['' => 'Semua Status', 'PENDING' => 'Menunggu', 'APPROVED' => 'Disetujui', 'REVISION' => 'Revisi'] as $key => $label)
                <a href="{{ route('student.journals', array_filter(['period' => $period, 'status' => $key, 'search' => $search])) }}"
                   class="px-3 py-1.5 rounded-full text-[11px] font-extrabold transition {{ $status === $key ? 'bg-[#0A74FF] text-white' : 'bg-white border border-[#E2E8F0] text-[#475569] hover:border-[#0A74FF]' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- Journal List (No always-open form cluttering the mobile screen!) --}}
    <div class="px-4 lg:px-0 space-y-3">
        @forelse ($journals as $journal)
            @php
                $st = strtoupper((string) ($journal->status ?: 'SUBMITTED'));
                $isApproved = in_array($st, ['APPROVED', 'REVIEWED'], true);
                $isRevision = $st === 'REVISION';
                $badgeCls = $isApproved ? 'bg-[#059669] text-white' : ($isRevision ? 'bg-[#D97706] text-white' : 'bg-[#0A74FF] text-white');
                $badgeLabel = $isApproved ? 'DISETUJUI' : ($isRevision ? 'REVISI' : 'MENUNGGU');
            @endphp
            <div class="bg-white rounded-[24px] p-4 space-y-2.5">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#121316] text-[#C8FF3E] text-[10.5px] font-extrabold gs-tabular">
                            {{ $journal->date?->translatedFormat('d M Y') }}
                        </span>
                        <h3 class="text-[14.5px] font-extrabold text-[#121316] mt-1.5">{{ $journal->title }}</h3>
                    </div>
                    <span class="px-3 py-1 rounded-full text-[10px] font-extrabold shrink-0 {{ $badgeCls }}">
                        {{ $badgeLabel }}
                    </span>
                </div>
                <p class="text-[13px] text-[#334155] leading-relaxed">{{ $journal->activity }}</p>
                @if ($journal->obstacles)
                    <div class="px-3 py-2 rounded-2xl bg-[#D97706] text-[11.5px] text-white font-bold">
                        Kendala: {{ $journal->obstacles }}
                    </div>
                @endif
                @if ($journal->mentor_note)
                    <div class="px-3 py-2 rounded-2xl bg-[#0A74FF] text-[11.5px] text-white font-bold">
                        Catatan Mentor: {{ $journal->mentor_note }}
                    </div>
                @endif
                @if ($journal->photo_url || (! $isApproved && $student->status === 'APPROVED'))
                    <div class="pt-2.5 border-t border-[#F1F5F9] flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            @if (! $isApproved && $student->status === 'APPROVED')
                                <button type="button"
                                        onclick="openEditJournalSheet({{ $journal->id }}, @js($journal->date?->toDateString() ?? today()->toDateString()), @js($journal->title ?? ''), @js($journal->activity ?? ''), @js($journal->obstacles ?? ''), {{ $isRevision ? 'true' : 'false' }})"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full {{ $isRevision ? 'bg-[#D97706] hover:bg-[#B45309]' : 'bg-[#0A74FF] hover:bg-[#0558CC]' }} text-white text-xs font-extrabold cursor-pointer transition">
                                    <x-ui.icon name="edit" class="w-3.5 h-3.5" strokeWidth="2.3" />
                                    <span>{{ $isRevision ? 'Perbaiki & Kirim Ulang' : 'Edit' }}</span>
                                </button>
                                <form method="POST" action="{{ route('student.journals.destroy', $journal) }}" onsubmit="return confirm('Hapus jurnal ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-[#E11D48] hover:bg-[#BE123C] text-white text-xs font-extrabold cursor-pointer transition">
                                        <x-ui.icon name="trash" class="w-3.5 h-3.5" strokeWidth="2.3" />
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            @endif
                        </div>
                        @if ($journal->photo_url)
                            <button type="button"
                                    data-photo-url="{{ $journal->photo_url }}" data-photo-title="{{ $journal->title ?: 'Foto Jurnal' }}" data-photo-caption="{{ $journal->date?->format('d M Y') }}" onclick="window.openGsPhotoModal('student-journal-photo', this.dataset.photoUrl, this.dataset.photoTitle, this.dataset.photoCaption)"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#121316] hover:bg-[#0A74FF] text-[#C8FF3E] hover:text-white text-xs font-extrabold cursor-pointer transition ml-auto">
                                <x-ui.icon name="image" class="w-3.5 h-3.5" />
                                <span>Lihat Foto</span>
                            </button>
                        @endif
                    </div>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-[26px] p-8 text-center space-y-3">
                <div class="w-32 h-32 mx-auto rounded-[24px] bg-[#EAF2FF] p-3 flex items-center justify-center">
                    <img src="/images/characters/journal_notes.svg" alt="Kosong" class="w-full h-full object-contain">
                </div>
                <div class="text-[15.5px] font-black text-[#121316]">Belum ada Jurnal PKL</div>
                <p class="text-xs text-[#475569] max-w-xs mx-auto leading-relaxed">
                    Catat aktivitas &amp; pembelajaran harian kamu supaya penilaian PKL makin maksimal.
                </p>
                <button type="button"
                        onclick="openJournalSheet()"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-xs font-extrabold cursor-pointer transition">
                    <span>Tulis Jurnal Pertama</span>
                    <span>&rarr;</span>
                </button>
            </div>
        @endforelse

        <div>{{ $journals->links() }}</div>
    </div>
</div>

{{-- Floating Lime "+" Button (1:1 Screenshot 2) --}}
<button type="button"
        onclick="openJournalSheet()"
        aria-label="Tulis Jurnal"
        class="fixed right-4 bottom-24 lg:bottom-8 lg:right-8 z-30 w-14 h-14 rounded-full bg-[#C8FF3E] border-2 border-[#121316] text-[#121316] text-2xl font-black flex items-center justify-center cursor-pointer active:scale-90 transition">
    +
</button>

{{-- Bottom Sheet / Modal Form Tulis Jurnal (Opens only when "+ Isi Jurnal" or "+" is clicked) --}}
<div id="journalFormSheet"
     onclick="if (event.target === this) closeJournalSheet();"
     class="hidden fixed inset-0 z-50 bg-[#121316]/75 backdrop-blur-sm flex items-end sm:items-center justify-center p-0 sm:p-4">
    <div class="bg-white w-full max-w-[520px] rounded-t-[28px] sm:rounded-[28px] px-5 pt-3 pb-7 space-y-4 max-h-[90vh] overflow-y-auto"
         onclick="event.stopPropagation()">
        <div class="w-10 h-1 rounded-full bg-[#E2E8F2] mx-auto sm:hidden"></div>
        <div class="flex items-center justify-between gap-2">
            <div>
                <h2 id="journalSheetTitle" class="text-[17px] font-black text-[#121316]">Tulis Jurnal Baru</h2>
                <p id="journalSheetSub" class="text-xs text-[#475569]">Catat progres kegiatan harian PKL Anda.</p>
            </div>
            <button type="button"
                    onclick="closeJournalSheet()"
                    class="w-8 h-8 rounded-full bg-[#F1F5F9] hover:bg-[#E2E8F0] text-[#121316] font-black flex items-center justify-center cursor-pointer">
                &times;
            </button>
        </div>

        <form id="journalForm" method="POST" action="{{ route('student.journals.store') }}" enctype="multipart/form-data" class="space-y-3 text-xs">
            @csrf
            <input type="hidden" name="_method" id="journalFormMethod" value="POST">
            <div>
                <label class="block text-[11px] font-bold text-[#475569] mb-1">Tanggal *</label>
                <input id="journalDateInput" type="date" name="date" value="{{ today()->toDateString() }}" required
                       class="w-full px-4 py-3 rounded-2xl bg-[#F7F9FD] text-[13px] font-semibold focus:outline-none focus:ring-2 focus:ring-[#0A74FF]">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-[#475569] mb-1">Judul Kegiatan *</label>
                <input id="journalTitleInput" type="text" name="title" required placeholder="Contoh: Membuat Halaman Dashboard"
                       class="w-full px-4 py-3 rounded-2xl bg-[#F7F9FD] text-[13px] font-semibold focus:outline-none focus:ring-2 focus:ring-[#0A74FF]">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-[#475569] mb-1">Detail Aktivitas *</label>
                <textarea id="journalActivityInput" name="activity" rows="3" required placeholder="Jelaskan apa yang dikerjakan hari ini..."
                          class="w-full px-4 py-3 rounded-2xl bg-[#F7F9FD] text-[13px] font-medium focus:outline-none focus:ring-2 focus:ring-[#0A74FF]"></textarea>
            </div>
            <div>
                <label class="block text-[11px] font-bold text-[#475569] mb-1">Kendala (Opsional)</label>
                <input id="journalObstaclesInput" type="text" name="obstacles" placeholder="Jika ada kendala..."
                       class="w-full px-4 py-3 rounded-2xl bg-[#F7F9FD] text-[13px] font-medium focus:outline-none focus:ring-2 focus:ring-[#0A74FF]">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-[#475569] mb-1">Foto Dokumentasi (Opsional)</label>
                <input type="file" name="photo" accept="image/*"
                       class="w-full text-xs file:mr-3 file:py-2 file:px-3.5 file:rounded-full file:border-0 file:bg-[#121316] file:text-[#C8FF3E] file:font-bold">
            </div>
            <button id="journalSubmitBtn" type="submit" class="w-full h-[50px] rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-[13.5px] font-extrabold cursor-pointer transition">
                Simpan Jurnal PKL
            </button>
        </form>
    </div>
</div>

<script>
    const journalStoreUrl = @js(route('student.journals.store'));
    const journalUpdateTpl = @js(route('student.journals.update', ['journal' => '__ID__']));
    const journalToday = @js(today()->toDateString());

    function openJournalSheet() {
        document.getElementById('journalForm').action = journalStoreUrl;
        document.getElementById('journalFormMethod').value = 'POST';
        document.getElementById('journalSheetTitle').textContent = 'Tulis Jurnal Baru';
        document.getElementById('journalSheetSub').textContent = 'Catat progres kegiatan harian PKL Anda.';
        document.getElementById('journalSubmitBtn').textContent = 'Simpan Jurnal PKL';
        document.getElementById('journalDateInput').value = journalToday;
        document.getElementById('journalTitleInput').value = '';
        document.getElementById('journalActivityInput').value = '';
        document.getElementById('journalObstaclesInput').value = '';
        document.getElementById('journalFormSheet').classList.remove('hidden');
    }
    function openEditJournalSheet(id, date, title, activity, obstacles, isRevision) {
        document.getElementById('journalForm').action = journalUpdateTpl.replace('__ID__', id);
        document.getElementById('journalFormMethod').value = 'PUT';
        document.getElementById('journalSheetTitle').textContent = isRevision ? 'Perbaiki Jurnal Revisi' : 'Edit Jurnal PKL';
        document.getElementById('journalSheetSub').textContent = isRevision ? 'Perbarui isi jurnal lalu kirim ulang untuk review mentor.' : 'Perbarui catatan kegiatan harian PKL Anda.';
        document.getElementById('journalSubmitBtn').textContent = isRevision ? 'Kirim Ulang Jurnal' : 'Simpan Perubahan';
        document.getElementById('journalDateInput').value = date;
        document.getElementById('journalTitleInput').value = title;
        document.getElementById('journalActivityInput').value = activity;
        document.getElementById('journalObstaclesInput').value = obstacles;
        document.getElementById('journalFormSheet').classList.remove('hidden');
    }
    function closeJournalSheet() {
        document.getElementById('journalFormSheet').classList.add('hidden');
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeJournalSheet();
    });

    (function () {
        const jForm = document.getElementById('journalForm');
        const jBtn = document.getElementById('journalSubmitBtn');
        let jBusy = false;
        jForm.addEventListener('submit', function (e) {
            if (jBusy) { e.preventDefault(); return; }
            jBusy = true;
            jBtn.disabled = true;
            jBtn.classList.add('opacity-60', 'cursor-not-allowed');
            jBtn.textContent = 'Menyimpan...';
        });
    })();
</script>

<x-ui.photo-modal id="student-journal-photo" default-title="Foto Jurnal Harian" />
@endsection
