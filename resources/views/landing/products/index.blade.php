<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk & Ekosistem | Griyasoft</title>
    <x-ui.head />
    <style>body { background-color: #F3F6FB; }</style>
</head>
<body id="gs-site-no-shadows" class="min-h-screen text-[#0F172A] antialiased">
    @include('landing.partials.navbar')

    @php
        $defaultProdImgs = [
            'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=600&q=80',
        ];
    @endphp

    <main class="max-w-[1460px] mx-auto px-6 sm:px-10 pt-24 pb-8 space-y-6">
        <section class="bg-[#0A74FF] rounded-[30px] p-6 sm:p-8 text-white flex flex-wrap items-end justify-between gap-5">
            <div>
                <span class="inline-block px-3 py-1 rounded-full bg-[#C8FF3E] text-[#121316] text-[10.5px] font-extrabold uppercase">Explore Our Products</span>
                <h1 class="mt-3 text-3xl sm:text-4xl font-black tracking-tight">Produk & Ekosistem Griyasoft</h1>
                <p class="mt-1.5 text-sm text-[#EAF2FF] max-w-xl">Daftar aplikasi mobile, platform web, API, dan layanan digital yang dikembangkan Griyasoft.</p>
            </div>
            <form method="GET" action="{{ route('products.public.index') }}" class="flex items-center gap-2">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari produk..."
                       class="px-4 py-2.5 rounded-full bg-white text-[#121316] text-xs font-semibold w-52 sm:w-64 focus:outline-none">
                <button type="submit" class="px-5 py-2.5 rounded-full bg-[#121316] text-[#C8FF3E] text-xs font-extrabold cursor-pointer">Cari</button>
            </form>
        </section>

        @if ($categories->isNotEmpty())
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('products.public.index') }}"
                   class="px-4 py-2 rounded-full text-xs font-extrabold transition {{ $category === '' ? 'bg-[#121316] text-[#C8FF3E]' : 'bg-white text-[#475569] hover:text-[#121316]' }}">
                    Semua
                </a>
                @foreach ($categories as $cat)
                    <a href="{{ route('products.public.index', ['category' => $cat]) }}"
                       class="px-4 py-2 rounded-full text-xs font-extrabold transition {{ $category === $cat ? 'bg-[#121316] text-[#C8FF3E]' : 'bg-white text-[#475569] hover:text-[#121316]' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @forelse ($products as $idx => $prod)
                <a href="{{ route('products.public.show', $prod) }}" class="group bg-white rounded-[26px] p-4 flex flex-col justify-between transition hover:-translate-y-0.5">
                    <div>
                        <div class="relative rounded-[20px] overflow-hidden aspect-square bg-[#F3F6FB]">
                            <img src="{{ $prod->image_url ?: $defaultProdImgs[$idx % count($defaultProdImgs)] }}"
                                 alt="{{ $prod->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <span class="absolute top-3 right-3 px-2.5 py-0.5 rounded-full bg-[#0A74FF] text-white text-[10px] font-extrabold uppercase">
                                {{ $prod->category ?: 'PRODUK' }}
                            </span>
                        </div>
                        <h3 class="mt-3.5 text-sm font-extrabold text-[#121316]">{{ $prod->name }}</h3>
                        <p class="mt-1 text-xs text-[#475569] line-clamp-2">{{ $prod->description ?: 'Solusi digital dari ekosistem Griyasoft.' }}</p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-[#E2E8F2] flex items-center justify-between">
                        <span class="text-xs font-black text-[#0A74FF] gs-tabular">
                            {{ $prod->price > 0 ? 'Rp '.number_format($prod->price, 0, ',', '.') : 'Gratis / Custom' }}
                        </span>
                        <span class="w-8 h-8 rounded-full bg-[#121316] group-hover:bg-[#C8FF3E] text-[#C8FF3E] group-hover:text-[#121316] flex items-center justify-center transition">
                            <svg class="w-4 h-4 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </span>
                    </div>
                </a>
            @empty
                <div class="sm:col-span-2 lg:col-span-4 bg-white rounded-[26px] p-12 text-center space-y-2">
                    <div class="text-base font-black text-[#121316]">Belum ada produk dipublikasikan</div>
                    <p class="text-xs text-[#475569]">Admin dapat menambahkan produk melalui menu <strong>Konten Website / Produk</strong>.</p>
                </div>
            @endforelse
        </div>

        <div>{{ $products->links() }}</div>
    </main>

    @include('landing.partials.footer')
</body>
</html>
