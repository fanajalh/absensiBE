{{-- Global Griyasoft Custom Confirmation Modal (auto-replaces native browser confirm()) --}}
<div id="gs-confirm-modal"
     onclick="if (event.target === this) window.closeGsConfirmModal();"
     class="no-print fixed inset-0 z-[9998] hidden items-center justify-center bg-[#121316]/80 backdrop-blur-sm p-4">
    <div class="w-full max-w-md bg-white rounded-[28px] overflow-hidden border border-[#E2E8F0]">
        <div class="p-6 text-center space-y-4">
            <div id="gs-confirm-icon-wrap"
                 class="w-14 h-14 mx-auto rounded-[20px] bg-[#E11D48] text-white flex items-center justify-center">
                <span id="gs-confirm-icon-trash">
                    <x-ui.icon name="trash" class="w-6 h-6" strokeWidth="2.2" />
                </span>
                <span id="gs-confirm-icon-check" class="hidden">
                    <x-ui.icon name="check" class="w-6 h-6" strokeWidth="2.6" />
                </span>
            </div>

            <div class="space-y-1.5">
                <h3 id="gs-confirm-title" class="text-lg font-black tracking-tight text-[#121316]">
                    Konfirmasi Hapus
                </h3>
                <p id="gs-confirm-message" class="text-xs sm:text-sm font-medium text-[#475569] leading-relaxed">
                    Apakah Anda yakin ingin melanjutkan tindakan ini?
                </p>
            </div>

            <div class="pt-2 flex items-center gap-2.5">
                <button type="button"
                        onclick="window.closeGsConfirmModal()"
                        class="flex-1 h-11 rounded-full bg-[#F1F5F9] hover:bg-[#E2E8F0] text-[#121316] text-xs font-extrabold cursor-pointer transition">
                    Batal
                </button>
                <button type="button"
                        id="gs-confirm-ok-btn"
                        class="flex-1 h-11 rounded-full bg-[#E11D48] hover:bg-[#BE123C] text-white text-xs font-extrabold cursor-pointer transition">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>

@once
    <script>
        (function () {
            let pendingForm = null;
            let pendingSubmitter = null;

            window.openGsConfirmModal = function (message, form, submitter) {
                pendingForm = form;
                pendingSubmitter = submitter || null;

                const modal = document.getElementById('gs-confirm-modal');
                const titleEl = document.getElementById('gs-confirm-title');
                const msgEl = document.getElementById('gs-confirm-message');
                const iconWrap = document.getElementById('gs-confirm-icon-wrap');
                const iconTrash = document.getElementById('gs-confirm-icon-trash');
                const iconCheck = document.getElementById('gs-confirm-icon-check');
                const okBtn = document.getElementById('gs-confirm-ok-btn');

                const lower = (message || '').toLowerCase();
                const isDanger = lower.includes('hapus') || lower.includes('delete') || lower.includes('tolak');

                if (isDanger) {
                    titleEl.textContent = 'Konfirmasi Hapus';
                    iconWrap.className = 'w-14 h-14 mx-auto rounded-[20px] bg-[#E11D48] text-white flex items-center justify-center';
                    iconTrash.classList.remove('hidden');
                    iconCheck.classList.add('hidden');
                    okBtn.className = 'flex-1 h-11 rounded-full bg-[#E11D48] hover:bg-[#BE123C] text-white text-xs font-extrabold cursor-pointer transition';
                    okBtn.textContent = 'Ya, Hapus';
                } else {
                    titleEl.textContent = 'Konfirmasi Tindakan';
                    iconWrap.className = 'w-14 h-14 mx-auto rounded-[20px] bg-[#059669] text-white flex items-center justify-center';
                    iconTrash.classList.add('hidden');
                    iconCheck.classList.remove('hidden');
                    okBtn.className = 'flex-1 h-11 rounded-full bg-[#059669] hover:bg-[#047857] text-white text-xs font-extrabold cursor-pointer transition';
                    okBtn.textContent = 'Ya, Lanjutkan';
                }

                msgEl.textContent = message || 'Apakah Anda yakin ingin melanjutkan?';
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            };

            window.closeGsConfirmModal = function () {
                const modal = document.getElementById('gs-confirm-modal');
                if (!modal) return;
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                pendingForm = null;
                pendingSubmitter = null;
            };

            const okBtn = document.getElementById('gs-confirm-ok-btn');
            if (okBtn) {
                okBtn.addEventListener('click', function () {
                    const form = pendingForm;
                    const submitter = pendingSubmitter;
                    window.closeGsConfirmModal();
                    if (!form) return;
                    form.dataset.gsConfirmed = '1';
                    if (submitter && submitter.name) {
                        const hidden = document.createElement('input');
                        hidden.type = 'hidden';
                        hidden.name = submitter.name;
                        hidden.value = submitter.value || '';
                        form.appendChild(hidden);
                    }
                    form.submit();
                });
            }

            // Upgrade all forms using native onsubmit="return confirm('...')" or data-confirm
            function initializeConfirmForms() {
            document.querySelectorAll('form:not([data-gs-confirm-msg])').forEach(function (form) {
                let msg = form.getAttribute('data-confirm') || '';
                const onsubmitAttr = form.getAttribute('onsubmit') || '';
                if (!msg && onsubmitAttr.includes('confirm(')) {
                    const match = onsubmitAttr.match(/confirm\(\s*(['"])([\s\S]*?)\1\s*\)/);
                    if (match && match[2]) {
                        msg = match[2];
                    } else {
                        msg = 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
                    }
                    form.removeAttribute('onsubmit');
                }
                if (!msg) return;

                form.dataset.gsConfirmMsg = msg;
                form.addEventListener('submit', function (e) {
                    if (form.dataset.gsConfirmed === '1') {
                        form.dataset.gsConfirmed = '';
                        return;
                    }
                    e.preventDefault();
                    window.openGsConfirmModal(form.dataset.gsConfirmMsg, form, e.submitter || null);
                });
            });

            }
            initializeConfirmForms();
            document.addEventListener('gs:navigated', initializeConfirmForms);
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') window.closeGsConfirmModal();
            });
        })();
    </script>
@endonce
