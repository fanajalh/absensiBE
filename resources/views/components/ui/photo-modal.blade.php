@props([
    'id' => 'gs-photo-modal',
    'defaultTitle' => 'Preview Foto',
])

<div id="{{ $id }}"
     onclick="if (event.target === this) window.closeGsPhotoModal('{{ $id }}');"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-[#121316]/85 backdrop-blur-sm p-4 sm:p-6">
    <div class="relative w-full max-w-2xl bg-white rounded-[28px] overflow-hidden border border-[#E2E8F0]">
        {{-- Modal Header --}}
        <div class="flex items-center justify-between gap-3 px-5 py-4 bg-[#121316] text-white border-b border-[#1E293B]">
            <div class="flex items-center gap-3 min-w-0">
                <span class="w-9 h-9 rounded-2xl bg-[#0A74FF] text-white flex items-center justify-center shrink-0">
                    <x-ui.icon name="image" class="w-4 h-4" />
                </span>
                <div class="min-w-0">
                    <div data-role="title" class="text-sm font-black tracking-tight text-white truncate">{{ $defaultTitle }}</div>
                    <div data-role="subtitle" class="text-[11px] font-semibold text-[#94A3B8] truncate">Klik foto untuk perbesar / perkecil</div>
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a data-role="newtab" href="#" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-xs font-extrabold transition">
                    <x-ui.icon name="arrow-up-right" class="w-3.5 h-3.5" strokeWidth="2.4" />
                    <span>Buka Full</span>
                </a>
                <button type="button" onclick="window.closeGsPhotoModal('{{ $id }}')"
                        class="px-3.5 py-2 rounded-full bg-[#E11D48] hover:bg-[#BE123C] text-white text-xs font-extrabold transition cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>

        {{-- Photo Stage --}}
        <div class="relative bg-[#0B0F17] flex items-center justify-center p-5 min-h-[280px] max-h-[78vh] overflow-auto">
            <img data-role="img"
                 src=""
                 alt="{{ $defaultTitle }}"
                 onclick="this.classList.toggle('scale-150'); this.classList.toggle('cursor-zoom-out'); this.classList.toggle('cursor-zoom-in');"
                 onerror="this.classList.add('hidden'); this.parentElement.querySelector('[data-role=error]').classList.remove('hidden');"
                 class="max-w-full max-h-[68vh] rounded-2xl object-contain transition-transform duration-200 cursor-zoom-in border border-[#1E293B]">
            <div data-role="error" class="hidden flex-col items-center justify-center text-center py-10 px-4">
                <span class="w-12 h-12 rounded-2xl bg-[#1E293B] text-[#94A3B8] flex items-center justify-center mb-3">
                    <x-ui.icon name="image" class="w-6 h-6" />
                </span>
                <div class="text-sm font-extrabold text-white">Foto tidak dapat dimuat</div>
                <div class="text-xs font-medium text-[#94A3B8] mt-1">File mungkin belum tersedia di storage atau sudah terhapus.</div>
            </div>
        </div>
    </div>
</div>

@once
    <script>
        window.openGsPhotoModal = function (id, url, title, subtitle) {
            const modal = document.getElementById(id);
            if (!modal) return;
            const img = modal.querySelector('[data-role="img"]');
            const err = modal.querySelector('[data-role="error"]');
            const titleEl = modal.querySelector('[data-role="title"]');
            const subEl = modal.querySelector('[data-role="subtitle"]');
            const newTab = modal.querySelector('[data-role="newtab"]');

            img.classList.remove('hidden', 'scale-150', 'cursor-zoom-out');
            img.classList.add('cursor-zoom-in');
            err.classList.add('hidden');
            err.classList.remove('flex');

            img.src = url;
            newTab.href = url;
            if (titleEl) titleEl.textContent = title || 'Preview Foto';
            if (subEl) subEl.textContent = subtitle || 'Klik foto untuk perbesar / perkecil';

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
                document.querySelectorAll('[id$="-photo-modal"], #proof-modal, #att-photo-modal').forEach(function (el) {
                    if (!el.classList.contains('hidden')) {
                        window.closeGsPhotoModal(el.id);
                    }
                });
            }
        });
    </script>
@endonce
