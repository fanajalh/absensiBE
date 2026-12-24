<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita & Artikel | Griyasoft</title>
    <x-ui.head />
    <style>body { background-color: #F3F6FB; }</style>
</head>
<body id="gs-site-no-shadows" class="min-h-screen text-[#0F172A] antialiased">
    @include('landing.partials.navbar')

    @php
        $defaultArtImgs = [
            'https://images.unsplash.com/photo-1526498460520-4c246339dccb?auto=format&fit=crop&w=700&q=80',
            'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=700&q=80',
            'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=700&q=80',
        ];
    @endphp

    <main class="max-w-[1460px] mx-auto px-6 sm:px-10 pt-24 pb-8 space-y-6">
        <section class="bg-[#0A74FF] rounded-[30px] p-6 sm:p-8 text-white flex flex-wrap items-end justify-between gap-5">
            <div>
                <span class="inline-block px-3 py-1 rounded-full bg-[#C8FF3E] text-[#121316] text-[10.5px] font-extrabold uppercase">News & Articles</span>
                <h1 class="mt-3 text-3xl sm:text-4xl font-black tracking-tight">Berita & Artikel Terbaru</h1>
                <p class="mt-1.5 text-sm text-[#EAF2FF] max-w-xl">Informasi kegiatan PKL, rilis produk, dan wawasan teknologi dari Griyasoft.</p>
            </div>
            <form method="GET" action="{{ route('articles.public.index') }}" class="flex items-center gap-2">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari berita..."
                       class="px-4 py-2.5 rounded-full bg-white text-[#121316] text-xs font-semibold w-52 sm:w-64 focus:outline-none">
                <button type="submit" class="px-5 py-2.5 rounded-full bg-[#121316] text-[#C8FF3E] text-xs font-extrabold cursor-pointer">Cari</button>
            </form>
        </section>

        @if ($categories->isNotEmpty())
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('articles.public.index') }}"
                   class="px-4 py-2 rounded-full text-xs font-extrabold transition {{ $category === '' ? 'bg-[#121316] text-[#C8FF3E]' : 'bg-white text-[#475569] hover:text-[#121316]' }}">
                    Semua
                </a>
                @foreach ($categories as $cat)
                    <a href="{{ route('articles.public.index', ['category' => $cat]) }}"
                       class="px-4 py-2 rounded-full text-xs font-extrabold transition {{ $category === $cat ? 'bg-[#121316] text-[#C8FF3E]' : 'bg-white text-[#475569] hover:text-[#121316]' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse ($articles as $idx => $art)
                <a href="{{ route('articles.public.show', $art->slug ?: $art->id) }}" class="group bg-white rounded-[26px] p-4 flex flex-col justify-between transition hover:-translate-y-0.5">
                    <div>
                        <div class="relative rounded-[20px] overflow-hidden aspect-[4/3] bg-[#F3F6FB]">
                            <img src="{{ $art->image_url ?: $defaultArtImgs[$idx % count($defaultArtImgs)] }}"
                                 alt="{{ $art->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full bg-[#C8FF3E] text-[#121316] text-[10px] font-extrabold uppercase">
                                {{ $art->category ?: 'Berita' }}
                            </span>
                        </div>
                        <div class="mt-3 text-[11px] font-bold text-[#475569]">
                            {{ ($art->published_at ?? $art->created_at)?->translatedFormat('d M Y') }}
                        </div>
                        <h3 class="mt-1 text-base font-extrabold text-[#121316] leading-snug">{{ $art->title }}</h3>
                        <p class="mt-1.5 text-xs text-[#475569] line-clamp-2">{{ $art->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($art->content), 110) }}</p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-[#E2E8F2] flex items-center justify-between">
                        <span class="text-xs font-extrabold text-[#0A74FF]">Baca selengkapnya</span>
                        <span class="w-8 h-8 rounded-full bg-[#121316] group-hover:bg-[#C8FF3E] text-[#C8FF3E] group-hover:text-[#121316] flex items-center justify-center transition">
                            <svg class="w-4 h-4 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </span>
                    </div>
                </a>
            @empty
                <div class="md:col-span-3 bg-white rounded-[26px] p-12 text-center space-y-2">
                    <div class="text-base font-black text-[#121316]">Belum ada berita dipublikasikan</div>
                    <p class="text-xs text-[#475569]">Admin dapat menambahkan berita melalui menu <strong>Konten Website / Berita</strong>.</p>
                </div>
            @endforelse
        </div>

        <div>{{ $articles->links() }}</div>
    </main>

    @include('landing.partials.footer')
</body>
</html>
