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
                <h3 class="text-base font-extrabold text-[#121316]">Terbitkan APK Baru</h3>
                <p class="mt-1 text-xs text-[#64748B]">Pilih file APK dari perangkat, lalu isi versi dan nomor build baru. Riwayat rilis lama tetap tersimpan di bawah.</p>

                <form id="apkUploadForm" method="POST" action="{{ route('admin.apk.update') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                    @csrf
                    <div id="apkErrorBox" class="hidden rounded-2xl bg-[#E11D48] text-white px-4 py-3 text-xs font-bold"></div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="apkVersion" class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Versi *</label>
                            <input id="apkVersion" type="text" name="version" value="{{ old('version', $apkRelease?->version) }}" required maxlength="32" placeholder="Contoh: 1.2.2"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none font-medium">
                        </div>
                        <div>
                            <label for="apkBuild" class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Nomor Build *</label>
                            <input id="apkBuild" type="number" name="build_number" value="{{ old('build_number', $apkRelease ? $apkRelease->build_number + 1 : 1) }}" required min="1" max="4294967295"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none font-medium gs-tabular">
                        </div>
                    </div>

                    <div>
                        <label for="apkNotes" class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Catatan Rilis</label>
                        <textarea id="apkNotes" name="release_notes" rows="4" maxlength="5000" placeholder="Ringkasan perubahan di versi ini (akan tampil di popup update aplikasi)"
                                  class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none">{{ old('release_notes') }}</textarea>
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
                        <div class="flex justify-between gap-3"><span class="text-[#94A3B8]">Diterbitkan</span><strong>{{ $apkRelease->released_at?->translatedFormat('d M Y, H:i') ?? '-' }}</strong></div>
                        @if ($apkRelease->release_notes)
                            <div class="pt-2 border-t border-[#2D313B]">
                                <div class="text-[#94A3B8] mb-1">Catatan Rilis</div>
                                <p class="text-[11.5px] leading-relaxed text-[#E2E8F0] whitespace-pre-line">{{ $apkRelease->release_notes }}</p>
                            </div>
                        @endif
                        <div class="pt-2 border-t border-[#2D313B]">
                            <div class="text-[#94A3B8] mb-1">SHA-256</div>
                            <code class="block break-all text-[10px] leading-relaxed text-[#E2E8F0]">{{ $apkRelease->sha256 }}</code>
                        </div>
                        <div class="pt-2 border-t border-[#2D313B]">
                            <div class="text-[#94A3B8] mb-1">Endpoint Cek Update Aplikasi</div>
                            <a href="{{ route('apk.version') }}" target="_blank" class="inline-flex items-center gap-1.5 text-[11px] font-bold text-[#C8FF3E] hover:underline break-all">
                                <x-ui.icon name="globe" class="w-3.5 h-3.5" />
                                {{ route('apk.version') }}
                            </a>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 pt-2">
                            <a href="{{ route('apk.download') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#C8FF3E] text-[#121316] font-extrabold" download>
                                <x-ui.icon name="download" class="w-3.5 h-3.5" />
                                Unduh
                            </a>
                            <button type="button"
                                    data-apk-edit
                                    data-id="{{ $apkRelease->id }}"
                                    data-version="{{ $apkRelease->version }}"
                                    data-build="{{ $apkRelease->build_number }}"
                                    data-notes="{{ $apkRelease->release_notes ?? '' }}"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-[#23262E] hover:bg-[#0A74FF] text-white font-extrabold transition cursor-pointer">
                                <x-ui.icon name="edit" class="w-3.5 h-3.5" />
                                Edit
                            </button>
                            <button type="button"
                                    data-apk-delete
                                    data-id="{{ $apkRelease->id }}"
                                    data-label="v{{ $apkRelease->version }} ({{ $apkRelease->build_number }})"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-[#E11D48] hover:bg-[#BE123C] text-white font-extrabold transition cursor-pointer">
                                <x-ui.icon name="trash" class="w-3.5 h-3.5" />
                                Hapus
                            </button>
                        </div>
                    </div>
                @else
                    <p class="mt-5 rounded-2xl border border-[#2D313B] px-4 py-3 text-xs leading-relaxed text-[#CBD5E1]">
                        Belum ada APK. Setelah admin menerbitkan file, tombol unduh pada website dan data cek update aplikasi akan aktif.
                    </p>
                @endif
            </aside>
        </div>

        {{-- Riwayat Rilis APK (CRUD Table) --}}
        <section class="bg-white rounded-[26px] border border-[#E2E8F0] overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-[#E2E8F0] flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm font-extrabold text-[#121316]">Riwayat Rilis APK</h3>
                    <p class="text-[11.5px] text-[#64748B] mt-0.5">Rilis dengan nomor build tertinggi otomatis dipakai website dan endpoint cek update aplikasi mobile.</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-[#EAF2FF] text-[#0A74FF] text-[11px] font-extrabold gs-tabular">
                    {{ $apkReleases->count() }} Rilis
                </span>
            </div>

            @if ($apkReleases->isEmpty())
                <div class="px-6 py-10 text-center text-xs text-[#64748B]">
                    Belum ada riwayat rilis APK. Silakan terbitkan APK pertama di form atas.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[10.5px] font-extrabold uppercase tracking-wider text-[#64748B]">
                                <th class="px-5 py-3">Versi</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Ukuran</th>
                                <th class="px-4 py-3">Catatan Rilis</th>
                                <th class="px-4 py-3">Diterbitkan</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F1F5F9] text-xs">
                            @foreach ($apkReleases as $item)
                                @php $isActive = $apkRelease && $apkRelease->id === $item->id; @endphp
                                <tr class="hover:bg-[#F8FAFC]/80 transition">
                                    <td class="px-5 py-3.5 align-top whitespace-nowrap">
                                        <div class="font-extrabold text-[#121316] gs-tabular">v{{ $item->version }}</div>
                                        <div class="text-[11px] text-[#64748B] gs-tabular">Build #{{ $item->build_number }}</div>
                                    </td>
                                    <td class="px-4 py-3.5 align-top whitespace-nowrap">
                                        @if ($isActive)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#C8FF3E] text-[#121316] text-[10px] font-black uppercase">
                                                <x-ui.icon name="check" class="w-3 h-3" strokeWidth="2.8" />
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-[#F1F5F9] text-[#64748B] text-[10px] font-extrabold uppercase">
                                                Arsip
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 align-top whitespace-nowrap font-bold text-[#334155] gs-tabular">
                                        {{ number_format($item->file_size / 1048576, 1, ',', '.') }} MB
                                    </td>
                                    <td class="px-4 py-3.5 align-top max-w-xs">
                                        <p class="text-[#334155] leading-relaxed line-clamp-2 whitespace-pre-line">{{ $item->release_notes ?: '-' }}</p>
                                        <code class="block mt-1 text-[10px] text-[#94A3B8] font-mono">{{ substr($item->sha256, 0, 16) }}...</code>
                                    </td>
                                    <td class="px-4 py-3.5 align-top whitespace-nowrap text-[#64748B] gs-tabular">
                                        {{ $item->released_at?->translatedFormat('d M Y, H:i') ?? '-' }}
                                    </td>
                                    <td class="px-5 py-3.5 align-top whitespace-nowrap text-right">
                                        <div class="inline-flex items-center gap-1.5">
                                            <a href="{{ route('admin.apk.download-release', $item) }}"
                                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-[#EAF2FF] hover:bg-[#0A74FF] text-[#0A74FF] hover:text-white text-[11px] font-extrabold transition"
                                               title="Unduh APK">
                                                <x-ui.icon name="download" class="w-3.5 h-3.5" />
                                                Unduh
                                            </a>
                                            <button type="button"
                                                    data-apk-edit
                                                    data-id="{{ $item->id }}"
                                                    data-version="{{ $item->version }}"
                                                    data-build="{{ $item->build_number }}"
                                                    data-notes="{{ $item->release_notes ?? '' }}"
                                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-[#121316] hover:bg-[#0A74FF] text-white text-[11px] font-extrabold transition cursor-pointer"
                                                    title="Edit Info Rilis">
                                                <x-ui.icon name="edit" class="w-3.5 h-3.5" />
                                                Edit
                                            </button>
                                            <button type="button"
                                                    data-apk-delete
                                                    data-id="{{ $item->id }}"
                                                    data-label="v{{ $item->version }} ({{ $item->build_number }})"
                                                    class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-[#E11D48] hover:bg-[#BE123C] text-white transition cursor-pointer"
                                                    title="Hapus Rilis">
                                                <x-ui.icon name="trash" class="w-3.5 h-3.5" />
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>

    {{-- Modal Edit Info Rilis APK --}}
    <div id="apkEditModal" class="hidden fixed inset-0 z-[9999] items-center justify-center bg-[#121316]/60 backdrop-blur-[2px] p-4">
        <div class="w-full max-w-lg bg-white rounded-[26px] border border-[#E2E8F0] overflow-hidden shadow-2xl">
            <div class="px-6 py-4 bg-[#121316] text-white flex items-center justify-between">
                <div>
                    <h4 class="text-sm font-extrabold">Edit Info Rilis APK</h4>
                    <p class="text-[11px] text-[#94A3B8] mt-0.5">Perbarui versi, build, atau catatan rilis tanpa upload ulang file APK.</p>
                </div>
                <button type="button" data-close-apk-edit class="w-8 h-8 rounded-full bg-[#23262E] hover:bg-[#E11D48] text-white text-sm font-black cursor-pointer transition">×</button>
            </div>
            <form id="apkEditForm" method="POST" action="" class="p-6 space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="editApkVersion" class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Versi *</label>
                        <input id="editApkVersion" type="text" name="version" required maxlength="32"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none font-medium text-sm">
                    </div>
                    <div>
                        <label for="editApkBuild" class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Nomor Build *</label>
                        <input id="editApkBuild" type="number" name="build_number" required min="1" max="4294967295"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none font-medium text-sm gs-tabular">
                    </div>
                </div>
                <div>
                    <label for="editApkNotes" class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Catatan Rilis</label>
                    <textarea id="editApkNotes" name="release_notes" rows="4" maxlength="5000" placeholder="Ringkasan perubahan di versi ini"
                              class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none text-sm"></textarea>
                </div>
                <div class="flex items-center justify-end gap-2 pt-2 border-t border-[#E2E8F0]">
                    <button type="button" data-close-apk-edit class="px-4 py-2 rounded-full bg-[#F1F5F9] hover:bg-[#E2E8F0] text-[#334155] text-xs font-extrabold cursor-pointer transition">Batal</button>
                    <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2 rounded-full bg-[#121316] hover:bg-[#0A74FF] text-[#C8FF3E] hover:text-white text-xs font-extrabold cursor-pointer transition">
                        <x-ui.icon name="check" class="w-3.5 h-3.5" strokeWidth="2.6" />
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Konfirmasi Hapus Rilis APK --}}
    <div id="apkDeleteModal" class="hidden fixed inset-0 z-[9999] items-center justify-center bg-[#121316]/60 backdrop-blur-[2px] p-4">
        <div class="w-full max-w-md bg-white rounded-[26px] border border-[#E2E8F0] overflow-hidden shadow-2xl">
            <div class="p-6 text-center space-y-3">
                <div class="w-12 h-12 rounded-full bg-[#FFE4E6] text-[#E11D48] flex items-center justify-center mx-auto">
                    <x-ui.icon name="trash" class="w-6 h-6" />
                </div>
                <h4 class="text-base font-extrabold text-[#121316]">Hapus Rilis APK?</h4>
                <p class="text-xs text-[#64748B] leading-relaxed">
                    Rilis <strong id="apkDeleteLabel" class="text-[#121316]"></strong> beserta file APK-nya di server akan dihapus permanen.
                </p>
            </div>
            <form id="apkDeleteForm" method="POST" action="" class="px-6 pb-6 flex items-center justify-center gap-2.5">
                @csrf
                @method('DELETE')
                <button type="button" data-close-apk-delete class="flex-1 px-4 py-2.5 rounded-full bg-[#F1F5F9] hover:bg-[#E2E8F0] text-[#334155] text-xs font-extrabold cursor-pointer transition">Batal</button>
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-full bg-[#E11D48] hover:bg-[#BE123C] text-white text-xs font-extrabold cursor-pointer transition">Ya, Hapus</button>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const updateUrlTpl = @js(route('admin.apk.meta-update', ['apkRelease' => '__ID__']));
            const deleteUrlTpl = @js(route('admin.apk.destroy', ['apkRelease' => '__ID__']));

            const editModal = document.getElementById('apkEditModal');
            const editForm = document.getElementById('apkEditForm');
            const editVersion = document.getElementById('editApkVersion');
            const editBuild = document.getElementById('editApkBuild');
            const editNotes = document.getElementById('editApkNotes');

            const deleteModal = document.getElementById('apkDeleteModal');
            const deleteForm = document.getElementById('apkDeleteForm');
            const deleteLabel = document.getElementById('apkDeleteLabel');

            function showModal(el) {
                el.classList.remove('hidden');
                el.classList.add('flex');
            }
            function hideModal(el) {
                el.classList.add('hidden');
                el.classList.remove('flex');
            }

            document.querySelectorAll('[data-apk-edit]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    editForm.action = updateUrlTpl.replace('__ID__', btn.dataset.id);
                    editVersion.value = btn.dataset.version || '';
                    editBuild.value = btn.dataset.build || '';
                    editNotes.value = btn.dataset.notes || '';
                    showModal(editModal);
                });
            });

            document.querySelectorAll('[data-close-apk-edit]').forEach((btn) => {
                btn.addEventListener('click', () => hideModal(editModal));
            });
            editModal.addEventListener('click', (e) => { if (e.target === editModal) hideModal(editModal); });

            document.querySelectorAll('[data-apk-delete]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    deleteForm.action = deleteUrlTpl.replace('__ID__', btn.dataset.id);
                    deleteLabel.textContent = btn.dataset.label || 'ini';
                    showModal(deleteModal);
                });
            });

            document.querySelectorAll('[data-close-apk-delete]').forEach((btn) => {
                btn.addEventListener('click', () => hideModal(deleteModal));
            });
            deleteModal.addEventListener('click', (e) => { if (e.target === deleteModal) hideModal(deleteModal); });
        })();
    </script>
@endsection
