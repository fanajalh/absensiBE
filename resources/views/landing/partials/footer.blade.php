@php
    $footerApkUrl = $apkUrl ?? 'https://github.com/fanajalh/absensimobile/releases/latest/download/griyasoft-pkl.apk';
@endphp

<section class="pt-12 mt-12">
    {{-- Overlapping Rounded CTA Banner --}}
    <div class="w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10 -mb-24">
        <div class="rounded-[28px] bg-[#0A74FF] px-6 sm:px-12 py-12 sm:py-14 text-center text-white">
            <h2 class="text-2xl sm:text-4xl font-black tracking-tight leading-tight">
                Siap Bergabung di Griyasoft<br>Ready, Steady, Go
            </h2>
            <form action="{{ route('register') }}" method="GET" class="mt-6 flex flex-col sm:flex-row items-center justify-center gap-2.5 max-w-md mx-auto">
                <input type="email" placeholder="Masukkan email sekolah / siswa..."
                       class="w-full sm:flex-1 px-5 py-3 rounded-full bg-white text-ink-950 text-xs font-semibold outline-none placeholder:text-slate-400">
                <button type="submit" class="w-full sm:w-auto px-6 py-3 rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-xs font-extrabold transition shrink-0 cursor-pointer">
                    Mulai Sekarang
                </button>
            </form>
        </div>
    </div>

    {{-- Deep Navy Footer (1:1 Landing) --}}
    <footer class="bg-[#071A2F] text-white pt-36 overflow-hidden">
        <div class="w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 pb-12 border-b border-white/10 text-xs">
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <span class="w-7 h-7 rounded-full bg-white p-0.5 flex items-center justify-center overflow-hidden">
                            <img src="{{ asset('images/logo-icon.png') }}" alt="Griyasoft" class="w-full h-full object-contain">
                        </span>
                        <span class="font-bold text-sm">Griyasoft</span>
                    </div>
                    <p class="text-slate-400 leading-relaxed max-w-xs">
                        Ekosistem Software House, Production House, dan Talent Hub PKL terintegrasi di Banjarnegara.
                    </p>
                    <div class="mt-4 flex items-center gap-2">
                        <a href="{{ route('landing') }}" class="w-7 h-7 rounded-full border border-white/20 hover:border-brand-400 flex items-center justify-center text-[10px]">IG</a>
                        <a href="{{ route('landing') }}" class="w-7 h-7 rounded-full border border-white/20 hover:border-brand-400 flex items-center justify-center text-[10px]">GH</a>
                        <a href="{{ route('landing') }}" class="w-7 h-7 rounded-full border border-white/20 hover:border-brand-400 flex items-center justify-center text-[10px]">IN</a>
                    </div>
                </div>

                <div>
                    <h4 class="font-bold text-white mb-3">Perusahaan</h4>
                    <ul class="space-y-2 text-slate-400">
                        <li><a href="{{ route('landing') }}#tentang" class="hover:text-white transition">Tentang Kami</a></li>
                        <li><a href="{{ route('landing') }}#why" class="hover:text-white transition">Keunggulan</a></li>
                        <li><a href="{{ route('articles.public.index') }}" class="hover:text-white transition">Berita & Artikel</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Portal Login</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-white mb-3">Program PKL</h4>
                    <ul class="space-y-2 text-slate-400">
                        <li><a href="{{ route('landing') }}#alur" class="hover:text-white transition">Alur Pendaftaran</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-white transition">Daftar Siswa PKL</a></li>
                        <li><a href="{{ route('products.public.index') }}" class="hover:text-white transition">Katalog Produk</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-white mb-3">Produk Utama</h4>
                    <ul class="space-y-2 text-slate-400">
                        <li><a href="{{ $footerApkUrl }}" download class="text-[#C8FF3E] hover:text-white font-semibold transition">Download APK Android</a></li>
                        <li><a href="{{ route('products.public.index') }}" class="hover:text-white transition">Absensi PKL Flutter</a></li>
                        <li><a href="{{ route('products.public.index') }}" class="hover:text-white transition">Griyasoft System V2</a></li>
                        <li><a href="{{ route('products.public.index') }}" class="hover:text-white transition">Sanctum Attendance API</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="relative w-full max-w-[1480px] mx-auto px-4 pt-6 -mb-5 sm:-mb-10">
            <div class="text-[20vw] xl:text-[15.5rem] font-bold leading-[0.82] tracking-[-0.04em] text-white text-center select-none">
                Griyasoft
            </div>
            <div class="absolute right-6 sm:right-14 bottom-8 sm:bottom-12">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#0A74FF] hover:bg-[#005EE0] text-white text-xs font-extrabold transition">
                    <span>Portal Admin</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9"/></svg>
                </a>
            </div>
        </div>
    </footer>
</section>
