<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0A74FF">
    <link rel="manifest" href="/manifest.webmanifest">
    <title>Daftar PKL | Griyasoft</title>
    <x-ui.head />
    <style>
        body { background-color: #F3F6FB; color: #121316; }
        .gs-clean-input {
            width: 100%;
            border-radius: 16px;
            background-color: #F8FAFC;
            border: 1.5px solid #E2E8F0;
            color: #121316;
            font-size: 13.5px;
            font-weight: 600;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }
        .gs-clean-input:focus-within,
        .gs-clean-input:focus {
            background-color: #FFFFFF;
            border-color: #0A74FF;
            outline: none;
        }
        .gs-clean-input select {
            width: 100%;
            -webkit-appearance: none;
            appearance: none;
            padding-right: 1.5rem;
        }
        .gs-clean-error {
            border-color: #E11D48 !important;
            background-color: #FFF1F2 !important;
        }
    </style>
</head>
<body id="gs-site-no-shadows" class="min-h-screen bg-[#F3F6FB] antialiased">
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
                <a href="{{ route('login') }}" class="px-4 py-1.5 rounded-full bg-[#005EE0] text-white text-xs font-extrabold">
                    Masuk
                </a>
            </div>
            <div class="mt-4 flex items-center justify-between gap-4">
                <div class="min-w-0 flex-1">
                    <span id="mobileStepBadge" class="inline-block px-2.5 py-0.5 rounded-full bg-[#C8FF3E] text-[#121316] text-[10px] font-extrabold uppercase">Langkah 1 / 4</span>
                    <h1 id="mobileStepTitle" class="mt-2 text-xl font-black leading-tight tracking-tight">Buat Akun Login</h1>
                    <p id="mobileStepDesc" class="mt-1 text-xs text-[#EAF2FF] leading-relaxed">Gunakan email aktif dan password yang aman.</p>
                </div>
                <div class="w-20 h-20 rounded-[22px] bg-[#2183FF] p-2 flex items-center justify-center shrink-0">
                    <img id="mobileStepImg" src="{{ asset('images/characters/register_account.svg') }}" alt="Step" class="w-full h-full object-contain">
                </div>
            </div>
        </div>

        {{-- Left Column: Clean 4-Step Wizard --}}
        <div class="lg:col-span-6 flex flex-col justify-between px-4 sm:px-8 lg:px-12 py-5 lg:py-7 lg:h-screen lg:overflow-y-auto">
            {{-- Desktop Top Header --}}
            <div class="hidden lg:flex items-center justify-between shrink-0">
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-full bg-white border-2 border-[#0A74FF] p-1 flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('images/logo-icon.png') }}" alt="Griyasoft" class="w-full h-full object-contain">
                    </span>
                    <span class="font-black text-base tracking-tight text-[#121316]">Griyasoft</span>
                </a>
                <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white border border-[#E2E8F0] hover:border-[#0A74FF] text-xs font-bold text-[#475569] hover:text-[#121316] transition">
                    <span>Sudah punya akun?</span>
                    <span class="text-[#0A74FF] font-extrabold">Masuk</span>
                </a>
            </div>

            {{-- Form Card --}}
            <div class="w-full max-w-[480px] mx-auto my-4 lg:my-auto bg-white rounded-[28px] border border-[#E2E8F0] p-6 sm:p-7">
                {{-- Switcher Pill --}}
                <div class="p-1 rounded-full bg-[#F1F5F9] grid grid-cols-2 gap-1 mb-5">
                    <a href="{{ route('login') }}" class="py-2 rounded-full text-[#475569] hover:text-[#121316] text-xs font-bold text-center transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="py-2 rounded-full bg-[#121316] text-[#C8FF3E] text-xs font-extrabold text-center">
                        Daftar PKL
                    </a>
                </div>

                @if ($errors->any())
                    <div class="mb-5 px-4 py-3 rounded-2xl bg-[#E11D48] text-white text-xs font-bold space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <div>&bull; {{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <div id="stepErrorBox" class="hidden mb-4 px-4 py-3 rounded-2xl bg-[#E11D48] text-white text-xs font-bold"></div>

                <form id="registerWizardForm" method="POST" action="{{ route('register.post') }}" novalidate autocomplete="off" class="space-y-4">
                    @csrf

                    {{-- STEP 1: Akun Login --}}
                    <div id="stepPane1" class="step-pane space-y-4">
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-[#475569] mb-1.5">Alamat Email *</label>
                            <div class="gs-clean-input flex items-center px-3.5 h-12 gap-2.5">
                                <x-ui.icon name="mail" class="w-4 h-4 text-[#64748B] shrink-0" />
                                <input id="regEmail" type="email" name="email" value="{{ old('email') }}" required autocomplete="new-email" oninput="updateAccountChecks()" placeholder="nama@gmail.com"
                                       class="w-full text-[13.5px] font-semibold text-[#121316] placeholder:text-[#94A3B8]">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-[#475569] mb-1.5">Kata Sandi / Password *</label>
                            <div class="gs-clean-input flex items-center px-3.5 h-12 gap-2.5">
                                <x-ui.icon name="shield" class="w-4 h-4 text-[#64748B] shrink-0" />
                                <input id="regPassword" type="password" name="password" required minlength="6" autocomplete="new-password" oninput="updateAccountChecks()" placeholder="Minimal 6 karakter"
                                       class="w-full text-[13.5px] font-semibold text-[#121316] placeholder:text-[#94A3B8]">
                                <button type="button" onclick="toggleRegPwd('regPassword')" title="Tampilkan sandi" class="text-[11px] font-extrabold text-[#0A74FF] shrink-0 cursor-pointer">
                                    Lihat
                                </button>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-[#475569] mb-1.5">Konfirmasi Kata Sandi *</label>
                            <div class="gs-clean-input flex items-center px-3.5 h-12 gap-2.5">
                                <x-ui.icon name="check" class="w-4 h-4 text-[#64748B] shrink-0" />
                                <input id="regPasswordConfirm" type="password" name="password_confirmation" required minlength="6" autocomplete="new-password" oninput="updateAccountChecks()" placeholder="Ulangi kata sandi"
                                       class="w-full text-[13.5px] font-semibold text-[#121316] placeholder:text-[#94A3B8]">
                                <button type="button" onclick="toggleRegPwd('regPasswordConfirm')" title="Tampilkan sandi" class="text-[11px] font-extrabold text-[#0A74FF] shrink-0 cursor-pointer">
                                    Lihat
                                </button>
                            </div>
                        </div>

                        {{-- Live Solid Validation Pills --}}
                        <div class="grid grid-cols-3 gap-2 pt-1">
                            <span id="pillEmailOk" class="inline-flex items-center justify-center gap-1.5 py-2 px-2 rounded-full bg-[#F1F5F9] text-[#475569] text-[11px] font-extrabold transition">
                                <span>Email valid</span>
                            </span>
                            <span id="pillMinLen" class="inline-flex items-center justify-center gap-1.5 py-2 px-2 rounded-full bg-[#F1F5F9] text-[#475569] text-[11px] font-extrabold transition">
                                <span>Min. 6 huruf</span>
                            </span>
                            <span id="pillMatch" class="inline-flex items-center justify-center gap-1.5 py-2 px-2 rounded-full bg-[#F1F5F9] text-[#475569] text-[11px] font-extrabold transition">
                                <span>Sandi cocok</span>
                            </span>
                        </div>
                    </div>

                    {{-- STEP 2: Data Diri --}}
                    <div id="stepPane2" class="step-pane hidden space-y-4">
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-[#475569] mb-1.5">Nama Lengkap *</label>
                            <div class="gs-clean-input flex items-center px-3.5 h-12 gap-2.5">
                                <x-ui.icon name="users" class="w-4 h-4 text-[#64748B] shrink-0" />
                                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama lengkap sesuai identitas"
                                       class="w-full text-[13.5px] font-semibold text-[#121316] placeholder:text-[#94A3B8]">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-[#475569] mb-1.5">Jenis Kelamin *</label>
                            <div class="grid grid-cols-2 gap-2.5">
                                <label class="cursor-pointer">
                                    <input type="radio" name="gender" value="LAKI-LAKI" class="peer sr-only" @checked(old('gender', 'LAKI-LAKI') === 'LAKI-LAKI')>
                                    <div class="h-11 rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0] peer-checked:bg-[#121316] peer-checked:border-[#121316] peer-checked:text-[#C8FF3E] text-[#475569] text-xs font-extrabold flex items-center justify-center transition">
                                        Laki-laki
                                    </div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="gender" value="PEREMPUAN" class="peer sr-only" @checked(old('gender') === 'PEREMPUAN')>
                                    <div class="h-11 rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0] peer-checked:bg-[#121316] peer-checked:border-[#121316] peer-checked:text-[#C8FF3E] text-[#475569] text-xs font-extrabold flex items-center justify-center transition">
                                        Perempuan
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-[#475569] mb-1.5">No. Telepon / WhatsApp *</label>
                            <div class="gs-clean-input flex items-center px-3.5 h-12 gap-2.5">
                                <x-ui.icon name="phone" class="w-4 h-4 text-[#64748B] shrink-0" />
                                <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="0812xxxxxxxx"
                                       class="w-full text-[13.5px] font-semibold text-[#121316] placeholder:text-[#94A3B8] gs-tabular">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-[#475569] mb-1.5">Alamat Lengkap *</label>
                            <div class="gs-clean-input flex items-start px-3.5 py-3 gap-2.5">
                                <x-ui.icon name="map-pin" class="w-4 h-4 text-[#64748B] mt-0.5 shrink-0" />
                                <textarea name="address" rows="2" required placeholder="Alamat tempat tinggal saat ini..."
                                          class="w-full text-[13.5px] font-semibold text-[#121316] placeholder:text-[#94A3B8] resize-none">{{ old('address') }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- STEP 3: Sekolah & Jurusan --}}
                    <div id="stepPane3" class="step-pane hidden space-y-4">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                <label class="text-[11px] font-extrabold uppercase tracking-wider text-[#475569]">Asal Sekolah *</label>
                                <button type="button" onclick="toggleCustom('schoolSelect','schoolCustom',this)"
                                        class="px-2.5 py-0.5 rounded-full bg-[#EAF2FF] text-[#0A74FF] text-[10.5px] font-extrabold cursor-pointer transition">
                                    Ketik manual
                                </button>
                            </div>
                            <div class="gs-clean-input flex items-center px-3.5 h-12 gap-2.5">
                                <x-ui.icon name="school" class="w-4 h-4 text-[#64748B] shrink-0" />
                                <select name="school_id" id="schoolSelect" class="w-full text-[13.5px] font-semibold text-[#121316] cursor-pointer">
                                    <option value="">Pilih asal sekolah</option>
                                    @foreach ($schools as $sc)
                                        <option value="{{ $sc->id }}" @selected(old('school_id') == $sc->id)>{{ $sc->name }}</option>
                                    @endforeach
                                </select>
                                <x-ui.icon name="chevron-down" id="schoolChevron" class="w-4 h-4 text-[#64748B] shrink-0 pointer-events-none" />
                                <input type="text" name="school_name" id="schoolCustom" value="{{ old('school_name') }}" placeholder="Ketik nama sekolah lengkap"
                                       class="hidden w-full text-[13.5px] font-semibold text-[#121316] placeholder:text-[#94A3B8]">
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                <label class="text-[11px] font-extrabold uppercase tracking-wider text-[#475569]">Program Keahlian *</label>
                                <button type="button" onclick="toggleCustom('majorSelect','majorCustom',this)"
                                        class="px-2.5 py-0.5 rounded-full bg-[#EAF2FF] text-[#0A74FF] text-[10.5px] font-extrabold cursor-pointer transition">
                                    Ketik manual
                                </button>
                            </div>
                            <div class="gs-clean-input flex items-center px-3.5 h-12 gap-2.5">
                                <x-ui.icon name="book" class="w-4 h-4 text-[#64748B] shrink-0" />
                                <select name="major_id" id="majorSelect" class="w-full text-[13.5px] font-semibold text-[#121316] cursor-pointer">
                                    <option value="">Pilih program keahlian</option>
                                    @foreach ($majors as $mj)
                                        <option value="{{ $mj->id }}" @selected(old('major_id') == $mj->id)>{{ $mj->name }}</option>
                                    @endforeach
                                </select>
                                <x-ui.icon name="chevron-down" id="majorChevron" class="w-4 h-4 text-[#64748B] shrink-0 pointer-events-none" />
                                <input type="text" name="major_name" id="majorCustom" value="{{ old('major_name') }}" placeholder="Ketik nama jurusan"
                                       class="hidden w-full text-[13.5px] font-semibold text-[#121316] placeholder:text-[#94A3B8]">
                            </div>
                        </div>
                    </div>

                    {{-- STEP 4: Jadwal & Fasilitas --}}
                    <div id="stepPane4" class="step-pane hidden space-y-4">
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-[#475569] mb-1.5">Tanggal Mulai PKL *</label>
                            <div class="gs-clean-input flex items-center px-3.5 h-12 gap-2.5">
                                <x-ui.icon name="calendar" class="w-4 h-4 text-[#64748B] shrink-0" />
                                <input type="date" name="start_date" value="{{ old('start_date', today()->toDateString()) }}" required
                                       class="w-full text-[13.5px] font-semibold text-[#121316] gs-tabular">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-[#475569] mb-1.5">Durasi PKL *</label>
                            <div class="grid grid-cols-3 sm:grid-cols-6 gap-2">
                                @foreach ([3, 4, 5, 6, 9, 12] as $mo)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="duration_months" value="{{ $mo }}" class="peer sr-only" @checked((int) old('duration_months', 6) === $mo)>
                                        <div class="h-10 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] peer-checked:bg-[#0A74FF] peer-checked:border-[#0A74FF] peer-checked:text-white text-[#121316] text-xs font-extrabold flex items-center justify-center gs-tabular transition">
                                            {{ $mo }} Bln
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-[#475569] mb-1.5">Laptop &amp; Tempat Tinggal</label>
                            <div class="grid grid-cols-2 gap-2.5">
                                <label class="cursor-pointer">
                                    <input type="checkbox" name="has_laptop" value="1" @checked(old('has_laptop', true)) class="peer sr-only">
                                    <div class="p-3.5 rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0] peer-checked:bg-[#121316] peer-checked:border-[#121316] peer-checked:text-white text-[#121316] transition">
                                        <div class="text-xs font-extrabold">Bawa Laptop</div>
                                        <div class="text-[10.5px] font-semibold opacity-80 mt-0.5">Milik sendiri</div>
                                    </div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="checkbox" name="is_boarding" value="1" @checked(old('is_boarding')) class="peer sr-only">
                                    <div class="p-3.5 rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0] peer-checked:bg-[#0A74FF] peer-checked:border-[#0A74FF] peer-checked:text-white text-[#121316] transition">
                                        <div class="text-xs font-extrabold">Tinggal di Kos</div>
                                        <div class="text-[10.5px] font-semibold opacity-80 mt-0.5">Rp 300rb / PP 100rb</div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div class="px-4 py-3 rounded-2xl bg-[#C8FF3E] text-[#121316] text-[11.5px] font-bold">
                            Setelah mendaftar, akun berstatus <span class="font-black">PENDING</span> hingga disetujui Admin Griyasoft.
                        </div>
                    </div>

                    {{-- Navigation Buttons --}}
                    <div class="pt-3 flex items-center gap-2.5">
                        <button type="button" id="prevBtn" onclick="prevStep()"
                                class="hidden h-12 px-5 rounded-full bg-[#F1F5F9] hover:bg-[#E2E8F0] text-[#121316] text-xs font-extrabold cursor-pointer transition">
                            Kembali
                        </button>
                        <button type="button" id="nextBtn" onclick="nextStep()"
                                class="flex-1 h-12 px-6 rounded-full bg-[#121316] hover:bg-[#23262E] text-[#C8FF3E] text-[13.5px] font-extrabold flex items-center justify-between cursor-pointer transition active:scale-[0.98]">
                            <span>Lanjut</span>
                            <x-ui.icon name="arrow-right" class="w-4 h-4" strokeWidth="2.5" />
                        </button>
                        <button type="submit" id="submitBtn"
                                class="hidden flex-1 h-12 px-6 rounded-full bg-[#0A74FF] hover:bg-[#005EE0] text-white text-[13.5px] font-extrabold flex items-center justify-between cursor-pointer transition active:scale-[0.98]">
                            <span>Kirim Pendaftaran</span>
                            <x-ui.icon name="check" class="w-4 h-4 text-[#C8FF3E]" strokeWidth="2.6" />
                        </button>
                    </div>
                </form>
            </div>

            <div class="text-center lg:text-left text-xs text-[#64748B] font-medium shrink-0">
                &copy; {{ date('Y') }} Griyasoft PKL &middot; Banjarnegara
            </div>
        </div>

        {{-- Right Column: Solid High-Contrast Electric Blue Visual Panel --}}
        <div class="hidden lg:flex lg:col-span-6 p-4 lg:h-screen">
            <div class="relative flex-1 rounded-[32px] bg-[#0A74FF] p-8 xl:p-10 flex flex-col justify-between text-white overflow-hidden">
                <div class="flex items-center justify-between">
                    <span id="deskStepBadge" class="px-3.5 py-1.5 rounded-full bg-[#C8FF3E] text-[#121316] text-xs font-extrabold">
                        Langkah 1 dari 4
                    </span>
                    <span class="px-3.5 py-1.5 rounded-full bg-[#005EE0] text-white text-xs font-bold">
                        Registrasi Siswa PKL
                    </span>
                </div>

                <div class="flex flex-col items-center text-center my-auto px-4">
                    <div class="w-60 h-60 rounded-[36px] bg-[#2183FF] p-6 flex items-center justify-center">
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
                        <div id="deskPill{{ $num }}" class="px-3 py-2.5 rounded-2xl text-center text-[11px] font-extrabold transition {{ $num === 1 ? 'bg-[#C8FF3E] text-[#121316]' : 'bg-[#005EE0] text-white' }}">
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

        function showStepError(msg, focusEl) {
            const box = document.getElementById('stepErrorBox');
            if (box) {
                if (msg) {
                    box.textContent = msg;
                    box.classList.remove('hidden');
                } else {
                    box.textContent = '';
                    box.classList.add('hidden');
                }
            }
            document.querySelectorAll('.gs-clean-error').forEach(el => el.classList.remove('gs-clean-error'));
            if (focusEl) {
                const wrap = focusEl.closest('.gs-clean-input');
                if (wrap) wrap.classList.add('gs-clean-error');
                focusEl.focus();
            }
        }

        function validateStep(step) {
            if (step === 1) {
                const emailEl = document.getElementById('regEmail');
                const p1El = document.getElementById('regPassword');
                const p2El = document.getElementById('regPasswordConfirm');
                const email = (emailEl?.value || '').trim();
                const p1 = p1El?.value || '';
                const p2 = p2El?.value || '';
                if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email)) {
                    showStepError('Masukkan alamat email yang valid (contoh: nama@gmail.com).', emailEl);
                    return false;
                }
                if (p1.length < 6) {
                    showStepError('Kata sandi minimal harus 6 karakter.', p1El);
                    return false;
                }
                if (p1 !== p2) {
                    showStepError('Konfirmasi kata sandi belum sama.', p2El);
                    return false;
                }
            }

            if (step === 2) {
                const nameEl = document.querySelector('input[name="name"]');
                const phoneEl = document.querySelector('input[name="phone"]');
                const addrEl = document.querySelector('textarea[name="address"]');
                if ((nameEl?.value || '').trim().length < 3) {
                    showStepError('Nama lengkap minimal 3 karakter wajib diisi.', nameEl);
                    return false;
                }
                if ((phoneEl?.value || '').replace(/\D/g, '').length < 9) {
                    showStepError('Nomor HP / WhatsApp yang valid wajib diisi (min. 9 digit).', phoneEl);
                    return false;
                }
                if ((addrEl?.value || '').trim().length < 6) {
                    showStepError('Alamat tempat tinggal minimal 6 karakter wajib diisi.', addrEl);
                    return false;
                }
            }

            if (step === 3) {
                const scSel = document.getElementById('schoolSelect');
                const scCus = document.getElementById('schoolCustom');
                const mjSel = document.getElementById('majorSelect');
                const mjCus = document.getElementById('majorCustom');
                const scCustomOpen = !scCus.classList.contains('hidden');
                const mjCustomOpen = !mjCus.classList.contains('hidden');

                if (scCustomOpen ? scCus.value.trim().length < 3 : !scSel.value) {
                    showStepError('Pilih asal sekolah dari daftar atau ketik manual nama sekolah.', scCustomOpen ? scCus : scSel);
                    return false;
                }
                if (mjCustomOpen ? mjCus.value.trim().length < 2 : !mjSel.value) {
                    showStepError('Pilih program keahlian dari daftar atau ketik manual nama jurusan.', mjCustomOpen ? mjCus : mjSel);
                    return false;
                }
            }

            if (step === 4) {
                const dateEl = document.querySelector('input[name="start_date"]');
                if (!(dateEl?.value || '').trim()) {
                    showStepError('Tanggal mulai PKL wajib diisi.', dateEl);
                    return false;
                }
            }

            showStepError('');
            return true;
        }

        function goStep(n) {
            if (n < 1 || n > 4) return;
            showStepError('');
            currentStep = n;
            document.querySelectorAll('.step-pane').forEach((el, idx) => {
                el.classList.toggle('hidden', idx + 1 !== n);
            });
            for (let i = 1; i <= 4; i++) {
                const dp = document.getElementById('deskPill' + i);
                if (dp) dp.className = 'px-3 py-2.5 rounded-2xl text-center text-[11px] font-extrabold transition ' + (i === n ? 'bg-[#C8FF3E] text-[#121316]' : 'bg-[#005EE0] text-white');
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

        function setPillState(pillId, ok) {
            const pill = document.getElementById(pillId);
            if (!pill) return;
            pill.className = ok
                ? 'inline-flex items-center justify-center gap-1.5 py-2 px-2 rounded-full bg-[#059669] text-white text-[11px] font-extrabold transition'
                : 'inline-flex items-center justify-center gap-1.5 py-2 px-2 rounded-full bg-[#F1F5F9] text-[#475569] text-[11px] font-extrabold transition';
        }

        function updateAccountChecks() {
            const email = (document.getElementById('regEmail')?.value || '').trim();
            const p1 = document.getElementById('regPassword')?.value || '';
            const p2 = document.getElementById('regPasswordConfirm')?.value || '';
            setPillState('pillEmailOk', /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email));
            setPillState('pillMinLen', p1.length >= 6);
            setPillState('pillMatch', p1.length >= 6 && p1 === p2);
        }

        function nextStep() {
            if (!validateStep(currentStep)) return;
            goStep(currentStep + 1);
            const nextInput = document.querySelector('#stepPane' + currentStep + ' input:not(.hidden), #stepPane' + currentStep + ' select:not(.hidden)');
            if (nextInput) nextInput.focus();
        }
        function prevStep() { goStep(currentStep - 1); }

        document.getElementById('registerWizardForm')?.addEventListener('submit', function (e) {
            for (let s = 1; s <= 4; s++) {
                if (!validateStep(s)) {
                    e.preventDefault();
                    goStep(s);
                    validateStep(s);
                    return;
                }
            }
        });

        document.getElementById('registerWizardForm')?.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA' && currentStep < 4) {
                e.preventDefault();
                nextStep();
            }
        });

        function toggleCustom(selectId, inputId, btn) {
            const sel = document.getElementById(selectId);
            const inp = document.getElementById(inputId);
            const chev = document.getElementById(selectId.replace('Select', 'Chevron'));
            const wrap = sel ? sel.closest('.gs-clean-input') : null;
            const customTrigger = wrap ? wrap.querySelector('.gs-reg-select-btn') : null;
            const showingCustom = !inp.classList.contains('hidden');
            showStepError('');
            if (showingCustom) {
                inp.classList.add('hidden');
                inp.value = '';
                if (customTrigger) {
                    customTrigger.classList.remove('hidden');
                } else {
                    sel.classList.remove('hidden');
                    if (chev) chev.classList.remove('hidden');
                }
                btn.textContent = 'Ketik manual';
            } else {
                sel.value = '';
                sel.classList.add('hidden');
                if (chev) chev.classList.add('hidden');
                if (customTrigger) customTrigger.classList.add('hidden');
                inp.classList.remove('hidden');
                inp.focus();
                btn.textContent = 'Pilih daftar';
            }
        }

        // Custom Griyasoft Dropdown for Register Selects (replaces native browser select popup)
        (function () {
            let activeMenu = null;
            let activeBtn = null;

            function closeMenu() {
                if (activeMenu) {
                    activeMenu.remove();
                    activeMenu = null;
                }
                activeBtn = null;
            }

            document.querySelectorAll('#schoolSelect, #majorSelect').forEach(function (select) {
                const wrap = select.closest('.gs-clean-input');
                if (!wrap) return;
                const nativeChev = wrap.querySelector('[id$="Chevron"]');
                if (nativeChev) nativeChev.classList.add('hidden');
                select.classList.add('hidden');

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'gs-reg-select-btn w-full flex items-center justify-between gap-2 text-left text-[13.5px] font-semibold cursor-pointer outline-none';

                const lbl = document.createElement('span');
                lbl.className = 'truncate';
                const ico = document.createElement('span');
                ico.className = 'shrink-0 text-[#64748B] flex items-center';
                ico.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg>';

                function sync() {
                    const opt = select.options[select.selectedIndex];
                    lbl.textContent = opt ? opt.text : 'Pilih';
                    lbl.style.color = select.value ? '#121316' : '#94A3B8';
                }
                sync();
                btn.appendChild(lbl);
                btn.appendChild(ico);
                wrap.insertBefore(btn, select.nextSibling);

                btn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    if (activeBtn === btn) { closeMenu(); return; }
                    closeMenu();

                    const menu = document.createElement('div');
                    menu.className = 'fixed z-[9999] bg-white border border-[#E2E8F0] rounded-2xl p-1.5 max-h-60 overflow-y-auto';
                    menu.style.boxShadow = '0 14px 36px rgba(18, 19, 22, 0.14)';
                    menu.style.minWidth = wrap.getBoundingClientRect().width + 'px';

                    Array.from(select.options).forEach(function (opt, idx) {
                        const item = document.createElement('button');
                        item.type = 'button';
                        const isSel = idx === select.selectedIndex && opt.value !== '';
                        item.className = 'w-full text-left px-3.5 py-2.5 rounded-xl text-xs font-bold flex items-center justify-between gap-2 cursor-pointer transition '
                            + (isSel ? 'bg-[#0A74FF] text-white' : (opt.value === '' ? 'text-[#94A3B8] hover:bg-[#F8FAFC]' : 'text-[#121316] hover:bg-[#F1F5F9]'));
                        item.innerHTML = '<span class="truncate">' + opt.text + '</span>' + (isSel ? '<span>&check;</span>' : '');
                        item.addEventListener('click', function () {
                            select.selectedIndex = idx;
                            sync();
                            showStepError('');
                            closeMenu();
                        });
                        menu.appendChild(item);
                    });

                    document.body.appendChild(menu);
                    const rect = wrap.getBoundingClientRect();
                    const mRect = menu.getBoundingClientRect();
                    const spaceBelow = window.innerHeight - rect.bottom - 10;
                    const top = spaceBelow < Math.min(mRect.height, 220) && rect.top > spaceBelow
                        ? Math.max(8, rect.top - mRect.height - 6)
                        : rect.bottom + 6;
                    menu.style.top = top + 'px';
                    menu.style.left = rect.left + 'px';
                    menu.style.width = rect.width + 'px';

                    activeMenu = menu;
                    activeBtn = btn;
                });
            });

            document.addEventListener('click', closeMenu);
            window.addEventListener('resize', closeMenu);
        })();

        document.getElementById('registerWizardForm')?.addEventListener('input', function () {
            document.querySelectorAll('.gs-clean-error').forEach(el => el.classList.remove('gs-clean-error'));
        });

        updateAccountChecks();
    </script>
</body>
</html>
