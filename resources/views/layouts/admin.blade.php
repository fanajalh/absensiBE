<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Griyasoft System</title>
    <x-ui.head />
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
<body class="text-ink-950 antialiased">
@php
    $user = auth()->user();
    $isMentor = $user?->isMentor() ?? false;
    $initial = strtoupper(substr($user?->name ?? 'A', 0, 1));
    $studentCount = $isMentor
        ? \Illuminate\Support\Facades\Cache::remember('mentor:student_count:'.$user->id, 60, fn () => \App\Models\Student::query()->whereHas('mentor', fn ($q) => $q->where('user_id', $user->id)->orWhere('email', $user->email))->count())
        : \Illuminate\Support\Facades\Cache::remember(\App\Support\SecurityHelper::ADMIN_STUDENT_COUNT_CACHE, 60, fn () => \App\Models\Student::query()->count());

    $mentorMenuItems = [
        ['route' => 'mentor.dashboard', 'label' => 'Dashboard Mentor', 'icon' => 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z'],
        ['route' => 'mentor.students.index', 'label' => 'Siswa Bimbingan', 'badge' => $studentCount, 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
        ['route' => 'mentor.attendances.index', 'label' => 'Absensi Siswa', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
        ['route' => 'mentor.journals.index', 'label' => 'Jurnal Harian', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
    ];

    $coreItems = [
        ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z'],
        ['route' => 'admin.analytics', 'label' => 'Analitik Lengkap', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
        ['route' => 'admin.students.index', 'label' => 'Data Siswa PKL', 'badge' => $studentCount, 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
        ['route' => 'admin.attendances.index', 'label' => 'Rekap Absensi', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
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
                ['route' => 'admin.projects.index', 'label' => 'Data Proyek'],
                ['route' => 'admin.payments.index', 'label' => 'Pembayaran Siswa'],
                ['route' => 'admin.cashbooks.index', 'label' => 'Pembukuan Kas'],
            ],
        ],
        [
            'title' => 'Konten Website',
            'icon' => 'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2',
            'items' => [
                ['route' => 'admin.articles.index', 'label' => 'Berita'],
                ['route' => 'admin.products.index', 'label' => 'Produk'],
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
                ['route' => 'admin.users.index', 'label' => 'Manajemen User'],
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
                <div class="gs-sb-hide px-3 mb-2 text-[9.5px] font-bold tracking-[0.16em] text-white/40 uppercase">Panel Mentor</div>
                <nav class="space-y-1 mb-4">
                    @foreach ($mentorMenuItems as $item)
                        @php $active = request()->routeIs($item['route']); @endphp
                        <a href="{{ route($item['route']) }}" title="{{ $item['label'] }}"
                           class="gs-sb-item flex items-center justify-between px-4 py-2.5 rounded-full text-[13px] transition {{ $active ? 'bg-[#C8FF3E] text-[#121316] font-extrabold' : 'font-semibold text-white/75 hover:bg-[#23262E] hover:text-white' }}">
                            <span class="flex items-center gap-3">
                                <svg class="w-[18px] h-[18px] shrink-0 {{ $active ? 'text-[#121316]' : 'text-white/65' }}" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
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
                <div class="gs-sb-hide px-3 mb-2 text-[9.5px] font-bold tracking-[0.16em] text-white/40 uppercase">Menu Utama</div>
                <nav class="space-y-1 mb-4">
                    @foreach ($coreItems as $item)
                        @php $active = request()->routeIs($item['route']); @endphp
                        <a href="{{ route($item['route']) }}" title="{{ $item['label'] }}"
                           class="gs-sb-item flex items-center justify-between px-4 py-2.5 rounded-full text-[13px] transition {{ $active ? 'bg-[#C8FF3E] text-[#121316] font-extrabold' : 'font-semibold text-white/75 hover:bg-[#23262E] hover:text-white' }}">
                            <span class="flex items-center gap-3">
                                <svg class="w-[18px] h-[18px] shrink-0 {{ $active ? 'text-[#121316]' : 'text-white/65' }}" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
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
                <div class="gs-sb-hide px-3 mb-2 text-[9.5px] font-bold tracking-[0.16em] text-white/40 uppercase">Kelola Lainnya</div>
                <div class="space-y-1 mb-4">
                    @foreach ($dropdownGroups as $group)
                        @php
                            $groupActive = collect($group['items'])->contains(fn ($sub) => request()->routeIs($sub['route']));
                        @endphp
                        <details class="gs-sb-details group rounded-2xl {{ $groupActive ? 'bg-[#23262E]' : '' }}" {{ $groupActive ? 'open' : '' }}>
                            <summary title="{{ $group['title'] }}" class="list-none cursor-pointer flex items-center justify-between px-4 py-2 rounded-full text-[12.5px] transition {{ $groupActive ? 'font-extrabold text-[#C8FF3E]' : 'font-semibold text-white/75 hover:bg-[#23262E] hover:text-white' }}">
                                <span class="flex items-center gap-3">
                                    <svg class="w-[17px] h-[17px] shrink-0 {{ $groupActive ? 'text-[#C8FF3E]' : 'text-white/60' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $group['icon'] }}"/>
                                    </svg>
                                    <span class="gs-sb-hide">{{ $group['title'] }}</span>
                                </span>
                                <svg class="gs-sb-hide w-3.5 h-3.5 opacity-60 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </summary>
                            <div class="mt-0.5 space-y-0.5 px-3 pb-2">
                                @foreach ($group['items'] as $sub)
                                    @php $subActive = request()->routeIs($sub['route']); @endphp
                                    <a href="{{ route($sub['route']) }}"
                                       class="block px-3.5 py-1.5 rounded-full text-[12px] transition {{ $subActive ? 'font-extrabold bg-[#C8FF3E] text-[#121316]' : 'font-medium text-white/70 hover:text-white hover:bg-white/10' }}">
                                        {{ $sub['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        </details>
                    @endforeach
                </div>
            @endif

            {{-- ACCOUNT & LINKS --}}
            <div class="gs-sb-hide px-3 mb-2 text-[9.5px] font-bold tracking-[0.16em] text-white/40 uppercase">Akun</div>
            <nav class="space-y-1">
                <a href="{{ route('landing') }}" title="Lihat Website" class="gs-sb-item flex items-center gap-3 px-4 py-2 rounded-full text-[13px] font-semibold text-white/75 hover:bg-[#23262E] hover:text-white transition">
                    <svg class="w-[18px] h-[18px] shrink-0 text-white/60" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9"/></svg>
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
                    <a href="https://github.com/fanajalh/absensimobile/releases/latest/download/griyasoft-pkl.apk" download class="mt-2.5 block w-full text-center py-1.5 rounded-full bg-[#C8FF3E] hover:brightness-95 text-[#121316] text-[11px] font-extrabold transition">
                        Download APK
                    </a>
                </div>
            </div>
        </div>
    </aside>

    {{-- Main Workspace --}}
    <div class="gs-main print-full flex-1 ml-0 lg:ml-[280px] flex flex-col min-w-0">
        {{-- Top Search & User Bar --}}
        <header class="no-print sticky top-0 z-20 bg-[#F3F6FB]/95 backdrop-blur px-4 sm:px-6 lg:px-8 py-3.5 lg:py-4 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 flex-1 min-w-0 max-w-md">
                <button type="button" onclick="openMobileDrawer()" aria-label="Buka menu navigasi"
                        class="lg:hidden w-10 h-10 rounded-full bg-[#121316] text-[#C8FF3E] flex items-center justify-center shrink-0 cursor-pointer active:scale-95 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <form method="GET" action="{{ $isMentor ? route('mentor.students.index') : route('admin.students.index') }}" class="relative flex-1 min-w-0">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari siswa PKL atau sekolah..."
                           class="w-full pl-10 pr-4 sm:pr-14 py-2.5 rounded-full bg-white border border-slate-200/80 text-xs font-medium text-ink-950 placeholder:text-slate-400 focus:border-brand-500 outline-none">
                    <span class="hidden sm:inline-flex absolute right-3 top-1/2 -translate-y-1/2 items-center gap-0.5 px-2 py-0.5 rounded-md bg-slate-100 text-[10px] font-bold text-slate-500">
                        <x-ui.icon name="command" class="w-2.5 h-2.5" />
                        <span>F</span>
                    </span>
                </form>
            </div>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <a href="{{ $isMentor ? route('mentor.journals.index') : route('admin.analytics') }}" title="{{ $isMentor ? 'Jurnal Harian' : 'Analitik Lengkap' }}" class="hidden sm:flex w-10 h-10 rounded-full bg-white border border-slate-200/80 hover:border-brand-300 items-center justify-center text-ink-700 transition">
                    <x-ui.icon name="mail" class="w-4 h-4" />
                </a>
                <a href="{{ $isMentor ? route('mentor.attendances.index') : route('admin.attendances.index') }}" title="Absensi Hari Ini" class="w-10 h-10 rounded-full bg-white border border-slate-200/80 hover:border-brand-300 flex items-center justify-center text-ink-700 transition">
                    <x-ui.icon name="bell" class="w-4 h-4" />
                </a>
                <div class="flex items-center gap-2.5 pl-1 sm:pl-2">
                    <div class="w-10 h-10 rounded-full bg-brand-600 text-white font-bold flex items-center justify-center text-sm shrink-0">
                        {{ $initial }}
                    </div>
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

        document.querySelectorAll('select').forEach(enhanceSelect);
        document.addEventListener('click', closeMenu);
        window.addEventListener('resize', closeMenu);
        window.addEventListener('scroll', function (e) {
            if (activeMenu && (e.target === activeMenu || activeMenu.contains(e.target))) return;
            closeMenu();
        }, true);
    })();
</script>
</body>
</html>
