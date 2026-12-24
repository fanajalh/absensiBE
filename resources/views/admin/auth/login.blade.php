<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0A74FF">
    <link rel="manifest" href="/manifest.webmanifest">
    <title>Masuk — Griyasoft PKL</title>
    <x-ui.head />
    <style>
        body { background-color: #F3F6FB; color: #0F172A; }
    </style>
</head>
<body id="gs-site-no-shadows" class="min-h-screen bg-[#F3F6FB] antialiased">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">

        {{-- Mobile Blue Hero Header (< lg) — 1:1 Flutter LoginScreen --}}
        <div class="lg:hidden bg-[#0A74FF] rounded-b-[32px] px-5 pt-5 pb-7 text-white">
            <div class="flex items-center justify-between">
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-full bg-white border-2 border-[#C8FF3E] p-1 flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('images/logo-icon.png') }}" alt="Griyasoft" class="w-full h-full object-contain">
                    </span>
                    <span class="font-black text-base tracking-tight">Griyasoft</span>
                </a>
                <a href="{{ route('register') }}" class="px-3.5 py-1.5 rounded-full bg-[#C8FF3E] text-[#121316] text-xs font-extrabold">
                    Daftar PKL
                </a>
            </div>
            <div class="mt-5 flex items-center justify-between gap-3">
                <div>
                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#005EE0] text-[#C8FF3E] text-[10px] font-extrabold uppercase">Portal PKL</span>
                    <h1 class="mt-2 text-2xl font-black leading-tight tracking-tight">Selamat Datang Kembali</h1>
                    <p class="mt-1 text-xs text-[#EAF2FF]">Masuk sebagai Admin, Mentor, atau Siswa PKL.</p>
                </div>
                <img src="{{ asset('images/characters/login.svg') }}" alt="Login" class="w-24 h-24 object-contain shrink-0">
            </div>
        </div>

        {{-- Left Column: Form Card --}}
        <div class="lg:col-span-5 flex flex-col justify-between px-4 sm:px-8 lg:px-14 py-6 lg:py-8">
            {{-- Desktop Top Bar --}}
            <div class="hidden lg:flex items-center justify-between">
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-full bg-white border-2 border-[#0A74FF] p-1 flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('images/logo-icon.png') }}" alt="Griyasoft" class="w-full h-full object-contain">
                    </span>
                    <span class="font-black text-base tracking-tight text-[#121316]">Griyasoft</span>
                </a>
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white text-xs font-bold text-[#475569] hover:text-[#121316] transition">
                    <x-ui.icon name="arrow-left" class="w-3.5 h-3.5" />
                    <span>Kembali</span>
                </a>
            </div>

            {{-- Form Area --}}
            <div class="w-full max-w-sm mx-auto my-2 lg:my-10 bg-white lg:bg-transparent rounded-[28px] lg:rounded-none p-5 sm:p-6 lg:p-0">
                {{-- Switcher Pill (Masuk / Daftar) --}}
                <div class="p-1 rounded-full bg-[#F3F6FB] lg:bg-white grid grid-cols-2 gap-1 mb-6">
                    <a href="{{ route('login') }}" class="py-2 rounded-full bg-[#121316] text-[#C8FF3E] text-xs font-extrabold text-center">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="py-2 rounded-full text-[#475569] hover:text-[#121316] text-xs font-bold text-center transition">
                        Daftar PKL
                    </a>
                </div>

                <div class="hidden lg:block mb-6">
                    <h1 class="text-3xl font-black text-[#121316] gs-display leading-tight">
                        Selamat Datang Kembali
                    </h1>
                    <p class="mt-2 text-sm text-[#475569]">
                        Masuk untuk akses panel Admin, Mentor, atau Portal Siswa PKL.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-4 px-4 py-3 rounded-2xl bg-[#FFF1F2] text-[#E11D48] text-xs font-bold">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="gs-field-label">Alamat Email *</label>
                        <div class="gs-field-wrap">
                            <svg class="gs-field-icon w-[18px] h-[18px] ml-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@gmail.com"
                                   class="w-full px-3.5 py-3.5 text-sm font-semibold text-[#121316] placeholder:text-[#64748B] outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="gs-field-label">Kata Sandi / Password *</label>
                        <div class="gs-field-wrap">
                            <svg class="gs-field-icon w-[18px] h-[18px] ml-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                            </svg>
                            <input id="login-password" type="password" name="password" required placeholder="Masukkan kata sandi"
                                   class="w-full px-3.5 py-3.5 text-sm font-semibold text-[#121316] placeholder:text-[#64748B] outline-none">
                            <button type="button" onclick="togglePwd('login-password', this)" title="Tampilkan password"
                                    class="mr-3.5 text-[#475569] hover:text-[#0A74FF] transition cursor-pointer">
                                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-0.5">
                        <label class="flex items-center gap-2 text-xs font-semibold text-[#475569] cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-slate-300 text-[#0A74FF] focus:ring-[#0A74FF]">
                            Ingat sesi saya
                        </label>
                    </div>

                    <button type="submit"
                            class="w-full h-[52px] rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-[14px] font-extrabold flex items-center justify-between px-6 transition active:scale-[0.98] cursor-pointer">
                        <span>Masuk Sekarang</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </form>

                <div class="mt-6 text-center text-xs font-semibold text-[#475569]">
                    Belum punya akun siswa PKL?
                    <a href="{{ route('register') }}" class="font-extrabold text-[#0A74FF] hover:underline">Daftar sekarang</a>
                </div>
            </div>

            {{-- Footer --}}
            <div class="text-center lg:text-left text-xs text-[#475569] mt-4 lg:mt-0">
                © {{ date('Y') }} Griyasoft PKL · Banjarnegara
            </div>
        </div>

        {{-- Right Column: Electric Royal Blue Hero Card (Desktop) --}}
        <div class="hidden lg:flex lg:col-span-7 p-4">
            <div class="relative flex-1 rounded-[32px] bg-[#0A74FF] overflow-hidden p-10 flex flex-col justify-between text-white">
                <div class="flex items-center justify-between">
                    <span class="px-3.5 py-1.5 rounded-full bg-[#005EE0] text-[#C8FF3E] text-xs font-extrabold tracking-wide">
                        Griyasoft PKL · Admin, Mentor & Siswa
                    </span>
                    <a href="{{ route('register') }}" class="px-4 py-1.5 rounded-full bg-[#C8FF3E] text-[#121316] text-xs font-extrabold hover:brightness-95 transition">
                        Daftar Siswa PKL
                    </a>
                </div>

                <div class="flex items-center justify-center my-auto">
                    <div class="p-8 rounded-[40px] bg-[#2183FF]">
                        <img src="{{ asset('images/characters/login.svg') }}"
                             alt="Ilustrasi Login Griyasoft"
                             class="w-72 h-72 object-contain select-none">
                    </div>
                </div>

                <div class="max-w-lg">
                    <h2 class="text-3xl xl:text-4xl font-black leading-[1.15] gs-display">
                        Satu platform untuk presensi GPS, jurnal harian, mentoring, dan analitik PKL.
                    </h2>
                </div>
            </div>
        </div>

    </div>

    <script>
        function togglePwd(id) {
            const input = document.getElementById(id || 'login-password');
            if (input) input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>
