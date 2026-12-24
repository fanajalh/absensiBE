@props([
    'id',
    'title' => 'Import Data Excel',
    'exportUrl',
    'importUrl' => null,
    'columns' => [],
])

<div class="inline-flex flex-wrap items-center gap-2">
    <a href="{{ $exportUrl }}"
       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white hover:bg-[#EAF2FF] text-[#121316] text-xs font-extrabold transition">
        <x-ui.icon name="download" class="w-3.5 h-3.5 text-[#059669]" strokeWidth="2.4" />
        <span>Export Excel</span>
    </a>

    @if ($importUrl)
        <button type="button"
                onclick="document.getElementById('{{ $id }}').classList.remove('hidden'); document.getElementById('{{ $id }}').classList.add('flex');"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-xs font-extrabold transition cursor-pointer">
            <x-ui.icon name="plus" class="w-3.5 h-3.5" strokeWidth="2.4" />
            <span>Import Excel</span>
        </button>

        <div id="{{ $id }}"
             onclick="if (event.target === this) { this.classList.add('hidden'); this.classList.remove('flex'); }"
             class="hidden fixed inset-0 z-[9999] items-center justify-center bg-[#0B0F17]/60 p-4">
            <div class="w-full max-w-md bg-white rounded-[26px] border border-[#E2E8F0] overflow-hidden shadow-2xl text-left">
                <div class="px-5 py-4 bg-[#121316] text-white flex items-center justify-between">
                    <div>
                        <h4 class="text-sm font-extrabold">{{ $title }}</h4>
                        <p class="text-[11px] text-[#94A3B8] mt-0.5">Unggah file Excel (.xlsx) atau CSV (.csv)</p>
                    </div>
                    <button type="button"
                            onclick="document.getElementById('{{ $id }}').classList.add('hidden'); document.getElementById('{{ $id }}').classList.remove('flex');"
                            class="w-8 h-8 rounded-full bg-white/10 hover:bg-[#E11D48] text-white font-bold flex items-center justify-center cursor-pointer transition">&times;</button>
                </div>

                <form method="POST" action="{{ $importUrl }}" enctype="multipart/form-data" class="p-5 space-y-4">
                    @csrf
                    @if (! empty($columns))
                        <div class="rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0] p-3.5 space-y-1.5">
                            <div class="text-[10.5px] font-black uppercase tracking-wider text-[#64748B]">Urutan Kolom (Baris 1 = Header)</div>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach ($columns as $col)
                                    <span class="px-2.5 py-1 rounded-full bg-[#EAF2FF] text-[#0A74FF] text-[11px] font-extrabold">{{ $col }}</span>
                                @endforeach
                            </div>
                            <p class="text-[10.5px] text-[#64748B] pt-1">
                                Tip: klik <strong>Export Excel</strong> terlebih dahulu untuk mendapatkan template siap pakai.
                            </p>
                        </div>
                    @endif

                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Pilih File (.xlsx / .csv) *</label>
                        <input type="file" name="file" accept=".xlsx,.csv,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,text/csv" required
                               class="w-full text-xs text-[#334155] file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-[#121316] file:text-[#C8FF3E] file:font-extrabold file:cursor-pointer bg-[#F8FAFC] border border-[#CBD5E1] rounded-2xl p-1.5">
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-[#E2E8F0]">
                        <button type="button"
                                onclick="document.getElementById('{{ $id }}').classList.add('hidden'); document.getElementById('{{ $id }}').classList.remove('flex');"
                                class="px-4 py-2 rounded-full bg-[#F1F5F9] hover:bg-[#E2E8F0] text-[#334155] text-xs font-extrabold cursor-pointer transition">Batal</button>
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-5 py-2 rounded-full bg-[#0A74FF] hover:bg-[#0558CC] text-white text-xs font-extrabold cursor-pointer transition">
                            <x-ui.icon name="check" class="w-3.5 h-3.5" strokeWidth="2.6" />
                            <span>Import Sekarang</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
