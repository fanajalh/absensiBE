@props([
    'id' => 'gs-photo-modal',
    'defaultTitle' => 'Preview Foto',
])

<div id="{{ $id }}"
     data-gs-photo-modal
     onclick="if (event.target === this) window.closeGsPhotoModal('{{ $id }}');"
     class="fixed inset-0 z-[9999] hidden items-center justify-center bg-transparent p-4 sm:p-6">
    <div class="relative w-fit min-w-[300px] sm:min-w-[360px] max-w-[92vw] bg-[#121316] rounded-[26px] overflow-hidden shadow-[0_24px_70px_rgba(11,15,23,0.45)] ring-1 ring-white/10">
        {{-- Compact Modal Header --}}
        <div class="flex items-center justify-between gap-4 px-4 py-3 bg-[#121316] border-b border-white/10">
            <div class="flex items-center gap-2.5 min-w-0">
                <span class="w-8 h-8 rounded-xl bg-[#0A74FF] text-white flex items-center justify-center shrink-0">
                    <x-ui.icon name="image" class="w-4 h-4" />
                </span>
                <div class="min-w-0">
                    <div data-role="title" class="text-[13px] font-black tracking-tight text-white truncate">{{ $defaultTitle }}</div>
                    <div data-role="subtitle" class="text-[10.5px] font-semibold text-[#94A3B8] truncate">Klik foto untuk perbesar</div>
                </div>
            </div>
            <div class="flex items-center gap-1.5 shrink-0">
                <a data-role="newtab" href="#" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-[11px] font-extrabold transition">
                    <x-ui.icon name="arrow-up-right" class="w-3.5 h-3.5" strokeWidth="2.4" />
                    <span class="hidden sm:inline">Buka Full</span>
                </a>
                <button type="button" onclick="window.closeGsPhotoModal('{{ $id }}')" aria-label="Tutup"
                        class="w-8 h-8 rounded-full bg-white/10 hover:bg-[#E11D48] text-white text-base font-bold flex items-center justify-center transition cursor-pointer">
                    &times;
                </button>
            </div>
        </div>

        {{-- Tight Fit Photo Stage --}}
        <div class="relative bg-[#0B0F17] flex items-center justify-center p-2.5 overflow-auto max-h-[78vh]">
            <div data-role="loader" class="py-16 px-20 flex flex-col items-center justify-center gap-2.5">
                <span class="w-7 h-7 rounded-full border-2 border-white/15 border-t-[#C8FF3E] animate-spin"></span>
                <span class="text-[11px] font-semibold text-[#94A3B8]">Memuat foto...</span>
            </div>
            <img data-role="img"
                 src=""
                 alt="{{ $defaultTitle }}"
                 onload="this.classList.remove('hidden'); this.parentElement.querySelector('[data-role=loader]').classList.add('hidden');"
                 onclick="this.classList.toggle('scale-150'); this.classList.toggle('cursor-zoom-out'); this.classList.toggle('cursor-zoom-in');"
                 onerror="this.classList.add('hidden'); this.parentElement.querySelector('[data-role=loader]').classList.add('hidden'); this.parentElement.querySelector('[data-role=error]').classList.remove('hidden'); this.parentElement.querySelector('[data-role=error]').classList.add('flex');"
                 class="hidden w-auto h-auto max-w-[88vw] sm:max-w-[78vw] max-h-[72vh] rounded-[18px] object-contain transition-transform duration-200 cursor-zoom-in">
            <div data-role="error" class="hidden flex-col items-center justify-center text-center py-12 px-8">
                <span class="w-12 h-12 rounded-2xl bg-white/10 text-[#94A3B8] flex items-center justify-center mb-3">
                    <x-ui.icon name="image" class="w-6 h-6" />
                </span>
                <div class="text-sm font-extrabold text-white">Foto tidak dapat dimuat</div>
                <div class="text-xs font-medium text-[#94A3B8] mt-1">File mungkin belum tersedia di storage atau sudah terhapus.</div>
            </div>
        </div>

        {{-- Subtle Footer Hint --}}
        <div class="px-4 py-2 bg-[#121316] border-t border-white/10 flex items-center justify-between text-[10.5px] font-semibold text-[#64748B]">
            <span>Klik foto untuk zoom</span>
            <span>Tekan Esc untuk tutup</span>
        </div>
    </div>
</div>

@once
    <script>
        window.openGsPhotoModal = function (id, url, title, subtitle) {
            const modal = document.getElementById(id);
            if (!modal) return;
            const img = modal.querySelector('[data-role="img"]');
            const loader = modal.querySelector('[data-role="loader"]');
            const err = modal.querySelector('[data-role="error"]');
            const titleEl = modal.querySelector('[data-role="title"]');
            const subEl = modal.querySelector('[data-role="subtitle"]');
            const newTab = modal.querySelector('[data-role="newtab"]');

            img.classList.add('hidden');
            img.classList.remove('scale-150', 'cursor-zoom-out');
            img.classList.add('cursor-zoom-in');
            if (loader) loader.classList.remove('hidden');
            err.classList.add('hidden');
            err.classList.remove('flex');

            img.src = url;
            if (img.complete && img.naturalWidth > 0) {
                img.classList.remove('hidden');
                if (loader) loader.classList.add('hidden');
            }
            newTab.href = url;
            if (titleEl) titleEl.textContent = title || 'Preview Foto';
            if (subEl) subEl.textContent = subtitle || 'Klik foto untuk perbesar';

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        };

        window.closeGsPhotoModal = function (id) {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            const img = modal.querySelector('[data-role="img"]');
            if (img) img.src = '';
        };

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('[data-gs-photo-modal], [id$="-photo-modal"], #proof-modal, #att-photo-modal').forEach(function (el) {
                    if (!el.classList.contains('hidden')) {
                        window.closeGsPhotoModal(el.id);
                    }
                });
            }
        });
    </script>
@endonce
