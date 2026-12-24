@extends('layouts.admin')

@section('title', 'Jam Kerja & GPS')
@section('page_title', 'Jam Kerja & Lokasi Kantor GPS')

@section('content')
    @php
        $googleMapsKey = trim((string) config('services.google_maps.key', env('GOOGLE_MAPS_API_KEY', '')));
        $initLat = old('latitude', $schedule->latitude ?? -7.39);
        $initLng = old('longitude', $schedule->longitude ?? 109.69);
        $initRadius = old('radius_meters', $schedule->radius_meters ?? 100);
    @endphp

    @if ($googleMapsKey === '')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
        <style>
            .leaflet-container {
                font-family: inherit;
                z-index: 10;
            }
            .gs-map-pin {
                width: 34px;
                height: 34px;
                border-radius: 9999px;
                background: #1D5EFF;
                border: 3px solid #FFFFFF;
                box-shadow: 0 6px 18px rgba(29, 94, 255, 0.35);
                display: flex;
                align-items: center;
                justify-content: center;
                color: #FFFFFF;
            }
        </style>
    @endif

    <form method="POST" action="{{ route('admin.work-schedules.update') }}" class="space-y-5">
        @csrf
        @method('PUT')

        {{-- Electric Royal Blue Hero Header --}}
        <section class="bg-[#0A74FF] rounded-[28px] p-5 sm:p-6 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-2xl bg-[#005EE0] text-[#C8FF3E] flex items-center justify-center shrink-0">
                    <x-ui.icon name="clock" class="w-5 h-5" />
                </div>
                <div>
                    <h2 class="text-xl sm:text-2xl font-black tracking-tight leading-tight">
                        Konfigurasi Jam Kerja &amp; Lokasi GPS
                    </h2>
                    <p class="text-xs sm:text-sm text-[#EAF2FF] mt-0.5">
                        Atur jam masuk/pulang, titik koordinat kantor, dan validasi radius GPS untuk absensi siswa
                    </p>
                </div>
            </div>

            <button type="submit"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-xs sm:text-sm font-extrabold transition cursor-pointer shrink-0">
                <x-ui.icon name="check" class="w-4 h-4" strokeWidth="2.4" />
                <span>Simpan Pengaturan</span>
            </button>
        </section>

        {{-- 1. Jadwal Jam Presensi (Full-Width 4-Column Row — langsung terlihat tanpa scroll) --}}
        <div class="bg-white rounded-[24px] p-6 border border-[#E2E8F0] space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-[#0A74FF] text-white flex items-center justify-center shrink-0">
                        <x-ui.icon name="clock" class="w-4 h-4" />
                    </span>
                    <div>
                        <h3 class="text-sm font-black text-[#121316]">Jadwal Jam Presensi Harian</h3>
                        <p class="text-[11px] text-[#475569]">Semua waktu menggunakan zona WIB (Asia/Jakarta)</p>
                    </div>
                </div>
                <x-ui.badge tone="dark">WIB</x-ui.badge>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                <div class="p-3.5 rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0]">
                    <label class="block text-[10.5px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Mulai Absen Masuk</label>
                    <input type="time" name="check_in_start" value="{{ old('check_in_start', substr((string)$schedule->check_in_start, 0, 5)) }}" required
                           class="w-full px-3 py-2 rounded-xl bg-white border border-[#CBD5E1] focus:border-[#0A74FF] outline-none text-sm font-bold text-[#121316] gs-tabular">
                </div>
                <div class="p-3.5 rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0]">
                    <label class="block text-[10.5px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Batas Tepat Waktu</label>
                    <input type="time" name="late_after" value="{{ old('late_after', substr((string)$schedule->late_after, 0, 5)) }}" required
                           class="w-full px-3 py-2 rounded-xl bg-white border border-[#CBD5E1] focus:border-[#0A74FF] outline-none text-sm font-bold text-[#121316] gs-tabular">
                </div>
                <div class="p-3.5 rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0]">
                    <label class="block text-[10.5px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Akhir Absen Masuk</label>
                    <input type="time" name="check_in_end" value="{{ old('check_in_end', substr((string)$schedule->check_in_end, 0, 5)) }}" required
                           class="w-full px-3 py-2 rounded-xl bg-white border border-[#CBD5E1] focus:border-[#0A74FF] outline-none text-sm font-bold text-[#121316] gs-tabular">
                </div>
                <div class="p-3.5 rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0]">
                    <label class="block text-[10.5px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Mulai Absen Pulang</label>
                    <input type="time" name="check_out_start" value="{{ old('check_out_start', substr((string)$schedule->check_out_start, 0, 5)) }}" required
                           class="w-full px-3 py-2 rounded-xl bg-white border border-[#CBD5E1] focus:border-[#0A74FF] outline-none text-sm font-bold text-[#121316] gs-tabular">
                </div>
            </div>
        </div>

        {{-- 2. Lokasi Kantor & Peta GPS --}}
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">

            {{-- Left Column: Identitas, Koordinat & Mode GPS --}}
            <div class="xl:col-span-5 bg-white rounded-[24px] p-6 border border-[#E2E8F0] space-y-4">
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <x-ui.icon name="map-pin" class="w-4 h-4 text-[#0A74FF]" />
                            <h3 class="text-sm font-black text-[#121316]">Lokasi &amp; Radius Kantor</h3>
                        </div>
                        <x-ui.badge tone="brand">GPS</x-ui.badge>
                    </div>

                    <div>
                        <label for="office-name" class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Nama Lokasi Kantor</label>
                        <input id="office-name" type="text" name="name" value="{{ old('name', $schedule->name) }}" required
                               class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none text-sm font-medium transition">
                    </div>

                    <div>
                        <label for="office-address" class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Alamat Kantor</label>
                        <input id="office-address" type="text" name="office_address" value="{{ old('office_address', $schedule->office_address) }}"
                               placeholder="Jalan, Kecamatan, Kabupaten"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none text-sm transition">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="input-lat" class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Latitude</label>
                            <input id="input-lat" type="text" name="latitude" value="{{ $initLat }}" required
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none text-xs sm:text-sm font-mono transition">
                        </div>
                        <div>
                            <label for="input-lng" class="block text-[11px] font-bold uppercase tracking-wider text-[#475569] mb-1.5">Longitude</label>
                            <input id="input-lng" type="text" name="longitude" value="{{ $initLng }}" required
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none text-xs sm:text-sm font-mono transition">
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="input-radius" class="text-[11px] font-bold uppercase tracking-wider text-[#475569]">Radius Geofence (Meter)</label>
                            <span id="radius-badge" class="px-2.5 py-0.5 rounded-full bg-[#0A74FF] text-white text-[11px] font-extrabold gs-tabular">{{ $initRadius }} m</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <input id="radius-slider" type="range" min="10" max="1000" step="10" value="{{ min(max((int)$initRadius, 10), 1000) }}"
                                   class="flex-1 accent-[#0A74FF] cursor-pointer">
                            <input id="input-radius" type="number" name="radius_meters" value="{{ $initRadius }}" min="10" max="5000" required
                                   class="w-24 px-3 py-2 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] focus:bg-white focus:border-[#0A74FF] outline-none text-sm font-bold text-center gs-tabular transition">
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-t border-[#E2E8F0]">
                    <input type="hidden" name="gps_required" value="0">
                    <label class="flex items-start gap-3 p-3.5 rounded-2xl bg-[#F8FAFC] border border-[#CBD5E1] cursor-pointer hover:border-[#0A74FF] transition">
                        <input type="checkbox" name="gps_required" value="1"
                               @checked(old('gps_required', $schedule->gps_required ?? true))
                               class="mt-0.5 w-4 h-4 rounded accent-[#0A74FF] cursor-pointer">
                        <div class="min-w-0">
                            <div class="text-xs font-extrabold text-[#121316]">Wajibkan Validasi GPS &amp; Radius Kantor</div>
                            <p class="text-[11px] text-[#475569] mt-0.5 leading-relaxed">
                                Matikan jika ada siswa <strong>shift siang / WFH</strong> yang absen dari rumah. Jam presensi &amp; kamera selfie tetap wajib.
                            </p>
                        </div>
                    </label>
                </div>
            </div>

            {{-- Right Column: Google Maps Picker --}}
            <div class="xl:col-span-7">
                <div class="bg-white rounded-[24px] p-5 border border-slate-200/80 space-y-3.5">
                    <div class="flex flex-wrap items-center justify-between gap-2.5">
                        <div>
                            <h3 class="text-sm font-extrabold text-ink-950">Peta Google Maps & Radius</h3>
                            <p class="text-[11px] text-ink-500">Klik peta, geser pin, cari nama tempat, atau paste link Google Maps.</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="inline-flex rounded-full bg-slate-100 p-0.5 text-[11px] font-bold">
                                <button type="button" id="btn-layer-road" class="px-3 py-1 rounded-full bg-white text-ink-950 shadow-xs cursor-pointer transition">Peta</button>
                                <button type="button" id="btn-layer-sat" class="px-3 py-1 rounded-full text-ink-500 hover:text-ink-950 cursor-pointer transition">Satelit</button>
                            </div>
                            <button type="button" id="btn-my-location"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-brand-50 hover:bg-brand-100 text-brand-700 text-xs font-bold transition cursor-pointer shrink-0">
                                <x-ui.icon name="map-pin" class="w-3.5 h-3.5" />
                                <span>Lokasi Saya</span>
                            </button>
                        </div>
                    </div>

                    {{-- Search Bar + Dropdown --}}
                    <div class="relative">
                        <div class="flex items-center gap-2">
                            <div class="relative flex-1">
                                <x-ui.icon name="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
                                <input id="map-search-input" type="text" autocomplete="off"
                                       placeholder="Cari alamat/tempat, atau paste link Google Maps / koordinat (-7.39, 109.69)..."
                                       class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-[#F8F9FC] border border-slate-200 focus:bg-white focus:border-brand-500 outline-none text-xs sm:text-sm transition">
                            </div>
                            <button type="button" id="btn-map-search"
                                    class="px-4 py-2.5 rounded-xl bg-ink-950 hover:bg-brand-600 text-white text-xs font-bold transition shrink-0 cursor-pointer">
                                Cari
                            </button>
                            <a id="btn-open-gmaps"
                               href="https://www.google.com/maps/search/?api=1&query={{ $initLat }},{{ $initLng }}"
                               target="_blank"
                               title="Buka di Google Maps untuk cari lalu copy link-nya"
                               class="inline-flex items-center gap-1 px-3 py-2.5 rounded-xl border border-slate-200 hover:border-brand-500 text-xs font-bold text-ink-700 shrink-0 transition">
                                <span>Maps</span>
                                <x-ui.icon name="arrow-up-right" class="w-3.5 h-3.5" />
                            </a>
                        </div>

                        <div id="map-search-results"
                             class="hidden absolute left-0 right-0 mt-1.5 bg-white rounded-2xl border border-slate-200 shadow-xl overflow-hidden z-30 max-h-60 overflow-y-auto divide-y divide-slate-100"></div>
                    </div>

                    <div id="map-status" class="hidden text-[11px] font-semibold px-3 py-1.5 rounded-xl bg-slate-100 text-ink-700"></div>

                    {{-- Map Canvas --}}
                    <div class="relative rounded-2xl overflow-hidden border border-slate-200/80">
                        <div id="office-map" class="w-full h-[420px] xl:h-[490px] bg-slate-100"></div>
                    </div>

                    {{-- Live Readout Footer --}}
                    <div class="flex flex-wrap items-center justify-between gap-2 px-1 text-[11px] text-ink-500">
                        <div class="flex items-center gap-1.5 font-mono font-semibold text-ink-700">
                            <x-ui.icon name="globe" class="w-3.5 h-3.5 text-brand-600" />
                            <span id="coord-readout">{{ number_format((float)$initLat, 6, '.', '') }}, {{ number_format((float)$initLng, 6, '.', '') }}</span>
                        </div>
                        <span id="radius-readout" class="font-semibold text-brand-700">Area validasi: radius {{ $initRadius }} meter</span>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script>
        (function () {
            const latInput = document.getElementById('input-lat');
            const lngInput = document.getElementById('input-lng');
            const radiusInput = document.getElementById('input-radius');
            const radiusSlider = document.getElementById('radius-slider');
            const radiusBadge = document.getElementById('radius-badge');
            const radiusReadout = document.getElementById('radius-readout');
            const coordReadout = document.getElementById('coord-readout');
            const addrInput = document.getElementById('office-address');
            const searchInput = document.getElementById('map-search-input');
            const searchBtn = document.getElementById('btn-map-search');
            const resultsBox = document.getElementById('map-search-results');
            const myLocBtn = document.getElementById('btn-my-location');
            const openGmapsBtn = document.getElementById('btn-open-gmaps');
            const roadBtn = document.getElementById('btn-layer-road');
            const satBtn = document.getElementById('btn-layer-sat');
            const statusEl = document.getElementById('map-status');

            function showStatus(msg, isError) {
                statusEl.textContent = msg;
                statusEl.classList.remove('hidden', 'bg-slate-100', 'text-ink-700', 'bg-rose-50', 'text-rose-700', 'bg-emerald-50', 'text-emerald-700');
                statusEl.classList.add(isError ? 'bg-rose-50' : 'bg-emerald-50', isError ? 'text-rose-700' : 'text-emerald-700');
            }

            function hideResults() {
                resultsBox.classList.add('hidden');
                resultsBox.innerHTML = '';
            }

            function parseDirectCoordOrGoogleLink(raw) {
                const text = raw.trim();
                // 1. Direct coordinates: "-7.39, 109.69"
                const direct = text.match(/^(-?\d{1,2}(?:\.\d+)?)\s*[,;\s]\s*(-?\d{1,3}(?:\.\d+)?)$/);
                if (direct) {
                    const la = parseFloat(direct[1]);
                    const ln = parseFloat(direct[2]);
                    if (la >= -90 && la <= 90 && ln >= -180 && ln <= 180) return { lat: la, lng: ln };
                }
                // 2. Google Maps URL !3dLAT!4dLNG (exact pin)
                const bang = text.match(/!3d(-?\d+\.\d+)!4d(-?\d+\.\d+)/);
                if (bang) return { lat: parseFloat(bang[1]), lng: parseFloat(bang[2]) };
                // 3. Google Maps URL @LAT,LNG
                const at = text.match(/@(-?\d+\.\d+),(-?\d+\.\d+)/);
                if (at) return { lat: parseFloat(at[1]), lng: parseFloat(at[2]) };
                // 4. ?q=LAT,LNG or ?ll=LAT,LNG
                const q = text.match(/[?&](?:q|ll)=(-?\d+\.\d+),(-?\d+\.\d+)/);
                if (q) return { lat: parseFloat(q[1]), lng: parseFloat(q[2]) };
                return null;
            }

            function updateReadout(lat, lng, radius) {
                const fLat = lat.toFixed(6);
                const fLng = lng.toFixed(6);
                coordReadout.textContent = fLat + ', ' + fLng;
                radiusBadge.textContent = radius + ' m';
                radiusReadout.textContent = 'Area validasi: radius ' + radius + ' meter';
                openGmapsBtn.href = 'https://www.google.com/maps/search/?api=1&query=' + fLat + ',' + fLng;
            }

            window.__gsInitMapController = function (adapter) {
                let debounceTimer = null;

                function applyPoint(lat, lng, zoom) {
                    latInput.value = lat.toFixed(6);
                    lngInput.value = lng.toFixed(6);
                    adapter.setPoint(lat, lng, zoom);
                    updateReadout(lat, lng, parseInt(radiusInput.value, 10) || 100);
                }

                function updateRadius(val, fromSlider) {
                    let r = parseInt(val, 10);
                    if (isNaN(r)) r = 100;
                    r = Math.max(10, Math.min(5000, r));
                    radiusInput.value = r;
                    if (!fromSlider) {
                        radiusSlider.value = Math.min(Math.max(r, 10), 1000);
                    }
                    adapter.setRadius(r);
                    const cur = adapter.getPoint();
                    updateReadout(cur.lat, cur.lng, r);
                }

                function onCoordType() {
                    const nLat = parseFloat(latInput.value);
                    const nLng = parseFloat(lngInput.value);
                    if (!isNaN(nLat) && !isNaN(nLng) && nLat >= -90 && nLat <= 90 && nLng >= -180 && nLng <= 180) {
                        adapter.setPoint(nLat, nLng);
                        updateReadout(nLat, nLng, parseInt(radiusInput.value, 10) || 100);
                    }
                }

                latInput.addEventListener('change', onCoordType);
                lngInput.addEventListener('change', onCoordType);
                radiusSlider.addEventListener('input', function () { updateRadius(this.value, true); });
                radiusInput.addEventListener('input', function () { updateRadius(this.value, false); });

                roadBtn.addEventListener('click', function () {
                    adapter.setLayer('road');
                    roadBtn.classList.add('bg-white', 'text-ink-950', 'shadow-xs');
                    roadBtn.classList.remove('text-ink-500');
                    satBtn.classList.remove('bg-white', 'text-ink-950', 'shadow-xs');
                    satBtn.classList.add('text-ink-500');
                });
                satBtn.addEventListener('click', function () {
                    adapter.setLayer('sat');
                    satBtn.classList.add('bg-white', 'text-ink-950', 'shadow-xs');
                    satBtn.classList.remove('text-ink-500');
                    roadBtn.classList.remove('bg-white', 'text-ink-950', 'shadow-xs');
                    roadBtn.classList.add('text-ink-500');
                });

                myLocBtn.addEventListener('click', function () {
                    if (!navigator.geolocation) {
                        showStatus('Browser ini tidak mendukung fitur lokasi GPS.', true);
                        return;
                    }
                    myLocBtn.disabled = true;
                    navigator.geolocation.getCurrentPosition(
                        function (pos) {
                            applyPoint(pos.coords.latitude, pos.coords.longitude, 17);
                            showStatus('Titik dipindahkan ke lokasi perangkat Anda saat ini.', false);
                            myLocBtn.disabled = false;
                        },
                        function () {
                            showStatus('Izin lokasi ditolak atau gagal membaca GPS browser.', true);
                            myLocBtn.disabled = false;
                        },
                        { enableHighAccuracy: true, timeout: 10000 }
                    );
                });

                async function searchFallback(q, autoPickFirst) {
                    const direct = parseDirectCoordOrGoogleLink(q);
                    if (direct) {
                        hideResults();
                        applyPoint(direct.lat, direct.lng, 18);
                        showStatus('Koordinat dari link / input berhasil diterapkan.', false);
                        return;
                    }
                    if (q.length < 3) {
                        hideResults();
                        return;
                    }

                    searchBtn.disabled = true;
                    searchBtn.textContent = '...';
                    try {
                        // Gabungkan Photon (cepat & bagus untuk POI/autocomplete) + Nominatim (alamat Indonesia)
                        const cur = adapter.getPoint();
                        const [photonRes, nomRes] = await Promise.allSettled([
                            fetch('https://photon.komoot.io/api/?limit=5&lat=' + cur.lat + '&lon=' + cur.lng + '&q=' + encodeURIComponent(q))
                                .then(r => r.json()),
                            fetch('https://nominatim.openstreetmap.org/search?format=json&countrycodes=id&limit=5&q=' + encodeURIComponent(q), {
                                headers: { 'Accept': 'application/json' }
                            }).then(r => r.json()),
                        ]);

                        const merged = [];
                        if (photonRes.status === 'fulfilled' && Array.isArray(photonRes.value?.features)) {
                            photonRes.value.features.forEach(f => {
                                const c = f.geometry?.coordinates;
                                if (!c || c.length < 2) return;
                                const p = f.properties || {};
                                const label = [p.name, p.street, p.city || p.county, p.state].filter(Boolean).join(', ');
                                if (label) merged.push({ lat: c[1], lng: c[0], label });
                            });
                        }
                        if (nomRes.status === 'fulfilled' && Array.isArray(nomRes.value)) {
                            nomRes.value.forEach(item => {
                                const la = parseFloat(item.lat);
                                const ln = parseFloat(item.lon);
                                if (!isNaN(la) && !isNaN(ln) && item.display_name) {
                                    merged.push({ lat: la, lng: ln, label: item.display_name });
                                }
                            });
                        }

                        if (merged.length === 0) {
                            hideResults();
                            showStatus('Tempat tidak ditemukan di indeks peta. Klik tombol "Maps", cari di Google Maps, lalu paste link-nya ke kolom cari ini.', true);
                            return;
                        }

                        if (autoPickFirst && merged.length === 1) {
                            hideResults();
                            applyPoint(merged[0].lat, merged[0].lng, 17);
                            if (!addrInput.value.trim()) addrInput.value = merged[0].label;
                            showStatus('Lokasi ditemukan: ' + merged[0].label, false);
                            return;
                        }

                        resultsBox.innerHTML = '';
                        merged.slice(0, 6).forEach(item => {
                            const btn = document.createElement('button');
                            btn.type = 'button';
                            btn.className = 'w-full text-left px-4 py-2.5 hover:bg-brand-50 text-xs text-ink-800 transition cursor-pointer flex items-start gap-2';
                            const dot = document.createElement('span');
                            dot.className = 'mt-0.5 text-brand-600 font-bold';
                            dot.textContent = '\u25CF';
                            const lbl = document.createElement('span');
                            lbl.className = 'line-clamp-2';
                            lbl.textContent = item.label;
                            btn.appendChild(dot);
                            btn.appendChild(lbl);
                            btn.addEventListener('click', function () {
                                hideResults();
                                searchInput.value = item.label;
                                applyPoint(item.lat, item.lng, 17);
                                if (!addrInput.value.trim()) addrInput.value = item.label;
                                showStatus('Lokasi dipilih: ' + item.label, false);
                            });
                            resultsBox.appendChild(btn);
                        });
                        resultsBox.classList.remove('hidden');
                    } catch (_) {
                        showStatus('Gagal mencari lokasi. Periksa koneksi internet atau paste link Google Maps langsung.', true);
                    } finally {
                        searchBtn.disabled = false;
                        searchBtn.textContent = 'Cari';
                    }
                }

                if (!adapter.handlesAutocomplete) {
                    searchBtn.addEventListener('click', function () { searchFallback(searchInput.value, true); });
                    searchInput.addEventListener('input', function () {
                        clearTimeout(debounceTimer);
                        const val = searchInput.value.trim();
                        if (parseDirectCoordOrGoogleLink(val)) {
                            searchFallback(val, true);
                            return;
                        }
                        debounceTimer = setTimeout(function () { searchFallback(val, false); }, 450);
                    });
                    searchInput.addEventListener('keydown', function (e) {
                        if (e.key === 'Enter') {
                            e.preventDefault();
                            searchFallback(searchInput.value, true);
                        }
                    });
                    document.addEventListener('click', function (e) {
                        if (!resultsBox.contains(e.target) && e.target !== searchInput) {
                            hideResults();
                        }
                    });
                } else {
                    searchBtn.addEventListener('click', function () {
                        const direct = parseDirectCoordOrGoogleLink(searchInput.value);
                        if (direct) {
                            applyPoint(direct.lat, direct.lng, 18);
                            showStatus('Koordinat dari link / input berhasil diterapkan.', false);
                        }
                    });
                }
            };
        })();
    </script>

    @if ($googleMapsKey !== '')
        <script>
            window.initOfficialGoogleMap = function () {
                const latInput = document.getElementById('input-lat');
                const lngInput = document.getElementById('input-lng');
                const radiusInput = document.getElementById('input-radius');
                const addrInput = document.getElementById('office-address');
                const searchInput = document.getElementById('map-search-input');

                let lat = parseFloat(latInput.value);
                let lng = parseFloat(lngInput.value);
                let radius = parseInt(radiusInput.value, 10);
                if (isNaN(lat)) lat = -7.39;
                if (isNaN(lng)) lng = 109.69;
                if (isNaN(radius) || radius < 10) radius = 100;

                const map = new google.maps.Map(document.getElementById('office-map'), {
                    center: { lat, lng },
                    zoom: 17,
                    mapTypeControl: false,
                    streetViewControl: false,
                    fullscreenControl: true,
                });

                const marker = new google.maps.Marker({
                    position: { lat, lng },
                    map,
                    draggable: true,
                });

                const circle = new google.maps.Circle({
                    map,
                    center: { lat, lng },
                    radius,
                    strokeColor: '#1D5EFF',
                    strokeOpacity: 0.9,
                    strokeWeight: 2,
                    fillColor: '#1D5EFF',
                    fillOpacity: 0.16,
                });

                function syncFromMap(nLat, nLng) {
                    latInput.value = nLat.toFixed(6);
                    lngInput.value = nLng.toFixed(6);
                    marker.setPosition({ lat: nLat, lng: nLng });
                    circle.setCenter({ lat: nLat, lng: nLng });
                }

                marker.addListener('dragend', function () {
                    const p = marker.getPosition();
                    syncFromMap(p.lat(), p.lng());
                });
                map.addListener('click', function (e) {
                    syncFromMap(e.latLng.lat(), e.latLng.lng());
                    map.panTo(e.latLng);
                });

                if (google.maps.places && google.maps.places.Autocomplete) {
                    const ac = new google.maps.places.Autocomplete(searchInput, {
                        fields: ['geometry', 'formatted_address', 'name'],
                    });
                    ac.addListener('place_changed', function () {
                        const place = ac.getPlace();
                        if (!place.geometry || !place.geometry.location) return;
                        const loc = place.geometry.location;
                        syncFromMap(loc.lat(), loc.lng());
                        map.setCenter(loc);
                        map.setZoom(17);
                        if (place.formatted_address && !addrInput.value.trim()) {
                            addrInput.value = place.formatted_address;
                        }
                    });
                }

                window.__gsInitMapController({
                    handlesAutocomplete: true,
                    setPoint: function (nLat, nLng, zoom) {
                        syncFromMap(nLat, nLng);
                        map.panTo({ lat: nLat, lng: nLng });
                        if (zoom) map.setZoom(zoom);
                    },
                    getPoint: function () {
                        const p = marker.getPosition();
                        return { lat: p.lat(), lng: p.lng() };
                    },
                    setRadius: function (r) { circle.setRadius(r); },
                    setLayer: function (mode) {
                        map.setMapTypeId(mode === 'sat' ? google.maps.MapTypeId.HYBRID : google.maps.MapTypeId.ROADMAP);
                    },
                });
            };
        </script>
        <script async defer src="https://maps.googleapis.com/maps/api/js?key={{ urlencode($googleMapsKey) }}&libraries=places&callback=initOfficialGoogleMap"></script>
    @else
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
        <script>
            (function () {
                const latInput = document.getElementById('input-lat');
                const lngInput = document.getElementById('input-lng');
                const radiusInput = document.getElementById('input-radius');

                let lat = parseFloat(latInput.value);
                let lng = parseFloat(lngInput.value);
                let radius = parseInt(radiusInput.value, 10);
                if (isNaN(lat)) lat = -7.39;
                if (isNaN(lng)) lng = 109.69;
                if (isNaN(radius) || radius < 10) radius = 100;

                const map = L.map('office-map', { zoomControl: true }).setView([lat, lng], 17);
                const roadLayer = L.tileLayer('https://mt{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
                    subdomains: ['0', '1', '2', '3'],
                    maxZoom: 20,
                    attribution: 'Google Maps'
                }).addTo(map);
                const satLayer = L.tileLayer('https://mt{s}.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
                    subdomains: ['0', '1', '2', '3'],
                    maxZoom: 20,
                    attribution: 'Google Satellite'
                });

                const pinIcon = L.divIcon({
                    className: '',
                    html: '<div class="gs-map-pin"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-7-5.686-7-11a7 7 0 1114 0c0 5.314-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg></div>',
                    iconSize: [34, 34],
                    iconAnchor: [17, 17]
                });

                const marker = L.marker([lat, lng], { draggable: true, icon: pinIcon }).addTo(map);
                const circle = L.circle([lat, lng], {
                    radius: radius,
                    color: '#1D5EFF',
                    weight: 2,
                    fillColor: '#1D5EFF',
                    fillOpacity: 0.14
                }).addTo(map);

                function syncInput(nLat, nLng) {
                    latInput.value = nLat.toFixed(6);
                    lngInput.value = nLng.toFixed(6);
                    document.getElementById('coord-readout').textContent = nLat.toFixed(6) + ', ' + nLng.toFixed(6);
                }

                marker.on('dragend', function () {
                    const pos = marker.getLatLng();
                    circle.setLatLng(pos);
                    syncInput(pos.lat, pos.lng);
                });

                map.on('click', function (e) {
                    marker.setLatLng(e.latlng);
                    circle.setLatLng(e.latlng);
                    map.panTo(e.latlng, { animate: true });
                    syncInput(e.latlng.lat, e.latlng.lng);
                });

                window.__gsInitMapController({
                    handlesAutocomplete: false,
                    setPoint: function (nLat, nLng, zoom) {
                        marker.setLatLng([nLat, nLng]);
                        circle.setLatLng([nLat, nLng]);
                        if (zoom) {
                            map.setView([nLat, nLng], zoom);
                        } else {
                            map.panTo([nLat, nLng], { animate: true });
                        }
                    },
                    getPoint: function () {
                        const p = marker.getLatLng();
                        return { lat: p.lat, lng: p.lng };
                    },
                    setRadius: function (r) { circle.setRadius(r); },
                    setLayer: function (mode) {
                        if (mode === 'sat') {
                            map.removeLayer(roadLayer);
                            satLayer.addTo(map);
                        } else {
                            map.removeLayer(satLayer);
                            roadLayer.addTo(map);
                        }
                    },
                });

                setTimeout(function () { map.invalidateSize(); }, 250);
            })();
        </script>
    @endif
@endsection
