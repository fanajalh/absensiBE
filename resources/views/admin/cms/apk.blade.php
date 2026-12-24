@extends('layouts.admin')

@section('title', 'Kelola APK')

@section('content')
    <div class="space-y-5">
        <x-ui.page-hero
            badge="Konten Website"
            title="Kelola APK Android"
            subtitle="Unggah APK hasil build Actions agar bisa diunduh dari website dan aplikasi."
        />

        <div class="grid grid-cols-1 xl:grid-cols-[minmax(0,1fr)_340px] gap-5 items-start">
            <section class="bg-white rounded-[26px] border border-[#E2E8F0] p-5 sm:p-6">
                <h3 class="text-base font-extrabold text-[#121316]">Terbitkan APK</h3>
                <p class="mt-1 text-xs text-[#64748B]">Pilih file APK dari perangkat, lalu isi versi dan nomor build yang sesuai dengan hasil workflow.</p>

                <form id="apkUploadForm" method="POST" action="{{ route('admin.apk.update') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                    @csrf
                    <div id="apkErrorBox" class="hidden rounded-2xl bg-[#E11D48] text-white px-4 py-3 text-xs font-bold"></div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="apkVersion" class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Versi *</label>
                            <input id="apkVersion" type="text" name="version" value="{{ old('version', $apkRelease?->version) }}" required maxlength="32" placeholder="Contoh: 1.2.0"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none font-medium">
                        </div>
                        <div>
                            <label for="apkBuild" class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Nomor Build *</label>
                            <input id="apkBuild" type="number" name="build_number" value="{{ old('build_number', $apkRelease?->build_number) }}" required min="1" max="4294967295"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none font-medium gs-tabular">
                        </div>
                    </div>

                    <div>
                        <label for="apkNotes" class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Catatan Rilis</label>
                        <textarea id="apkNotes" name="release_notes" rows="4" maxlength="5000" placeholder="Ringkasan perubahan di versi ini"
                                  class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none">{{ old('release_notes', $apkRelease?->release_notes) }}</textarea>
                    </div>

                    <div>
                        <label for="apkFile" class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">File APK *</label>
                        <input id="apkFile" type="file" name="apk" accept=".apk,application/vnd.android.package-archive" required>
                        <div id="apkFileInfo" class="hidden mt-2 inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#EAF2FF] text-[#0A74FF] text-[11.5px] font-extrabold gs-tabular">
                            <x-ui.icon name="laptop" class="w-3.5 h-3.5 shrink-0" />
                            <span id="apkFileInfoText"></span>
                        </div>
                        <p class="mt-1.5 text-[11px] text-[#64748B]">Maksimum 500 MB. Mengunggah versi baru akan mengganti file unduhan saat ini.</p>
                    </div>

                    {{-- Real-time Upload Progress Indicator --}}
                    <div id="apkProgressCard" class="hidden rounded-2xl bg-[#121316] text-white p-4 space-y-2.5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="min-w-0">
                                <div id="apkProgressStatus" class="text-xs font-extrabold text-[#C8FF3E]">Mengunggah file APK...</div>
                                <div id="apkProgressMeta" class="text-[11.5px] font-semibold text-[#CBD5E1] mt-0.5 gs-tabular">0,00 MB / 0,00 MB</div>
                            </div>
                            <span id="apkProgressPercent" class="px-3 py-1 rounded-full bg-[#C8FF3E] text-[#121316] text-xs font-black gs-tabular">0%</span>
                        </div>
                        <div class="w-full h-3 rounded-full bg-[#23262E] overflow-hidden">
                            <div id="apkProgressBar" class="h-full bg-[#0A74FF] rounded-full transition-all duration-150" style="width: 0%;"></div>
                        </div>
                        <div class="flex items-center justify-between text-[11px] text-[#94A3B8]">
                            <span id="apkProgressSpeed" class="gs-tabular">Menyiapkan unggahan...</span>
                            <button type="button" id="apkCancelBtn" class="text-[#FB7185] hover:text-white font-extrabold cursor-pointer">Batal</button>
                        </div>
                    </div>

                    <div class="flex justify-end border-t border-[#E2E8F0] pt-4">
                        <button id="apkSubmitBtn" type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[#121316] hover:bg-[#0A74FF] text-[#C8FF3E] hover:text-white text-xs font-extrabold transition cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed">
                            <x-ui.icon name="download" class="w-4 h-4" strokeWidth="2.4" />
                            <span id="apkSubmitLabel">Terbitkan APK</span>
                        </button>
                    </div>
                </form>

                <script>
                    (function () {
                        const CHUNK_SIZE = 1024 * 1024; // 1 MB per chunk (anti-stuck & anti-413)
                        const MAX_RETRIES = 3;
                        const STORAGE_KEY = 'gs_apk_upload_state_v1';
                        const IDB_NAME = 'gs_apk_upload_db';
                        const IDB_STORE = 'pending_apk';

                        const chunkUrl = @js(route('admin.apk.chunk'));
                        const statusUrlTpl = @js(route('admin.apk.status', ['uploadId' => '__ID__']));
                        const completeUrl = @js(route('admin.apk.complete'));
                        const cancelUrlTpl = @js(route('admin.apk.cancel', ['uploadId' => '__ID__']));
                        const csrfToken = @js(csrf_token());

                        const form = document.getElementById('apkUploadForm');
                        const versionInput = document.getElementById('apkVersion');
                        const buildInput = document.getElementById('apkBuild');
                        const notesInput = document.getElementById('apkNotes');
                        const fileInput = document.getElementById('apkFile');
                        const fileInfo = document.getElementById('apkFileInfo');
                        const fileInfoText = document.getElementById('apkFileInfoText');
                        const errorBox = document.getElementById('apkErrorBox');
                        const progressCard = document.getElementById('apkProgressCard');
                        const progressStatus = document.getElementById('apkProgressStatus');
                        const progressMeta = document.getElementById('apkProgressMeta');
                        const progressPercent = document.getElementById('apkProgressPercent');
                        const progressBar = document.getElementById('apkProgressBar');
                        const progressSpeed = document.getElementById('apkProgressSpeed');
                        const cancelBtn = document.getElementById('apkCancelBtn');
                        const submitBtn = document.getElementById('apkSubmitBtn');
                        const submitLabel = document.getElementById('apkSubmitLabel');

                        let activeXhr = null;
                        let isCancelled = false;
                        let isUploading = false;
                        let currentUploadId = null;

                        function formatMB(bytes) {
                            return (bytes / 1048576).toFixed(2).replace('.', ',') + ' MB';
                        }

                        function makeUuid() {
                            if (window.crypto && crypto.randomUUID) return crypto.randomUUID();
                            return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function (c) {
                                const r = Math.random() * 16 | 0;
                                return (c === 'x' ? r : (r & 0x3 | 0x8)).toString(16);
                            });
                        }

                        function showError(message) {
                            errorBox.textContent = message;
                            errorBox.classList.remove('hidden');
                        }

                        function clearError() {
                            errorBox.textContent = '';
                            errorBox.classList.add('hidden');
                        }

                        function openIdb() {
                            return new Promise((resolve, reject) => {
                                const req = indexedDB.open(IDB_NAME, 1);
                                req.onupgradeneeded = () => {
                                    if (!req.result.objectStoreNames.contains(IDB_STORE)) {
                                        req.result.createObjectStore(IDB_STORE);
                                    }
                                };
                                req.onsuccess = () => resolve(req.result);
                                req.onerror = () => reject(req.error);
                            });
                        }

                        async function savePendingFile(file) {
                            const db = await openIdb();
                            return new Promise((resolve, reject) => {
                                const tx = db.transaction(IDB_STORE, 'readwrite');
                                tx.objectStore(IDB_STORE).put(file, 'current');
                                tx.oncomplete = () => { db.close(); resolve(); };
                                tx.onerror = () => { db.close(); reject(tx.error); };
                            });
                        }

                        async function loadPendingFile() {
                            const db = await openIdb();
                            return new Promise((resolve, reject) => {
                                const tx = db.transaction(IDB_STORE, 'readonly');
                                const req = tx.objectStore(IDB_STORE).get('current');
                                req.onsuccess = () => { db.close(); resolve(req.result || null); };
                                req.onerror = () => { db.close(); reject(req.error); };
                            });
                        }

                        async function clearPendingFile() {
                            try {
                                const db = await openIdb();
                                await new Promise((resolve) => {
                                    const tx = db.transaction(IDB_STORE, 'readwrite');
                                    tx.objectStore(IDB_STORE).delete('current');
                                    tx.oncomplete = () => { db.close(); resolve(); };
                                    tx.onerror = () => { db.close(); resolve(); };
                                });
                            } catch (_) {}
                        }

                        function saveState(state) {
                            localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
                        }

                        function loadState() {
                            try {
                                const raw = localStorage.getItem(STORAGE_KEY);
                                return raw ? JSON.parse(raw) : null;
                            } catch (_) {
                                return null;
                            }
                        }

                        function clearState() {
                            localStorage.removeItem(STORAGE_KEY);
                        }

                        function resetUi() {
                            activeXhr = null;
                            isUploading = false;
                            currentUploadId = null;
                            submitBtn.disabled = false;
                            submitLabel.textContent = 'Terbitkan APK';
                            fileInput.disabled = false;
                            versionInput.disabled = false;
                            buildInput.disabled = false;
                            notesInput.disabled = false;
                            cancelBtn.classList.remove('hidden');
                            progressBar.classList.remove('bg-[#059669]');
                            progressBar.classList.add('bg-[#0A74FF]');
                        }

                        function updateProgressUi(loaded, total, startedAt, statusText) {
                            const clampedLoaded = Math.min(loaded, total);
                            const pct = Math.min(100, Math.round((clampedLoaded / Math.max(1, total)) * 100));
                            const elapsedSec = Math.max(0.25, (Date.now() - startedAt) / 1000);
                            const speedMBs = Math.max(0, (clampedLoaded / 1048576) / elapsedSec);

                            progressCard.classList.remove('hidden');
                            if (statusText) progressStatus.textContent = statusText;
                            progressMeta.textContent = formatMB(clampedLoaded) + ' / ' + formatMB(total);
                            progressPercent.textContent = pct + '%';
                            progressBar.style.width = pct + '%';
                            progressSpeed.textContent = speedMBs.toFixed(2).replace('.', ',') + ' MB/s · Aman jika di-refresh';
                        }

                        function uploadSingleChunk(uploadId, chunkIndex, totalChunks, blob, onProgress) {
                            return new Promise((resolve, reject) => {
                                const fd = new FormData();
                                fd.append('_token', csrfToken);
                                fd.append('upload_id', uploadId);
                                fd.append('chunk_index', String(chunkIndex));
                                fd.append('total_chunks', String(totalChunks));
                                fd.append('chunk', blob, 'chunk_' + chunkIndex + '.part');

                                const xhr = new XMLHttpRequest();
                                activeXhr = xhr;
                                xhr.open('POST', chunkUrl, true);
                                xhr.setRequestHeader('Accept', 'application/json');
                                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                                xhr.timeout = 60000;

                                xhr.upload.addEventListener('progress', function (e) {
                                    if (e.lengthComputable && onProgress) {
                                        onProgress(e.loaded);
                                    }
                                });

                                xhr.addEventListener('load', function () {
                                    if (xhr.status >= 200 && xhr.status < 300) {
                                        resolve();
                                    } else {
                                        let msg = 'Gagal mengunggah bagian ' + (chunkIndex + 1) + ' (HTTP ' + xhr.status + ')';
                                        try {
                                            const p = JSON.parse(xhr.responseText || '{}');
                                            if (p.message) msg = p.message;
                                        } catch (_) {}
                                        reject(new Error(msg));
                                    }
                                });

                                xhr.addEventListener('error', () => reject(new Error('Koneksi terputus')));
                                xhr.addEventListener('timeout', () => reject(new Error('Koneksi lambat (timeout)')));
                                xhr.addEventListener('abort', () => reject(new Error('ABORTED')));

                                xhr.send(fd);
                            });
                        }

                        async function runResumableUpload(state, file) {
                            isUploading = true;
                            isCancelled = false;
                            currentUploadId = state.upload_id;
                            clearError();

                            submitBtn.disabled = true;
                            submitLabel.textContent = 'Mengunggah...';
                            fileInput.disabled = true;
                            versionInput.disabled = true;
                            buildInput.disabled = true;
                            notesInput.disabled = true;
                            cancelBtn.classList.remove('hidden');

                            fileInfoText.textContent = state.file_name + ' · ' + formatMB(state.file_size);
                            fileInfo.classList.remove('hidden');

                            let uploadedSet = new Set();
                            try {
                                const res = await fetch(statusUrlTpl.replace('__ID__', state.upload_id), {
                                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                                });
                                if (res.ok) {
                                    const data = await res.json();
                                    (data.uploaded_indices || []).forEach((idx) => uploadedSet.add(Number(idx)));
                                }
                            } catch (_) {}

                            const totalChunks = state.total_chunks;
                            const totalBytes = state.file_size;
                            const startedAt = Date.now();

                            let baseBytes = 0;
                            uploadedSet.forEach((idx) => {
                                const s = idx * CHUNK_SIZE;
                                baseBytes += Math.min(CHUNK_SIZE, Math.max(0, totalBytes - s));
                            });

                            updateProgressUi(
                                baseBytes,
                                totalBytes,
                                startedAt,
                                uploadedSet.size > 0
                                    ? 'Melanjutkan unggahan dari ' + formatMB(baseBytes) + '...'
                                    : 'Mengunggah file APK (per 1 MB)...'
                            );

                            try {
                                for (let idx = 0; idx < totalChunks; idx++) {
                                    if (isCancelled) return;
                                    if (uploadedSet.has(idx)) continue;

                                    const start = idx * CHUNK_SIZE;
                                    const end = Math.min(start + CHUNK_SIZE, totalBytes);
                                    const blob = file.slice(start, end);

                                    let success = false;
                                    let lastErr = null;
                                    for (let attempt = 1; attempt <= MAX_RETRIES; attempt++) {
                                        if (isCancelled) return;
                                        try {
                                            await uploadSingleChunk(state.upload_id, idx, totalChunks, blob, (chunkLoaded) => {
                                                updateProgressUi(
                                                    baseBytes + chunkLoaded,
                                                    totalBytes,
                                                    startedAt,
                                                    'Mengunggah bagian ' + (idx + 1) + '/' + totalChunks + '...'
                                                );
                                            });
                                            success = true;
                                            break;
                                        } catch (err) {
                                            if (err.message === 'ABORTED' || isCancelled) return;
                                            lastErr = err;
                                            if (attempt < MAX_RETRIES) {
                                                progressStatus.textContent = 'Koneksi lambat, mencoba ulang bagian ' + (idx + 1) + ' (' + attempt + '/' + MAX_RETRIES + ')...';
                                                await new Promise((r) => setTimeout(r, 1200 * attempt));
                                            }
                                        }
                                    }

                                    if (!success) {
                                        throw lastErr || new Error('Gagal mengunggah bagian file.');
                                    }

                                    uploadedSet.add(idx);
                                    baseBytes += (end - start);
                                    state.uploaded_bytes = baseBytes;
                                    saveState(state);
                                    updateProgressUi(baseBytes, totalBytes, startedAt, 'Mengunggah bagian ' + (idx + 1) + '/' + totalChunks + '...');
                                }

                                if (isCancelled) return;

                                cancelBtn.classList.add('hidden');
                                progressStatus.textContent = 'Semua bagian terkirim! Menggabungkan & memverifikasi APK...';
                                progressPercent.textContent = '100%';
                                progressBar.style.width = '100%';
                                progressSpeed.textContent = 'Mohon tunggu sebentar...';

                                const completeRes = await fetch(completeUrl, {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': csrfToken,
                                        'X-Requested-With': 'XMLHttpRequest',
                                    },
                                    body: JSON.stringify({
                                        upload_id: state.upload_id,
                                        total_chunks: totalChunks,
                                        file_name: state.file_name,
                                        file_size: state.file_size,
                                        version: state.version,
                                        build_number: state.build_number,
                                        release_notes: state.release_notes,
                                    }),
                                });

                                const payload = await completeRes.json().catch(() => ({}));
                                if (!completeRes.ok) {
                                    if (completeRes.status === 422 && payload.errors) {
                                        const firstErr = Object.values(payload.errors).flat()[0];
                                        throw new Error(firstErr || payload.message || 'Data rilis tidak valid.');
                                    }
                                    throw new Error(payload.message || 'Gagal menggabungkan APK di server.');
                                }

                                clearState();
                                await clearPendingFile();
                                progressStatus.textContent = 'APK berhasil diterbitkan!';
                                progressBar.classList.remove('bg-[#0A74FF]');
                                progressBar.classList.add('bg-[#059669]');
                                window.location.href = payload.redirect || window.location.href;
                            } catch (err) {
                                if (isCancelled) return;
                                resetUi();
                                progressStatus.textContent = 'Terjeda — refresh atau klik Terbitkan APK untuk lanjut';
                                progressSpeed.textContent = 'Progres aman tersimpan di server & browser';
                                showError(err.message || 'Unggahan terjeda. Data yang sudah masuk tetap aman.');
                            }
                        }

                        fileInput.addEventListener('change', function () {
                            clearError();
                            const file = fileInput.files && fileInput.files[0];
                            if (!file) {
                                fileInfo.classList.add('hidden');
                                return;
                            }
                            fileInfoText.textContent = file.name + ' · ' + formatMB(file.size);
                            fileInfo.classList.remove('hidden');
                        });

                        cancelBtn.addEventListener('click', async function () {
                            isCancelled = true;
                            if (activeXhr) {
                                try { activeXhr.abort(); } catch (_) {}
                            }
                            const saved = loadState();
                            const idToCancel = currentUploadId || (saved && saved.upload_id);
                            if (idToCancel) {
                                try {
                                    await fetch(cancelUrlTpl.replace('__ID__', idToCancel), {
                                        method: 'DELETE',
                                        headers: {
                                            'Accept': 'application/json',
                                            'X-CSRF-TOKEN': csrfToken,
                                            'X-Requested-With': 'XMLHttpRequest',
                                        },
                                    });
                                } catch (_) {}
                            }
                            clearState();
                            await clearPendingFile();
                            progressCard.classList.add('hidden');
                            fileInfo.classList.add('hidden');
                            fileInput.value = '';
                            resetUi();
                            showError('Unggahan APK dibatalkan.');
                        });

                        form.addEventListener('submit', async function (e) {
                            e.preventDefault();
                            if (isUploading) return;
                            clearError();

                            const existingState = loadState();
                            let file = fileInput.files && fileInput.files[0];

                            if (!file && existingState) {
                                file = await loadPendingFile();
                            }
                            if (!file) {
                                showError('Silakan pilih file APK terlebih dahulu.');
                                return;
                            }

                            const version = versionInput.value.trim();
                            const buildNumber = parseInt(buildInput.value, 10);
                            if (!version || !buildNumber) {
                                showError('Versi dan Nomor Build wajib diisi.');
                                return;
                            }

                            const samePending = existingState
                                && existingState.file_name === file.name
                                && existingState.file_size === file.size;

                            const state = samePending ? {
                                ...existingState,
                                version: version,
                                build_number: buildNumber,
                                release_notes: notesInput.value,
                            } : {
                                upload_id: makeUuid(),
                                file_name: file.name,
                                file_size: file.size,
                                chunk_size: CHUNK_SIZE,
                                total_chunks: Math.ceil(file.size / CHUNK_SIZE),
                                uploaded_bytes: 0,
                                version: version,
                                build_number: buildNumber,
                                release_notes: notesInput.value,
                            };

                            saveState(state);
                            try {
                                await savePendingFile(file);
                            } catch (_) {}

                            runResumableUpload(state, file);
                        });

                        window.addEventListener('DOMContentLoaded', async function () {
                            const saved = loadState();
                            if (!saved || !saved.upload_id) return;

                            versionInput.value = saved.version || '';
                            buildInput.value = saved.build_number || '';
                            notesInput.value = saved.release_notes || '';

                            const savedFile = await loadPendingFile().catch(() => null);
                            if (!savedFile) {
                                showError('Ditemukan unggahan APK terjeda (' + saved.file_name + '). Pilih ulang file yang sama untuk melanjutkan tanpa mulai dari awal.');
                                fileInfoText.textContent = saved.file_name + ' · ' + formatMB(saved.file_size) + ' (pilih ulang untuk lanjut)';
                                fileInfo.classList.remove('hidden');
                                return;
                            }

                            runResumableUpload(saved, savedFile);
                        });
                    })();
                </script>
            </section>

            <aside class="bg-[#121316] rounded-[26px] p-5 sm:p-6 text-white">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded-full bg-[#C8FF3E] text-[#121316] flex items-center justify-center">
                        <x-ui.icon name="laptop" class="w-5 h-5" strokeWidth="2.2" />
                    </span>
                    <div>
                        <h3 class="text-sm font-extrabold">Rilis saat ini</h3>
                        <p class="text-[11px] text-[#CBD5E1]">Status unduhan website</p>
                    </div>
                </div>

                @if ($apkRelease)
                    <div class="mt-5 space-y-3 text-xs">
                        <div class="flex justify-between gap-3"><span class="text-[#94A3B8]">Versi</span><strong>v{{ $apkRelease->version }} ({{ $apkRelease->build_number }})</strong></div>
                        <div class="flex justify-between gap-3"><span class="text-[#94A3B8]">Ukuran</span><strong>{{ number_format($apkRelease->file_size / 1048576, 1, ',', '.') }} MB</strong></div>
                        <div class="flex justify-between gap-3"><span class="text-[#94A3B8]">Diterbitkan</span><strong>{{ $apkRelease->released_at?->translatedFormat('d M Y, H:i') ?? '—' }}</strong></div>
                        <div class="pt-2 border-t border-[#2D313B]">
                            <div class="text-[#94A3B8] mb-1">SHA-256</div>
                            <code class="block break-all text-[10px] leading-relaxed text-[#E2E8F0]">{{ $apkRelease->sha256 }}</code>
                        </div>
                        <a href="{{ route('apk.download') }}" class="inline-flex items-center gap-2 mt-1 px-4 py-2 rounded-full bg-[#C8FF3E] text-[#121316] font-extrabold" download>
                            <x-ui.icon name="download" class="w-3.5 h-3.5" />
                            Unduh yang diterbitkan
                        </a>
                    </div>
                @else
                    <p class="mt-5 rounded-2xl border border-[#2D313B] px-4 py-3 text-xs leading-relaxed text-[#CBD5E1]">
                        Belum ada APK. Setelah admin menerbitkan file, tombol unduh pada website dan data cek update aplikasi akan aktif.
                    </p>
                @endif
            </aside>
        </div>
    </div>
@endsection
