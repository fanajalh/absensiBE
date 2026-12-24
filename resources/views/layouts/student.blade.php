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
    <script defer src="{{ asset('navigation.js') }}" data-shell="student"></script>
    <style>
        body {
            background-color: #F3F6FB;
            color: #0F172A;
            -webkit-tap-highlight-color: transparent;
        }
        .gs-student-select-menu {
            position: fixed;
            z-index: 99999;
            max-height: 260px;
            overflow-y: auto;
            padding: 6px;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            background: #FFFFFF;
        }
        .gs-student-select-option {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 9px 11px;
            border-radius: 10px;
            color: #334155;
            font-size: 12.5px;
            font-weight: 600;
            text-align: left;
            cursor: pointer;
        }
        .gs-student-select-option:hover,
        .gs-student-select-option:focus-visible {
            outline: none;
            background: #F1F5F9;
            color: #0F172A;
        }
        .gs-student-select-option.is-selected {
            background: #EFF6FF;
            color: #1D5EFF;
            font-weight: 800;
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
<body id="gs-site-no-shadows" class="gs-student-shell antialiased">
<template id="gsStudentSelectChevron"><x-ui.icon name="chevron-down" class="w-3.5 h-3.5" strokeWidth="2.2" /></template>
<template id="gsStudentSelectCheck"><x-ui.icon name="check" class="w-3.5 h-3.5 text-brand-600" strokeWidth="2.5" /></template>
@php
    $user = auth()->user();
    $studentModel = $student ?? $user?->student;
    $statusVal = $studentModel?->status ?? 'APPROVED';
    $isPending = ! in_array($statusVal, ['APPROVED', 'COMPLETED'], true);
    $isAlumni = $statusVal === 'COMPLETED';
    $isAttendanceLocked = $isPending || $isAlumni;
    $gender = strtoupper((string) ($studentModel?->gender ?? ''));
    $defaultAvatar = $user?->avatar_url ?? (str_contains($gender, 'PEREMPUAN') ? '/avatars/female_1.svg' : '/avatars/male_1.svg');
    $lockToastMessage = $isPending
        ? 'Akun PKL Anda masih menunggu persetujuan Admin. Semua fitur akan aktif otomatis setelah disetujui.'
        : 'Anda sudah berstatus Alumni PKL. Akses absen & pengajuan izin sudah ditutup.';

    $isHome = request()->routeIs('student.dashboard');
    $isJournal = request()->routeIs('student.journals');
    $isCamera = request()->routeIs('student.camera');
    $isLeave = request()->routeIs('student.leave.index');
    $isSetting = request()->routeIs('student.profile');
    $isHistory = request()->routeIs('student.attendances');
    $isPayments = request()->routeIs('student.payments');

    $desktopNav = [
        ['route' => 'student.dashboard', 'label' => 'Home', 'active' => $isHome, 'locked' => false, 'icon' => 'home'],
        ['route' => 'student.camera', 'label' => 'Absen Selfie GPS', 'active' => $isCamera, 'locked' => $isAttendanceLocked, 'icon' => 'camera'],
        ['route' => 'student.attendances', 'label' => 'Riwayat Absensi', 'active' => $isHistory, 'locked' => $isPending, 'icon' => 'bar-chart'],
        ['route' => 'student.journals', 'label' => 'Jurnal PKL', 'active' => $isJournal, 'locked' => $isPending, 'icon' => 'book'],
        ['route' => 'student.projects', 'label' => 'Proyek PKL', 'active' => request()->routeIs('student.projects'), 'locked' => $isPending, 'icon' => 'book'],
        ['route' => 'student.leave.index', 'label' => 'Izin & Sakit', 'active' => $isLeave, 'locked' => $isAttendanceLocked, 'icon' => 'calendar'],
        ['route' => 'student.payments', 'label' => 'Tagihan', 'active' => $isPayments, 'locked' => $isPending, 'icon' => 'wallet'],
        ['route' => 'student.profile', 'label' => 'Setting & Profil', 'active' => $isSetting, 'locked' => false, 'icon' => 'settings'],
    ];

    $hasToastError = session('error') || (isset($errors) && $errors->any());
@endphp

{{-- Topmost Floating Toast Host (always on top z-index 99999, never pushes layout) --}}
<div id="studentToastWrap"
     style="position: fixed; top: 14px; left: 50%; transform: translateX(-50%); width: calc(100% - 24px); max-width: 460px; z-index: 99999;"
     class="space-y-2 pointer-events-none">
    @if (session('success'))
        <div data-toast-item data-auto-dismiss="8000" class="pointer-events-auto px-4 py-3 rounded-2xl bg-[#121316] text-white text-xs font-bold flex items-center gap-2.5 border border-[#2D313B]">
            <span class="w-6 h-6 rounded-full bg-[#C8FF3E] text-[#121316] flex items-center justify-center shrink-0">
                <x-ui.icon name="check" class="w-3.5 h-3.5" strokeWidth="2.8" />
            </span>
            <span class="flex-1 leading-snug">{{ session('success') }}</span>
            <button type="button" onclick="this.closest('[data-toast-item]')?.remove()"
                    class="text-[#94A3B8] hover:text-white text-xs font-black px-1 cursor-pointer">✕</button>
        </div>
    @endif

    @if ($hasToastError)
        <div data-toast-item class="pointer-events-auto px-4 py-3 rounded-2xl bg-[#E11D48] text-white text-xs font-bold flex items-start gap-2.5 border border-[#FB7185]">
            <span class="w-6 h-6 rounded-full bg-[#121316] text-white flex items-center justify-center shrink-0 mt-0.5">
                <x-ui.icon name="lock" class="w-3.5 h-3.5" strokeWidth="2.4" />
            </span>
            <ul class="flex-1 space-y-0.5 leading-snug">
                @if (session('error'))
                    <li>{{ session('error') }}</li>
                @endif
                @if (isset($errors) && $errors->any())
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                @endif
            </ul>
            <button type="button" onclick="this.closest('[data-toast-item]')?.remove()"
                    class="text-white/80 hover:text-white text-xs font-black px-1 cursor-pointer">✕</button>
        </div>
    @endif
</div>
<script>
    document.querySelectorAll('#studentToastWrap [data-auto-dismiss]').forEach((el) => {
        const ms = parseInt(el.getAttribute('data-auto-dismiss') || '0', 10);
        if (ms > 0) setTimeout(() => el.remove(), ms);
    });
    window.showStudentLockToast = function (message) {
        const wrap = document.getElementById('studentToastWrap');
        if (!wrap) return;
        wrap.querySelectorAll('[data-dynamic-lock-toast]').forEach((el) => el.remove());
        const item = document.createElement('div');
        item.setAttribute('data-toast-item', '');
        item.setAttribute('data-dynamic-lock-toast', '');
        item.className = 'pointer-events-auto px-4 py-3 rounded-2xl bg-[#E11D48] text-white text-xs font-bold flex items-start gap-2.5 border border-[#FB7185]';
        const badge = document.createElement('span');
        badge.className = 'w-6 h-6 rounded-full bg-[#121316] text-[#C8FF3E] flex items-center justify-center shrink-0 mt-0.5 text-[11px] font-black';
        badge.textContent = '!';
        const text = document.createElement('span');
        text.className = 'flex-1 leading-snug';
        text.textContent = message;
        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'text-white/80 hover:text-white text-xs font-black px-1 cursor-pointer';
        closeBtn.textContent = '✕';
        closeBtn.onclick = () => item.remove();
        item.append(badge, text, closeBtn);
        wrap.appendChild(item);
    };
</script>

<script>
    (() => {
        let activeMenu = null;
        let activeTrigger = null;
        let selectIndex = 0;

        const closeMenu = (restoreFocus = false) => {
            if (activeMenu) activeMenu.remove();
            if (activeTrigger) {
                activeTrigger.setAttribute('aria-expanded', 'false');
                activeTrigger.querySelector('.gs-student-select-chevron')?.classList.remove('rotate-180');
                if (restoreFocus) activeTrigger.focus();
            }
            activeMenu = null;
            activeTrigger = null;
        };

        const cloneIcon = (templateId) => {
            const template = document.getElementById(templateId);
            return template?.content.firstElementChild?.cloneNode(true) ?? null;
        };

        const enhanceSelect = (select) => {
            if (select.dataset.gsStudentEnhanced === '1' || select.multiple) return;
            select.dataset.gsStudentEnhanced = '1';

            const wrapper = document.createElement('div');
            wrapper.className = 'relative inline-flex w-full min-w-0 items-center';
            select.parentNode.insertBefore(wrapper, select);
            wrapper.appendChild(select);

            select.style.position = 'absolute';
            select.style.inset = '0';
            select.style.width = '100%';
            select.style.height = '100%';
            select.style.opacity = '0';
            select.style.pointerEvents = 'none';
            select.tabIndex = -1;

            const trigger = document.createElement('button');
            trigger.type = 'button';
            trigger.setAttribute('aria-haspopup', 'listbox');
            trigger.setAttribute('aria-expanded', 'false');
            trigger.setAttribute('aria-label', select.getAttribute('aria-label') || select.closest('div')?.querySelector('label')?.textContent?.trim() || 'Pilih opsi');

            const visualClasses = Array.from(select.classList).filter((name) => !/^pr-/.test(name));
            if (!visualClasses.some((name) => name === 'border' || name.startsWith('border-'))) visualClasses.push('border', 'border-slate-200');
            if (!visualClasses.some((name) => name.startsWith('rounded'))) visualClasses.push('rounded-xl');
            trigger.className = `${visualClasses.join(' ')} inline-flex items-center justify-between gap-2 text-left cursor-pointer`;

            const label = document.createElement('span');
            label.className = 'truncate flex-1';
            const chevron = document.createElement('span');
            chevron.className = 'gs-student-select-chevron shrink-0 text-slate-400 transition-transform duration-150';
            const chevronIcon = cloneIcon('gsStudentSelectChevron');
            if (chevronIcon) chevron.appendChild(chevronIcon);
            trigger.append(label, chevron);
            wrapper.appendChild(trigger);

            const syncLabel = () => {
                const option = select.options[select.selectedIndex];
                label.textContent = option?.text ?? '';
                label.classList.toggle('text-slate-400', !option || option.value === '');
                trigger.disabled = select.disabled;
            };

            const openMenu = () => {
                closeMenu();
                const rect = trigger.getBoundingClientRect();
                const menu = document.createElement('div');
                menu.className = 'gs-student-select-menu';
                menu.setAttribute('role', 'listbox');
                menu.style.minWidth = `${Math.max(rect.width, 190)}px`;

                Array.from(select.options).forEach((option, index) => {
                    const item = document.createElement('button');
                    item.type = 'button';
                    item.className = `gs-student-select-option${index === select.selectedIndex ? ' is-selected' : ''}`;
                    item.setAttribute('role', 'option');
                    item.setAttribute('aria-selected', index === select.selectedIndex ? 'true' : 'false');
                    item.disabled = option.disabled;

                    const text = document.createElement('span');
                    text.className = 'truncate';
                    text.textContent = option.text;
                    item.appendChild(text);

                    if (index === select.selectedIndex) {
                        const check = cloneIcon('gsStudentSelectCheck');
                        if (check) item.appendChild(check);
                    }

                    item.addEventListener('click', () => {
                        select.selectedIndex = index;
                        syncLabel();
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                        closeMenu(true);
                    });
                    menu.appendChild(item);
                });

                document.body.appendChild(menu);
                const menuRect = menu.getBoundingClientRect();
                const spaceBelow = window.innerHeight - rect.bottom - 10;
                const openUp = spaceBelow < Math.min(menuRect.height, 220) && rect.top > spaceBelow;
                menu.style.top = `${openUp ? Math.max(8, rect.top - menuRect.height - 6) : Math.min(window.innerHeight - menuRect.height - 8, rect.bottom + 6)}px`;
                menu.style.left = `${Math.min(Math.max(8, rect.left), window.innerWidth - menuRect.width - 8)}px`;

                activeMenu = menu;
                activeTrigger = trigger;
                trigger.setAttribute('aria-expanded', 'true');
                chevron.classList.add('rotate-180');
            };

            syncLabel();
            select.addEventListener('change', syncLabel);
            select.form?.addEventListener('reset', () => window.setTimeout(syncLabel, 0));
            trigger.addEventListener('click', (event) => {
                event.stopPropagation();
                if (activeTrigger === trigger) {
                    closeMenu();
                    return;
                }
                openMenu();
            });
            trigger.addEventListener('keydown', (event) => {
                if (event.key === 'ArrowDown' || event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    openMenu();
                }
            });
        };

        const initializeSelects = () => {
            document.querySelectorAll('.gs-student-shell select').forEach(enhanceSelect);
        };

        initializeSelects();
        document.addEventListener('gs:navigated', () => {
            closeMenu();
            initializeSelects();
        });
        document.addEventListener('click', () => closeMenu());
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && activeMenu) closeMenu(true);
        });
        window.addEventListener('resize', () => closeMenu());
        window.addEventListener('scroll', () => closeMenu(), true);
    })();
