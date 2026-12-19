@php
    $isProducts = request()->routeIs('products.public.*');
    $isArticles = request()->routeIs('articles.public.*');
    $dashRoute = auth()->check() ? match (true) {
        auth()->user()->isMentor() => route('mentor.dashboard'),
        auth()->user()->isStudent() => route('student.dashboard'),
        default => route('admin.dashboard'),
    } : route('login');
@endphp

<header class="fixed top-5 left-0 right-0 z-50 pointer-events-none transition-all duration-300">
    <div class="w-full max-w-[1460px] mx-auto px-4 sm:px-8 flex items-center justify-between gap-3">
        {{-- Brand Pill --}}
        <a href="{{ route('landing') }}" class="pointer-events-auto h-11 inline-flex items-center gap-2.5 bg-white/95 backdrop-blur-md border border-slate-200/80 text-ink-950 pl-2 pr-4 rounded-full shrink-0 whitespace-nowrap transition hover:border-brand-300">
            <span class="w-7 h-7 rounded-full bg-white p-0.5 flex items-center justify-center overflow-hidden">
                <img src="{{ asset('images/logo-icon.png') }}" alt="Griyasoft" class="w-full h-full object-contain">
            </span>
            <span class="font-extrabold text-sm tracking-tight">Griyasoft</span>
        </a>

        {{-- Center Nav Pill (1:1 Landing) --}}
        <nav class="pointer-events-auto hidden lg:flex items-center gap-1 h-11 bg-white/95 backdrop-blur-md border border-slate-200/80 text-ink-700 px-1.5 rounded-full text-xs font-semibold whitespace-nowrap">
            <a href="{{ route('landing') }}#home" class="px-3.5 py-1.5 rounded-full hover:bg-slate-100 transition">Home</a>
            <a href="{{ route('landing') }}#tentang" class="px-3.5 py-1.5 rounded-full hover:bg-slate-100 transition">Tentang</a>
            <a href="{{ route('landing') }}#alur" class="px-3.5 py-1.5 rounded-full hover:bg-slate-100 transition">Program PKL</a>
            <a href="{{ route('landing') }}#why" class="px-3.5 py-1.5 rounded-full hover:bg-slate-100 transition">Keunggulan</a>
            <a href="{{ route('products.public.index') }}" class="px-3.5 py-1.5 rounded-full transition {{ $isProducts ? 'bg-brand-50 text-brand-700 font-bold' : 'hover:bg-slate-100' }}">Produk</a>
            <a href="{{ route('articles.public.index') }}" class="px-3.5 py-1.5 rounded-full transition {{ $isArticles ? 'bg-brand-50 text-brand-700 font-bold' : 'hover:bg-slate-100' }}">Berita</a>
            <a href="{{ route('landing') }}#kontak" class="ml-1 inline-flex items-center gap-2 bg-slate-100 hover:bg-brand-50 text-ink-500 pl-3 pr-1 py-1 rounded-full transition">
                <span class="text-[11px]">Kontak</span>
                <span class="w-6 h-6 rounded-full bg-ink-950 text-white flex items-center justify-center">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </span>
            </a>
        </nav>

        {{-- Right Auth Pill --}}
        <div class="pointer-events-auto shrink-0">
            <a href="{{ $dashRoute }}" class="h-11 inline-flex items-center gap-2 bg-white/95 backdrop-blur-md border border-slate-200/80 hover:border-brand-400 hover:text-brand-700 text-ink-950 px-5 rounded-full text-xs font-bold whitespace-nowrap transition">
                {{ auth()->check() ? 'Dashboard' : 'Login' }}
            </a>
        </div>
    </div>
</header>
