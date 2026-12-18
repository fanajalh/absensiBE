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
    </style>
</head>
<body class="text-ink-950 antialiased">
@php
    $user = auth()->user();
    $initial = strtoupper(substr($user?->name ?? 'A', 0, 1));
    $studentCount = \App\Models\Student::query()->count();

    $menuItems = [
        ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z'],
        ['route' => 'admin.students.index', 'label' => 'Data Siswa PKL', 'badge' => $studentCount, 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
        ['route' => 'admin.students.recap', 'label' => 'Rekap Peserta', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
        ['route' => 'admin.attendances.index', 'label' => 'Rekap Absensi', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
        ['route' => 'admin.mentors.index', 'label' => 'Kelola Mentor', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197'],
        ['route' => 'admin.schools.index', 'label' => 'Kelola Sekolah', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5'],
        ['route' => 'admin.majors.index', 'label' => 'Program Keahlian', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
        ['route' => 'admin.alumni.index', 'label' => 'Data Alumni', 'icon' => 'M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z'],
    ];

    $cmsItems = [
        ['route' => 'admin.articles.index', 'label' => 'Kelola Berita', 'icon' => 'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2'],
        ['route' => 'admin.products.index', 'label' => 'Kelola Produk', 'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
        ['route' => 'admin.galleries.index', 'label' => 'Kelola Galeri', 'icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
        ['route' => 'admin.testimonials.index', 'label' => 'Kelola Testimoni', 'icon' => 'M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z'],
        ['route' => 'admin.messages.index', 'label' => 'Pesan Masuk', 'icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
    ];

    $opsItems = [
        ['route' => 'admin.projects.index', 'label' => 'Data Proyek', 'icon' => 'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z'],
        ['route' => 'admin.payments.index', 'label' => 'Pembayaran Siswa', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2'],
        ['route' => 'admin.cashbooks.index', 'label' => 'Pembukuan Kas', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1'],
    ];

    $generalItems = [
        ['route' => 'admin.work-schedules.index', 'label' => 'Jam Kerja & GPS', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['route' => 'admin.users.index', 'label' => 'Manajemen User', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
    ];
@endphp

<div class="min-h-screen flex bg-[#F4F6FA]">
    {{-- Light Clean Sidebar (Donezo 1:1 in Griyasoft Blue) --}}
    <aside class="no-print fixed inset-y-0 left-0 z-30 w-[264px] bg-[#F8F9FC] border-r border-slate-200/70 flex flex-col">
        <div class="shrink-0 px-6 pt-5 pb-4">
            {{-- Brand --}}
            <a href="{{ route('landing') }}" class="flex items-center gap-2.5 group">
                <div class="w-9 h-9 rounded-full bg-brand-600 text-white flex items-center justify-center font-extrabold text-sm shadow-sm shadow-brand-600/30">
                    G
                </div>
                <span class="font-extrabold text-lg text-ink-950 tracking-tight group-hover:text-brand-600 transition">Griyasoft</span>
            </a>
        </div>

        <div class="flex-1 min-h-0 overflow-y-auto px-0 pb-4">
            {{-- MENU --}}
            <div class="px-6 mb-1.5 text-[10px] font-bold tracking-[0.16em] text-slate-400 uppercase">Menu</div>
            <nav class="space-y-0.5 mb-4">
                @foreach ($menuItems as $item)
                    @php $active = request()->routeIs($item['route']); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="relative flex items-center justify-between px-6 py-2 text-[13.5px] transition {{ $active ? 'font-bold text-ink-950' : 'font-medium text-ink-500 hover:text-ink-950' }}">
                        @if ($active)
                            <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1.5 h-6 rounded-r-full bg-brand-600"></span>
                        @endif
                        <span class="flex items-center gap-3">
                            <svg class="w-[18px] h-[18px] shrink-0 {{ $active ? 'text-brand-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                            </svg>
                            {{ $item['label'] }}
                        </span>
                        @if (!empty($item['badge']))
                            <span class="px-2 py-0.5 rounded-md bg-ink-950 text-white text-[10px] font-bold gs-tabular">{{ $item['badge'] }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>

            {{-- KONTEN & WEBSITE --}}
            <div class="px-6 mb-1.5 text-[10px] font-bold tracking-[0.16em] text-slate-400 uppercase">Konten & Website</div>
            <nav class="space-y-0.5 mb-4">
                @foreach ($cmsItems as $item)
                    @php $active = request()->routeIs($item['route']); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="relative flex items-center gap-3 px-6 py-2 text-[13px] transition {{ $active ? 'font-bold text-ink-950' : 'font-medium text-ink-500 hover:text-ink-950' }}">
                        @if ($active)
                            <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1.5 h-6 rounded-r-full bg-brand-600"></span>
                        @endif
                        <svg class="w-[17px] h-[17px] shrink-0 {{ $active ? 'text-brand-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                        </svg>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            {{-- OPERASIONAL & KAS --}}
            <div class="px-6 mb-1.5 text-[10px] font-bold tracking-[0.16em] text-slate-400 uppercase">Operasional & Kas</div>
            <nav class="space-y-0.5 mb-4">
                @foreach ($opsItems as $item)
                    @php $active = request()->routeIs($item['route']); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="relative flex items-center gap-3 px-6 py-2 text-[13px] transition {{ $active ? 'font-bold text-ink-950' : 'font-medium text-ink-500 hover:text-ink-950' }}">
                        @if ($active)
                            <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1.5 h-6 rounded-r-full bg-brand-600"></span>
                        @endif
                        <svg class="w-[17px] h-[17px] shrink-0 {{ $active ? 'text-brand-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                        </svg>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            {{-- GENERAL --}}
            <div class="px-6 mb-1.5 text-[10px] font-bold tracking-[0.16em] text-slate-400 uppercase">General</div>
            <nav class="space-y-0.5">
                @foreach ($generalItems as $item)
                    @php $active = request()->routeIs($item['route']); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="relative flex items-center gap-3 px-6 py-2 text-[13.5px] transition {{ $active ? 'font-bold text-ink-950' : 'font-medium text-ink-500 hover:text-ink-950' }}">
                        @if ($active)
                            <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1.5 h-6 rounded-r-full bg-brand-600"></span>
                        @endif
                        <svg class="w-[18px] h-[18px] shrink-0 {{ $active ? 'text-brand-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                        </svg>
                        {{ $item['label'] }}
                    </a>
                @endforeach

                <a href="{{ route('landing') }}" class="flex items-center gap-3 px-6 py-2 text-[13.5px] font-medium text-ink-500 hover:text-ink-950 transition">
                    <svg class="w-[18px] h-[18px] shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9"/></svg>
                    Lihat Website
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-6 py-2 text-[13.5px] font-medium text-ink-500 hover:text-rose-600 transition">
                        <svg class="w-[18px] h-[18px] shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Logout
                    </button>
                </form>
            </nav>

            {{-- Bottom Mobile App Card (Compact inside scroll area so menu never feels cramped) --}}
            <div class="px-4 pt-5">
                <div class="relative overflow-hidden rounded-[18px] bg-gradient-to-br from-[#071428] via-[#0E2854] to-[#1D5EFF] p-3.5 text-white">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-full bg-white/15 flex items-center justify-center text-xs font-extrabold shrink-0">G</div>
                        <div class="min-w-0">
                            <div class="text-xs font-bold leading-tight">Mobile App PKL</div>
                            <p class="text-[10px] text-brand-100 truncate">Absensi GPS & Kamera</p>
                        </div>
                    </div>
                    <a href="https://github.com/fanajalh/absensimobile/releases/latest/download/griyasoft-pkl.apk" download class="mt-2.5 block w-full text-center py-1.5 rounded-full bg-brand-600 hover:bg-brand-500 border border-white/15 text-[11px] font-semibold transition">
                        Download APK
                    </a>
                </div>
            </div>
        </div>
    </aside>

    {{-- Main Workspace --}}
    <div class="print-full flex-1 ml-[264px] flex flex-col min-w-0">
        {{-- Top Search & User Bar (Donezo 1:1) --}}
        <header class="no-print sticky top-0 z-20 bg-[#F4F6FA]/90 backdrop-blur px-6 sm:px-8 py-4 flex items-center justify-between gap-4">
            <form method="GET" action="{{ route('admin.students.index') }}" class="relative w-full max-w-sm">
                <svg class="w-4 h-4 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari siswa PKL atau sekolah..."
                       class="w-full pl-10 pr-14 py-2.5 rounded-full bg-white border border-slate-200/80 text-xs font-medium text-ink-950 placeholder:text-slate-400 focus:border-brand-500 outline-none shadow-sm">
                <span class="absolute right-3 top-1/2 -translate-y-1/2 px-2 py-0.5 rounded-md bg-slate-100 text-[10px] font-bold text-slate-500">⌘ F</span>
            </form>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.students.recap') }}" title="Rekap Peserta" class="w-10 h-10 rounded-full bg-white border border-slate-200/80 hover:border-brand-300 flex items-center justify-center text-ink-700 shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </a>
                <a href="{{ route('admin.attendances.index') }}" title="Absensi Hari Ini" class="w-10 h-10 rounded-full bg-white border border-slate-200/80 hover:border-brand-300 flex items-center justify-center text-ink-700 shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                </a>
                <div class="flex items-center gap-2.5 pl-2">
                    <div class="w-10 h-10 rounded-full bg-brand-600 text-white font-bold flex items-center justify-center text-sm shadow-sm">
                        {{ $initial }}
                    </div>
                    <div class="hidden sm:block leading-tight">
                        <div class="text-xs font-bold text-ink-950">{{ $user?->name ?? 'Admin Griyasoft' }}</div>
                        <div class="text-[11px] text-ink-500">{{ $user?->email ?? 'admin@griyasoft.id' }}</div>
                    </div>
                </div>
            </div>
        </header>

        {{-- Alerts & Content --}}
        <main class="px-6 sm:px-8 pb-8 space-y-5">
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
</body>
</html>
