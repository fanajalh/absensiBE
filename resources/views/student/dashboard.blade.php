@extends('layouts.student')

@section('title', 'Home')

@section('content')
@php
    $isPending = ! in_array($student->status, ['APPROVED', 'COMPLETED'], true);
    $isAlumni = $student->status === 'COMPLETED';
    $hasIn = (bool) $today?->check_in_at;
    $hasOut = (bool) $today?->check_out_at;
    $isDone = $hasIn && $hasOut;
    $isLeave = $today && in_array($today->status, ['IZIN', 'SAKIT']);

    $hour = now()->hour;
    $greeting = $hour < 11 ? 'Selamat Pagi' : ($hour < 15 ? 'Selamat Siang' : ($hour < 18 ? 'Selamat Sore' : 'Selamat Malam'));

    $gender = strtoupper((string) ($student->gender ?? ''));
    $isFemale = str_contains($gender, 'PEREMPUAN');
    $defaultAvatar = $student->user?->avatar_url ?? ($isFemale ? '/avatars/female_1.svg' : '/avatars/male_1.svg');

    $dayNames = [1 => 'Sen', 2 => 'Sel', 3 => 'Rab', 4 => 'Kam', 5 => 'Jum', 6 => 'Sab', 7 => 'Min'];
    $monthNames = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];
    $stripDays = collect(range(-3, 3))->map(fn ($offset) => now()->copy()->addDays($offset));
@endphp

