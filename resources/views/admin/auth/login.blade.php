<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Griyasoft System</title>
    <x-ui.head />
    <style>
        body { background-color: #FFFFFF; }
        .gs-login-visual {
            background:
                linear-gradient(145deg, rgba(7, 23, 48, 0.84) 0%, rgba(15, 45, 96, 0.68) 55%, rgba(29, 94, 255, 0.72) 100%),
                url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1400&q=80') center/cover no-repeat;
        }
    </style>
</head>
<body class="min-h-screen bg-white text-ink-950 antialiased">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">

        {{-- Left Column: Crisp White Editorial Form --}}
        <div class="lg:col-span-5 flex flex-col justify-between px-6 sm:px-12 lg:px-14 py-8">
            {{-- Top Bar --}}
            <div class="flex items-center justify-between">
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-2.5 group">
                    <span class="w-9 h-9 rounded-full bg-brand-600 text-white font-extrabold text-sm flex items-center justify-center">G</span>
                    <span class="font-extrabold text-base tracking-tight text-ink-950 group-hover:text-brand-600 transition">Griyasoft</span>
                </a>
                <a href="{{ route('landing') }}" class="text-xs font-semibold text-ink-500 hover:text-ink-950 transition">
                    ← Kembali
                </a>
            </div>

            {{-- Form Area --}}
            <div class="w-full max-w-sm mx-auto my-12">
                <span class="inline-block px-3 py-1 rounded-full bg-brand-50 text-brand-700 text-[11px] font-bold uppercase tracking-wider mb-4">
                    Admin Portal
                </span>
                <h1 class="text-3xl font-extrabold text-ink-950 gs-display leading-tight">
                    Selamat Datang Kembali
                </h1>
                <p class="mt-2 text-sm text-ink-500">
                    Masuk untuk mengelola siswa PKL, kehadiran GPS, dan seluruh modul Griyasoft.
                </p>

                @if ($errors->any())
                    <div class="mt-5 px-4 py-3 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}" class="mt-7 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-ink-700 mb-1.5">Email Administrator</label>
                        <input type="email" name="email" value="{{ old('email', 'admin@griyasoft.id') }}" required autofocus
                               class="w-full px-4 py-3 rounded-2xl bg-[#F7F9FC] border border-slate-200 focus:bg-white focus:border-brand-600 focus:ring-2 focus:ring-brand-100 outline-none text-sm font-medium transition">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-ink-700 mb-1.5">Password</label>
                        <div class="relative">
                            <input id="login-password" type="password" name="password" required placeholder="Masukkan password"
                                   class="w-full pl-4 pr-11 py-3 rounded-2xl bg-[#F7F9FC] border border-slate-200 focus:bg-white focus:border-brand-600 focus:ring-2 focus:ring-brand-100 outline-none text-sm font-medium transition">
                            <button type="button" onclick="togglePwd()" title="Tampilkan password"
                                    class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-ink-950 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="flex items-center gap-2 text-xs font-medium text-ink-500 cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                            Ingat sesi saya
                        </label>
                    </div>

                    <div class="pt-2">
                        <x-ui.button type="submit" variant="primary" size="lg" :arrow="true" class="w-full justify-between !py-3">
                            Masuk ke Dashboard
                        </x-ui.button>
                    </div>
                </form>
            </div>

            {{-- Footer --}}
            <div class="text-xs text-slate-400">
                © {{ date('Y') }} Griyasoft System · Banjarnegara
            </div>
        </div>

        {{-- Right Column: Framed Rounded Architectural Blue Visual (Agrone Style) --}}
        <div class="hidden lg:flex lg:col-span-7 p-4">
            <div class="gs-login-visual relative flex-1 rounded-[28px] overflow-hidden p-8 flex flex-col justify-between text-white">
                {{-- Top Pill --}}
                <div class="flex items-center justify-between">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/20 text-xs font-semibold">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        Griyasoft System V2
                    </span>
                    <span class="px-3.5 py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/20 text-xs font-semibold">
                        Sanctum API Ready
                    </span>
                </div>

                {{-- Bottom Floating Bento Card --}}
                <div class="max-w-lg">
                    <h2 class="text-3xl xl:text-4xl font-semibold leading-[1.15] gs-display mb-6">
                        Kendalikan seluruh ekosistem PKL & absensi digital dari satu tempat.
                    </h2>

                    <div class="bg-white/95 backdrop-blur-md text-ink-950 rounded-[22px] p-5 flex items-center justify-between gap-4">
                        <div>
                            <div class="text-xs font-bold text-brand-600 uppercase tracking-wider">Terintegrasi Mobile</div>
                            <div class="text-sm font-bold text-ink-950 mt-0.5">Absensi GPS, Rekap Peserta, & Pembukuan Kas</div>
                            <p class="text-xs text-ink-500 mt-1">18 modul manajemen siap pakai dalam satu dashboard cepat.</p>
                        </div>
                        <span class="w-10 h-10 rounded-full bg-brand-600 text-white flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        function togglePwd() {
            const input = document.getElementById('login-password');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>
