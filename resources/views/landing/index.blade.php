<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Griyasoft | Membangun Talenta Masa Depan Digital</title>
    <x-ui.head />
    <style>
        html {
            scroll-behavior: smooth;
            scroll-padding-top: 5.5rem;
        }
        body { background-color: #FFFFFF; }
        .ag-surface { background-color: #F2F6FC; }
        .ag-hero-bg {
            background:
                linear-gradient(120deg, rgba(7, 23, 48, 0.88) 0%, rgba(13, 42, 88, 0.72) 52%, rgba(20, 68, 150, 0.78) 100%),
                url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1800&q=80') center/cover no-repeat;
        }
        .ag-cta-bg {
            background:
                linear-gradient(180deg, rgba(7, 23, 48, 0.72) 0%, rgba(7, 23, 48, 0.85) 100%),
                url('https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
        }
        .gs-reveal {
            opacity: 0;
            transform: translateY(26px) scale(0.985);
            transition: opacity 0.62s cubic-bezier(0.22, 1, 0.36, 1), transform 0.62s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
        }
        .gs-reveal[data-reveal-dir="up"] {
            transform: translateY(-26px) scale(0.985);
        }
        .gs-reveal.is-visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .gs-reveal {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }
    </style>
</head>
<body id="gs-site-no-shadows" class="bg-white text-ink-950 antialiased selection:bg-brand-100 selection:text-brand-900">
<div id="gs-scroll-progress" class="fixed top-0 left-0 h-[3px] bg-[#C8FF3E] z-[60] transition-[width] duration-75" style="width: 0%;"></div>

{{-- =====================================================================
     FLOATING FIXED PILL NAVBAR (FOLLOWS SCROLL + AUTO ACTIVE STATE)
====================================================================== --}}
<header id="floating-navbar" class="fixed top-6 left-0 right-0 z-50 pointer-events-none transition-all duration-300">
    <div class="w-full max-w-[1460px] mx-auto px-6 sm:px-10 flex items-center justify-between gap-3">
        {{-- Brand Pill --}}
        <a href="#home" class="pointer-events-auto h-12 inline-flex items-center gap-2.5 bg-white border border-[#E2E8F0] text-[#121316] pl-2.5 pr-4 rounded-full shrink-0 whitespace-nowrap transition hover:border-[#0A74FF]">
            <span class="w-7 h-7 rounded-full bg-white p-0.5 flex items-center justify-center overflow-hidden">
                <img src="{{ asset('images/logo-icon.png') }}" alt="Griyasoft" class="w-full h-full object-contain">
            </span>
            <span class="font-extrabold text-sm tracking-tight">Griyasoft</span>
        </a>

        {{-- Center Nav Pill --}}
        <nav class="pointer-events-auto hidden lg:flex items-center gap-1 h-12 bg-white border border-[#E2E8F0] text-[#121316] px-2 rounded-full text-[13px] font-semibold whitespace-nowrap">
            <a href="#home" data-nav="home" class="nav-pill-link px-3.5 py-1.5 rounded-full bg-[#C8FF3E] text-[#121316] font-bold transition">Home</a>
            <a href="#tentang" data-nav="tentang" class="nav-pill-link px-3.5 py-1.5 rounded-full hover:bg-[#F1F5F9] transition">Tentang</a>
            <a href="#alur" data-nav="alur" class="nav-pill-link px-3.5 py-1.5 rounded-full hover:bg-[#F1F5F9] transition">Program PKL</a>
            <a href="#why" data-nav="why" class="nav-pill-link px-3.5 py-1.5 rounded-full hover:bg-[#F1F5F9] transition">Keunggulan</a>
            @if (isset($dbProducts) && $dbProducts->isNotEmpty())
                <a href="#produk" data-nav="produk" class="nav-pill-link px-3.5 py-1.5 rounded-full hover:bg-[#F1F5F9] transition">Produk</a>
            @endif
            <a href="#download" data-nav="download" class="nav-pill-link px-3.5 py-1.5 rounded-full hover:bg-[#F1F5F9] transition">Download APK</a>
            @if (isset($dbArticles) && $dbArticles->isNotEmpty())
                <a href="#berita" data-nav="berita" class="nav-pill-link px-3.5 py-1.5 rounded-full hover:bg-[#F1F5F9] transition">Berita</a>
            @endif
            <a href="#kontak" class="ml-1 inline-flex items-center gap-2 bg-[#121316] hover:bg-[#0A74FF] text-white pl-3.5 pr-1.5 py-1 rounded-full transition">
                <span class="text-[11px] font-bold">Kontak</span>
                <span class="w-6 h-6 rounded-full bg-[#C8FF3E] text-[#121316] flex items-center justify-center">
                    <x-ui.icon name="arrow-right" class="w-3 h-3" strokeWidth="2.4" />
                </span>
            </a>
        </nav>

        {{-- Right Auth Pill + Mobile Menu Toggle --}}
        <div class="pointer-events-auto flex items-center gap-2 shrink-0">
            @auth
                @php
                    $landingDash = match (true) {
                        auth()->user()->isMentor() => route('mentor.dashboard'),
                        auth()->user()->isStudent() => route('student.dashboard'),
                        default => route('admin.dashboard'),
                    };
                @endphp
                <a href="{{ $landingDash }}" class="h-12 inline-flex items-center gap-2 bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] px-4 sm:px-5 rounded-full text-xs font-extrabold whitespace-nowrap transition">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="h-12 inline-flex items-center gap-2 bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] px-4 sm:px-5 rounded-full text-xs font-extrabold whitespace-nowrap transition">
                    Login
                </a>
            @endauth
            <button type="button" id="landingMobileMenuBtn" aria-label="Buka menu navigasi" aria-expanded="false"
                    class="lg:hidden w-11 h-11 rounded-full bg-white border border-[#E2E8F0] text-[#121316] flex items-center justify-center cursor-pointer transition hover:border-[#0A74FF]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Dropdown Navigation (< lg) --}}
    <div id="landingMobileMenu" class="hidden lg:hidden pointer-events-auto max-w-[1460px] mx-auto px-6 sm:px-10 mt-2.5">
        <nav class="bg-white border border-[#E2E8F0] rounded-3xl p-3 shadow-lg grid grid-cols-2 gap-1.5 text-xs font-bold text-[#334155]">
            <a href="#home" class="landing-mob-link px-3.5 py-2.5 rounded-2xl hover:bg-[#EAF2FF] hover:text-[#0A74FF] transition">Home</a>
            <a href="#tentang" class="landing-mob-link px-3.5 py-2.5 rounded-2xl hover:bg-[#EAF2FF] hover:text-[#0A74FF] transition">Tentang</a>
            <a href="#alur" class="landing-mob-link px-3.5 py-2.5 rounded-2xl hover:bg-[#EAF2FF] hover:text-[#0A74FF] transition">Program PKL</a>
            <a href="#why" class="landing-mob-link px-3.5 py-2.5 rounded-2xl hover:bg-[#EAF2FF] hover:text-[#0A74FF] transition">Keunggulan</a>
            @if (isset($dbProducts) && $dbProducts->isNotEmpty())
                <a href="#produk" class="landing-mob-link px-3.5 py-2.5 rounded-2xl hover:bg-[#EAF2FF] hover:text-[#0A74FF] transition">Produk</a>
            @endif
            <a href="#download" class="landing-mob-link px-3.5 py-2.5 rounded-2xl bg-[#C8FF3E] text-[#121316] transition">Download APK</a>
            @if (isset($dbArticles) && $dbArticles->isNotEmpty())
                <a href="#berita" class="landing-mob-link px-3.5 py-2.5 rounded-2xl hover:bg-[#EAF2FF] hover:text-[#0A74FF] transition">Berita</a>
            @endif
            <a href="#kontak" class="landing-mob-link px-3.5 py-2.5 rounded-2xl bg-[#121316] text-white text-center transition">Kontak</a>
        </nav>
    </div>
</header>
<script>
    (function () {
        const btn = document.getElementById('landingMobileMenuBtn');
        const menu = document.getElementById('landingMobileMenu');
        if (!btn || !menu) return;
        btn.addEventListener('click', function () {
            const isHidden = menu.classList.toggle('hidden');
            btn.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
        });
        menu.querySelectorAll('.landing-mob-link').forEach(link => {
            link.addEventListener('click', function () {
                menu.classList.add('hidden');
                btn.setAttribute('aria-expanded', 'false');
            });
        });
    })();
</script>

{{-- =====================================================================
     1. HERO FRAME (1:1 AGRONE — HEADLINE, FLOATING BLUE CARD, 2 BOTTOM CARDS)
====================================================================== --}}
<section id="home" class="min-h-screen w-full max-w-[1520px] mx-auto px-3 sm:px-4 py-3 flex flex-col">
    <div class="ag-hero-bg relative flex-1 rounded-[28px] sm:rounded-[34px] overflow-hidden text-white pt-20 sm:pt-24 px-5 sm:px-8 lg:px-10 pb-5 sm:pb-8 flex flex-col justify-between">

        {{-- Middle: Editorial Headline Left + Floating Blue Rating/Stats Card Right --}}
        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center my-auto pt-8 sm:pt-12 pb-6">
            <div class="lg:col-span-8">
                <h1 class="text-4xl sm:text-5xl lg:text-[3.85rem] font-medium leading-[1.08] gs-display text-white">
                    Membangun Talenta<br>
                    <span class="inline-flex items-center gap-3">
                        Masa Depan <span class="text-[#C8FF3E]">Digital</span>
                        <span class="hidden sm:inline-flex w-10 h-10 rounded-full bg-[#C8FF3E] items-center justify-center text-[#121316]">
                            <x-ui.icon name="sun-burst" class="w-5 h-5" strokeWidth="2.2" />
                        </span>
                    </span>
                </h1>
                <div class="mt-7 flex flex-wrap items-center gap-3">
                    @if ($apkUrl)
                        <a href="{{ $apkUrl }}" download class="inline-flex items-center gap-2.5 bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] px-5 py-2.5 rounded-full text-xs font-extrabold transition">
                            <x-ui.icon name="download" class="w-4 h-4" strokeWidth="2.4" />
                            <span>Download APK Android</span>
                            @if(!empty($apkMeta['version']))
                                <span class="px-2 py-0.5 rounded-full bg-[#121316] text-[#C8FF3E] text-[10px] font-extrabold">v{{ $apkMeta['version'] }}</span>
                            @endif
                        </a>
                    @else
                        <span class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-white/30 text-white/75 text-xs font-bold">APK belum tersedia</span>
                    @endif
                    <a href="#alur" class="inline-flex items-center gap-2.5 bg-[#121316] hover:bg-[#0A74FF] text-white px-5 py-2.5 rounded-full text-xs font-bold transition">
                        <span>Gabung Program PKL</span>
                        <x-ui.icon name="arrow-right" class="w-3.5 h-3.5 text-[#C8FF3E]" />
                    </a>
                </div>
            </div>

            {{-- Floating Blue Accent Card --}}
            <div class="lg:col-span-4 lg:justify-self-end w-full max-w-[245px]">
                <div class="rounded-[24px] bg-[#0A74FF] p-5 text-white border-2 border-[#C8FF3E] flex flex-col justify-between min-h-[200px]">
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="text-3xl font-extrabold gs-tabular">4.9</span>
                            <x-ui.icon name="star" class="w-5 h-5 text-[#C8FF3E]" />
                        </div>
                        <p class="text-[11px] text-[#EAF2FF] font-semibold mt-1 leading-snug">
                            {{ max($stats['students'], 53) }}+ Siswa PKL & {{ max($stats['schools'], 10) }} SMK Partner
                        </p>
                        <div class="mt-3.5 flex -space-x-2">
                            <img src="{{ asset('images/avatars/female_1.svg') }}" alt="Siswa 1" class="w-8 h-8 rounded-full bg-white ring-2 ring-[#C8FF3E] object-cover">
                            <img src="{{ asset('images/avatars/male_1.svg') }}" alt="Siswa 2" class="w-8 h-8 rounded-full bg-[#EAF2FF] ring-2 ring-[#C8FF3E] object-cover">
                            <img src="{{ asset('images/avatars/female_2.svg') }}" alt="Siswa 3" class="w-8 h-8 rounded-full bg-white ring-2 ring-[#C8FF3E] object-cover">
                        </div>
                    </div>
                    <div class="mt-4 flex items-center justify-between">
                        <span class="text-[11px] font-bold text-[#C8FF3E]">Talent Hub PKL</span>
                        <x-ui.icon-arrow variant="dark" href="#tentang" />
                    </div>
                </div>
            </div>
        </div>

        {{-- Bottom Row: 2 Symmetric Floating White Bento Cards inside Hero --}}
        <div class="relative z-10 grid grid-cols-1 md:grid-cols-2 gap-4">
            {{-- Left Floating Card --}}
            <div class="bg-white rounded-[24px] p-4 sm:p-5 text-[#121316] flex items-center gap-4">
                <img src="https://images.unsplash.com/photo-1551650975-87deedd944c3?auto=format&fit=crop&w=400&q=80"
                     alt="Absensi Mobile"
                     class="w-28 sm:w-36 h-24 sm:h-28 rounded-2xl object-cover shrink-0">
                <div class="min-w-0">
                    <h3 class="text-base font-extrabold text-[#121316] gs-display">Absensi PKL Mobile</h3>
                    <p class="text-xs text-[#475569] mt-1 line-clamp-2 max-w-xs">
                        Validasi lokasi GPS radius kantor &amp; kamera in-app langsung dari Android.
                    </p>
                    <div class="mt-3 flex items-center gap-2">
                        <a href="#download" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-[11px] font-extrabold transition">
                            <x-ui.icon name="download" class="w-3.5 h-3.5" strokeWidth="2.4" />
                            <span>Download APK</span>
                        </a>
                        <x-ui.icon-arrow variant="brand" href="#download" class="!w-7 !h-7" />
                    </div>
                </div>
            </div>

            {{-- Right Floating Card --}}
            <div class="bg-white rounded-[24px] p-4 sm:p-5 text-[#121316] flex items-center justify-between gap-4">
                <div class="min-w-0">
                    <h3 class="text-base font-extrabold text-ink-950 gs-display">Griyasoft System V2</h3>
                    <p class="text-xs text-ink-500 mt-1 max-w-xs">Panel admin terpusat untuk approval siswa, mentor, rekap absensi, & laporan PDF/CSV.</p>
                    <div class="mt-3 flex items-center gap-2">
                        <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-1.5 rounded-full bg-ink-950 hover:bg-brand-600 text-white text-[11px] font-semibold transition">
                            Buka Portal
                        </a>
                        <x-ui.icon-arrow variant="dark" :href="route('login')" class="!w-7 !h-7" />
                    </div>
                </div>
                <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=400&q=80"
                     alt="Dashboard Griyasoft"
                     class="w-28 sm:w-36 h-24 sm:h-28 rounded-2xl object-cover shrink-0">
            </div>
        </div>
    </div>
</section>

{{-- =====================================================================
     2. EDITORIAL INTRO + 3-COLUMN VISUAL SHOWCASE (1:1 AGRONE SECTION 2)
====================================================================== --}}
<section id="tentang" class="min-h-screen w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-16 flex flex-col justify-center gap-12">
    {{-- Top Staggered Headline + Right Pill --}}
    <div class="flex flex-col md:flex-row md:items-start justify-between gap-6">
        <h2 class="text-3xl sm:text-4xl lg:text-[2.85rem] font-semibold text-ink-950 leading-[1.15] gs-display max-w-3xl">
            <span class="inline-flex items-center gap-2 align-middle mr-1">
                <span class="w-8 h-8 rounded-full bg-brand-600 text-white inline-flex items-center justify-center text-xs font-bold">G</span>
            </span>
            Ekosistem Digital<br>
            <span class="md:ml-10">untuk mencetak talenta</span>
            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-[#C8FF3E] text-[#121316] align-middle mx-1">
                <x-ui.icon name="sparkle" class="w-3.5 h-3.5" />
            </span><br>
            <span class="md:ml-24">siap industri tanpa batas</span>
        </h2>
        <a href="#alur" class="self-start inline-flex items-center gap-1.5 px-5 py-2 rounded-full border border-slate-300 hover:border-brand-600 hover:text-brand-600 text-xs font-semibold text-ink-700 transition">
            <span>Program PKL</span>
            <x-ui.icon name="arrow-right" class="w-3.5 h-3.5" />
        </a>
    </div>

    {{-- 4-Column Row: Text + Arrows on Left, 3 Tall Visual Cards on Right --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        <div class="lg:col-span-3 flex flex-col justify-between gap-6">
            <div>
                <p class="text-xs sm:text-sm text-ink-500 leading-relaxed">
                    Griyasoft menggabungkan Software House, Production House, dan Talent Hub dalam satu ekosistem terintegrasi. Saat ini mengelola
                    <strong class="text-ink-950">{{ $stats['students'] }} siswa PKL</strong>,
                    <strong class="text-ink-950">{{ $stats['mentors'] }} mentor</strong>, dan
                    <strong class="text-ink-950">{{ $stats['schools'] }} sekolah partner</strong>.
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="#ekosistem-cards" aria-label="Sebelumnya" class="w-9 h-9 rounded-full border border-slate-200 hover:border-brand-500 flex items-center justify-center text-ink-700 transition">
                    <x-ui.icon name="arrow-left" class="w-4 h-4" />
                </a>
                <a href="#alur" aria-label="Berikutnya" class="w-9 h-9 rounded-full border border-slate-200 hover:border-brand-500 flex items-center justify-center text-ink-700 transition">
                    <x-ui.icon name="arrow-right" class="w-4 h-4" />
                </a>
            </div>
        </div>

        <div id="ekosistem-cards" class="lg:col-span-9 grid grid-cols-1 sm:grid-cols-3 gap-4">
            @php
                $pillars = [
                    ['title' => 'Software House', 'sub' => 'Web, Mobile Flutter & API', 'img' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=600&q=80'],
                    ['title' => 'Production House', 'sub' => 'UI/UX & Konten Digital', 'img' => 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=600&q=80'],
                    ['title' => 'Talent Hub PKL', 'sub' => 'Mentoring & Sertifikasi', 'img' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=600&q=80'],
                ];
            @endphp
            @foreach ($pillars as $p)
                <div class="group">
                    <div class="overflow-hidden rounded-[22px] aspect-[4/4.6] bg-surface-soft">
                        <img src="{{ $p['img'] }}" alt="{{ $p['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <div class="mt-3 flex items-center justify-between">
                        <div>
                            <div class="text-sm font-bold text-ink-950">{{ $p['title'] }}</div>
                            <div class="text-[11px] text-ink-500">{{ $p['sub'] }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- =====================================================================
     3. CENTERED HEADLINE + INTERACTIVE SPLIT FEATURE TABS (1:1 AGRONE SECTION 3)
====================================================================== --}}
<section id="alur" class="min-h-screen w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-16 flex flex-col justify-center gap-12">
    <h2 class="text-center text-3xl sm:text-4xl lg:text-[2.85rem] font-semibold text-ink-950 leading-[1.15] gs-display max-w-2xl mx-auto">
        <span class="inline-flex align-middle text-brand-600 mr-1">
            <x-ui.icon name="sparkle" class="w-6 h-6" />
        </span>
        Alur Program PKL<br>
        terstruktur menuju
        <span class="inline-block w-12 h-5 rounded-full bg-[#C8FF3E] align-middle mx-1"></span><br>
        kompetensi industri
    </h2>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        {{-- Left Interactive Vertical Tab List --}}
        <div class="lg:col-span-5 space-y-2" id="workflow-tabs">
            @php
                $workflowSteps = [
                    ['num' => '01', 'title' => '01. Registration & Pengajuan Sekolah', 'desc' => 'Sekolah atau siswa mendaftarkan data diri, jurusan, periode PKL, dan kebutuhan mentor melalui sistem Griyasoft.', 'img' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=900&q=80'],
                    ['num' => '02', 'title' => '02. Selection & Penempatan Mentor', 'desc' => 'Admin memverifikasi pendaftaran, menyetujui akun siswa, dan menetapkan mentor pembimbing sesuai kompetensi.', 'img' => 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=900&q=80'],
                    ['num' => '03', 'title' => '03. Execution & Absensi GPS Harian', 'desc' => 'Siswa aktif mengerjakan proyek nyata sembari mencatat kehadiran harian via aplikasi Flutter (GPS + Kamera).', 'img' => 'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?auto=format&fit=crop&w=900&q=80'],
                    ['num' => '04', 'title' => '04. Evaluation & Certification', 'desc' => 'Rekap kehadiran otomatis diekspor ke PDF/Excel beserta penilaian proyek dan sertifikat kelulusan PKL.', 'img' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=900&q=80'],
                ];
            @endphp
            @foreach ($workflowSteps as $idx => $st)
                <button type="button"
                        data-step-idx="{{ $idx }}"
                        data-step-img="{{ $st['img'] }}"
                        data-step-title="{{ $st['title'] }}"
                        onclick="selectWorkflowStep(this)"
                        class="workflow-tab w-full text-left pl-4 pr-3 py-3 border-l-2 transition {{ $idx === 0 ? 'border-ink-950 text-ink-950' : 'border-slate-200 text-ink-500 hover:text-ink-950' }}">
                    <div class="text-sm font-bold">{{ $st['title'] }}</div>
                    <p class="workflow-desc mt-1.5 text-xs text-ink-500 leading-relaxed {{ $idx === 0 ? '' : 'hidden' }}">
                        {{ $st['desc'] }}
                    </p>
                </button>
            @endforeach
        </div>

        {{-- Right Soft-Blue Showcase Card --}}
        <div class="lg:col-span-7">
            <div class="ag-surface rounded-[28px] p-4 sm:p-6">
                <div class="overflow-hidden rounded-[22px] aspect-[16/10] bg-white">
                    <img id="workflow-preview-img"
                         src="{{ $workflowSteps[0]['img'] }}"
                         alt="Alur PKL Griyasoft"
                         class="w-full h-full object-cover transition duration-300">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =====================================================================
     4. SPLIT RELIABILITY SECTION (1:1 AGRONE SECTION 4)
====================================================================== --}}
<section class="min-h-screen w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-16 flex items-center">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center w-full">
        {{-- Left Tall Rounded Image --}}
        <div class="lg:col-span-5">
            <div class="overflow-hidden rounded-[28px] aspect-[4/4.3] bg-surface-soft shadow-sm">
                <img src="https://images.unsplash.com/photo-1531403009284-440f080d1e12?auto=format&fit=crop&w=900&q=80"
                     alt="Kualitas Industri Griyasoft"
                     class="w-full h-full object-cover">
            </div>
        </div>

        {{-- Right Editorial Copy + 2 Mini Feature Columns --}}
        <div class="lg:col-span-7 lg:pl-6">
            <span class="inline-block px-3 py-1 rounded-full bg-[#C8FF3E] text-[11px] font-extrabold text-[#121316] mb-4">
                Teruji Industri
            </span>
            <h2 class="text-3xl sm:text-4xl font-semibold text-ink-950 leading-[1.15] gs-display">
                Dirancang untuk disiplin<br>dan kesiapan kerja nyata
            </h2>
            <p class="mt-4 text-sm text-ink-500 leading-relaxed max-w-lg">
                Setiap peserta PKL dibekali alur kerja profesional: manajemen tugas harian, code review bersama mentor, hingga absensi digital berbasis lokasi GPS yang transparan bagi pihak sekolah.
            </p>

            <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-6 pt-6 border-t border-slate-100">
                <div>
                    <div class="w-8 h-8 rounded-lg bg-brand-600 text-white flex items-center justify-center mb-3">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-ink-950">Geofencing Akurat</h3>
                    <p class="mt-1 text-xs text-ink-500 leading-relaxed">Validasi radius kantor dan verifikasi kamera langsung dari server Laravel Sanctum.</p>
                </div>

                <div>
                    <div class="w-8 h-8 rounded-lg bg-brand-600 text-white flex items-center justify-center mb-3">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-ink-950">Monitoring Real-Time</h3>
                    <p class="mt-1 text-xs text-ink-500 leading-relaxed">Admin dan mentor memantau status kehadiran harian serta laporan ekspor CSV/PDF kapan saja.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =====================================================================
     5. "WHY GRIYASOFT?" SOFT CONTAINER + ACCORDION + FULL BANNER (1:1 AGRONE SECTION 5)
====================================================================== --}}
<section id="why" class="min-h-screen w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-16 flex flex-col justify-center">
    {{-- Heading Peeking Above Container --}}
    <h2 class="text-center text-4xl sm:text-5xl font-semibold text-ink-950 gs-display -mb-4 relative z-0">
        Why Griyasoft?
    </h2>

    {{-- Large Soft-Blue Rounded Container --}}
    <div class="ag-surface rounded-[32px] p-4 sm:p-6 lg:p-8 relative z-10 space-y-5">
        {{-- Interactive White Accordion Card --}}
        <div class="bg-white rounded-[24px] divide-y divide-slate-100 overflow-hidden shadow-sm">
            @php
                $reasons = [
                    ['title' => 'Integrasi Absensi Mobile & Web Admin', 'desc' => 'Data kehadiran siswa dari aplikasi Flutter langsung tersinkronisasi ke Dashboard Admin lengkap dengan foto selfie dan jarak GPS.', 'img' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=500&q=80'],
                    ['title' => 'Kurikulum Berbasis Proyek Produksi', 'desc' => 'Peserta tidak hanya belajar teori, tetapi ikut membangun fitur nyata bersama tim Software House dan Production House.', 'img' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=500&q=80'],
                    ['title' => 'Pendampingan Mentor Berpengalaman', 'desc' => 'Setiap siswa dipasangkan dengan mentor aktif yang membimbing teknis, etika kerja, hingga evaluasi berkala.', 'img' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=500&q=80'],
                    ['title' => 'Rekap Laporan Sekolah Otomatis', 'desc' => 'Cetak PDF dan unduh Excel (CSV) untuk data peserta maupun rekap kehadiran bulanan cukup dalam satu klik.', 'img' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=500&q=80'],
                ];
            @endphp
            @foreach ($reasons as $idx => $r)
                <div class="accordion-item">
                    <button type="button" onclick="toggleAccordion(this)" class="w-full px-6 py-4 flex items-center justify-between text-left hover:bg-slate-50/70 transition">
                        <span class="text-sm font-bold text-ink-950">{{ $r['title'] }}</span>
                        <span class="accordion-icon text-ink-500 transition-transform {{ $idx === 0 ? 'rotate-180' : '' }}">
                            <x-ui.icon name="chevron-down" class="w-4 h-4" />
                        </span>
                    </button>
                    <div class="accordion-body px-6 pb-5 {{ $idx === 0 ? '' : 'hidden' }}">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <p class="text-xs text-ink-500 leading-relaxed max-w-xl">{{ $r['desc'] }}</p>
                            <img src="{{ $r['img'] }}" alt="{{ $r['title'] }}" class="w-full sm:w-44 h-24 rounded-xl object-cover shrink-0">
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Full-Width Visual Banner with Bottom-Left White Overlay Card --}}
        <div class="relative rounded-[24px] overflow-hidden min-h-[340px] sm:min-h-[390px] flex items-end p-4 sm:p-6 bg-[#121316]">
            <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1500&q=80"
                 alt="Ekosistem Kerja Griyasoft"
                 class="absolute inset-0 w-full h-full object-cover">
            <div class="relative z-10 bg-white rounded-[22px] p-5 sm:p-6 max-w-sm border-2 border-[#C8FF3E]">
                <div class="absolute -top-3 -right-3">
                    <x-ui.icon-arrow variant="brand" :href="route('login')" />
                </div>
                <p class="text-sm sm:text-base font-bold text-ink-950 leading-snug">
                    Meningkatkan kualitas dan kedisiplinan peserta PKL secara signifikan.
                </p>
                <div class="mt-4 flex items-center gap-2">
                    <a href="{{ route('login') }}" class="px-4 py-1.5 rounded-full border border-slate-200 hover:border-brand-600 text-xs font-semibold text-ink-950 transition">
                        Buka Panel Admin
                    </a>
                    <x-ui.icon-arrow variant="dark" :href="route('login')" class="!w-7 !h-7" />
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =====================================================================
     6. "EXPLORE OUR PRODUCTS" 4-COLUMN BENTO GRID (ONLY WHEN CONTENT EXISTS)
====================================================================== --}}
@if (isset($dbProducts) && $dbProducts->isNotEmpty())
<section id="produk" class="min-h-screen w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-16 flex flex-col justify-center gap-8">
    <div class="flex items-center justify-between gap-4">
        <h2 class="text-3xl sm:text-4xl font-semibold text-ink-950 gs-display">Explore Our Products</h2>
        <a href="{{ route('products.public.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white border border-slate-200 hover:border-brand-600 text-xs font-bold text-ink-950 transition">
            <span>Lihat Semua Produk</span>
            <x-ui.icon name="arrow-right" class="w-3.5 h-3.5" />
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @php
            $apkSub = 'GPS & Kamera Android' . (!empty($apkMeta['version']) ? ' · v' . $apkMeta['version'] : '');
            $defaultProdImgs = [
                'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?auto=format&fit=crop&w=600&q=80',
                'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=600&q=80',
                'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=600&q=80',
                'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=600&q=80',
            ];
            $products = $dbProducts->values()->map(fn ($p, $idx) => [
                'tag' => strtoupper($p->category ?: 'PRODUK'),
                'title' => $p->name,
                'sub' => $p->price > 0 ? 'Rp ' . number_format($p->price, 0, ',', '.') : ($p->category === 'APK' ? $apkSub : 'Gratis / Custom'),
                'active' => $idx === 0,
                'href' => route('products.public.show', $p),
                'download' => strtoupper($p->category ?? '') === 'APK',
                'img' => $p->image_url ?: $defaultProdImgs[$idx % count($defaultProdImgs)],
            ])->all();
        @endphp
        @foreach ($products as $prod)
            <div class="group">
                <a href="{{ $prod['href'] }}" class="block relative ag-surface rounded-[22px] p-4 aspect-square flex items-center justify-center overflow-hidden">
                    <span class="absolute top-3 right-3 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $prod['download'] ? 'bg-[#C8FF3E] text-[#121316]' : 'bg-[#0A74FF] text-white' }}">
                        {{ $prod['tag'] }}
                    </span>
                    <img src="{{ $prod['img'] }}" alt="{{ $prod['title'] }}" class="w-full h-full object-cover rounded-2xl group-hover:scale-105 transition duration-500">
                    <span class="absolute bottom-3 right-3 w-9 h-9 rounded-full flex items-center justify-center {{ $prod['active'] ? 'bg-brand-600 text-white' : 'bg-white text-ink-950' }}">
                        <x-ui.icon name="arrow-up-right" class="w-4 h-4" strokeWidth="2.2" />
                    </span>
                </a>
                <div class="mt-3 flex items-center justify-between gap-2">
                    <a href="{{ $prod['href'] }}" class="min-w-0">
                        <h3 class="text-sm font-bold text-ink-950 group-hover:text-brand-600 transition truncate">{{ $prod['title'] }}</h3>
                        <p class="text-xs text-ink-500">{{ $prod['sub'] }}</p>
                    </a>
                    @if($prod['download'] && $apkUrl)
                        <a href="{{ $apkUrl }}" download class="shrink-0 px-3 py-1 rounded-full bg-brand-50 hover:bg-brand-600 text-brand-700 hover:text-white text-[11px] font-bold transition">
                            Download
                        </a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif

{{-- =====================================================================
     6B. DOWNLOAD APK ANDROID SECTION (MATCHING EDITORIAL AGRONE STYLE)
====================================================================== --}}
<section id="download" class="w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-16 flex items-center">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center w-full">
        {{-- Left Editorial Visual Showcase (ag-surface like Section 3 & 4) --}}
        <div class="lg:col-span-5">
            <div class="ag-surface rounded-[32px] p-4 sm:p-5 relative">
                <div class="overflow-hidden rounded-[24px] aspect-[4/4.3] bg-white relative">
                    <img src="https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?auto=format&fit=crop&w=900&q=80"
                         alt="Aplikasi Griyasoft PKL Android"
                         class="w-full h-full object-cover">
                    <span class="absolute top-3.5 left-3.5 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#C8FF3E] text-[#121316] text-[10.5px] font-extrabold">
                        <x-ui.icon name="download" class="w-3.5 h-3.5" strokeWidth="2.4" />
                        <span>{{ !empty($apkMeta['version']) ? 'v' . $apkMeta['version'] : 'Latest APK' }}</span>
                    </span>
                </div>

                {{-- Minimal Floating White Info Card (matching Section 5 overlay card) --}}
                <div class="mt-3 bg-white rounded-[20px] p-4 flex items-center justify-between gap-3 border border-[#E2E8F0]">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-[#F2F6FC] p-1.5 flex items-center justify-center shrink-0 border border-[#E2E8F0]">
                            <img src="{{ asset('images/logo-icon.png') }}" alt="Griyasoft PKL" class="w-full h-full object-contain">
                        </div>
                        <div class="min-w-0">
                            <div class="text-sm font-bold text-[#121316] truncate">Griyasoft PKL</div>
                            <div class="text-[11px] font-medium text-[#475569] truncate">Android 8.0+ · ARM &amp; ARM64 · Gratis</div>
                        </div>
                    </div>
                    @if ($apkUrl)
                        <x-ui.icon-arrow variant="brand" :href="$apkUrl" class="!w-9 !h-9 shrink-0" />
                    @else
                        <span class="w-9 h-9 shrink-0 rounded-full bg-[#F1F5F9] text-[#64748B] flex items-center justify-center" title="APK belum diterbitkan">
                            <x-ui.icon name="download" class="w-4 h-4" />
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Right Editorial Copy + Minimal Feature Grid (identical rhythm to Section 4) --}}
        <div class="lg:col-span-7 lg:pl-8">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#C8FF3E] text-[11px] font-bold tracking-[0.02em] text-[#121316] mb-5">
                <x-ui.icon name="sparkle" class="w-3 h-3" />
                <span>Aplikasi Android</span>
            </span>

            <h2 class="text-3xl sm:text-[2.5rem] lg:text-[2.65rem] font-semibold text-[#121316] leading-[1.18] tracking-[-0.025em] gs-display max-w-xl">
                Absensi PKL lebih praktis<br>langsung dari genggaman
            </h2>

            <p class="mt-4 text-[14.5px] text-[#475569] leading-[1.7] max-w-[31rem]">
                Unduh aplikasi resmi Griyasoft PKL untuk absen masuk dan pulang dengan kamera live, validasi GPS kantor, jurnal harian, serta notifikasi real-time.
            </p>

            <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-8 pt-7 border-t border-[#E2E8F0]">
                <div>
                    <div class="w-9 h-9 rounded-xl bg-[#0A74FF] text-[#C8FF3E] flex items-center justify-center mb-3.5">
                        <x-ui.icon name="map-pin" class="w-4 h-4" strokeWidth="2.2" />
                    </div>
                    <h3 class="text-[14.5px] font-bold tracking-[-0.01em] text-[#121316]">GPS Geofencing &amp; Kamera</h3>
                    <p class="mt-1.5 text-[13px] text-[#475569] leading-[1.6] max-w-[16rem]">Validasi lokasi akurat anti fake GPS dengan foto selfie langsung dari perangkat.</p>
                </div>

                <div>
                    <div class="w-9 h-9 rounded-xl bg-[#121316] text-[#C8FF3E] flex items-center justify-center mb-3.5">
                        <x-ui.icon name="bell" class="w-4 h-4" strokeWidth="2.2" />
                    </div>
                    <h3 class="text-[14.5px] font-bold tracking-[-0.01em] text-[#121316]">Notifikasi &amp; Auto Update</h3>
                    <p class="mt-1.5 text-[13px] text-[#475569] leading-[1.6] max-w-[16rem]">Pengingat absen, jurnal, dan status akun terhubung ke pembaruan otomatis.</p>
                </div>
            </div>

            <div class="mt-9 flex flex-wrap items-center gap-3">
                @if ($apkUrl)
                    <a href="{{ $apkUrl }}" download
                       class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#121316] hover:bg-[#0A74FF] text-white text-[12.5px] font-bold tracking-[0.01em] transition">
                        <x-ui.icon name="download" class="w-4 h-4 text-[#C8FF3E]" strokeWidth="2.3" />
                        <span>Download APK Android</span>
                        @if (!empty($apkMeta['version']))
                            <span class="ml-0.5 px-2 py-0.5 rounded-full bg-[#C8FF3E] text-[#121316] text-[10px] font-extrabold gs-tabular">v{{ $apkMeta['version'] }}</span>
                        @endif
                    </a>
                @else
                    <span class="inline-flex items-center gap-2 px-6 py-3 rounded-full border border-[#CBD5E1] text-[#64748B] text-[12.5px] font-bold">APK belum tersedia</span>
                @endif
                <a href="{{ route('register') }}"
                   class="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-[#F2F6FC] hover:bg-[#C8FF3E] border border-[#CBD5E1] hover:border-[#C8FF3E] text-[#121316] text-[12.5px] font-bold transition">
                    <span>Daftar Akun PKL</span>
                    <x-ui.icon name="arrow-right" class="w-3.5 h-3.5" strokeWidth="2.2" />
                </a>
            </div>
        </div>
    </div>
</section>

{{-- =====================================================================
     7. "NEWS & ARTICLES" + ALUMNI TESTIMONI (ONLY WHEN CONTENT EXISTS)
====================================================================== --}}
@if (isset($dbArticles) && $dbArticles->isNotEmpty())
<section id="berita" class="min-h-screen w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-16 flex flex-col justify-center gap-10">
    <div class="flex items-end justify-between gap-4">
        <h2 class="text-3xl sm:text-4xl font-semibold text-ink-950 gs-display">News & Articles</h2>
        <a href="{{ route('articles.public.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-brand-600 hover:underline">
            <span>Lihat Semua Berita</span>
            <x-ui.icon name="arrow-right" class="w-3.5 h-3.5" />
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @php
            $defaultArtImgs = [
                'https://images.unsplash.com/photo-1526498460520-4c246339dccb?auto=format&fit=crop&w=700&q=80',
                'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=700&q=80',
                'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=700&q=80',
            ];
            $articles = $dbArticles->values()->map(fn ($a, $idx) => [
                'title' => $a->title,
                'tag' => $a->category ?: 'Berita',
                'active' => $idx === 0,
                'href' => route('articles.public.show', $a->slug ?: $a->id),
                'img' => $a->image_url ?: $defaultArtImgs[$idx % count($defaultArtImgs)],
            ])->all();
        @endphp
        @foreach ($articles as $art)
            <article class="group">
                <a href="{{ $art['href'] }}" class="block relative rounded-[22px] overflow-hidden aspect-[4/3] bg-surface-soft">
                    <img src="{{ $art['img'] }}" alt="{{ $art['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <span class="absolute top-3 right-3 w-9 h-9 rounded-full flex items-center justify-center {{ $art['active'] ? 'bg-brand-600 text-white' : 'bg-white text-ink-950' }}">
                        <x-ui.icon name="arrow-up-right" class="w-4 h-4" strokeWidth="2.2" />
                    </span>
                </a>
                <a href="{{ $art['href'] }}" class="block mt-4 text-sm sm:text-base font-bold text-ink-950 hover:text-brand-600 leading-snug transition">{{ $art['title'] }}</a>
                <div class="mt-3">
                    <span class="inline-block px-3.5 py-1 rounded-full border border-slate-200 text-[11px] font-semibold text-ink-500">
                        {{ $art['tag'] }}
                    </span>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endif

@if (isset($dbTestimonials) && $dbTestimonials->isNotEmpty())
<section id="testimoni" class="w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
        <div>
            <span class="inline-block px-3 py-1 rounded-full bg-[#C8FF3E] text-[#121316] text-[11px] font-extrabold mb-2">Kata Alumni</span>
            <h2 class="text-2xl sm:text-4xl font-semibold gs-display text-ink-950">Testimoni Peserta PKL</h2>
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach ($dbTestimonials as $t)
            <div class="bg-white rounded-[24px] border border-slate-200/80 p-6 flex flex-col justify-between gap-4">
                <div>
                    <div class="flex items-center gap-1 text-amber-400 text-sm mb-3">
                        @for ($s = 1; $s <= 5; $s++)
                            <span>{{ $s <= ($t->rating ?? 5) ? '★' : '☆' }}</span>
                        @endfor
                    </div>
                    <p class="text-sm text-ink-700 leading-relaxed">"{{ $t->quote }}"</p>
                </div>
                <div class="flex items-center gap-3 pt-3 border-t border-slate-100">
                    @if ($t->photo_url)
                        <img src="{{ $t->photo_url }}" alt="{{ $t->name }}" class="w-11 h-11 rounded-full object-cover border border-slate-200 shrink-0">
                    @else
                        <div class="w-11 h-11 rounded-full bg-brand-50 text-brand-700 font-extrabold text-sm flex items-center justify-center shrink-0">
                            {{ strtoupper(substr($t->name, 0, 1)) }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <div class="font-bold text-sm text-ink-950 truncate">{{ $t->name }}</div>
                        <div class="text-xs text-ink-500 truncate">{{ $t->school ?? 'Peserta PKL' }}{{ $t->major ? ' · '.$t->major : '' }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif

{{-- =====================================================================
     8. OVERLAPPING CTA BANNER + DEEP NAVY FOOTER + GIANT WORDMARK (1:1 AGRONE FOOTER)
====================================================================== --}}
<section id="kontak" class="pt-12">
    {{-- Overlapping Rounded CTA Banner --}}
    <div class="w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10 -mb-24">
        <div class="ag-cta-bg rounded-[28px] px-6 sm:px-12 py-12 sm:py-14 text-center text-white shadow-2xl">
            <h2 class="text-2xl sm:text-4xl font-semibold gs-display leading-tight">
                Siap Bergabung di Griyasoft?<br>Hubungi Kami atau Daftar PKL
            </h2>

            @if (session('contact_success'))
                <div class="mt-4 max-w-xl mx-auto px-4 py-3 rounded-2xl bg-[#C8FF3E] text-[#121316] text-xs font-extrabold">
                    {{ session('contact_success') }}
                </div>
            @endif

            <form action="{{ route('landing.contact') }}" method="POST" class="mt-6 max-w-xl mx-auto space-y-2.5 text-left">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <input type="text" name="name" required placeholder="Nama / Instansi Sekolah *"
                           class="w-full px-4 py-2.5 rounded-2xl bg-white text-ink-950 text-xs font-semibold outline-none placeholder:text-slate-400">
                    <input type="email" name="email" required placeholder="Email aktif *"
                           class="w-full px-4 py-2.5 rounded-2xl bg-white text-ink-950 text-xs font-semibold outline-none placeholder:text-slate-400">
                </div>
                <textarea name="message" rows="2" required placeholder="Tulis pertanyaan seputar kuota PKL, kunjungan sekolah, atau kolaborasi..."
                          class="w-full px-4 py-2.5 rounded-2xl bg-white text-ink-950 text-xs font-semibold outline-none placeholder:text-slate-400 resize-none"></textarea>
                <div class="flex flex-wrap items-center justify-center gap-2.5 pt-1">
                    <button type="submit" class="px-6 py-2.5 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-xs font-extrabold transition cursor-pointer">
                        Kirim Pesan
                    </button>
                    <a href="{{ route('register') }}" class="px-6 py-2.5 rounded-full bg-[#121316] hover:bg-[#23262E] text-white text-xs font-extrabold transition">
                        Daftar PKL Sekarang &rarr;
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Deep Navy Footer --}}
    <footer class="bg-[#071A2F] text-white pt-36 overflow-hidden">
        <div class="w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 pb-12 border-b border-[#1E293B] text-xs">
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <span class="w-7 h-7 rounded-full bg-white p-0.5 flex items-center justify-center overflow-hidden">
                            <img src="{{ asset('images/logo-icon.png') }}" alt="Griyasoft" class="w-full h-full object-contain">
                        </span>
                        <span class="font-bold text-sm">Griyasoft</span>
                    </div>
                    <p class="text-[#CBD5E1] leading-relaxed max-w-xs">
                        Ekosistem Software House, Production House, dan Talent Hub PKL terintegrasi di Banjarnegara.
                    </p>
                </div>

                <div>
                    <h4 class="font-bold text-white mb-3">Perusahaan</h4>
                    <ul class="space-y-2 text-slate-400">
                        <li><a href="#tentang" class="hover:text-white transition">Tentang Kami</a></li>
                        <li><a href="#why" class="hover:text-white transition">Keunggulan</a></li>
                        <li><a href="#berita" class="hover:text-white transition">Berita & Artikel</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Admin Panel</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-white mb-3">Program PKL</h4>
                    <ul class="space-y-2 text-slate-400">
                        <li><a href="#alur" class="hover:text-white transition">Alur Pendaftaran</a></li>
                        <li><a href="#produk" class="hover:text-white transition">Absensi Mobile</a></li>
                        <li><a href="{{ route('admin.students.recap') }}" class="hover:text-white transition">Rekap Peserta</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-white mb-3">Produk Utama</h4>
                    <ul class="space-y-2 text-slate-400">
                        <li>
                            @if ($apkUrl)
                                <a href="{{ $apkUrl }}" download class="text-[#C8FF3E] hover:text-white font-extrabold transition">Download APK Android</a>
                            @else
                                <span class="text-slate-400">APK belum tersedia</span>
                            @endif
                        </li>
                        <li><a href="#produk" class="hover:text-white transition">Absensi PKL Flutter</a></li>
                        <li><a href="#produk" class="hover:text-white transition">Griyasoft System V2</a></li>
                        <li><a href="#produk" class="hover:text-white transition">Sanctum Attendance API</a></li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Giant Edge-to-Edge Cropped Wordmark + Floating Blue Pill CTA (1:1 Agrone Bottom) --}}
        <div class="relative w-full max-w-[1480px] mx-auto px-4 pt-6 -mb-5 sm:-mb-10">
            <div class="text-[20vw] xl:text-[15.5rem] font-bold leading-[0.82] tracking-[-0.04em] text-white text-center select-none">
                Griyasoft
            </div>
            <div class="absolute right-6 sm:right-14 bottom-8 sm:bottom-12">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-xs font-extrabold transition">
                    <span>Portal Admin</span>
                    <x-ui.icon name="arrow-right" class="w-3.5 h-3.5" strokeWidth="2.4" />
                </a>
            </div>
        </div>
    </footer>
</section>

<script>
    function selectWorkflowStep(btn) {
        document.querySelectorAll('.workflow-tab').forEach(el => {
            el.classList.remove('border-ink-950', 'text-ink-950');
            el.classList.add('border-slate-200', 'text-ink-500');
            el.querySelector('.workflow-desc')?.classList.add('hidden');
        });
        btn.classList.remove('border-slate-200', 'text-ink-500');
        btn.classList.add('border-ink-950', 'text-ink-950');
        btn.querySelector('.workflow-desc')?.classList.remove('hidden');

        const img = document.getElementById('workflow-preview-img');
        if (img && btn.dataset.stepImg) {
            img.src = btn.dataset.stepImg;
        }
    }

    function toggleAccordion(btn) {
        const item = btn.closest('.accordion-item');
        const body = item.querySelector('.accordion-body');
        const icon = item.querySelector('.accordion-icon');
        const isHidden = body.classList.contains('hidden');

        document.querySelectorAll('.accordion-item').forEach(el => {
            el.querySelector('.accordion-body')?.classList.add('hidden');
            el.querySelector('.accordion-icon')?.classList.remove('rotate-180');
        });

        if (isHidden) {
            body.classList.remove('hidden');
            icon.classList.add('rotate-180');
        }
    }

    // Floating navbar scroll behavior + active link highlight
    (function () {
        const nav = document.getElementById('floating-navbar');
        const links = document.querySelectorAll('.nav-pill-link');
        const sections = ['home', 'tentang', 'alur', 'why', 'produk', 'download', 'berita']
            .map(id => document.getElementById(id))
            .filter(Boolean);

        const progressBar = document.getElementById('gs-scroll-progress');

        function onScroll() {
            if (progressBar) {
                const docH = document.documentElement.scrollHeight - window.innerHeight;
                const pct = docH > 0 ? Math.min(100, Math.max(0, (window.scrollY / docH) * 100)) : 0;
                progressBar.style.width = pct.toFixed(2) + '%';
            }

            if (window.scrollY > 40) {
                nav.classList.remove('top-6');
                nav.classList.add('top-3');
            } else {
                nav.classList.remove('top-3');
                nav.classList.add('top-6');
            }

            let current = 'home';
            const scrollPos = window.scrollY + 180;
            for (const sec of sections) {
                if (sec.offsetTop <= scrollPos) {
                    current = sec.id;
                }
            }

            links.forEach(a => {
                const active = a.dataset.nav === current;
                a.classList.toggle('bg-[#C8FF3E]', active);
                a.classList.toggle('text-[#121316]', active);
                a.classList.toggle('font-bold', active);
                a.classList.toggle('hover:bg-[#F1F5F9]', !active);
            });
        }

        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();

        // Smooth scroll for all in-page anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const id = this.getAttribute('href');
                if (!id || id === '#') return;
                const target = document.querySelector(id);
                if (!target) return;
                e.preventDefault();
                const offset = id === '#home' ? 0 : 76;
                const top = target.getBoundingClientRect().top + window.scrollY - offset;
                window.scrollTo({ top, behavior: 'smooth' });
            });
        });

        // Scroll reveal animations with stagger
        const revealSelectors = [
            '#tentang h2', '#tentang .lg\\:col-span-3', '#ekosistem-cards > div',
            '#alur h2', '#workflow-tabs', '#workflow-preview-img',
            '#why .accordion-item', '#why > div > div:last-child',
            '#produk h2', '#produk .grid > div',
            '#berita h2', '#berita article',
            '#kontak footer > div:first-child', '#kontak footer .grid > div'
        ];
        const revealEls = [];
        revealSelectors.forEach(sel => {
            document.querySelectorAll(sel).forEach((el, idx) => {
                if (!el.classList.contains('gs-reveal')) {
                    el.classList.add('gs-reveal');
                    el.style.transitionDelay = Math.min(idx * 75, 260) + 'ms';
                    revealEls.push(el);
                }
            });
        });

        if ('IntersectionObserver' in window) {
            const io = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                    } else {
                        entry.target.classList.remove('is-visible');
                        // Set arah animasi sesuai posisi elemen terhadap layar (atas = masuk dari atas saat scroll ke atas)
                        entry.target.dataset.revealDir = entry.boundingClientRect.top < 0 ? 'up' : 'down';
                    }
                });
            }, { threshold: 0.08, rootMargin: '0px 0px -24px 0px' });
            revealEls.forEach(el => io.observe(el));
        } else {
            revealEls.forEach(el => el.classList.add('is-visible'));
        }
    })();
</script>
</body>
</html>
