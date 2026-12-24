@php
    $isProducts = request()->routeIs('products.public.*');
    $isArticles = request()->routeIs('articles.public.*');
    $dashRoute = auth()->check() ? match (true) {
        auth()->user()->isMentor() => route('mentor.dashboard'),
        auth()->user()->isStudent() => route('student.dashboard'),
        default => route('admin.dashboard'),
    } : route('login');
@endphp
<script defer src="{{ asset('navigation.js') }}" data-shell="catalog" data-products="{{ route('products.public.index', [], false) }}" data-articles="{{ route('articles.public.index', [], false) }}"></script>

<header class="fixed top-5 left-0 right-0 z-50 pointer-events-none transition-all duration-300">
    <div class="w-full max-w-[1460px] mx-auto px-6 sm:px-10 flex items-center justify-between gap-3">
        {{-- Brand Pill --}}
        <a href="{{ route('landing') }}" class="pointer-events-auto h-12 inline-flex items-center gap-2.5 bg-white border border-[#E2E8F0] text-[#121316] pl-2.5 pr-4 rounded-full shrink-0 whitespace-nowrap transition hover:border-[#0A74FF]">
            <span class="w-7 h-7 rounded-full bg-white p-0.5 flex items-center justify-center overflow-hidden">
                <img src="{{ asset('images/logo-icon.png') }}" alt="Griyasoft" class="w-full h-full object-contain">
            </span>
            <span class="font-extrabold text-sm tracking-tight">Griyasoft</span>
        </a>

        {{-- Center Nav Pill (1:1 Landing High Contrast) --}}
        <nav class="pointer-events-auto hidden lg:flex items-center gap-1 h-12 bg-white border border-[#E2E8F0] text-[#121316] px-2 rounded-full text-[13px] font-semibold whitespace-nowrap">
            <a href="{{ route('landing') }}#home" class="px-3.5 py-1.5 rounded-full hover:bg-[#F1F5F9] transition">Home</a>
            <a href="{{ route('landing') }}#tentang" class="px-3.5 py-1.5 rounded-full hover:bg-[#F1F5F9] transition">Tentang</a>
            <a href="{{ route('landing') }}#alur" class="px-3.5 py-1.5 rounded-full hover:bg-[#F1F5F9] transition">Program PKL</a>
            <a href="{{ route('landing') }}#why" class="px-3.5 py-1.5 rounded-full hover:bg-[#F1F5F9] transition">Keunggulan</a>
            <a href="{{ route('products.public.index') }}" class="px-3.5 py-1.5 rounded-full transition {{ $isProducts ? 'bg-[#C8FF3E] text-[#121316] font-extrabold' : 'hover:bg-[#F1F5F9]' }}">Produk</a>
            <a href="{{ route('landing') }}#download" class="px-3.5 py-1.5 rounded-full hover:bg-[#F1F5F9] transition">Download APK</a>
            <a href="{{ route('articles.public.index') }}" class="px-3.5 py-1.5 rounded-full transition {{ $isArticles ? 'bg-[#C8FF3E] text-[#121316] font-extrabold' : 'hover:bg-[#F1F5F9]' }}">Berita</a>
            <a href="{{ route('landing') }}#kontak" class="ml-1 inline-flex items-center gap-2 bg-[#121316] hover:bg-[#0A74FF] text-white pl-3.5 pr-1.5 py-1 rounded-full transition">
                <span class="text-xs font-bold">Kontak</span>
                <span class="w-6 h-6 rounded-full bg-[#C8FF3E] text-[#121316] flex items-center justify-center">
                    <x-ui.icon name="arrow-right" class="w-3 h-3" strokeWidth="2.4" />
                </span>
            </a>
        </nav>

        {{-- Right Auth Pill --}}
        <div class="pointer-events-auto shrink-0">
            <a href="{{ $dashRoute }}" class="h-12 inline-flex items-center gap-2 bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] px-5 rounded-full text-xs font-extrabold whitespace-nowrap transition">
                {{ auth()->check() ? 'Dashboard' : 'Login' }}
            </a>
        </div>
    </div>
</header>