</script>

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
            <x-ui.icon name="arrow-left" class="w-3.5 h-3.5" strokeWidth="2.8" />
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
            <a href="{{ $isAttendanceLocked ? '#' : route('student.camera') }}"
               @if ($isAttendanceLocked) onclick="event.preventDefault(); showStudentLockToast(@js($lockToastMessage));" @endif
               title="{{ $isAlumni ? 'Status Alumni · Absen Ditutup' : ($isPending ? 'Menunggu Approval' : 'Absen Selfie GPS') }}"
               class="gs-sb-cam w-full h-[48px] px-4 rounded-full flex items-center justify-center gap-2 text-[13px] font-extrabold border-[2px] transition active:scale-95 {{ $isAttendanceLocked ? 'bg-[#23262E] border-[#475569] text-[#94A3B8] cursor-not-allowed' : 'bg-[#0A74FF] hover:bg-[#2183FF] border-[#C8FF3E] text-white' }}">
                @if ($isAttendanceLocked)
                    <x-ui.icon name="lock" class="w-4 h-4 shrink-0" strokeWidth="2.2" />
                    <span class="gs-sb-hide">{{ $isAlumni ? 'Alumni · Absen Tutup' : 'Menunggu Approval' }}</span>
                @else
                    <x-ui.icon name="camera" class="w-[18px] h-[18px] shrink-0" strokeWidth="2.2" />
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
                    <a href="{{ $item['locked'] ? '#' : route($item['route']) }}"
                       @if ($item['locked']) onclick="event.preventDefault(); showStudentLockToast(@js($lockToastMessage));" @endif
                       title="{{ $item['locked'] ? $item['label'].' (Terkunci)' : $item['label'] }}"
                       class="gs-sb-item flex items-center justify-between px-4 py-2.5 rounded-full text-[13px] transition {{ $item['locked'] ? 'font-semibold text-[#64748B] opacity-70 cursor-not-allowed' : ($item['active'] ? 'bg-[#C8FF3E] text-[#121316] font-extrabold' : 'font-semibold text-[#CBD5E1] hover:bg-[#23262E] hover:text-white') }}">
                        <span class="flex items-center gap-3">
                            <x-ui.icon :name="$item['icon']" class="w-[18px] h-[18px] {{ $item['active'] && !$item['locked'] ? 'text-[#121316]' : ($item['locked'] ? 'text-[#64748B]' : 'text-[#CBD5E1]') }}" strokeWidth="2.1" />
                            <span class="gs-sb-hide">{{ $item['label'] }}</span>
                        </span>
                        @if ($item['locked'])
                            <x-ui.icon name="lock" class="gs-sb-hide w-3.5 h-3.5 text-[#64748B]" strokeWidth="2.2" />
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
                    <x-ui.icon name="logout" class="w-4 h-4 shrink-0" strokeWidth="2.2" />
                    <span class="gs-sb-hide">Keluar (Logout)</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content Shell --}}
    <div class="gs-main flex-1 lg:ml-[280px] flex flex-col min-w-0">
        {{-- Main Viewport: flush to top on mobile (< lg) like Flutter Scaffold, padded on laptop (>= lg) --}}
        <main class="w-full max-w-[520px] lg:max-w-6xl mx-auto pb-28 lg:pb-10 lg:px-8 lg:pt-6">
            @yield('content')
        </main>
    </div>

    {{-- Mobile Jet-Black Floating Pill Dock (< lg) — 1:1 with Flutter MainShell --}}
    <div class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-gradient-to-t from-[#F3F6FB] via-[#F3F6FB]/95 to-transparent px-3.5 pt-2 pb-3.5 pointer-events-none">
        <nav id="studentDock" class="max-w-[520px] mx-auto pointer-events-auto">
            <div class="h-[68px] px-2.5 bg-[#121316] rounded-full flex items-center justify-between">
                {{-- 1. Home --}}
                <a href="{{ route('student.dashboard') }}"
                   class="flex items-center gap-1.5 h-[44px] rounded-full transition {{ $isHome ? 'px-3.5 bg-[#C8FF3E] text-[#121316] font-extrabold' : 'px-3 text-[#CBD5E1] hover:text-white' }}">
                    <x-ui.icon name="home" class="w-5 h-5" strokeWidth="2.2" />
                    @if ($isHome)<span class="text-[12px] tracking-tight">Home</span>@endif
                </a>

                {{-- 2. Jurnal --}}
                <a href="{{ $isPending ? '#' : route('student.journals') }}"
                   @if ($isPending) onclick="event.preventDefault(); showStudentLockToast(@js($lockToastMessage));" @endif
                   title="{{ $isPending ? 'Menunggu Approval Admin' : 'Jurnal PKL' }}"
                   class="flex items-center gap-1.5 h-[44px] rounded-full transition {{ $isPending ? 'px-3 text-[#475569] opacity-60' : ($isJournal ? 'px-3.5 bg-[#C8FF3E] text-[#121316] font-extrabold' : 'px-3 text-[#CBD5E1] hover:text-white') }}">
                    <x-ui.icon :name="$isPending ? 'lock' : 'book'" class="w-5 h-5" strokeWidth="2.2" />
                    @if ($isJournal && !$isPending)<span class="text-[12px] tracking-tight">Jurnal</span>@endif
                </a>

                {{-- 3. Center Focal Electric-Blue Camera Button with Acid-Lime Ring --}}
                <a href="{{ $isAttendanceLocked ? '#' : route('student.camera') }}"
                   @if ($isAttendanceLocked) onclick="event.preventDefault(); showStudentLockToast(@js($lockToastMessage));" @endif
                   title="{{ $isAlumni ? 'Status Alumni · Absen Ditutup' : ($isPending ? 'Menunggu Approval Admin' : 'Absen Selfie GPS') }}"
                   class="w-[52px] h-[52px] rounded-full flex items-center justify-center border-[2.2px] transition active:scale-90 {{ $isAttendanceLocked ? 'bg-[#23262E] border-[#475569] text-[#64748B]' : 'bg-[#0A74FF] border-[#C8FF3E] text-white' }}">
                    <x-ui.icon :name="$isAttendanceLocked ? 'lock' : 'camera'" class="w-[22px] h-[22px]" strokeWidth="2.2" />
                </a>

                {{-- 4. Izin --}}
                <a href="{{ $isAttendanceLocked ? '#' : route('student.leave.index') }}"
                   @if ($isAttendanceLocked) onclick="event.preventDefault(); showStudentLockToast(@js($lockToastMessage));" @endif
                   title="{{ $isPending ? 'Menunggu Approval Admin' : ($isAlumni ? 'Status Alumni · Fitur Ditutup' : 'Izin & Sakit') }}"
                   class="flex items-center gap-1.5 h-[44px] rounded-full transition {{ $isAttendanceLocked ? 'px-3 text-[#475569] opacity-60' : ($isLeave ? 'px-3.5 bg-[#C8FF3E] text-[#121316] font-extrabold' : 'px-3 text-[#CBD5E1] hover:text-white') }}">
                    <x-ui.icon :name="$isAttendanceLocked ? 'lock' : 'calendar'" class="w-5 h-5" strokeWidth="2.2" />
                    @if ($isLeave && !$isAttendanceLocked)<span class="text-[12px] tracking-tight">Izin</span>@endif
                </a>

                {{-- 5. Setting --}}
                <a href="{{ route('student.profile') }}"
                   class="flex items-center gap-1.5 h-[44px] rounded-full transition {{ $isSetting ? 'px-3.5 bg-[#C8FF3E] text-[#121316] font-extrabold' : 'px-3 text-[#CBD5E1] hover:text-white' }}">
                    <x-ui.icon name="settings" class="w-5 h-5" strokeWidth="2.2" />
                    @if ($isSetting)<span class="text-[12px] tracking-tight">Setting</span>@endif
                </a>
            </div>
        </nav>
    </div>
</div>
<x-ui.confirm-modal />
</body>
</html>
