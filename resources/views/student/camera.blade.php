@extends('layouts.student')

@section('title', 'Absen Selfie GPS')

@section('content')
@php
    $isCheckedIn = (bool) $today?->check_in_at;
    $isCheckedOut = (bool) $today?->check_out_at;
    $isLeave = $today && in_array($today->status, ['IZIN', 'SAKIT']);
@endphp

<div class="space-y-4">
    <section class="bg-[#0A74FF] rounded-b-[32px] lg:rounded-[30px] px-4 sm:px-5 pt-5 pb-6 text-white">
        <div class="flex items-center justify-between mb-3.5">
            <h1 class="text-[22px] font-black tracking-tight">
                {{ ($isCheckedIn && $isCheckedOut) ? 'Presensi Selesai' : ($isCheckedIn ? 'Absen Pulang (OUT)' : 'Absen Masuk (IN)') }}
            </h1>
            <span id="gpsBadge" class="px-3 py-1 rounded-full bg-[#005EE0] text-[#C8FF3E] text-[11px] font-extrabold">
                GPS...
            </span>
        </div>

        <div class="p-[14px] rounded-[24px] bg-[#C8FF3E] text-[#121316] flex items-center gap-3">
            <div class="w-[50px] h-[50px] p-1 rounded-[16px] bg-white shrink-0 flex items-center justify-center">
                <img src="/images/characters/location.svg" alt="GPS" class="w-full h-full object-contain">
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[14.5px] font-black leading-tight">{{ $schedule->name ?? 'Griyasoft HQ' }}</div>
                <div class="text-[11.5px] font-semibold text-[#121316]/80 mt-0.5">
                    Radius maksimal {{ $schedule->radius_meters }}m · Shift {{ $schedule->check_in_start }} – {{ $schedule->check_out_start }}
                </div>
            </div>
        </div>
    </section>

    <div class="px-4 lg:px-0 grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
        {{-- Camera Card --}}
        <div class="lg:col-span-7 bg-white rounded-[28px] p-4 sm:p-5 space-y-4">
            @if ($isLeave)
                <div class="p-5 rounded-[22px] bg-[#FFFBEB] text-center space-y-2">
                    <div class="text-sm font-black text-[#D97706]">Status Hari Ini: {{ $today->status }}</div>
                    <p class="text-xs text-[#475569]">{{ $today->notes }}</p>
                </div>
            @elseif ($isCheckedIn && $isCheckedOut)
                <div class="p-6 rounded-[22px] bg-[#ECFDF5] text-center space-y-2">
                    <div class="text-base font-black text-[#059669]">Presensi Hari Ini Lengkap</div>
                    <p class="text-xs font-semibold text-[#059669]">
                        Masuk: {{ $today->check_in_at->format('H:i') }} WIB · Pulang: {{ $today->check_out_at->format('H:i') }} WIB
                    </p>
                </div>
            @else
                <div class="relative rounded-[24px] overflow-hidden bg-[#121316] aspect-[3/4] sm:aspect-[4/3] max-h-[380px] flex items-center justify-center">
                    <video id="cameraVideo" autoplay playsinline muted class="w-full h-full object-cover scale-x-[-1]"></video>
                    <img id="photoPreview" src="" alt="Preview Selfie" class="hidden w-full h-full object-cover">
                    <canvas id="cameraCanvas" class="hidden"></canvas>

                    <div class="absolute top-3 left-3 px-3 py-1 rounded-full bg-[#121316]/80 text-[#C8FF3E] text-[10.5px] font-extrabold">
                        {{ $isCheckedIn ? 'SELFIE PULANG (OUT)' : 'SELFIE MASUK (IN)' }}
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button" id="captureBtn" onclick="captureSelfie()"
                            class="flex-1 h-[48px] rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-xs font-extrabold cursor-pointer active:scale-95 transition">
                        Ambil Foto Selfie
                    </button>
                    <button type="button" id="retakeBtn" onclick="retakeSelfie()"
                            class="hidden flex-1 h-[48px] rounded-full bg-[#EAF2FF] text-[#0F172A] text-xs font-extrabold cursor-pointer transition">
                        Ulangi Foto
                    </button>
                    <button type="button" onclick="refreshGps()"
                            class="h-[48px] px-4 rounded-full bg-[#F3F6FB] hover:bg-[#EAF2FF] text-[#0A74FF] text-xs font-extrabold cursor-pointer transition">
                        Refresh GPS
                    </button>
                </div>

                <form method="POST"
                      action="{{ $isCheckedIn ? route('student.check-out') : route('student.check-in') }}"
                      enctype="multipart/form-data"
                      class="space-y-3 pt-2 border-t border-[#E2E8F2]">
                    @csrf
                    <input type="hidden" name="latitude" id="latInput">
                    <input type="hidden" name="longitude" id="lngInput">
                    <input type="hidden" name="photo_data" id="photoDataInput">

                    <div>
                        <label class="block text-[11px] font-bold text-[#475569] mb-1">Atau Pilih Foto Kamera/Galeri (Fallback)</label>
                        <input type="file" name="photo" accept="image/*" capture="user" class="w-full text-xs file:mr-3 file:py-2 file:px-3.5 file:rounded-full file:border-0 file:bg-[#EAF2FF] file:text-[#0A74FF] file:font-bold">
                    </div>

                    @if (! $isCheckedIn)
                        <input type="text" name="notes" placeholder="Catatan kehadiran (opsional)..."
                               class="w-full px-4 py-3 rounded-2xl bg-[#F7F9FD] text-[13px] font-medium focus:outline-none focus:ring-2 focus:ring-[#0A74FF]">
                    @endif

                    <button type="submit"
                            class="w-full h-[52px] rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-[14px] font-extrabold cursor-pointer active:scale-[0.98] transition">
                        {{ $isCheckedIn ? 'Kirim Absen Pulang (OUT)' : 'Kirim Absen Masuk (IN)' }}
                    </button>
                </form>
            @endif
        </div>

        {{-- Pengajuan Izin / Sakit --}}
        <div id="izin" class="lg:col-span-5 bg-white rounded-[28px] p-5 space-y-4">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 p-1.5 rounded-2xl bg-[#FFFBEB] shrink-0">
                    <img src="/images/characters/leave.svg" alt="Izin" class="w-full h-full object-contain">
                </div>
                <div>
                    <h3 class="text-[15.5px] font-black text-[#121316]">Pengajuan Izin / Sakit</h3>
                    <p class="text-xs text-[#475569]">Laporkan jika berhalangan hadir hari ini.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('student.leave') }}" class="space-y-3 text-xs">
                @csrf
                <select name="status" class="w-full px-4 py-3 rounded-2xl bg-[#F7F9FD] text-[13px] font-bold">
                    <option value="IZIN">IZIN</option>
                    <option value="SAKIT">SAKIT</option>
                </select>
                <textarea name="notes" rows="3" required placeholder="Tuliskan alasan izin atau sakit..."
                          class="w-full px-4 py-3 rounded-2xl bg-[#F7F9FD] text-[13px] font-medium focus:outline-none focus:ring-2 focus:ring-[#0A74FF]"></textarea>
                <button type="submit" class="w-full h-[48px] rounded-full bg-[#121316] text-white text-xs font-extrabold cursor-pointer">
                    Kirim Pengajuan
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    const officeLat = {{ (float) $schedule->latitude }};
    const officeLng = {{ (float) $schedule->longitude }};
    const maxRadius = {{ (int) $schedule->radius_meters }};

    function haversineMeters(lat1, lon1, lat2, lon2) {
        const R = 6371000;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat / 2) ** 2 + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLon / 2) ** 2;
        return Math.round(R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)));
    }

    function refreshGps() {
        const badge = document.getElementById('gpsBadge');
        if (!badge || !navigator.geolocation) return;
        badge.textContent = 'Mencari GPS...';
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                const lat = pos.coords.latitude;
                const lng = pos.coords.longitude;
                const latIn = document.getElementById('latInput');
                const lngIn = document.getElementById('lngInput');
                if (latIn) latIn.value = lat;
                if (lngIn) lngIn.value = lng;
                const dist = haversineMeters(lat, lng, officeLat, officeLng);
                const label = dist >= 1000 ? (dist / 1000).toFixed(1) + ' km' : dist + ' m';
                if (dist <= maxRadius) {
                    badge.textContent = 'Valid · ' + label;
                    badge.className = 'px-3 py-1 rounded-full bg-[#C8FF3E] text-[#121316] text-[11px] font-extrabold';
                } else {
                    badge.textContent = 'Di Luar · ' + label;
                    badge.className = 'px-3 py-1 rounded-full bg-[#E11D48] text-white text-[11px] font-extrabold';
                }
            },
            () => {
                badge.textContent = 'GPS Ditolak';
                badge.className = 'px-3 py-1 rounded-full bg-[#E11D48] text-white text-[11px] font-extrabold';
            },
            { enableHighAccuracy: true, timeout: 10000 }
        );
    }

    async function startCamera() {
        const video = document.getElementById('cameraVideo');
        if (!video || !navigator.mediaDevices?.getUserMedia) return;
        try {
            const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false });
            video.srcObject = stream;
        } catch (e) {}
    }

    function captureSelfie() {
        const video = document.getElementById('cameraVideo');
        const canvas = document.getElementById('cameraCanvas');
        const preview = document.getElementById('photoPreview');
        if (!video || !video.videoWidth) return;
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        const ctx = canvas.getContext('2d');
        ctx.translate(canvas.width, 0);
        ctx.scale(-1, 1);
        ctx.drawImage(video, 0, 0);
        const dataUrl = canvas.toDataURL('image/jpeg', 0.85);
        document.getElementById('photoDataInput').value = dataUrl;
        preview.src = dataUrl;
        preview.classList.remove('hidden');
        video.classList.add('hidden');
        document.getElementById('captureBtn').classList.add('hidden');
        document.getElementById('retakeBtn').classList.remove('hidden');
    }

    function retakeSelfie() {
        document.getElementById('photoDataInput').value = '';
        document.getElementById('photoPreview').classList.add('hidden');
        document.getElementById('cameraVideo').classList.remove('hidden');
        document.getElementById('captureBtn').classList.remove('hidden');
        document.getElementById('retakeBtn').classList.add('hidden');
    }

    refreshGps();
    startCamera();
</script>
@endsection
