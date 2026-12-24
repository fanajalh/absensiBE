<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | Griyasoft System</title>
    <x-ui.head />
    <script defer src="{{ asset('navigation.js') }}" data-shell="admin"></script>
    <style>
        body { background-color: #F4F6FA; }
        .donezo-stripe {
            background-image: repeating-linear-gradient(
                -45deg,
                #E2E8F0,
                #E2E8F0 4px,
                transparent 4px,
                transparent 8px
            );
        }
        .gs-select-menu {
            position: fixed;
            z-index: 9999;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.07);
            padding: 6px;
            max-height: 260px;
            overflow-y: auto;
        }
        .gs-select-option {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            text-align: left;
            padding: 8px 11px;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 500;
            color: #334155;
            cursor: pointer;
            transition: background-color 0.12s ease, color 0.12s ease;
        }
        .gs-select-option:hover {
            background-color: #F1F5F9;
            color: #0F172A;
        }
        .gs-select-option.is-selected {
            background-color: #EFF6FF;
            color: #1D5EFF;
            font-weight: 700;
        }
        input[type="file"] {
            width: 100%;
            font-size: 12px;
            color: #64748B;
            padding: 6px;
            border-radius: 12px;
            border: 1px dashed #CBD5E1;
            background-color: #F8F9FC;
            cursor: pointer;
        }
        input[type="file"]::file-selector-button {
            margin-right: 10px;
            border: 0;
            border-radius: 9999px;
            padding: 6px 14px;
            background-color: #EFF6FF;
            color: #1D5EFF;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }
        input[type="file"]::file-selector-button:hover {
            background-color: #DBEAFE;
        }
        /* Custom Griyasoft Range Slider */
        input[type="range"] {
            -webkit-appearance: none;
            appearance: none;
            height: 8px;
            border-radius: 9999px;
            background: #E2E8F0;
            outline: none;
            cursor: pointer;
        }
        input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 20px;
            height: 20px;
            border-radius: 9999px;
            background: #0A74FF;
            border: 3px solid #FFFFFF;
            box-shadow: 0 0 0 1px #0A74FF;
            cursor: pointer;
            transition: transform 0.12s ease, background-color 0.12s ease;
        }
        input[type="range"]::-webkit-slider-thumb:hover {
            transform: scale(1.1);
            background: #005EE0;
        }
        input[type="range"]::-moz-range-thumb {
            width: 20px;
            height: 20px;
            border-radius: 9999px;
            background: #0A74FF;
            border: 3px solid #FFFFFF;
            cursor: pointer;
        }
        /* Custom Griyasoft Checkbox */
        input[type="checkbox"] {
            -webkit-appearance: none;
            appearance: none;
            width: 20px;
            height: 20px;
            border-radius: 7px;
            border: 2px solid #CBD5E1;
            background-color: #FFFFFF;
            display: inline-grid;
            place-content: center;
            cursor: pointer;
            flex-shrink: 0;
            transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.1s ease;
        }
        input[type="checkbox"]:hover {
            border-color: #0A74FF;
        }
        input[type="checkbox"]:checked {
            background-color: #0A74FF;
            border-color: #0A74FF;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='none' stroke='%23FFFFFF' stroke-width='2.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M5 10.5l3.5 3.5L15 7'/%3E%3C/svg%3E");
            background-size: 14px 14px;
            background-position: center;
            background-repeat: no-repeat;
        }
        input[type="checkbox"]:focus-visible {
            outline: 2px solid #C8FF3E;
            outline-offset: 2px;
        }
        /* Hide native browser picker indicator on Griyasoft-enhanced inputs */
        .gs-picker-input::-webkit-calendar-picker-indicator {
            display: none !important;
            -webkit-appearance: none !important;
        }
        /* Minimizable Floating Sidebar on Desktop (>= lg) + Slide-Over Drawer on Mobile */
        .gs-sidebar { transition: width 0.2s cubic-bezier(.4,0,.2,1), transform 0.22s cubic-bezier(.4,0,.2,1); }
        .gs-main { transition: margin-left 0.2s cubic-bezier(.4,0,.2,1); }
        .gs-sb-toggle svg { transition: transform 0.2s ease; }
        @media (min-width: 1024px) {
            body.gs-sb-collapsed .gs-sidebar { width: 76px; }
            body.gs-sb-collapsed .gs-main { margin-left: 108px; }
            body.gs-sb-collapsed .gs-sb-toggle svg { transform: rotate(180deg); }
            body.gs-sb-collapsed .gs-sb-hide { display: none !important; }
            body.gs-sb-collapsed .gs-sb-header { justify-content: center; padding-left: 0; padding-right: 0; }
            body.gs-sb-collapsed .gs-sb-item { justify-content: center; padding-left: 0; padding-right: 0; }
            body.gs-sb-collapsed .gs-sb-item > span { gap: 0; }
            body.gs-sb-collapsed .gs-sb-details > summary { justify-content: center; padding-left: 0; padding-right: 0; }
            body.gs-sb-collapsed .gs-sb-details > summary > span { gap: 0; }
            body.gs-sb-collapsed .gs-sb-details > div { display: none !important; }
        }
    </style>
