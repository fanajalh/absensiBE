<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0A74FF">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Griyasoft PKL">
    <link rel="manifest" href="/manifest.webmanifest">
    <title>@yield('title', 'Home') — Griyasoft PKL</title>
    <x-ui.head />
    <style>
        body {
            background-color: #F3F6FB;
            color: #0F172A;
            -webkit-tap-highlight-color: transparent;
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        @media (min-width: 1024px) {
            .gs-sidebar { transition: width 0.2s cubic-bezier(.4,0,.2,1); }
            .gs-main { transition: margin-left 0.2s cubic-bezier(.4,0,.2,1); }
            .gs-sb-toggle svg { transition: transform 0.2s ease; }
            body.gs-sb-collapsed .gs-sidebar { width: 76px; }
            body.gs-sb-collapsed .gs-main { margin-left: 108px; }
            body.gs-sb-collapsed .gs-sb-toggle svg { transform: rotate(180deg); }
            body.gs-sb-collapsed .gs-sb-hide { display: none !important; }
            body.gs-sb-collapsed .gs-sb-header { justify-content: center; padding-left: 0; padding-right: 0; }
            body.gs-sb-collapsed .gs-sb-item { justify-content: center; padding-left: 0; padding-right: 0; }
            body.gs-sb-collapsed .gs-sb-item > span { gap: 0; }
            body.gs-sb-collapsed .gs-sb-cam { padding-left: 0; padding-right: 0; width: 48px; margin-left: auto; margin-right: auto; }
        }
    </style>
</head>
<body class="antialiased">
@php
    $user = auth()->user();
    $studentModel = $student ?? $user?->student;
    $statusVal = $studentModel?->status ?? 'APPROVED';
    $isPending = ! in_array($statusVal, ['APPROVED', 'COMPLETED'], true);
    $isAlumni = $statusVal === 'COMPLETED';
    $isAttendanceLocked = $isPending || $isAlumni;
    $gender = strtoupper((string) ($studentModel?->gender ?? ''));
    $defaultAvatar = $user?->avatar_url ?? (str_contains($gender, 'PEREMPUAN') ? '/avatars/female_1.svg' : '/avatars/male_1.svg');

    $isHome = request()->routeIs('student.dashboard');
    $isJournal = request()->routeIs('student.journals');
    $isCamera = request()->routeIs('student.camera');
    $isSetting = request()->routeIs('student.profile');
    $isHistory = request()->routeIs('student.attendances');
    $isPayments = request()->routeIs('student.payments');

    $desktopNav = [
        ['route' => 'student.dashboard', 'label' => 'Home', 'active' => $isHome, 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
        ['route' => 'student.camera', 'label' => 'Absen Selfie GPS', 'active' => $isCamera, 'locked' => $isAttendanceLocked, 'icon' => 'M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z M15 13a3 3 0 11-6 0 3 3 0 016 0z'],
        ['route' => 'student.attendances', 'label' => 'Riwayat Absensi', 'active' => $isHistory, 'locked' => $isPending, 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
        ['route' => 'student.journals', 'label' => 'Jurnal PKL', 'active' => $isJournal, 'locked' => $isPending, 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
        ['route' => 'student.payments', 'label' => 'Tagihan', 'active' => $isPayments, 'locked' => $isPending, 'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'],
        ['route' => 'student.profile', 'label' => 'Setting & Profil', 'active' => $isSetting, 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z'],
    ];
@endphp

<div class="min-h-screen flex bg-[#F3F6FB]">
    <script>
        if (localStorage.getItem('gs_sidebar_collapsed') === '1') {
            document.body.classList.add('gs-sb-collapsed');
        }
        function toggleGsSidebar() {
            const collapsed = document.body.classList.toggle('gs-sb-collapsed');
            localStorage.setItem('gs_sidebar_collapsed', collapsed ? '1' : '0');
        }
    </script>
    {{-- Laptop / Desktop Web Sidebar (>= lg) — Vertical 1:1 Mobile Dock Style (Minimizable) --}}
    <aside class="gs-sidebar hidden lg:flex fixed top-4 bottom-4 left-4 z-30 w-[248px] bg-[#121316] rounded-[30px] flex-col text-white">
        {{-- Minimize / Expand Edge Toggle Button --}}
        <button type="button" onclick="toggleGsSidebar()" title="Minimize / Expand Sidebar"
                class="gs-sb-toggle absolute -right-3 top-7 z-40 w-7 h-7 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] border-2 border-[#121316] flex items-center justify-center cursor-pointer transition active:scale-90">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>

        {{-- Brand Header --}}
        <div class="gs-sb-header px-5 pt-5 pb-4 flex items-center justify-between">
            <a href="{{ route('student.dashboard') }}" class="flex items-center gap-2.5" title="Griyasoft">
                <div class="w-9 h-9 rounded-full bg-white border-[2px] border-[#C8FF3E] p-1 flex items-center justify-center shrink-0 overflow-hidden">
                    <img src="{{ asset('images/logo-icon.png') }}" alt="Griyasoft" class="w-full h-full object-contain">
                </div>
                <span class="gs-sb-hide font-black text-[17px] text-white tracking-tight">Griyasoft</span>
            </a>
            <span class="gs-sb-hide px-2.5 py-0.5 rounded-full bg-[#C8FF3E] text-[#121316] text-[9.5px] font-extrabold uppercase">Siswa</span>
        </div>

        {{-- Focal Camera CTA (matches center dock button) --}}
        <div class="px-3 mb-3">
            <a href="{{ route('student.camera') }}" title="{{ $isAlumni ? 'Status Alumni · Absen Ditutup' : ($isPending ? 'Menunggu Approval' : 'Absen Selfie GPS') }}"
               class="gs-sb-cam w-full h-[48px] px-4 rounded-full flex items-center justify-center gap-2 text-[13px] font-extrabold border-[2px] transition active:scale-95 {{ $isAttendanceLocked ? 'bg-[#23262E] border-[#475569] text-[#94A3B8]' : 'bg-[#0A74FF] hover:bg-[#2183FF] border-[#C8FF3E] text-white' }}">
                @if ($isAttendanceLocked)
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    <span class="gs-sb-hide">{{ $isAlumni ? 'Alumni · Absen Tutup' : 'Menunggu Approval' }}</span>
                @else
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><circle cx="12" cy="13" r="3"/></svg>
                    <span class="gs-sb-hide">Absen Selfie GPS</span>
                @endif
            </a>
        </div>

        {{-- Pill Navigation Items --}}
        <div class="flex-1 overflow-y-auto px-3 pb-3 no-scrollbar">
            <div class="gs-sb-hide px-3 mb-2 text-[9.5px] font-bold tracking-[0.16em] text-[#94A3B8] uppercase">Menu PKL</div>
            <nav class="space-y-1">
                @foreach ($desktopNav as $item)
                    @if ($item['route'] === 'student.camera')
                        @continue
                    @endif
                    <a href="{{ route($item['route']) }}" title="{{ $item['label'] }}"
                       class="gs-sb-item flex items-center justify-between px-4 py-2.5 rounded-full text-[13px] transition {{ $item['active'] ? 'bg-[#C8FF3E] text-[#121316] font-extrabold' : 'font-semibold text-[#CBD5E1] hover:bg-[#23262E] hover:text-white' }}">
                        <span class="flex items-center gap-3">
                            <svg class="w-[18px] h-[18px] shrink-0 {{ $item['active'] ? 'text-[#121316]' : 'text-[#CBD5E1]' }}" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                            </svg>
                            <span class="gs-sb-hide">{{ $item['label'] }}</span>
                        </span>
                        @if (!empty($item['locked']))
                            <svg class="gs-sb-hide w-3.5 h-3.5 text-[#94A3B8]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        @endif
                    </a>
                @endforeach
            </nav>
        </div>

        {{-- Bottom Profile Card + Logout Pill --}}
        <div class="p-3 space-y-2">
            <a href="{{ route('student.profile') }}" title="{{ $user?->name }}" class="gs-sb-item flex items-center gap-3 p-2.5 rounded-[22px] bg-[#23262E] hover:bg-[#2D313B] transition">
                <img src="{{ $user?->avatar_url ?? $defaultAvatar }}" alt="Avatar" class="w-10 h-10 rounded-full border-2 border-[#C8FF3E] bg-white object-cover shrink-0">
                <div class="gs-sb-hide min-w-0">
                    <div class="text-xs font-extrabold text-white truncate">{{ $user?->name }}</div>
                    <div class="text-[10.5px] text-[#C8FF3E] font-semibold truncate">{{ $studentModel?->school?->name ?? 'Peserta PKL' }}</div>
                </div>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" title="Logout" class="gs-sb-item w-full h-10 rounded-full bg-[#E11D48] hover:bg-[#BE123C] text-white flex items-center justify-center gap-2 text-xs font-extrabold transition cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span class="gs-sb-hide">Keluar (Logout)</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content Shell --}}
    <div class="gs-main flex-1 lg:ml-[280px] flex flex-col min-w-0">
        {{-- Main Viewport: flush to top on mobile (< lg) like Flutter Scaffold, padded on laptop (>= lg) --}}
        <main class="w-full max-w-[520px] lg:max-w-6xl mx-auto pb-28 lg:pb-10 lg:px-8 lg:pt-6">
            @if (session('success'))
                <div class="mx-4 lg:mx-0 mt-3 lg:mt-0 mb-3 px-4 py-3 rounded-2xl bg-[#121316] text-white text-xs font-semibold flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-[#C8FF3E] shrink-0"></span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="mx-4 lg:mx-0 mt-3 lg:mt-0 mb-3 px-4 py-3 rounded-2xl bg-[#E11D48] text-white text-xs font-semibold">
                    <ul class="space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    {{-- Mobile Jet-Black Floating Pill Dock (< lg) — 1:1 with Flutter MainShell --}}
    <div class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-gradient-to-t from-[#F3F6FB] via-[#F3F6FB]/95 to-transparent px-3.5 pt-2 pb-3.5 pointer-events-none">
        <nav class="max-w-[520px] mx-auto pointer-events-auto">
            <div class="h-[68px] px-2.5 bg-[#121316] rounded-full flex items-center justify-between">
                {{-- 1. Home --}}
                <a href="{{ route('student.dashboard') }}"
                   class="flex items-center gap-1.5 h-[44px] rounded-full transition {{ $isHome ? 'px-3.5 bg-[#C8FF3E] text-[#121316] font-extrabold' : 'px-3 text-[#CBD5E1] hover:text-white' }}">
                    <svg class="w-[20px] h-[20px] shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    @if ($isHome)<span class="text-[12px] tracking-tight">Home</span>@endif
                </a>

                {{-- 2. Jurnal --}}
                <a href="{{ route('student.journals') }}"
                   class="flex items-center gap-1.5 h-[44px] rounded-full transition {{ $isJournal ? 'px-3.5 bg-[#C8FF3E] text-[#121316] font-extrabold' : 'px-3 text-[#CBD5E1] hover:text-white' }}">
                    <svg class="w-[20px] h-[20px] shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    @if ($isJournal)<span class="text-[12px] tracking-tight">Jurnal</span>@endif
                </a>

                {{-- 3. Center Focal Electric-Blue Camera Button with Acid-Lime Ring --}}
                <a href="{{ route('student.camera') }}"
                   title="{{ $isAlumni ? 'Status Alumni · Absen Ditutup' : ($isPending ? 'Menunggu Approval Admin' : 'Absen Selfie GPS') }}"
                   class="w-[52px] h-[52px] rounded-full flex items-center justify-center border-[2.2px] transition active:scale-90 {{ $isAttendanceLocked ? 'bg-[#23262E] border-[#475569] text-[#475569]' : 'bg-[#0A74FF] border-[#C8FF3E] text-white' }}">
                    @if ($isAttendanceLocked)
                        <svg class="w-[21px] h-[21px]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    @else
                        <svg class="w-[23px] h-[23px]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><circle cx="12" cy="13" r="3"/></svg>
                    @endif
                </a>

                {{-- 4. Izin --}}
                <a href="{{ route('student.leave.index') }}"
                   class="flex items-center gap-1.5 h-[44px] rounded-full transition {{ request()->routeIs('student.leave.index') ? 'px-3.5 bg-[#C8FF3E] text-[#121316] font-extrabold' : 'px-3 text-[#CBD5E1] hover:text-white' }}">
                    <svg class="w-[20px] h-[20px] shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    @if (request()->routeIs('student.leave.index'))<span class="text-[12px] tracking-tight">Izin</span>@endif
                </a>

                {{-- 5. Setting --}}
                <a href="{{ route('student.profile') }}"
                   class="flex items-center gap-1.5 h-[44px] rounded-full transition {{ $isSetting ? 'px-3.5 bg-[#C8FF3E] text-[#121316] font-extrabold' : 'px-3 text-[#CBD5E1] hover:text-white' }}">
                    <svg class="w-[20px] h-[20px] shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><circle cx="12" cy="12" r="3"/></svg>
                    @if ($isSetting)<span class="text-[12px] tracking-tight">Setting</span>@endif
                </a>
            </div>
        </nav>
    </div>
</div>
<x-ui.confirm-modal />
</body>
</html>