@if ($isPending)
    {{-- 1:1 PENDING APPROVAL VIEW (Flutter _PendingHomeTab) --}}
    <div class="space-y-4">
        <div class="bg-[#0A74FF] rounded-b-[32px] lg:rounded-[30px] px-4 sm:px-6 pt-5 pb-7 text-white">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <img data-student-avatar src="{{ $defaultAvatar }}" alt="Avatar"
                         class="w-[44px] h-[44px] rounded-full border-[2.2px] border-[#C8FF3E] bg-white object-cover shrink-0">
                    <div class="min-w-0">
                        <div class="text-[10.5px] font-extrabold text-[#C8FF3E] tracking-wide">{{ $greeting }}</div>
                        <div class="text-[15px] font-black text-white truncate">{{ $student->user?->name ?? 'Siswa PKL' }}</div>
                        <div class="text-[11.5px] text-[#EAF2FF] truncate">{{ $student->school?->name ?? 'Peserta PKL' }}</div>
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full bg-[#005EE0] text-[#C8FF3E] text-[11px] font-extrabold shrink-0">
                    PENDING
                </span>
            </div>

            <div class="mt-5 flex flex-col items-center text-center">
                <div class="w-36 h-36 rounded-[28px] bg-[#2183FF] p-3 flex items-center justify-center">
                    <img src="/images/characters/pending_approval.svg" alt="Menunggu Approval" class="w-full h-full object-contain">
                </div>
                <h1 class="mt-4 text-xl font-black tracking-tight">Menunggu Approval Admin</h1>
                <p class="mt-1 text-xs text-[#EAF2FF] max-w-sm">
                    Akun pendaftaran PKL Anda sedang ditinjau oleh Admin Griyasoft. Presensi dan Jurnal akan aktif otomatis setelah disetujui.
                </p>
            </div>
        </div>

        <div class="px-4 lg:px-0 space-y-3">
            <div class="bg-white rounded-[24px] p-5 space-y-3">
                <div class="flex items-center justify-between text-xs">
                    <span class="text-[#475569] font-semibold">Email Akun</span>
                    <span class="font-extrabold text-[#0F172A]">{{ $student->user?->email }}</span>
                </div>
                <div class="border-t border-[#E2E8F2]"></div>
                <div class="flex items-center justify-between text-xs">
                    <span class="text-[#475569] font-semibold">Sekolah</span>
                    <span class="font-extrabold text-[#0F172A]">{{ $student->school?->name ?? '-' }}</span>
                </div>
                <div class="border-t border-[#E2E8F2]"></div>
                <div class="flex items-center justify-between text-xs">
                    <span class="text-[#475569] font-semibold">Program Keahlian</span>
                    <span class="font-extrabold text-[#0F172A]">{{ $student->major?->name ?? '-' }}</span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('student.dashboard') }}" class="h-[50px] rounded-full bg-[#121316] text-[#C8FF3E] text-xs font-extrabold flex items-center justify-center">
                    Cek Status Lagi
                </a>
                <a href="{{ route('student.profile') }}" class="h-[50px] rounded-full bg-[#EAF2FF] text-[#0F172A] text-xs font-extrabold flex items-center justify-center">
                    Buka Setting
                </a>
            </div>
        </div>
    </div>
@else
    {{-- 1:1 APPROVED MOBILE DASHBOARD (Flutter DashboardScreen) --}}
    <div class="space-y-4">
        {{-- 1. ELECTRIC ROYAL BLUE HEADER + 7-DAY CALENDAR STRIP --}}
        <section class="bg-[#0A74FF] rounded-b-[30px] lg:rounded-[30px] px-4 sm:px-5 pt-4 pb-5 text-white">
            {{-- Top Identity Row --}}
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-3 min-w-0 flex-1">
                    <button type="button" onclick="openAvatarSheet()" class="shrink-0 cursor-pointer active:scale-95 transition" title="Ganti Avatar">
                        <img data-student-avatar src="{{ $defaultAvatar }}" alt="Avatar"
                             class="w-[46px] h-[46px] rounded-full border-[2.2px] border-[#C8FF3E] bg-white object-cover">
                    </button>
                    <a href="{{ route('student.profile') }}" class="min-w-0 flex-1 leading-tight">
                        <div class="text-[10.5px] font-extrabold text-[#C8FF3E] tracking-wide">{{ $greeting }}</div>
                        <div class="text-[15px] font-black text-white truncate tracking-tight">{{ $student->user?->name ?? 'Siswa PKL' }}</div>
                        <div class="text-[11.5px] font-medium text-[#EAF2FF] truncate">{{ $student->school?->name ?? 'Peserta PKL' }}</div>
                    </a>
                </div>

                {{-- Blue Pill Action Icons (Refresh GPS + Map Location) --}}
                <div class="p-1 rounded-full bg-[#005EE0] flex items-center gap-1 shrink-0">
                    <button type="button" onclick="refreshDashboardGps()" id="headerGpsRefreshBtn"
                            class="w-[34px] h-[34px] rounded-full bg-[#2183FF] hover:bg-[#338DFF] flex items-center justify-center text-white cursor-pointer active:scale-95 transition"
                            title="Refresh GPS">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    </button>
                    <a href="{{ route('student.camera') }}"
                       class="w-[34px] h-[34px] rounded-full bg-[#2183FF] hover:bg-[#338DFF] flex items-center justify-center text-[#C8FF3E] active:scale-95 transition"
                       title="Lokasi & Kamera">
                        <svg class="w-[18px] h-[18px]" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5A2.5 2.5 0 1112 6a2.5 2.5 0 010 5.5z"/></svg>
                    </a>
                </div>
            </div>

            {{-- Calendar Title Row --}}
            <div class="mt-4 flex items-center justify-between">
                <span class="text-[16px] font-extrabold text-white tracking-tight">Kalender PKL</span>
                <span class="px-3 py-1 rounded-full bg-[#005EE0] text-[11.5px] font-bold text-white">
                    {{ $monthNames[now()->month] }} {{ now()->year }}
                </span>
            </div>

            {{-- 7-Day Vertical Pill Calendar Strip --}}
            <div class="mt-3 grid grid-cols-7 gap-1.5">
                @foreach ($stripDays as $d)
                    @php
                        $isTodayCell = $d->isToday();
                        $isOffDay = in_array($d->dayOfWeekIso, [1, 2], true); // Libur Griyasoft: Senin & Selasa
                    @endphp
                    <div class="py-[7px] rounded-full flex flex-col items-center justify-center {{ $isTodayCell ? 'bg-[#C8FF3E] text-[#121316]' : ($isOffDay ? 'bg-[#121316] text-white' : 'bg-[#2183FF] text-white') }}">
                        <span class="text-[10px] font-bold {{ ! $isTodayCell && $isOffDay ? 'text-[#FB7185]' : '' }}">{{ $dayNames[$d->dayOfWeekIso] }}</span>
                        <span class="mt-1 w-[26px] h-[26px] rounded-full flex items-center justify-center text-[12.5px] font-extrabold gs-tabular {{ $isTodayCell ? 'bg-[#ECFFAD] text-[#121316]' : '' }}">
                            {{ $d->day }}
                        </span>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- 2. HORIZONTAL WHITE PILL MENU STRIP (Exact Flutter _QuickPill Strip) --}}
        <div class="px-4 lg:px-0">
            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar py-0.5">
                <a href="{{ route('student.camera') }}"
                   class="w-[42px] h-[42px] rounded-full bg-[#C8FF3E] text-[#121316] flex items-center justify-center shrink-0 active:scale-95 transition"
                   title="Cek Lokasi & Absen">
                    <svg class="w-[19px] h-[19px]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2v2m0 16v2m10-10h-2M4 12H2m15.364-6.364l-1.414 1.414M8.05 15.95l-1.414 1.414m0-12.728l1.414 1.414m7.9 7.9l1.414 1.414"/><circle cx="12" cy="12" r="3"/></svg>
                </a>
                @php
                    $quickPills = [
                        ['route' => 'student.attendances', 'label' => 'Riwayat', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                        ['route' => 'student.journals', 'label' => 'Jurnal', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
                        ['route' => 'student.leave.index', 'label' => 'Izin', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                        ['route' => 'student.payments', 'label' => 'Tagihan', 'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'],
                        ['route' => 'student.profile', 'hash' => '#testimoni', 'label' => 'Testimoni', 'icon' => 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z'],
                        ['route' => 'student.profile', 'label' => 'Profil', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                    ];
                @endphp
                @foreach ($quickPills as $pill)
                    <a href="{{ route($pill['route']) }}{{ $pill['hash'] ?? '' }}"
                       class="h-[42px] px-3.5 rounded-full bg-white hover:bg-[#EAF2FF] inline-flex items-center gap-1.5 text-[12px] font-bold text-[#121316] shrink-0 active:scale-95 transition">
                        <svg class="w-[15px] h-[15px] text-[#0A74FF] shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $pill['icon'] }}"/></svg>
                        <span>{{ $pill['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Responsive Main Content Grid: 1-column on mobile (< lg), 2-column web layout on laptop (>= lg) --}}
        <div class="px-4 lg:px-0 grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
            {{-- 3. ACID-LIME FRAMED HERO ATTENDANCE SCOREBOARD CARD --}}
            <div class="lg:col-span-7 bg-[#C8FF3E] rounded-[28px] p-[14px]">
                {{-- Lime Header Row --}}
                <div class="px-1.5 pt-0.5 pb-3 flex items-center justify-between gap-2">
                    <div class="min-w-0">
                        <div class="text-[15.5px] font-black text-[#121316] tracking-tight leading-tight">Presensi Hari Ini</div>
                        <div class="text-[12px] font-semibold text-[#121316] mt-0.5">
                            Shift {{ $schedule->check_in_start ?? '07:00' }} – {{ $schedule->check_out_start ?? '16:00' }} WIB
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-[#121316] text-white text-[11px] font-extrabold shrink-0">
                        {{ $isLeave ? $today->status : ($isDone ? 'Selesai' : ($hasIn ? 'Aktif' : 'Belum Absen')) }}
                    </span>
                </div>

                {{-- Inner White Card --}}
                <div class="bg-white rounded-[22px] p-4">
                    {{-- Office & Live GPS Badge Row --}}
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 min-w-0">
                            <div class="w-7 h-7 rounded-full bg-[#EAF2FF] text-[#0A74FF] flex items-center justify-center shrink-0">
                                <svg class="w-[15px] h-[15px]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                            </div>
                            <span class="text-[12.5px] font-extrabold text-[#121316] truncate">{{ $schedule->name ?? 'Griyasoft HQ' }}</span>
                        </div>
                        <a href="{{ route('student.camera') }}" id="dashboardGpsBadge"
                           class="px-2.5 py-1 rounded-full bg-[#EBF0F7] text-[#475569] text-[11px] font-extrabold shrink-0">
                            GPS...
                        </a>
                    </div>

                    {{-- Scoreboard-Style Lime Digital Clock Boxes (HH : MM : SS) --}}
                    <div class="mt-4 flex items-center gap-1.5">
                        <div id="clockHH" class="flex-1 py-4 rounded-[20px] bg-[#C8FF3E] text-center text-[34px] leading-none font-black text-[#121316] gs-tabular tracking-wide">
                            {{ now()->format('H') }}
                        </div>
                        <span class="text-[26px] font-black text-[#121316]">:</span>
                        <div id="clockMM" class="flex-1 py-4 rounded-[20px] bg-[#C8FF3E] text-center text-[34px] leading-none font-black text-[#121316] gs-tabular tracking-wide">
                            {{ now()->format('i') }}
                        </div>
                        <span class="text-[26px] font-black text-[#121316]">:</span>
                        <div id="clockSS" class="flex-1 py-4 rounded-[20px] bg-[#F3F6FB] text-center text-[34px] leading-none font-black text-[#121316] gs-tabular tracking-wide">
                            {{ now()->format('s') }}
                        </div>
                    </div>

                    <div class="my-4 border-t border-[#E2E8F2]"></div>

                    {{-- IN & OUT Attendance Preview Tiles --}}
                    <div class="grid grid-cols-2 gap-2">
                        {{-- Masuk (IN) Tile --}}
                        @if ($hasIn)
                            <button type="button"
                                    onclick="openPhotoSheet('Preview Absen Masuk', '{{ $today->check_in_at->format('H:i') }}', '{{ $today->check_in_distance !== null ? $today->check_in_distance.' m dari kantor' : 'Tercatat di sistem' }}', '{{ e($today->check_in_photo_url ?? '') }}')"
                                    class="p-2.5 rounded-[15px] bg-[#F3F6FB] flex items-center gap-2 text-left cursor-pointer active:scale-95 transition">
                        @else
                            <a href="{{ route('student.camera') }}" class="p-2.5 rounded-[15px] bg-[#F3F6FB] flex items-center gap-2 text-left active:scale-95 transition">
                        @endif
                            <div class="w-[38px] h-[38px] rounded-[10px] overflow-hidden shrink-0 flex items-center justify-center {{ $hasIn ? 'bg-[#ECFDF5]' : 'bg-white' }}">
                                @if ($today?->check_in_photo_url)
                                    <img src="{{ $today->check_in_photo_url }}" alt="IN" class="w-full h-full object-cover">
                                @else
                                    <svg class="w-[18px] h-[18px] {{ $hasIn ? 'text-[#059669]' : 'text-[#475569]' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><circle cx="12" cy="13" r="3"/></svg>
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-1">
                                    <span class="text-[11px] font-bold text-[#475569] truncate">Masuk</span>
                                    <span class="px-1.5 py-[1px] rounded-full text-[8.5px] font-extrabold {{ $hasIn ? 'bg-[#059669] text-white' : 'bg-[#EBF0F7] text-[#475569]' }}">IN</span>
                                </div>
                                <div class="text-[14.5px] font-black text-[#121316] gs-tabular leading-tight mt-0.5">
                                    {{ $hasIn ? $today->check_in_at->format('H:i') : '--:--' }}
                                </div>
                                <div class="text-[10px] font-semibold truncate {{ $hasIn ? 'text-[#059669]' : 'text-[#475569]' }}">
                                    {{ $hasIn ? ($today->check_in_distance !== null ? $today->check_in_distance.' m' : 'Lihat foto') : 'Belum absen' }}
                                </div>
                            </div>
                        @if ($hasIn)</button>@else</a>@endif

                        {{-- Pulang (OUT) Tile --}}
                        @if ($hasOut)
                            <button type="button"
                                    onclick="openPhotoSheet('Preview Absen Pulang', '{{ $today->check_out_at->format('H:i') }}', '{{ $today->check_out_distance !== null ? $today->check_out_distance.' m dari kantor' : 'Tercatat di sistem' }}', '{{ e($today->check_out_photo_url ?? '') }}')"
                                    class="p-2.5 rounded-[15px] bg-[#F3F6FB] flex items-center gap-2 text-left cursor-pointer active:scale-95 transition">
                        @elseif ($hasIn)
                            <a href="{{ route('student.camera') }}" class="p-2.5 rounded-[15px] bg-[#F3F6FB] flex items-center gap-2 text-left active:scale-95 transition">
                        @else
                            <div class="p-2.5 rounded-[15px] bg-[#F3F6FB] flex items-center gap-2 text-left opacity-75">
                        @endif
                            <div class="w-[38px] h-[38px] rounded-[10px] overflow-hidden shrink-0 flex items-center justify-center {{ $hasOut ? 'bg-[#EAF2FF]' : 'bg-white' }}">
                                @if ($today?->check_out_photo_url)
                                    <img src="{{ $today->check_out_photo_url }}" alt="OUT" class="w-full h-full object-cover">
                                @else
                                    <svg class="w-[18px] h-[18px] {{ $hasOut ? 'text-[#0A74FF]' : 'text-[#475569]' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><circle cx="12" cy="13" r="3"/></svg>
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-1">
                                    <span class="text-[11px] font-bold text-[#475569] truncate">Pulang</span>
                                    <span class="px-1.5 py-[1px] rounded-full text-[8.5px] font-extrabold {{ $hasOut ? 'bg-[#0A74FF] text-white' : 'bg-[#EBF0F7] text-[#475569]' }}">OUT</span>
                                </div>
                                <div class="text-[14.5px] font-black text-[#121316] gs-tabular leading-tight mt-0.5">
                                    {{ $hasOut ? $today->check_out_at->format('H:i') : '--:--' }}
                                </div>
                                <div class="text-[10px] font-semibold truncate {{ $hasOut ? 'text-[#0A74FF]' : 'text-[#475569]' }}">
                                    {{ $hasOut ? ($today->check_out_distance !== null ? $today->check_out_distance.' m' : 'Lihat foto') : 'Belum absen' }}
                                </div>
                            </div>
                        @if ($hasOut)</button>@elseif ($hasIn)</a>@else</div>@endif
                    </div>
                </div>

                {{-- Bottom Jet-Black Full-Width Pill CTA Button --}}
                <div class="mt-3">
                    @if ($isAlumni)
                        <div class="mb-2.5 p-3 rounded-2xl bg-[#121316] text-white text-xs font-semibold flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded-full bg-[#C8FF3E] text-[#121316] text-[10px] font-black shrink-0">ALUMNI</span>
                            <span>Kamu sudah berstatus Alumni PKL. Akses absen ditutup, namun Riwayat, Jurnal, Tagihan &amp; Testimoni tetap bisa dibuka.</span>
                        </div>
                        <div class="h-[52px] w-full rounded-full bg-[#23262E] text-[#94A3B8] text-[14px] font-bold flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            <span>Status Alumni · Absen Ditutup</span>
                        </div>
                    @elseif ($isDone || $isLeave)
                        <div class="h-[52px] w-full rounded-full bg-[#23262E] text-white text-[14px] font-bold flex items-center justify-center gap-2">
                            <svg class="w-5 h-5 text-[#C8FF3E]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            <span>{{ $isLeave ? 'Status Hari Ini: '.$today->status : 'Presensi Hari Ini Selesai' }}</span>
                        </div>
                    @else
                        <a href="{{ route('student.camera') }}"
                           class="h-[54px] w-full pl-5 pr-2 rounded-full bg-[#121316] hover:bg-[#23262E] text-white text-[14px] font-extrabold flex items-center justify-between active:scale-[0.98] transition">
                            <span>{{ $hasIn ? 'Absen Pulang Sekarang' : 'Absen Masuk Sekarang' }}</span>
                            <span class="w-[40px] h-[40px] rounded-full bg-[#C8FF3E] text-[#121316] flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><circle cx="12" cy="13" r="3"/></svg>
                            </span>
                        </a>
                    @endif
                </div>
            </div>

            {{-- RIGHT COLUMN: UNPAID ALERT + JOURNAL & TESTIMONIAL CHARACTER CARDS --}}
            <div class="lg:col-span-5 space-y-3">
                {{-- 4. CONDITIONAL UNPAID BILLING ALERT BANNER --}}
                @if ($unpaidCount > 0)
                    <a href="{{ route('student.payments') }}"
                       class="block p-[15px] rounded-[24px] bg-[#FFF1F2] active:scale-[0.98] transition">
                        <div class="flex items-center gap-3">
                            <div class="w-[42px] h-[42px] rounded-[13px] bg-[#E11D48] text-white flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/></svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-[13.5px] font-extrabold text-[#E11D48]">Tagihan Belum Lunas</div>
                                <div class="text-[11.5px] text-[#121316]">Anda memiliki {{ $unpaidCount }} tagihan yang belum dikonfirmasi.</div>
                            </div>
                            <span class="px-3 py-1.5 rounded-full bg-[#E11D48] text-white text-[11.5px] font-extrabold shrink-0">Lihat</span>
                        </div>
                    </a>
                @endif

                {{-- 5. DAILY JOURNAL CARD WITH HUMAN CHARACTER SVG --}}
                <a href="{{ route('student.journals') }}"
                   class="block p-[14px] rounded-[24px] bg-white active:scale-[0.98] transition">
                    <div class="flex items-center gap-3">
                        <div class="w-[54px] h-[54px] p-[5px] rounded-[16px] shrink-0 flex items-center justify-center {{ $hasTodayJournal ? 'bg-[#ECFFAD]' : 'bg-[#EAF2FF]' }}">
                            <img src="/images/characters/journal_notes.svg" alt="Jurnal" class="w-full h-full object-contain">
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-1">
                                @if ($hasTodayJournal)
                                    <svg class="w-[15px] h-[15px] text-[#059669] shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                @endif
                                <span class="text-[13.5px] font-extrabold text-[#121316] truncate">
                                    {{ $hasTodayJournal ? 'Jurnal Hari Ini Tercatat' : 'Tulis Jurnal PKL Hari Ini' }}
                                </span>
                            </div>
                            <div class="text-[11.5px] text-[#475569] mt-0.5">{{ $journalsCount }} catatan logbook tersimpan</div>
                        </div>
                        <div class="w-9 h-9 rounded-full bg-[#121316] text-[#C8FF3E] flex items-center justify-center shrink-0">
                            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </div>
                    </div>
                </a>

                {{-- 6. TESTIMONIAL CARD WITH HUMAN CHARACTER SVG --}}
                <a href="{{ route('student.profile') }}#testimoni"
                   class="block p-[14px] rounded-[24px] bg-white active:scale-[0.98] transition">
                    <div class="flex items-center gap-3">
                        <div class="w-[54px] h-[54px] p-[5px] rounded-[16px] bg-[#FFFBEB] shrink-0 flex items-center justify-center">
                            <img src="/images/characters/testimonial.svg" alt="Testimoni" class="w-full h-full object-contain">
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="text-[13.5px] font-extrabold text-[#121316]">Bagikan Pengalaman Anda!</div>
                            <div class="text-[11.5px] text-[#475569] mt-0.5">Kesan PKL sangat berharga bagi adik kelas</div>
                        </div>
                        <span class="px-3 py-2 rounded-full bg-[#121316] text-[#C8FF3E] text-[11.5px] font-extrabold shrink-0">Testimoni</span>
                    </div>
                </a>

                {{-- Desktop-Only Recent Activity Card so Laptop View Feels Rich & Balanced --}}
                <div class="hidden lg:block bg-white rounded-[24px] p-4">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-[13.5px] font-extrabold text-[#121316]">Riwayat Presensi Terakhir</span>
                        <a href="{{ route('student.attendances') }}" class="text-[11.5px] font-extrabold text-[#0A74FF] hover:underline">Semua</a>
                    </div>
                    <div class="space-y-2">
                        @forelse ($recentAttendances as $row)
                            <div class="px-3 py-2 rounded-2xl bg-[#F3F6FB] flex items-center justify-between text-xs">
                                <div>
                                    <div class="font-bold text-[#121316]">{{ $row->date?->translatedFormat('d M Y') }}</div>
                                    <div class="text-[11px] text-[#475569] gs-tabular">IN {{ $row->check_in_at?->format('H:i') ?? '--:--' }} · OUT {{ $row->check_out_at?->format('H:i') ?? '--:--' }}</div>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $row->status === 'HADIR' ? 'bg-[#ECFDF5] text-[#059669]' : ($row->status === 'TERLAMBAT' ? 'bg-[#FFFBEB] text-[#D97706]' : 'bg-[#EAF2FF] text-[#0A74FF]') }}">
                                    {{ $row->status }}
                                </span>
                            </div>
                        @empty
                            <div class="text-xs text-[#475569] text-center py-3">Belum ada riwayat absensi.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom Sheet Photo Preview (1:1 with Flutter _showPhotoPreview) --}}
    <div id="photoSheetBackdrop" class="hidden fixed inset-0 z-50 bg-[#121316]/60 flex items-end sm:items-center justify-center p-0 sm:p-4" onclick="closePhotoSheet()">
        <div class="bg-white w-full max-w-[520px] rounded-t-[28px] sm:rounded-[28px] px-5 pt-3 pb-7 space-y-3" onclick="event.stopPropagation()">
            <div class="w-10 h-1 rounded-full bg-[#E2E8F2] mx-auto"></div>
            <div class="flex items-center justify-between gap-2">
                <h3 id="sheetTitle" class="text-[17px] font-black text-[#121316]">Preview Absen</h3>
                <span id="sheetTime" class="px-2.5 py-1 rounded-full bg-[#C8FF3E] text-[#121316] text-[12px] font-extrabold gs-tabular"></span>
            </div>
            <p id="sheetDist" class="text-[12.5px] text-[#475569]"></p>
            <div class="h-[240px] w-full rounded-[20px] bg-[#F3F6FB] overflow-hidden flex items-center justify-center">
                <img id="sheetImg" src="" alt="Selfie" class="hidden w-full h-full object-cover">
                <div id="sheetFallback" class="hidden text-center text-xs text-[#475569] font-semibold px-4">
                    Presensi tercatat tanpa foto lampiran
                </div>
            </div>
            <button type="button" onclick="closePhotoSheet()" class="w-full h-[46px] rounded-full bg-[#121316] text-white text-xs font-extrabold cursor-pointer">Tutup</button>
        </div>
    </div>

    {{-- Bottom Sheet Avatar Picker (1:1 with Flutter AvatarStore) --}}
    <div id="avatarSheetBackdrop" class="hidden fixed inset-0 z-50 bg-[#121316]/60 flex items-end sm:items-center justify-center p-0 sm:p-4" onclick="closeAvatarSheet()">
        <div class="bg-white w-full max-w-[520px] rounded-t-[28px] sm:rounded-[28px] px-5 pt-3 pb-7 space-y-4" onclick="event.stopPropagation()">
            <div class="w-10 h-1 rounded-full bg-[#E2E8F2] mx-auto"></div>
            <div class="flex items-center justify-between">
                <h3 class="text-[16px] font-black text-[#121316]">Pilih Karakter Avatar</h3>
                <button type="button" onclick="closeAvatarSheet()" class="text-xs font-bold text-[#475569] cursor-pointer">Tutup</button>
            </div>
            <div class="grid grid-cols-4 gap-3">
                @foreach (['female_1', 'female_2', 'female_3', 'female_4', 'male_1', 'male_2', 'male_3', 'male_4'] as $av)
                    <button type="button" onclick="pickStudentAvatar('/images/avatars/{{ $av }}.svg')"
                            class="p-1.5 rounded-2xl bg-[#F3F6FB] hover:bg-[#ECFFAD] border-2 border-transparent hover:border-[#121316] transition cursor-pointer">
                        <img src="/images/avatars/{{ $av }}.svg" alt="{{ $av }}" class="w-full aspect-square rounded-full object-cover">
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    <script>
        // Live Scoreboard Digital Clock
        setInterval(function () {
            const now = new Date();
            const hh = document.getElementById('clockHH');
            const mm = document.getElementById('clockMM');
            const ss = document.getElementById('clockSS');
            if (hh) hh.textContent = String(now.getHours()).padStart(2, '0');
            if (mm) mm.textContent = String(now.getMinutes()).padStart(2, '0');
            if (ss) ss.textContent = String(now.getSeconds()).padStart(2, '0');
        }, 1000);

        // Avatar localStorage sync
        (function initAvatar() {
            const saved = localStorage.getItem('griyasoft_student_avatar');
            if (saved) {
                document.querySelectorAll('[data-student-avatar]').forEach(img => img.src = saved);
            }
        })();
        function openAvatarSheet() { document.getElementById('avatarSheetBackdrop').classList.remove('hidden'); }
        function closeAvatarSheet() { document.getElementById('avatarSheetBackdrop').classList.add('hidden'); }
        function pickStudentAvatar(path) {
            localStorage.setItem('griyasoft_student_avatar', path);
            document.querySelectorAll('[data-student-avatar]').forEach(img => img.src = path);
            closeAvatarSheet();
        }

        // Photo Bottom Sheet
        function openPhotoSheet(title, time, dist, url) {
            document.getElementById('sheetTitle').textContent = title;
            document.getElementById('sheetTime').textContent = time + ' WIB';
            document.getElementById('sheetDist').textContent = dist;
            const img = document.getElementById('sheetImg');
            const fb = document.getElementById('sheetFallback');
            if (url) {
                img.src = url;
                img.classList.remove('hidden');
                fb.classList.add('hidden');
            } else {
                img.classList.add('hidden');
                fb.classList.remove('hidden');
            }
            document.getElementById('photoSheetBackdrop').classList.remove('hidden');
        }
        function closePhotoSheet() {
            document.getElementById('photoSheetBackdrop').classList.add('hidden');
            document.getElementById('sheetImg').src = '';
        }

        // Live GPS Distance Badge on Dashboard
        const dashOfficeLat = {{ (float) $schedule->latitude }};
        const dashOfficeLng = {{ (float) $schedule->longitude }};
        const dashRadius = {{ (int) $schedule->radius_meters }};

        function dashHaversine(lat1, lon1, lat2, lon2) {
            const R = 6371000;
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(dLat / 2) ** 2 + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLon / 2) ** 2;
            return Math.round(R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)));
        }

        function refreshDashboardGps() {
            const badge = document.getElementById('dashboardGpsBadge');
            if (!badge || !navigator.geolocation) return;
            badge.textContent = 'GPS...';
            badge.className = 'px-2.5 py-1 rounded-full bg-[#EBF0F7] text-[#475569] text-[11px] font-extrabold shrink-0';
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    const dist = dashHaversine(pos.coords.latitude, pos.coords.longitude, dashOfficeLat, dashOfficeLng);
                    const distLabel = dist >= 1000 ? (dist / 1000).toFixed(1) + ' km' : dist + ' m';
                    if (dist <= dashRadius) {
                        badge.textContent = 'Valid · ' + distLabel;
                        badge.className = 'px-2.5 py-1 rounded-full bg-[#ECFDF5] text-[#059669] text-[11px] font-extrabold shrink-0';
                    } else {
                        badge.textContent = 'Di Luar · ' + distLabel;
                        badge.className = 'px-2.5 py-1 rounded-full bg-[#FFF1F2] text-[#E11D48] text-[11px] font-extrabold shrink-0';
                    }
                },
                () => {
                    badge.textContent = 'GPS Off';
                    badge.className = 'px-2.5 py-1 rounded-full bg-[#FFF1F2] text-[#E11D48] text-[11px] font-extrabold shrink-0';
                },
                { enableHighAccuracy: true, timeout: 8000 }
            );
        }
        refreshDashboardGps();
    </script>
@endif
@endsection