</head>
<body id="gs-site-no-shadows" class="text-ink-950 antialiased">
@php
    $user = auth()->user();
    $isMentor = $user?->isMentor() ?? false;
    $initial = strtoupper(substr($user?->name ?? 'A', 0, 1));
    $studentCount = $isMentor
        ? \Illuminate\Support\Facades\Cache::remember('mentor:student_count:'.$user->id, 60, fn () => \App\Models\Student::query()->where('status', '!=', 'COMPLETED')->whereHas('mentor', fn ($q) => $q->where('user_id', $user->id)->orWhere('email', $user->email))->count())
        : \Illuminate\Support\Facades\Cache::remember(\App\Support\SecurityHelper::ADMIN_STUDENT_COUNT_CACHE, 60, fn () => \App\Models\Student::query()->where('status', '!=', 'COMPLETED')->count());

    $unreadMessagesCount = $isMentor ? 0 : \App\Models\ContactMessage::query()->where('is_read', false)->count();
    $pendingStudentsCount = $isMentor ? 0 : \App\Models\Student::query()->where('status', 'PENDING')->count();
    $waitingPaymentsCount = $isMentor ? 0 : \App\Models\StudentPayment::query()->where('status', 'WAITING')->count();
    $totalNotifCount = $pendingStudentsCount + $waitingPaymentsCount + $unreadMessagesCount;

    $mentorMenuItems = [
        ['route' => 'mentor.dashboard', 'label' => 'Dashboard Mentor', 'icon' => 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z'],
        ['route' => 'mentor.students.index', 'label' => 'Siswa Bimbingan', 'badge' => $studentCount, 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
        ['route' => 'mentor.attendances.index', 'label' => 'Absensi Siswa', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
        ['route' => 'mentor.leaves.index', 'label' => 'Izin & Sakit', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
        ['route' => 'mentor.journals.index', 'label' => 'Jurnal Harian', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
    ];

    $coreItems = [
        ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z'],
        ['route' => 'admin.analytics', 'label' => 'Analitik Lengkap', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
        ['route' => 'admin.students.index', 'label' => 'Data Siswa PKL', 'badge' => $studentCount, 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
        ['route' => 'admin.attendances.index', 'label' => 'Rekap Absensi', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
        ['route' => 'admin.leaves.index', 'label' => 'Izin & Sakit', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
        ['route' => 'admin.journals.index', 'label' => 'Jurnal Siswa', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
        ['route' => 'admin.students.recap', 'label' => 'Rekap Peserta', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
    ];

    $dropdownGroups = [
        [
            'title' => 'Master Data',
            'icon' => 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10',
            'items' => [
                ['route' => 'admin.mentors.index', 'label' => 'Kelola Mentor'],
                ['route' => 'admin.schools.index', 'label' => 'Kelola Sekolah'],
                ['route' => 'admin.majors.index', 'label' => 'Program Keahlian'],
                ['route' => 'admin.alumni.index', 'label' => 'Data Alumni'],
            ],
        ],
        [
            'title' => 'Operasional & Kas',
            'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1',
            'items' => [
                ['route' => 'admin.payments.index', 'label' => 'Pembayaran Siswa'],
                ['route' => 'admin.projects.index', 'label' => 'Proyek PKL'],
                ['route' => 'admin.cashbooks.index', 'label' => 'Pembukuan Kas'],
            ],
        ],
        [
            'title' => 'Konten Website',
            'icon' => 'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2',
            'items' => [
                ['route' => 'admin.articles.index', 'label' => 'Berita'],
                ['route' => 'admin.products.index', 'label' => 'Produk'],
                ['route' => 'admin.apk.index', 'label' => 'Download APK'],
                ['route' => 'admin.galleries.index', 'label' => 'Galeri'],
                ['route' => 'admin.testimonials.index', 'label' => 'Testimoni'],
                ['route' => 'admin.messages.index', 'label' => 'Pesan Masuk'],
            ],
        ],
        [
            'title' => 'Pengaturan',
            'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z',
            'items' => [
                ['route' => 'admin.work-schedules.index', 'label' => 'Jam Kerja & GPS'],
                ['route' => 'admin.users.index', 'label' => 'Management Operasional'],
            ],
        ],
    ];
@endphp

<div class="min-h-screen flex bg-[#F3F6FB]">
    <script>
        if (window.innerWidth >= 1024 && localStorage.getItem('gs_sidebar_collapsed') === '1') {
            document.body.classList.add('gs-sb-collapsed');
        }
        function toggleGsSidebar() {
            const collapsed = document.body.classList.toggle('gs-sb-collapsed');
            localStorage.setItem('gs_sidebar_collapsed', collapsed ? '1' : '0');
        }
        function openMobileDrawer() {
            document.getElementById('gsSidebar')?.classList.remove('-translate-x-[120%]');
            document.getElementById('gsMobileBackdrop')?.classList.remove('hidden');
            document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
        }
        function closeMobileDrawer() {
            document.getElementById('gsSidebar')?.classList.add('-translate-x-[120%]');
            document.getElementById('gsMobileBackdrop')?.classList.add('hidden');
            document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
        }
    </script>

    {{-- Mobile Drawer Backdrop (< lg) --}}
    <div id="gsMobileBackdrop" onclick="closeMobileDrawer()" class="no-print hidden lg:hidden fixed inset-0 z-30 bg-[#091A32]/60 backdrop-blur-xs"></div>

    {{-- Floating Jet-Black Pill-Dock Sidebar (Slide-over Drawer on Mobile, Minimizable on Desktop) --}}
    <aside id="gsSidebar" class="gs-sidebar no-print fixed top-3 bottom-3 left-3 lg:top-4 lg:bottom-4 lg:left-4 z-40 w-[256px] lg:w-[248px] bg-[#121316] rounded-[30px] flex flex-col text-white -translate-x-[120%] lg:translate-x-0">
        {{-- Minimize / Expand Edge Toggle Button (Desktop >= lg) --}}
        <button type="button" onclick="toggleGsSidebar()" title="Minimize / Expand Sidebar"
                class="gs-sb-toggle hidden lg:flex absolute -right-3 top-7 z-40 w-7 h-7 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] border-2 border-[#121316] items-center justify-center cursor-pointer transition active:scale-90">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>

        <div class="gs-sb-header shrink-0 px-5 pt-5 pb-4 flex items-center justify-between">
            <a href="{{ route('landing') }}" class="flex items-center gap-2.5" title="Griyasoft">
                <div class="w-9 h-9 rounded-full bg-white border-[2px] border-[#C8FF3E] p-1 flex items-center justify-center shrink-0 overflow-hidden">
                    <img src="{{ asset('images/logo-icon.png') }}" alt="Griyasoft" class="w-full h-full object-contain">
                </div>
                <span class="gs-sb-hide font-black text-[17px] text-white tracking-tight">Griyasoft</span>
            </a>
            <div class="flex items-center gap-1.5">
                <span class="gs-sb-hide px-2.5 py-0.5 rounded-full text-[9.5px] font-extrabold uppercase {{ $isMentor ? 'bg-[#0A74FF] text-white' : 'bg-[#C8FF3E] text-[#121316]' }}">
                    {{ $isMentor ? 'Mentor' : 'Admin' }}
                </span>
                <button type="button" onclick="closeMobileDrawer()" aria-label="Tutup menu"
                        class="lg:hidden w-7 h-7 rounded-full bg-[#23262E] hover:bg-[#2F333D] text-white flex items-center justify-center cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        <div class="flex-1 min-h-0 overflow-y-auto px-3 pb-3">
            @if ($isMentor)
                {{-- MENTOR MENU --}}
                <div class="gs-sb-hide px-3 mb-2 text-[9.5px] font-bold tracking-[0.16em] text-[#94A3B8] uppercase">Panel Mentor</div>
                <nav class="space-y-1 mb-4">
                    @foreach ($mentorMenuItems as $item)
                        @php $active = request()->routeIs($item['route']); @endphp
                        <a href="{{ route($item['route']) }}" title="{{ $item['label'] }}"
                           class="gs-sb-item flex items-center justify-between px-4 py-2.5 rounded-full text-[13px] transition {{ $active ? 'bg-[#C8FF3E] text-[#121316] font-extrabold' : 'font-semibold text-[#CBD5E1] hover:bg-[#23262E] hover:text-white' }}">
                            <span class="flex items-center gap-3">
                                <svg class="w-[18px] h-[18px] shrink-0 {{ $active ? 'text-[#121316]' : 'text-[#CBD5E1]' }}" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                                </svg>
                                <span class="gs-sb-hide">{{ $item['label'] }}</span>
                            </span>
                            @if (!empty($item['badge']))
                                <span class="gs-sb-hide px-2 py-0.5 rounded-full text-[10px] font-extrabold gs-tabular {{ $active ? 'bg-[#121316] text-[#C8FF3E]' : 'bg-[#0A74FF] text-white' }}">{{ $item['badge'] }}</span>
                            @endif
                        </a>
                    @endforeach
                </nav>
            @else
                {{-- ADMIN CORE MENU --}}
                <div class="gs-sb-hide px-3 mb-2 text-[9.5px] font-bold tracking-[0.16em] text-[#94A3B8] uppercase">Menu Utama</div>
                <nav class="space-y-1 mb-4">
                    @foreach ($coreItems as $item)
                        @php $active = request()->routeIs($item['route']); @endphp
                        <a href="{{ route($item['route']) }}" title="{{ $item['label'] }}"
                           class="gs-sb-item flex items-center justify-between px-4 py-2.5 rounded-full text-[13px] transition {{ $active ? 'bg-[#C8FF3E] text-[#121316] font-extrabold' : 'font-semibold text-[#CBD5E1] hover:bg-[#23262E] hover:text-white' }}">
                            <span class="flex items-center gap-3">
                                <svg class="w-[18px] h-[18px] shrink-0 {{ $active ? 'text-[#121316]' : 'text-[#CBD5E1]' }}" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                                </svg>
                                <span class="gs-sb-hide">{{ $item['label'] }}</span>
                            </span>
                            @if (!empty($item['badge']))
                                <span class="gs-sb-hide px-2 py-0.5 rounded-full text-[10px] font-extrabold gs-tabular {{ $active ? 'bg-[#121316] text-[#C8FF3E]' : 'bg-[#0A74FF] text-white' }}">{{ $item['badge'] }}</span>
                            @endif
                        </a>
                    @endforeach
                </nav>

                {{-- COLLAPSIBLE GROUPS --}}
                <div class="gs-sb-hide px-3 mb-2 text-[9.5px] font-bold tracking-[0.16em] text-[#94A3B8] uppercase">Kelola Lainnya</div>
                <div class="space-y-1 mb-4">
                    @foreach ($dropdownGroups as $group)
                        @php
                            $groupActive = collect($group['items'])->contains(fn ($sub) => request()->routeIs($sub['route']));
                        @endphp
                        <details class="gs-sb-details group rounded-2xl {{ $groupActive ? 'bg-[#23262E]' : '' }}" {{ $groupActive ? 'open' : '' }}>
                            <summary title="{{ $group['title'] }}" class="list-none cursor-pointer flex items-center justify-between px-4 py-2 rounded-full text-[12.5px] transition {{ $groupActive ? 'font-extrabold text-[#C8FF3E]' : 'font-semibold text-[#CBD5E1] hover:bg-[#23262E] hover:text-white' }}">
                                <span class="flex items-center gap-3">
                                    <svg class="w-[17px] h-[17px] shrink-0 {{ $groupActive ? 'text-[#C8FF3E]' : 'text-[#CBD5E1]' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $group['icon'] }}"/>
                                    </svg>
                                    <span class="gs-sb-hide">{{ $group['title'] }}</span>
                                </span>
                                <svg class="gs-sb-hide w-3.5 h-3.5 text-[#CBD5E1] transition-transform group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </summary>
                            <div class="mt-0.5 space-y-0.5 px-3 pb-2">
                                @foreach ($group['items'] as $sub)
                                    @php $subActive = request()->routeIs($sub['route']); @endphp
                                    <a href="{{ route($sub['route']) }}"
                                       class="block px-3.5 py-1.5 rounded-full text-[12px] transition {{ $subActive ? 'font-extrabold bg-[#C8FF3E] text-[#121316]' : 'font-medium text-[#CBD5E1] hover:text-white hover:bg-[#23262E]' }}">
                                        {{ $sub['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        </details>
                    @endforeach
                </div>
            @endif

            {{-- ACCOUNT & LINKS --}}
            <div class="gs-sb-hide px-3 mb-2 text-[9.5px] font-bold tracking-[0.16em] text-[#94A3B8] uppercase">Akun</div>
            <nav class="space-y-1">
                <a href="{{ route('landing') }}" title="Lihat Website" class="gs-sb-item flex items-center gap-3 px-4 py-2 rounded-full text-[13px] font-semibold text-[#CBD5E1] hover:bg-[#23262E] hover:text-white transition">
                    <svg class="w-[18px] h-[18px] shrink-0 text-[#CBD5E1]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9"/></svg>
                    <span class="gs-sb-hide">Lihat Website</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Logout" class="gs-sb-item w-full flex items-center gap-3 px-4 py-2.5 rounded-full text-[13px] font-extrabold bg-[#E11D48] hover:bg-[#BE123C] text-white transition cursor-pointer">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        <span class="gs-sb-hide">Logout</span>
                    </button>
                </form>
            </nav>

            {{-- Bottom Mobile App Card --}}
            <div class="gs-sb-hide pt-4 px-1">
                <div class="rounded-[22px] bg-[#0A74FF] p-3.5 text-white">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-full bg-white p-1 flex items-center justify-center shrink-0 overflow-hidden">
                            <img src="{{ asset('images/logo-icon.png') }}" alt="Griyasoft" class="w-full h-full object-contain">
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-extrabold leading-tight">Mobile App PKL</div>
                            <p class="text-[10px] text-[#EAF2FF] truncate">Absensi GPS & Kamera</p>
                        </div>
                    </div>
                    <a href="{{ route('admin.apk.index') }}" class="mt-2.5 block w-full text-center py-1.5 rounded-full bg-[#C8FF3E] hover:brightness-95 text-[#121316] text-[11px] font-extrabold transition">
                        Kelola &amp; unggah APK
                    </a>
                </div>
            </div>
        </div>
    </aside>

    {{-- Main Workspace --}}
    <div class="gs-main print-full flex-1 ml-0 lg:ml-[280px] flex flex-col min-w-0">
        {{-- Top Search & User Bar --}}
        <header class="no-print sticky top-0 z-20 bg-[#F3F6FB] px-4 sm:px-6 lg:px-8 py-3.5 lg:py-4 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 flex-1 min-w-0 max-w-md">
                <button type="button" onclick="openMobileDrawer()" aria-label="Buka menu navigasi"
                        class="lg:hidden w-10 h-10 rounded-full bg-[#121316] text-[#C8FF3E] flex items-center justify-center shrink-0 cursor-pointer active:scale-95 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div id="gsGlobalSearchWrap" class="relative flex-1 min-w-0">
                    <form method="GET" action="{{ $isMentor ? route('mentor.students.index') : route('admin.students.index') }}" class="relative">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input id="gsGlobalSearchInput" type="text" name="search" value="{{ request('search') }}" autocomplete="off"
                               placeholder="Cari siswa, pembayaran, jurnal, izin..."
                               class="w-full pl-10 pr-4 sm:pr-14 py-2.5 rounded-full bg-white border border-slate-200/80 text-xs font-medium text-ink-950 placeholder:text-slate-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-[#0A74FF]/15 transition">
                        <span class="hidden sm:inline-flex absolute right-3 top-1/2 -translate-y-1/2 items-center gap-0.5 px-2 py-0.5 rounded-md bg-slate-100 text-[10px] font-bold text-slate-500 pointer-events-none">
                            <x-ui.icon name="command" class="w-2.5 h-2.5" />
                            <span>K</span>
                        </span>
                    </form>
                    <div id="gsGlobalSearchDropdown" class="hidden absolute left-0 right-0 mt-2 bg-white rounded-[22px] border border-[#E2E8F0] shadow-2xl overflow-hidden z-50 max-h-[70vh] overflow-y-auto">
                        <div id="gsGlobalSearchBody" class="p-2 text-xs"></div>
                    </div>
                </div>
                <script>
                    (function () {
                        const endpoint = @js($isMentor ? route('mentor.global-search') : route('admin.global-search'));
                        const wrap = document.getElementById('gsGlobalSearchWrap');
                        const input = document.getElementById('gsGlobalSearchInput');
                        const dropdown = document.getElementById('gsGlobalSearchDropdown');
                        const body = document.getElementById('gsGlobalSearchBody');
                        if (!wrap || !input || !dropdown || !body) return;

                        let timer = null;
                        let abortCtrl = null;

                        function esc(str) {
                            return String(str ?? '').replace(/[&<>"']/g, (m) => ({
                                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
                            }[m]));
                        }

                        function closeDropdown() {
                            dropdown.classList.add('hidden');
                        }

                        function renderGroups(groups, q) {
                            if (!groups || !groups.length) {
                                body.innerHTML = '<div class="px-4 py-6 text-center text-[#64748B] font-semibold">Tidak ada hasil untuk "<span class="text-[#121316]">' + esc(q) + '</span>".</div>';
                                dropdown.classList.remove('hidden');
                                return;
                            }
                            let html = '';
                            groups.forEach((g) => {
                                html += '<div class="px-3 pt-2.5 pb-1 text-[10px] font-black uppercase tracking-wider text-[#94A3B8]">' + esc(g.label) + '</div>';
                                (g.items || []).forEach((item) => {
                                    html += '<div class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl hover:bg-[#F8FAFC] transition">';
                                    html += '<a href="' + esc(item.url) + '" class="min-w-0 flex-1 block">';
                                    html += '<div class="font-extrabold text-[#121316] truncate">' + esc(item.title) + '</div>';
                                    html += '<div class="text-[11px] font-medium text-[#64748B] truncate">' + esc(item.subtitle) + '</div>';
                                    html += '</a>';
                                    html += '<div class="flex items-center gap-1.5 shrink-0">';
                                    if (item.secondary_url) {
                                        html += '<a href="' + esc(item.secondary_url) + '" class="px-2 py-1 rounded-full bg-[#EFF6FF] hover:bg-[#0A74FF] text-[#0A74FF] hover:text-white text-[10px] font-extrabold transition">' + esc(item.secondary_label || 'Detail') + '</a>';
                                    }
                                    if (item.badge) {
                                        html += '<span class="px-2 py-1 rounded-full bg-[#121316] text-[#C8FF3E] text-[9.5px] font-extrabold">' + esc(item.badge) + '</span>';
                                    }
                                    html += '</div></div>';
                                });
                            });
                            body.innerHTML = html;
                            dropdown.classList.remove('hidden');
                        }

                        async function doSearch(q) {
                            if (q.length < 1) {
                                closeDropdown();
                                return;
                            }
                            if (abortCtrl) abortCtrl.abort();
                            abortCtrl = new AbortController();
                            body.innerHTML = '<div class="px-4 py-4 text-center text-[#64748B] font-semibold">Mencari...</div>';
                            dropdown.classList.remove('hidden');
                            try {
                                const res = await fetch(endpoint + '?q=' + encodeURIComponent(q), {
                                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                                    signal: abortCtrl.signal,
                                });
                                if (!res.ok) throw new Error();
                                const data = await res.json();
                                renderGroups(data.groups || [], q);
                            } catch (e) {
                                if (e && e.name === 'AbortError') return;
                                body.innerHTML = '<div class="px-4 py-4 text-center text-[#E11D48] font-semibold">Gagal memuat hasil pencarian.</div>';
                            }
                        }

                        input.addEventListener('input', () => {
                            clearTimeout(timer);
                            const q = input.value.trim();
                            if (!q) { closeDropdown(); return; }
                            timer = setTimeout(() => doSearch(q), 200);
                        });

                        input.addEventListener('focus', () => {
                            const q = input.value.trim();
                            if (q.length >= 1) doSearch(q);
                        });

                        document.addEventListener('click', (e) => {
                            if (!wrap.contains(e.target)) closeDropdown();
                        });

                        document.addEventListener('keydown', (e) => {
                            if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
                                e.preventDefault();
                                input.focus();
                                input.select();
                            } else if (e.key === 'Escape') {
                                closeDropdown();
                            }
                        });
                    })();
                </script>
            </div>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <a href="{{ $isMentor ? route('mentor.journals.index') : route('admin.messages.index') }}"
                   title="{{ $isMentor ? 'Jurnal Harian' : 'Pesan Masuk' }}"
                   class="relative hidden sm:flex w-10 h-10 rounded-full bg-white border border-slate-200/80 hover:border-[#0A74FF] items-center justify-center text-[#121316] transition">
                    <x-ui.icon :name="$isMentor ? 'book' : 'mail'" class="w-4 h-4" />
                    @if ($unreadMessagesCount > 0)
                        <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-[#0A74FF] text-white text-[10px] font-black flex items-center justify-center">
                            {{ $unreadMessagesCount }}
                        </span>
                    @endif
                </a>

                <div class="relative">
                    <button type="button"
                            onclick="event.stopPropagation(); document.getElementById('gs-notif-menu').classList.toggle('hidden');"
                            title="Notifikasi &amp; Verifikasi"
                            class="relative w-10 h-10 rounded-full bg-white border border-slate-200/80 hover:border-[#0A74FF] flex items-center justify-center text-[#121316] transition cursor-pointer">
                        <x-ui.icon name="bell" class="w-4 h-4" />
                        @if ($totalNotifCount > 0)
                            <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-[#E11D48] text-white text-[10px] font-black flex items-center justify-center">
                                {{ $totalNotifCount }}
                            </span>
                        @endif
                    </button>

                    <div id="gs-notif-menu"
                         onclick="event.stopPropagation();"
                         class="hidden absolute right-0 mt-2 w-72 bg-white rounded-[22px] border border-[#E2E8F0] overflow-hidden z-50"
                         style="box-shadow: 0 14px 36px rgba(18, 19, 22, 0.14);">
                        <div class="px-4 py-3 bg-[#121316] text-white flex items-center justify-between">
                            <span class="text-xs font-black">Notifikasi &amp; Antrean</span>
                            <span class="px-2 py-0.5 rounded-full bg-[#C8FF3E] text-[#121316] text-[10px] font-black">{{ $totalNotifCount }}</span>
                        </div>
                        <div class="p-2 space-y-1 text-xs">
                            @if ($isMentor)
                                <a href="{{ route('mentor.journals.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-[#F8FAFC] text-[#121316] font-bold transition">
                                    <span>Review Jurnal Siswa</span>
                                    <span class="text-[#0A74FF] font-extrabold">&rsaquo;</span>
                                </a>
                                <a href="{{ route('mentor.attendances.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-[#F8FAFC] text-[#121316] font-bold transition">
                                    <span>Presensi Siswa Bimbingan</span>
                                    <span class="text-[#0A74FF] font-extrabold">&rsaquo;</span>
                                </a>
                            @else
                                <a href="{{ route('admin.students.index', ['status' => 'PENDING']) }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-[#F8FAFC] transition">
                                    <span class="font-bold text-[#121316]">Siswa Pending Approval</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ $pendingStudentsCount > 0 ? 'bg-[#D97706] text-white' : 'bg-[#F1F5F9] text-[#64748B]' }}">{{ $pendingStudentsCount }}</span>
                                </a>
                                <a href="{{ route('admin.payments.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-[#F8FAFC] transition">
                                    <span class="font-bold text-[#121316]">Bukti Transfer Baru</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ $waitingPaymentsCount > 0 ? 'bg-[#0A74FF] text-white' : 'bg-[#F1F5F9] text-[#64748B]' }}">{{ $waitingPaymentsCount }}</span>
                                </a>
                                <a href="{{ route('admin.messages.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-[#F8FAFC] transition">
                                    <span class="font-bold text-[#121316]">Pesan Belum Dibaca</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ $unreadMessagesCount > 0 ? 'bg-[#E11D48] text-white' : 'bg-[#F1F5F9] text-[#64748B]' }}">{{ $unreadMessagesCount }}</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-2.5 pl-1 sm:pl-2">
                    <x-ui.avatar :user="$user" size="w-10 h-10" class="border-2 border-[#0A74FF]" />
                    <div class="hidden md:block leading-tight">
                        <div class="text-xs font-bold text-ink-950">{{ $user?->name ?? 'Admin Griyasoft' }}</div>
                        <div class="text-[11px] text-ink-500">{{ $user?->email ?? 'admin@griyasoft.id' }}</div>
                    </div>
                </div>
            </div>
        </header>

        {{-- Alerts & Content --}}
        <main class="px-4 sm:px-6 lg:px-8 pb-8 space-y-5">
            @if (session('success'))
                <div class="no-print px-5 py-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="no-print px-5 py-3 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
    (function () {
        let activeMenu = null;
        let activeTrigger = null;

        function closeMenu() {
            if (activeMenu) {
                activeMenu.remove();
                activeMenu = null;
            }
            if (activeTrigger) {
                activeTrigger.setAttribute('aria-expanded', 'false');
                const chevron = activeTrigger.querySelector('.gs-select-chevron');
                if (chevron) chevron.style.transform = '';
                activeTrigger = null;
            }
        }

        function enhanceSelect(select) {
            if (select.dataset.gsEnhanced === '1' || select.multiple) return;
            select.dataset.gsEnhanced = '1';

            const wrapper = document.createElement('div');
            wrapper.className = 'relative inline-flex items-center max-w-full';
            if (select.classList.contains('w-full')) {
                wrapper.classList.add('w-full');
            }

            select.parentNode.insertBefore(wrapper, select);
            wrapper.appendChild(select);

            // Keep native select in DOM for form submission & HTML5 validation, visually hidden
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

            // Inherit visual sizing/border/padding classes from original select cleanly
            const inherited = Array.from(select.classList).filter(c =>
                !/^pr-/.test(c)
            );
            const hasExplicitBorder = inherited.some(c => c === 'border' || c.startsWith('border-'));
            const hasExplicitBg = inherited.some(c => c.startsWith('bg-'));
            const hasExplicitRounded = inherited.some(c => c.startsWith('rounded'));
            const extra = [];
            if (!hasExplicitBorder) extra.push('border', 'border-slate-200');
            if (!hasExplicitBg) extra.push('bg-[#F8F9FC]');
            if (!hasExplicitRounded) extra.push('rounded-xl');
            trigger.className = inherited.concat(extra).join(' ') + ' inline-flex items-center justify-between gap-2 text-left cursor-pointer';
            trigger.style.backgroundImage = 'none';

            const labelSpan = document.createElement('span');
            labelSpan.className = 'truncate flex-1';

            const chevronWrap = document.createElement('span');
            chevronWrap.className = 'gs-select-chevron shrink-0 text-slate-400 transition-transform duration-150';
            chevronWrap.innerHTML = '<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>';

            trigger.appendChild(labelSpan);
            trigger.appendChild(chevronWrap);
            wrapper.appendChild(trigger);

            function syncLabel() {
                const opt = select.options[select.selectedIndex];
                labelSpan.textContent = opt ? opt.text : '';
                if (opt && opt.value === '') {
                    labelSpan.classList.add('text-slate-400');
                } else {
                    labelSpan.classList.remove('text-slate-400');
                }
            }

            syncLabel();
            select.addEventListener('change', syncLabel);

            trigger.addEventListener('click', function (e) {
                e.stopPropagation();
                if (activeTrigger === trigger) {
                    closeMenu();
                    return;
                }
                closeMenu();

                const rect = trigger.getBoundingClientRect();
                const menu = document.createElement('div');
                menu.className = 'gs-select-menu';
                menu.setAttribute('role', 'listbox');
                menu.style.minWidth = Math.max(rect.width, 190) + 'px';

                Array.from(select.options).forEach((opt, idx) => {
                    const item = document.createElement('button');
                    item.type = 'button';
                    item.className = 'gs-select-option' + (idx === select.selectedIndex ? ' is-selected' : '');
                    item.setAttribute('role', 'option');
                    item.setAttribute('aria-selected', idx === select.selectedIndex ? 'true' : 'false');

                    const txt = document.createElement('span');
                    txt.className = 'truncate';
                    txt.textContent = opt.text;
                    item.appendChild(txt);

                    if (idx === select.selectedIndex) {
                        const check = document.createElement('span');
                        check.innerHTML = '<svg class="w-3.5 h-3.5 text-brand-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>';
                        item.appendChild(check);
                    }

                    item.addEventListener('click', function (ev) {
                        ev.stopPropagation();
                        select.selectedIndex = idx;
                        syncLabel();
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                        closeMenu();
                    });

                    menu.appendChild(item);
                });

                document.body.appendChild(menu);
                const menuRect = menu.getBoundingClientRect();
                const spaceBelow = window.innerHeight - rect.bottom - 10;
                const openUp = spaceBelow < Math.min(menuRect.height, 220) && rect.top > spaceBelow;
                const top = openUp
                    ? Math.max(8, rect.top - menuRect.height - 6)
                    : Math.min(window.innerHeight - menuRect.height - 8, rect.bottom + 6);
                const left = Math.min(Math.max(8, rect.left), window.innerWidth - menuRect.width - 8);

                menu.style.top = top + 'px';
                menu.style.left = left + 'px';

                activeMenu = menu;
                activeTrigger = trigger;
                trigger.setAttribute('aria-expanded', 'true');
                chevronWrap.style.transform = 'rotate(180deg)';
            });
        }

        function initializeSelects() { document.querySelectorAll('select').forEach(enhanceSelect); }
        initializeSelects();
        document.addEventListener('gs:navigated', initializeSelects);
        document.addEventListener('click', closeMenu);
        window.addEventListener('resize', closeMenu);
        window.addEventListener('scroll', function (e) {
            if (activeMenu && (e.target === activeMenu || activeMenu.contains(e.target))) return;
            closeMenu();
        }, true);
    })();

    // Griyasoft Custom Date, Month & Time Pickers (zero native browser popup)
    (function () {
        const MONTHS_ID = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        const MONTHS_SHORT = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
        const DAYS_SHORT = ['Sen','Sel','Rab','Kam','Jum','Sab','Min'];

        let activePopover = null;
        let activeAnchor = null;

        function closePopover() {
            if (activePopover) {
                activePopover.remove();
                activePopover = null;
            }
            activeAnchor = null;
        }

        function positionPopover(pop, anchor) {
            const rect = anchor.getBoundingClientRect();
            const popRect = pop.getBoundingClientRect();
            const spaceBelow = window.innerHeight - rect.bottom - 10;
            const openUp = spaceBelow < popRect.height && rect.top > spaceBelow;
            const top = openUp
                ? Math.max(8, rect.top - popRect.height - 6)
                : Math.min(window.innerHeight - popRect.height - 8, rect.bottom + 6);
            const left = Math.min(Math.max(8, rect.left), window.innerWidth - popRect.width - 8);
            pop.style.top = top + 'px';
            pop.style.left = left + 'px';
        }

        function createPopover(widthPx) {
            closePopover();
            const pop = document.createElement('div');
            pop.className = 'fixed z-[9999] bg-white border border-[#E2E8F0] rounded-[22px] overflow-hidden select-none';
            pop.style.width = widthPx + 'px';
            pop.style.boxShadow = '0 14px 36px rgba(18, 19, 22, 0.16)';
            pop.addEventListener('click', function (e) { e.stopPropagation(); });
            document.body.appendChild(pop);
            activePopover = pop;
            return pop;
        }

        function pad2(n) {
            return String(n).padStart(2, '0');
        }

        function formatDisplay(type, val) {
            if (!val) {
                if (type === 'month') return 'Pilih bulan';
                if (type === 'time') return '--:--';
                return 'Pilih tanggal';
            }
            if (type === 'month') {
                const parts = val.split('-');
                if (parts.length === 2) {
                    const m = parseInt(parts[1], 10);
                    return (MONTHS_ID[m - 1] || parts[1]) + ' ' + parts[0];
                }
            }
            if (type === 'date') {
                const parts = val.split('-');
                if (parts.length === 3) {
                    return parts[2] + '/' + parts[1] + '/' + parts[0];
                }
            }
            if (type === 'time') {
                return val.slice(0, 5) + ' WIB';
            }
            return val;
        }

        function wrapInput(input) {
            if (input.dataset.gsPickerInit) return null;
            input.dataset.gsPickerInit = '1';
            const type = input.getAttribute('type');

            const origClasses = (input.className || '')
                .replace(/\bw-full\b/g, '')
                .replace(/\bcursor-\S+/g, '')
                .trim();

            const wrap = document.createElement('div');
            wrap.className = 'relative inline-flex items-center ' + (input.classList.contains('w-full') ? 'w-full' : '');

            input.type = 'hidden';
            input.className = 'gs-picker-input';

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = (origClasses || 'px-4 py-2.5 rounded-2xl border border-slate-200 bg-white text-sm font-semibold text-slate-800')
                + ' w-full flex items-center justify-between gap-2 text-left cursor-pointer transition hover:border-[#0A74FF]';

            const labelSpan = document.createElement('span');
            labelSpan.className = 'truncate font-bold';
            const iconSpan = document.createElement('span');
            iconSpan.className = 'shrink-0 text-[#64748B] flex items-center';
            iconSpan.innerHTML = type === 'time'
                ? '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
                : '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M3 11h18M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>';

            function syncLabel() {
                const txt = formatDisplay(type, input.value);
                labelSpan.textContent = txt;
                labelSpan.style.color = input.value ? '#121316' : '#94A3B8';
            }

            syncLabel();
            btn.appendChild(labelSpan);
            btn.appendChild(iconSpan);

            input.parentNode.insertBefore(wrap, input);
            wrap.appendChild(input);
            wrap.appendChild(btn);

            return { btn, syncLabel, type };
        }

        function openDatePicker(input, btn, syncLabel) {
            if (activeAnchor === btn) { closePopover(); return; }
            const today = new Date();
            const parsed = input.value ? input.value.split('-').map(Number) : null;
            let viewYear = parsed && parsed.length === 3 ? parsed[0] : today.getFullYear();
            let viewMonth = parsed && parsed.length === 3 ? parsed[1] - 1 : today.getMonth();

            const pop = createPopover(300);
            activeAnchor = btn;

            function render() {
                const firstDay = new Date(viewYear, viewMonth, 1);
                const startOffset = (firstDay.getDay() + 6) % 7; // Monday = 0
                const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();

                let html = '<div class="bg-[#121316] text-white px-4 py-3 flex items-center justify-between">'
                    + '<button type="button" data-nav="-1" class="w-7 h-7 rounded-full bg-[#23262E] hover:bg-[#0A74FF] text-white flex items-center justify-center text-xs font-black cursor-pointer">&lsaquo;</button>'
                    + '<div class="text-xs font-black tracking-wide">' + MONTHS_ID[viewMonth] + ' ' + viewYear + '</div>'
                    + '<button type="button" data-nav="1" class="w-7 h-7 rounded-full bg-[#23262E] hover:bg-[#0A74FF] text-white flex items-center justify-center text-xs font-black cursor-pointer">&rsaquo;</button>'
                    + '</div>';

                html += '<div class="p-3">';
                html += '<div class="grid grid-cols-7 gap-1 mb-1.5 text-center">';
                DAYS_SHORT.forEach(function (d, idx) {
                    const isHolidayCol = idx === 0 || idx === 1; // Senin & Selasa libur Griyasoft
                    html += '<div class="text-[10px] font-extrabold uppercase py-1 ' + (isHolidayCol ? 'text-[#E11D48]' : 'text-[#64748B]') + '">' + d + '</div>';
                });
                html += '</div><div class="grid grid-cols-7 gap-1 text-center">';

                for (let i = 0; i < startOffset; i++) {
                    html += '<div></div>';
                }
                for (let day = 1; day <= daysInMonth; day++) {
                    const iso = viewYear + '-' + pad2(viewMonth + 1) + '-' + pad2(day);
                    const dowMon = (startOffset + day - 1) % 7;
                    const isHoliday = dowMon === 0 || dowMon === 1;
                    const isSelected = input.value === iso;
                    const isToday = today.getFullYear() === viewYear && today.getMonth() === viewMonth && today.getDate() === day;

                    let cls = 'h-8 rounded-xl text-xs font-extrabold transition cursor-pointer ';
                    if (isSelected) {
                        cls += 'bg-[#0A74FF] text-white ring-2 ring-[#C8FF3E]';
                    } else if (isToday) {
                        cls += 'bg-[#121316] text-[#C8FF3E]';
                    } else if (isHoliday) {
                        cls += 'text-[#E11D48] hover:bg-[#F8FAFC]';
                    } else {
                        cls += 'text-[#121316] hover:bg-[#F1F5F9]';
                    }
                    html += '<button type="button" data-date="' + iso + '" class="' + cls + '">' + day + '</button>';
                }
                html += '</div>';
                html += '<div class="mt-3 pt-2.5 border-t border-[#E2E8F0] flex items-center justify-between">'
                    + '<button type="button" data-action="clear" class="px-3 py-1.5 rounded-full bg-[#F1F5F9] hover:bg-[#E2E8F0] text-[#475569] text-[11px] font-bold cursor-pointer">Hapus</button>'
                    + '<button type="button" data-action="today" class="px-3.5 py-1.5 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-[11px] font-extrabold cursor-pointer">Hari Ini</button>'
                    + '</div></div>';

                pop.innerHTML = html;

                pop.querySelectorAll('[data-nav]').forEach(function (el) {
                    el.addEventListener('click', function () {
                        viewMonth += Number(el.dataset.nav);
                        if (viewMonth < 0) { viewMonth = 11; viewYear--; }
                        if (viewMonth > 11) { viewMonth = 0; viewYear++; }
                        render();
                    });
                });
                pop.querySelectorAll('[data-date]').forEach(function (el) {
                    el.addEventListener('click', function () {
                        input.value = el.dataset.date;
                        syncLabel();
                        input.dispatchEvent(new Event('change', { bubbles: true }));
                        closePopover();
                    });
                });
                pop.querySelector('[data-action="today"]').addEventListener('click', function () {
                    input.value = today.getFullYear() + '-' + pad2(today.getMonth() + 1) + '-' + pad2(today.getDate());
                    syncLabel();
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                    closePopover();
                });
                pop.querySelector('[data-action="clear"]').addEventListener('click', function () {
                    input.value = '';
                    syncLabel();
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                    closePopover();
                });

                positionPopover(pop, btn);
            }

            render();
        }

        function openMonthPicker(input, btn, syncLabel) {
            if (activeAnchor === btn) { closePopover(); return; }
            const today = new Date();
            const parsed = input.value ? input.value.split('-').map(Number) : null;
            let viewYear = parsed && parsed.length === 2 ? parsed[0] : today.getFullYear();

            const pop = createPopover(276);
            activeAnchor = btn;

            function render() {
                let html = '<div class="bg-[#121316] text-white px-4 py-3 flex items-center justify-between">'
                    + '<button type="button" data-yr="-1" class="w-7 h-7 rounded-full bg-[#23262E] hover:bg-[#0A74FF] text-white flex items-center justify-center text-xs font-black cursor-pointer">&lsaquo;</button>'
                    + '<div class="text-xs font-black tracking-wide">Tahun ' + viewYear + '</div>'
                    + '<button type="button" data-yr="1" class="w-7 h-7 rounded-full bg-[#23262E] hover:bg-[#0A74FF] text-white flex items-center justify-center text-xs font-black cursor-pointer">&rsaquo;</button>'
                    + '</div>';

                html += '<div class="p-3 grid grid-cols-3 gap-1.5">';
                MONTHS_SHORT.forEach(function (label, idx) {
                    const ym = viewYear + '-' + pad2(idx + 1);
                    const isSelected = input.value === ym;
                    const cls = isSelected
                        ? 'py-2 rounded-xl text-xs font-extrabold bg-[#0A74FF] text-white ring-2 ring-[#C8FF3E] cursor-pointer'
                        : 'py-2 rounded-xl text-xs font-bold text-[#121316] bg-[#F8FAFC] hover:bg-[#F1F5F9] cursor-pointer';
                    html += '<button type="button" data-ym="' + ym + '" class="' + cls + '">' + label + '</button>';
                });
                html += '</div>';

                html += '<div class="px-3 pb-3 pt-1 flex items-center justify-between">'
                    + '<button type="button" data-action="clear" class="px-3 py-1.5 rounded-full bg-[#F1F5F9] hover:bg-[#E2E8F0] text-[#475569] text-[11px] font-bold cursor-pointer">Reset</button>'
                    + '<button type="button" data-action="now" class="px-3.5 py-1.5 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-[11px] font-extrabold cursor-pointer">Bulan Ini</button>'
                    + '</div>';

                pop.innerHTML = html;

                pop.querySelectorAll('[data-yr]').forEach(function (el) {
                    el.addEventListener('click', function () {
                        viewYear += Number(el.dataset.yr);
                        render();
                    });
                });
                pop.querySelectorAll('[data-ym]').forEach(function (el) {
                    el.addEventListener('click', function () {
                        input.value = el.dataset.ym;
                        syncLabel();
                        input.dispatchEvent(new Event('change', { bubbles: true }));
                        closePopover();
                    });
                });
                pop.querySelector('[data-action="now"]').addEventListener('click', function () {
                    input.value = today.getFullYear() + '-' + pad2(today.getMonth() + 1);
                    syncLabel();
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                    closePopover();
                });
                pop.querySelector('[data-action="clear"]').addEventListener('click', function () {
                    input.value = '';
                    syncLabel();
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                    closePopover();
                });

                positionPopover(pop, btn);
            }

            render();
        }

        function openTimePicker(input, btn, syncLabel) {
            if (activeAnchor === btn) { closePopover(); return; }
            const parts = (input.value || '07:00').split(':');
            let selH = pad2(parseInt(parts[0] || '7', 10));
            let selM = pad2(parseInt(parts[1] || '0', 10));

            const pop = createPopover(256);
            activeAnchor = btn;

            function render() {
                let html = '<div class="bg-[#121316] text-white px-4 py-3 flex items-center justify-between">'
                    + '<span class="text-xs font-black">Pilih Jam (24 Jam)</span>'
                    + '<span class="px-2.5 py-0.5 rounded-full bg-[#C8FF3E] text-[#121316] text-xs font-black gs-tabular">' + selH + ':' + selM + '</span>'
                    + '</div>';

                html += '<div class="p-3 grid grid-cols-2 gap-2">';
                html += '<div><div class="text-[10px] font-extrabold uppercase text-[#64748B] mb-1 text-center">Jam</div><div class="max-h-44 overflow-y-auto space-y-1 pr-1">';
                for (let h = 0; h < 24; h++) {
                    const hh = pad2(h);
                    const active = hh === selH;
                    html += '<button type="button" data-h="' + hh + '" class="w-full py-1.5 rounded-xl text-xs font-extrabold gs-tabular cursor-pointer '
                        + (active ? 'bg-[#0A74FF] text-white' : 'bg-[#F8FAFC] hover:bg-[#F1F5F9] text-[#121316]') + '">' + hh + '</button>';
                }
                html += '</div></div>';

                html += '<div><div class="text-[10px] font-extrabold uppercase text-[#64748B] mb-1 text-center">Menit</div><div class="max-h-44 overflow-y-auto space-y-1 pr-1">';
                for (let m = 0; m < 60; m += 5) {
                    const mm = pad2(m);
                    const active = mm === selM;
                    html += '<button type="button" data-m="' + mm + '" class="w-full py-1.5 rounded-xl text-xs font-extrabold gs-tabular cursor-pointer '
                        + (active ? 'bg-[#0A74FF] text-white' : 'bg-[#F8FAFC] hover:bg-[#F1F5F9] text-[#121316]') + '">' + mm + '</button>';
                }
                html += '</div></div></div>';

                html += '<div class="px-3 pb-3 pt-1 flex items-center justify-between gap-2">'
                    + '<button type="button" data-action="close" class="px-3 py-1.5 rounded-full bg-[#F1F5F9] hover:bg-[#E2E8F0] text-[#475569] text-[11px] font-bold cursor-pointer">Batal</button>'
                    + '<button type="button" data-action="apply" class="flex-1 py-1.5 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-[11px] font-extrabold cursor-pointer">Terapkan</button>'
                    + '</div>';

                pop.innerHTML = html;

                pop.querySelectorAll('[data-h]').forEach(function (el) {
                    el.addEventListener('click', function () { selH = el.dataset.h; render(); });
                });
                pop.querySelectorAll('[data-m]').forEach(function (el) {
                    el.addEventListener('click', function () { selM = el.dataset.m; render(); });
                });
                pop.querySelector('[data-action="close"]').addEventListener('click', closePopover);
                pop.querySelector('[data-action="apply"]').addEventListener('click', function () {
                    input.value = selH + ':' + selM;
                    syncLabel();
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                    closePopover();
                });

                positionPopover(pop, btn);
            }

            render();
        }

        function initializePickers() {
            document.querySelectorAll('input[type="date"], input[type="month"], input[type="time"]').forEach(function (input) {
            const wrapped = wrapInput(input);
            if (!wrapped) return;
            wrapped.btn.addEventListener('click', function (e) {
                e.stopPropagation();
                if (wrapped.type === 'date') openDatePicker(input, wrapped.btn, wrapped.syncLabel);
                else if (wrapped.type === 'month') openMonthPicker(input, wrapped.btn, wrapped.syncLabel);
                else if (wrapped.type === 'time') openTimePicker(input, wrapped.btn, wrapped.syncLabel);
            });
        });

        }
        initializePickers();
        document.addEventListener('gs:navigated', initializePickers);
        document.addEventListener('click', function () {
            closePopover();
            const notifMenu = document.getElementById('gs-notif-menu');
            if (notifMenu) notifMenu.classList.add('hidden');
        });
        window.addEventListener('resize', closePopover);
    })();
</script>
<x-ui.confirm-modal />
</body>
</html>
