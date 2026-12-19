<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0A74FF">
    <link rel="manifest" href="/manifest.webmanifest">
    <title>Daftar PKL — Griyasoft</title>
    <x-ui.head />
    <style>
        body { background-color: #F3F6FB; color: #0F172A; }
    </style>
</head>
<body class="min-h-screen bg-[#F3F6FB] antialiased">
    <div class="min-h-screen lg:h-screen lg:overflow-hidden grid grid-cols-1 lg:grid-cols-12">

        {{-- Mobile Blue Hero Header (< lg) --}}
        <div class="lg:hidden bg-[#0A74FF] rounded-b-[32px] px-5 pt-5 pb-6 text-white">
            <div class="flex items-center justify-between">
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-full bg-white border-2 border-[#C8FF3E] p-1 flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('images/logo-icon.png') }}" alt="Griyasoft" class="w-full h-full object-contain">
                    </span>
                    <span class="font-black text-base tracking-tight">Griyasoft</span>
                </a>
                <a href="{{ route('login') }}" class="px-3.5 py-1.5 rounded-full bg-[#005EE0] text-white text-xs font-extrabold">
                    Masuk
                </a>
            </div>
            <div class="mt-4 flex items-center justify-between gap-3">
                <div>
                    <span id="mobileStepBadge" class="inline-block px-2.5 py-0.5 rounded-full bg-[#C8FF3E] text-[#121316] text-[10px] font-extrabold uppercase">Langkah 1 / 4</span>
                    <h1 id="mobileStepTitle" class="mt-1.5 text-xl font-black leading-tight tracking-tight">Buat Akun Login</h1>
                    <p id="mobileStepDesc" class="mt-0.5 text-xs text-[#EAF2FF]">Gunakan email aktif dan password yang aman.</p>
                </div>
                <img id="mobileStepImg" src="{{ asset('images/characters/register_account.svg') }}" alt="Step" class="w-20 h-20 object-contain shrink-0">
            </div>
        </div>

        {{-- Left Column: Compact Non-Scrolling 4-Step Wizard --}}
        <div class="lg:col-span-6 flex flex-col justify-between px-4 sm:px-8 lg:px-14 py-5 lg:py-7 lg:h-screen lg:overflow-y-auto">
            {{-- Desktop Header --}}
            <div class="hidden lg:flex items-center justify-between shrink-0">
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-full bg-white border-2 border-[#0A74FF] p-1 flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('images/logo-icon.png') }}" alt="Griyasoft" class="w-full h-full object-contain">
                    </span>
                    <span class="font-black text-base tracking-tight text-[#121316]">Griyasoft</span>
                </a>
                <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-white text-xs font-bold text-[#475569] hover:text-[#121316] transition">
                    <span>Sudah punya akun?</span>
                    <span class="text-[#0A74FF] font-extrabold">Masuk</span>
                </a>
            </div>

            {{-- Form Card --}}
            <div class="w-full max-w-[440px] mx-auto my-3 lg:my-auto bg-white rounded-[28px] p-5 sm:p-6">
                {{-- Switcher Pill --}}
                <div class="p-1 rounded-full bg-[#F3F6FB] grid grid-cols-2 gap-1 mb-5">
                    <a href="{{ route('login') }}" class="py-2 rounded-full text-[#475569] hover:text-[#121316] text-xs font-bold text-center transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="py-2 rounded-full bg-[#121316] text-[#C8FF3E] text-xs font-extrabold text-center">
                        Daftar PKL
                    </a>
                </div>

                {{-- 4-Step Progress Bar --}}
                <div class="flex items-center gap-1.5 mb-5">
                    @foreach ([1 => 'Akun', 2 => 'Profil', 3 => 'Sekolah', 4 => 'Jadwal'] as $num => $lbl)
                        <button type="button" onclick="goStep({{ $num }})" class="flex-1 text-left group cursor-pointer">
                            <div id="stepBar{{ $num }}" class="h-1.5 rounded-full transition-colors {{ $num === 1 ? 'bg-[#0A74FF]' : 'bg-[#E2E8F2]' }}"></div>
                            <span id="stepLbl{{ $num }}" class="block mt-1 text-[10px] font-extrabold uppercase tracking-wider {{ $num === 1 ? 'text-[#0A74FF]' : 'text-[#94A3B8]' }}">{{ $num }}. {{ $lbl }}</span>
                        </button>
                    @endforeach
                </div>

                @if ($errors->any())
                    <div class="mb-4 px-4 py-3 rounded-2xl bg-[#FFF1F2] text-[#E11D48] text-xs font-bold space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <div>• {{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form id="registerWizardForm" method="POST" action="{{ route('register.post') }}" autocomplete="off" class="space-y-4">
                    @csrf

                    {{-- STEP 1: Akun Login (1:1 Reference UI + Live Typing Pills) --}}
                    <div id="stepPane1" class="step-pane space-y-4">
                        <div>
                            <label class="gs-field-label">Alamat Email *</label>
                            <div class="gs-field-wrap">
                                <svg class="gs-field-icon w-[18px] h-[18px] ml-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                <input id="regEmail" type="email" name="email" value="{{ old('email') }}" required autocomplete="new-email" placeholder="nama@gmail.com"
                                       class="w-full px-3.5 py-3.5 text-sm font-semibold text-[#121316] placeholder:text-[#64748B] outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="gs-field-label">Kata Sandi / Password *</label>
                            <div class="gs-field-wrap">
                                <svg class="gs-field-icon w-[18px] h-[18px] ml-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                </svg>
                                <input id="regPassword" type="password" name="password" required minlength="6" autocomplete="new-password" oninput="updatePasswordChecks()" placeholder="Minimal 6 karakter"
                                       class="w-full px-3.5 py-3.5 text-sm font-semibold text-[#121316] placeholder:text-[#64748B] outline-none">
                                <button type="button" onclick="toggleRegPwd('regPassword')" title="Tampilkan sandi" class="mr-3.5 text-[#475569] hover:text-[#0A74FF] transition cursor-pointer">
                                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label class="gs-field-label">Konfirmasi Kata Sandi *</label>
                            <div class="gs-field-wrap">
                                <svg class="gs-field-icon w-[18px] h-[18px] ml-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                                <input id="regPasswordConfirm" type="password" name="password_confirmation" required minlength="6" autocomplete="new-password" oninput="updatePasswordChecks()" placeholder="Ulangi kata sandi"
                                       class="w-full px-3.5 py-3.5 text-sm font-semibold text-[#121316] placeholder:text-[#64748B] outline-none">
                                <button type="button" onclick="toggleRegPwd('regPasswordConfirm')" title="Tampilkan sandi" class="mr-3.5 text-[#475569] hover:text-[#0A74FF] transition cursor-pointer">
                                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        {{-- Live Validation Pills (Exact 1:1 with Reference Screenshot) --}}
                        <div class="flex flex-wrap items-center gap-2 pt-0.5">
                            <span id="pillMinLen" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#EEF3FA] text-[#334863] text-[11.5px] font-bold transition">
                                <svg id="iconMinLen" class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/></svg>
                                <span>Min. 6 karakter</span>
                            </span>
                            <span id="pillMatch" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#EEF3FA] text-[#334863] text-[11.5px] font-bold transition">
                                <svg id="iconMatch" class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/></svg>
                                <span>Sandi cocok</span>
                            </span>
                        </div>
                    </div>

                    {{-- STEP 2: Data Diri --}}
                    <div id="stepPane2" class="step-pane hidden space-y-3.5">
                        <div>
                            <label class="gs-field-label">Nama Lengkap *</label>
                            <div class="gs-field-wrap">
                                <svg class="gs-field-icon w-[18px] h-[18px] ml-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama lengkap siswa"
                                       class="w-full px-3.5 py-3.5 text-sm font-semibold text-[#121316] placeholder:text-[#64748B] outline-none">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="gs-field-label">Gender *</label>
                                <div class="gs-field-wrap">
                                    <select name="gender" required class="w-full px-4 py-3.5 text-sm font-semibold text-[#121316] outline-none cursor-pointer">
                                        <option value="LAKI-LAKI" @selected(old('gender') === 'LAKI-LAKI')>LAKI-LAKI</option>
                                        <option value="PEREMPUAN" @selected(old('gender') === 'PEREMPUAN')>PEREMPUAN</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="gs-field-label">No. HP / WA *</label>
                                <div class="gs-field-wrap">
                                    <svg class="gs-field-icon w-[17px] h-[17px] ml-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="0812xxxxxxxx"
                                           class="w-full px-3 py-3.5 text-sm font-semibold text-[#121316] placeholder:text-[#64748B] outline-none">
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="gs-field-label">Alamat Rumah *</label>
                            <div class="gs-field-wrap !items-start">
                                <svg class="gs-field-icon w-[18px] h-[18px] ml-4 mt-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><circle cx="12" cy="11" r="3"/>
                                </svg>
                                <textarea name="address" rows="2" required placeholder="Alamat lengkap tempat tinggal"
                                          class="w-full px-3.5 py-3 text-sm font-semibold text-[#121316] placeholder:text-[#64748B] outline-none">{{ old('address') }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- STEP 3: Sekolah & Jurusan --}}
                    <div id="stepPane3" class="step-pane hidden space-y-4">
                        <div>
                            <label class="gs-field-label">Asal Sekolah *</label>
                            <div class="gs-field-wrap">
                                <svg class="gs-field-icon w-[18px] h-[18px] ml-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/>
                                </svg>
                                <select name="school_id" id="schoolSelect" class="w-full px-3.5 py-3.5 text-sm font-semibold text-[#121316] outline-none cursor-pointer">
                                    <option value="">Pilih sekolah</option>
                                    @foreach ($schools as $sc)
                                        <option value="{{ $sc->id }}" @selected(old('school_id') == $sc->id)>{{ $sc->name }}</option>
                                    @endforeach
                                </select>
                                <input type="text" name="school_name" id="schoolCustom" value="{{ old('school_name') }}" placeholder="Ketik nama sekolah baru"
                                       class="hidden w-full px-3.5 py-3.5 text-sm font-semibold text-[#121316] placeholder:text-[#64748B] outline-none">
                            </div>
                            <button type="button" onclick="toggleCustom('schoolSelect','schoolCustom',this)" class="mt-1.5 text-[11px] font-extrabold text-[#0A74FF] hover:underline cursor-pointer">
                                + Sekolah tidak ada di daftar?
                            </button>
                        </div>

                        <div>
                            <label class="gs-field-label">Program Keahlian *</label>
                            <div class="gs-field-wrap">
                                <svg class="gs-field-icon w-[18px] h-[18px] ml-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                                <select name="major_id" id="majorSelect" class="w-full px-3.5 py-3.5 text-sm font-semibold text-[#121316] outline-none cursor-pointer">
                                    <option value="">Pilih jurusan</option>
                                    @foreach ($majors as $mj)
                                        <option value="{{ $mj->id }}" @selected(old('major_id') == $mj->id)>{{ $mj->name }}</option>
                                    @endforeach
                                </select>
                                <input type="text" name="major_name" id="majorCustom" value="{{ old('major_name') }}" placeholder="Ketik nama jurusan baru"
                                       class="hidden w-full px-3.5 py-3.5 text-sm font-semibold text-[#121316] placeholder:text-[#64748B] outline-none">
                            </div>
                            <button type="button" onclick="toggleCustom('majorSelect','majorCustom',this)" class="mt-1.5 text-[11px] font-extrabold text-[#0A74FF] hover:underline cursor-pointer">
                                + Jurusan tidak ada di daftar?
                            </button>
                        </div>
                    </div>

                    {{-- STEP 4: Periode & Perlengkapan --}}
                    <div id="stepPane4" class="step-pane hidden space-y-4">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="gs-field-label">Tanggal Mulai *</label>
                                <div class="gs-field-wrap">
                                    <input type="date" name="start_date" value="{{ old('start_date', today()->toDateString()) }}" required
                                           class="w-full px-4 py-3.5 text-sm font-semibold text-[#121316] outline-none">
                                </div>
                            </div>
                            <div>
                                <label class="gs-field-label">Durasi PKL *</label>
                                <div class="gs-field-wrap">
                                    <select name="duration_months" required class="w-full px-4 py-3.5 text-sm font-semibold text-[#121316] outline-none cursor-pointer">
                                        @foreach ([3, 4, 5, 6, 9, 12] as $mo)
                                            <option value="{{ $mo }}" @selected((int) old('duration_months', 6) === $mo)>{{ $mo }} Bulan</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <label class="p-3.5 rounded-[18px] bg-[#F4F7FC] border-2 border-transparent has-[:checked]:border-[#0A74FF] has-[:checked]:bg-[#EAF2FF] flex items-center gap-2.5 cursor-pointer transition">
                                <input type="checkbox" name="has_laptop" value="1" @checked(old('has_laptop', true)) class="rounded text-[#0A74FF]">
                                <span class="text-xs font-extrabold text-[#121316]">Bawa Laptop</span>
                            </label>
                            <label class="p-3.5 rounded-[18px] bg-[#F4F7FC] border-2 border-transparent has-[:checked]:border-[#0A74FF] has-[:checked]:bg-[#EAF2FF] flex items-center gap-2.5 cursor-pointer transition">
                                <input type="checkbox" name="is_boarding" value="1" @checked(old('is_boarding')) class="rounded text-[#0A74FF]">
                                <span class="text-xs font-extrabold text-[#121316]">Tinggal di Kos</span>
                            </label>
                        </div>

                        <div class="p-3.5 rounded-[18px] bg-[#ECFFAD] text-[#121316] text-[11.5px] font-semibold">
                            Setelah mendaftar, akun berstatus <span class="font-black">PENDING</span> hingga disetujui Admin Griyasoft.
                        </div>
                    </div>

                    {{-- Navigation Buttons --}}
                    <div class="pt-2 flex items-center gap-2.5">
                        <button type="button" id="prevBtn" onclick="prevStep()"
                                class="hidden h-[50px] px-5 rounded-full bg-[#F3F6FB] hover:bg-[#EAF2FF] text-[#121316] text-xs font-extrabold cursor-pointer transition">
                            Kembali
                        </button>
                        <button type="button" id="nextBtn" onclick="nextStep()"
                                class="flex-1 h-[50px] px-6 rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-[13.5px] font-extrabold flex items-center justify-between cursor-pointer transition active:scale-[0.98]">
                            <span>Lanjut</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                        <button type="submit" id="submitBtn"
                                class="hidden flex-1 h-[50px] px-6 rounded-full bg-[#0A74FF] hover:bg-[#005EE0] text-white text-[13.5px] font-extrabold flex items-center justify-between cursor-pointer transition active:scale-[0.98]">
                            <span>Kirim Pendaftaran</span>
                            <svg class="w-4 h-4 text-[#C8FF3E]" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </button>
                    </div>
                </form>
            </div>

            <div class="text-center lg:text-left text-xs text-[#475569] shrink-0">
                © {{ date('Y') }} Griyasoft PKL · Banjarnegara
            </div>
        </div>

        {{-- Right Column: Balanced Electric Blue Visual Panel --}}
        <div class="hidden lg:flex lg:col-span-6 p-4 lg:h-screen">
            <div class="relative flex-1 rounded-[32px] bg-[#0A74FF] p-8 xl:p-10 flex flex-col justify-between text-white overflow-hidden">
                <div class="flex items-center justify-between">
                    <span id="deskStepBadge" class="px-3.5 py-1.5 rounded-full bg-[#C8FF3E] text-[#121316] text-xs font-extrabold">
                        Langkah 1 dari 4
                    </span>
                    <span class="px-3 py-1.5 rounded-full bg-[#005EE0] text-white text-xs font-bold">
                        Registrasi Siswa PKL
                    </span>
                </div>

                <div class="flex flex-col items-center text-center my-auto px-4">
                    <div class="w-64 h-64 rounded-[36px] bg-white/15 p-6 flex items-center justify-center">
                        <img id="deskStepImg" src="{{ asset('images/characters/register_account.svg') }}"
                             alt="Ilustrasi Pendaftaran"
                             class="w-full h-full object-contain select-none">
                    </div>
                    <h2 id="deskStepTitle" class="mt-7 text-2xl xl:text-3xl font-black leading-tight tracking-tight max-w-md">
                        Buat Akun Login PKL
                    </h2>
                    <p id="deskStepDesc" class="mt-2 text-sm text-[#EAF2FF] max-w-sm">
                        Gunakan email aktif untuk menerima informasi approval dan melakukan presensi harian.
                    </p>
                </div>

                <div class="grid grid-cols-4 gap-2">
                    @foreach ([1 => 'Akun', 2 => 'Profil', 3 => 'Sekolah', 4 => 'Jadwal'] as $num => $lbl)
                        <div id="deskPill{{ $num }}" class="px-3 py-2 rounded-2xl text-center text-[11px] font-extrabold transition {{ $num === 1 ? 'bg-[#C8FF3E] text-[#121316]' : 'bg-[#005EE0] text-white/80' }}">
                            {{ $num }}. {{ $lbl }}
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <script>
        const stepMeta = {
            1: {
                title: 'Buat Akun Login PKL',
                desc: 'Gunakan email aktif untuk menerima informasi approval dan melakukan presensi harian.',
                img: "{{ asset('images/characters/register_account.svg') }}",
            },
            2: {
                title: 'Lengkapi Data Diri',
                desc: 'Identitas siswa membantu mentor dan admin mengenali peserta bimbingan.',
                img: "{{ asset('images/characters/register_profile.svg') }}",
            },
            3: {
                title: 'Asal Sekolah & Jurusan',
                desc: 'Hubungkan akun Anda dengan sekolah partner dan program keahlian.',
                img: "{{ asset('images/characters/register_school.svg') }}",
            },
            4: {
                title: 'Rencana & Jadwal PKL',
                desc: 'Atur tanggal mulai, durasi PKL, serta kebutuhan laptop atau tempat kos.',
                img: "{{ asset('images/characters/register_plan.svg') }}",
            },
        };

        let currentStep = 1;

        function goStep(n) {
            if (n < 1 || n > 4) return;
            currentStep = n;
            document.querySelectorAll('.step-pane').forEach((el, idx) => {
                el.classList.toggle('hidden', idx + 1 !== n);
            });
            for (let i = 1; i <= 4; i++) {
                const bar = document.getElementById('stepBar' + i);
                const lbl = document.getElementById('stepLbl' + i);
                const dp = document.getElementById('deskPill' + i);
                if (bar) bar.className = 'h-1.5 rounded-full transition-colors ' + (i <= n ? 'bg-[#0A74FF]' : 'bg-[#E2E8F2]');
                if (lbl) lbl.className = 'block mt-1 text-[10px] font-extrabold uppercase tracking-wider ' + (i <= n ? 'text-[#0A74FF]' : 'text-[#94A3B8]');
                if (dp) dp.className = 'px-3 py-2 rounded-2xl text-center text-[11px] font-extrabold transition ' + (i === n ? 'bg-[#C8FF3E] text-[#121316]' : 'bg-[#005EE0] text-white/80');
            }
            const meta = stepMeta[n];
            document.getElementById('deskStepBadge').textContent = `Langkah ${n} dari 4`;
            document.getElementById('deskStepTitle').textContent = meta.title;
            document.getElementById('deskStepDesc').textContent = meta.desc;
            document.getElementById('deskStepImg').src = meta.img;
            document.getElementById('mobileStepBadge').textContent = `Langkah ${n} / 4`;
            document.getElementById('mobileStepTitle').textContent = meta.title;
            document.getElementById('mobileStepDesc').textContent = meta.desc;
            document.getElementById('mobileStepImg').src = meta.img;

            document.getElementById('prevBtn').classList.toggle('hidden', n === 1);
            document.getElementById('nextBtn').classList.toggle('hidden', n === 4);
            document.getElementById('submitBtn').classList.toggle('hidden', n !== 4);
        }

        function toggleRegPwd(id) {
            const el = document.getElementById(id);
            if (el) el.type = el.type === 'password' ? 'text' : 'password';
        }

        function setPillState(pillId, iconId, ok) {
            const pill = document.getElementById(pillId);
            const icon = document.getElementById(iconId);
            if (!pill || !icon) return;
            if (ok) {
                pill.className = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#ECFDF5] text-[#059669] text-[11.5px] font-extrabold transition';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>';
            } else {
                pill.className = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#EEF3FA] text-[#334863] text-[11.5px] font-bold transition';
                icon.innerHTML = '<circle cx="12" cy="12" r="9"/>';
            }
        }

        function updatePasswordChecks() {
            const p1 = document.getElementById('regPassword')?.value || '';
            const p2 = document.getElementById('regPasswordConfirm')?.value || '';
            setPillState('pillMinLen', 'iconMinLen', p1.length >= 6);
            setPillState('pillMatch', 'iconMatch', p1.length >= 6 && p1 === p2);
        }

        function nextStep() {
            const pane = document.getElementById('stepPane' + currentStep);
            const inputs = pane.querySelectorAll('input[required], select[required], textarea[required]');
            for (const input of inputs) {
                if (!input.checkValidity()) {
                    input.reportValidity();
                    return;
                }
            }
            if (currentStep === 1) {
                const p1 = document.getElementById('regPassword')?.value || '';
                const p2 = document.getElementById('regPasswordConfirm')?.value || '';
                if (p1 !== p2) {
                    const conf = document.getElementById('regPasswordConfirm');
                    conf.setCustomValidity('Konfirmasi kata sandi harus cocok.');
                    conf.reportValidity();
                    conf.setCustomValidity('');
                    return;
                }
            }
            goStep(currentStep + 1);
            const nextInput = document.querySelector('#stepPane' + currentStep + ' input:not(.hidden), #stepPane' + currentStep + ' select:not(.hidden)');
            if (nextInput) nextInput.focus();
        }
        function prevStep() { goStep(currentStep - 1); }

        document.getElementById('registerWizardForm')?.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA' && currentStep < 4) {
                e.preventDefault();
                nextStep();
            }
        });

        function toggleCustom(selectId, inputId, btn) {
            const sel = document.getElementById(selectId);
            const inp = document.getElementById(inputId);
            const showingCustom = !inp.classList.contains('hidden');
            if (showingCustom) {
                inp.classList.add('hidden');
                inp.value = '';
                sel.classList.remove('hidden');
                btn.textContent = btn.textContent.replace('Kembali ke daftar', 'Tidak ada di daftar?');
            } else {
                sel.value = '';
                sel.classList.add('hidden');
                inp.classList.remove('hidden');
                inp.focus();
                btn.textContent = '← Kembali ke daftar';
            }
        }
    </script>
</body>
</html>
