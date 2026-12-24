<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article->title }} — Berita Griyasoft</title>
    <x-ui.head />
    <style>body { background-color: #F3F6FB; }</style>
</head>
<body id="gs-site-no-shadows" class="min-h-screen text-[#0F172A] antialiased">
    @include('landing.partials.navbar')

    @php
        $fallbackArtImgs = [
            'https://images.unsplash.com/photo-1526498460520-4c246339dccb?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=600&q=80',
        ];
    @endphp

    <main class="max-w-[1460px] mx-auto px-6 sm:px-10 pt-24 pb-8 space-y-5">
        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-xs font-bold text-[#475569] flex-wrap">
            <a href="{{ route('landing') }}" class="hover:text-[#0A74FF] transition">Beranda</a>
            <span class="w-5 h-5 rounded-full bg-white text-[#121316] inline-flex items-center justify-center shrink-0">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </span>
            <a href="{{ route('articles.public.index') }}" class="hover:text-[#0A74FF] transition">Berita</a>
            <span class="w-5 h-5 rounded-full bg-white text-[#121316] inline-flex items-center justify-center shrink-0">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </span>
            <span class="text-[#121316] truncate max-w-[260px]">{{ $article->title }}</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- LEFT COLUMN: Main Article --}}
            <article class="lg:col-span-8 bg-white rounded-[30px] p-5 sm:p-8 space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="px-3.5 py-1 rounded-full bg-[#C8FF3E] text-[#121316] text-[10.5px] font-extrabold uppercase tracking-wide">
                            {{ $article->category ?: 'Berita' }}
                        </span>
                        <span class="px-3 py-1 rounded-full bg-[#F3F6FB] text-[11px] font-bold text-[#475569]">
                            {{ ($article->published_at ?? $article->created_at)?->translatedFormat('l, d F Y') }}
                        </span>
                    </div>
                    <span class="text-[11px] font-bold text-[#0A74FF]">Redaksi Griyasoft</span>
                </div>

                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#121316] leading-tight tracking-tight">
                    {{ $article->title }}
                </h1>

                <div class="rounded-[24px] overflow-hidden aspect-[16/9] bg-[#F3F6FB]">
                    <img src="{{ $article->image_url ?: $fallbackArtImgs[0] }}"
                         alt="{{ $article->title }}" class="w-full h-full object-cover">
                </div>

                @if ($article->excerpt)
                    <div class="p-4 sm:p-5 rounded-[22px] bg-[#EAF2FF] border-l-4 border-[#0A74FF]">
                        <p class="text-sm sm:text-[15px] font-bold text-[#0F172A] leading-relaxed">
                            {{ $article->excerpt }}
                        </p>
                    </div>
                @endif

                <div class="text-[14.5px] sm:text-[15.5px] text-[#334863] leading-[1.8] whitespace-pre-line">
                    {{ $article->content }}
                </div>

                <div class="pt-5 border-t border-[#E2E8F2] flex flex-wrap items-center justify-between gap-3">
                    <a href="{{ route('articles.public.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-[#F3F6FB] hover:bg-[#EAF2FF] text-[#121316] text-xs font-extrabold transition">
                        <span class="w-6 h-6 rounded-full bg-white text-[#121316] flex items-center justify-center">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                        </span>
                        <span>Kembali ke Daftar Berita</span>
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#0A74FF] hover:bg-[#005EE0] text-white text-xs font-extrabold transition">
                        <span>Daftar PKL Sekarang</span>
                        <span class="w-6 h-6 rounded-full bg-[#C8FF3E] text-[#121316] flex items-center justify-center">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </span>
                    </a>
                </div>
            </article>

            {{-- RIGHT COLUMN: Sticky Relevant News Sidebar --}}
            <aside class="lg:col-span-4 space-y-5 lg:sticky lg:top-24">
                <div class="bg-[#0A74FF] rounded-[28px] p-5 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#C8FF3E] text-[#121316] text-[10px] font-extrabold uppercase">Rekomendasi</span>
                            <h2 class="text-lg font-black tracking-tight mt-1.5">Berita Relevan</h2>
                        </div>
                        <a href="{{ route('articles.public.index') }}" title="Lihat semua berita"
                           class="w-9 h-9 rounded-full bg-[#121316] text-[#C8FF3E] hover:scale-105 flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>

                <div class="bg-white rounded-[28px] p-4 space-y-3">
                    @forelse ($related as $idx => $item)
                        <a href="{{ route('articles.public.show', $item->slug ?: $item->id) }}"
                           class="group flex items-center gap-3 p-2.5 rounded-[20px] bg-[#F7F9FD] hover:bg-[#EAF2FF] transition">
                            <div class="w-20 h-20 rounded-[16px] overflow-hidden bg-[#E2E8F2] shrink-0">
                                <img src="{{ $item->image_url ?: $fallbackArtImgs[($idx + 1) % count($fallbackArtImgs)] }}"
                                     alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5 mb-1">
                                    <span class="px-2 py-0.5 rounded-full bg-white text-[#0A74FF] text-[9.5px] font-extrabold uppercase">
                                        {{ $item->category ?: 'Berita' }}
                                    </span>
                                    <span class="text-[10px] font-semibold text-[#475569]">
                                        {{ ($item->published_at ?? $item->created_at)?->format('d M') }}
                                    </span>
                                </div>
                                <h3 class="text-[12.5px] font-extrabold text-[#121316] group-hover:text-[#0A74FF] line-clamp-2 leading-snug transition">
                                    {{ $item->title }}
                                </h3>
                            </div>
                            <span class="w-8 h-8 rounded-full bg-[#121316] group-hover:bg-[#C8FF3E] text-[#C8FF3E] group-hover:text-[#121316] flex items-center justify-center shrink-0 transition">
                                <svg class="w-4 h-4 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                </svg>
                            </span>
                        </a>
                    @empty
                        <div class="p-6 text-center text-xs text-[#475569]">Belum ada berita relevan lainnya.</div>
                    @endforelse
                </div>

                <div class="bg-[#121316] rounded-[28px] p-5 text-white space-y-3">
                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#23262E] text-[#C8FF3E] text-[10px] font-extrabold uppercase">Griyasoft PKL</span>
                    <div class="text-base font-black leading-snug">Ingin belajar & bangun proyek nyata bersama tim kami?</div>
                    <a href="{{ route('register') }}"
                       class="w-full h-11 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] text-xs font-extrabold flex items-center justify-between px-4 transition">
                        <span>Ajukan PKL Sekarang</span>
                        <span class="w-6 h-6 rounded-full bg-[#121316] text-[#C8FF3E] flex items-center justify-center">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </span>
                    </a>
                </div>
            </aside>
        </div>
    </main>

    @include('landing.partials.footer')
</body>
</html>
