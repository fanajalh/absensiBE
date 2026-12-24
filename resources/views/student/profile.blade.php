@extends('layouts.student')

@section('title', 'Pengaturan & Fitur')

@section('content')
@php
    $gender = strtoupper((string) ($student->gender ?? ''));
    $isFemale = str_contains($gender, 'PEREMPUAN');
    $avatarUrl = $student->user?->avatar_url ?? ($isFemale ? '/avatars/female_1.svg' : '/avatars/male_1.svg');
    $statusVal = strtoupper((string) ($student->status ?? 'PENDING'));
    $isPending = ! in_array($statusVal, ['APPROVED', 'COMPLETED'], true);
    $isAlumni = $statusVal === 'COMPLETED';
    $isAttendanceLocked = $isPending || $isAlumni;

    $totalDays = ($student->start_date && $student->end_date)
        ? max(1, (int) $student->start_date->diffInDays($student->end_date))
        : 120;
    $elapsedDays = $student->start_date
        ? (int) max(0, min($totalDays, $student->start_date->diffInDays(now(), false)))
        : 0;
    $progressPct = (int) round(($elapsedDays / max(1, $totalDays)) * 100);
    $hadirCount = \App\Models\Attendance::query()->where('student_id', $student->id)->whereIn('status', ['HADIR', 'TERLAMBAT'])->count();
    $journalCount = \App\Models\Journal::query()->where('student_id', $student->id)->count();
@endphp

<div class="space-y-4">
    <section class="bg-[#0A74FF] rounded-b-[32px] lg:rounded-[30px] px-4 sm:px-5 pt-5 pb-6 text-white">
        <h1 class="text-[22px] font-black tracking-tight mb-4">Pengaturan &amp; Fitur</h1>

        <div class="p-4 rounded-[24px] bg-[#C8FF3E] flex items-center gap-3.5 text-[#121316]">
            <a href="{{ $isPending ? '#' : route('student.biodata').'#avatar-picker' }}"
               @if ($isPending) onclick="event.preventDefault(); showStudentLockToast('Akun PKL Anda masih menunggu persetujuan Admin. Semua fitur akan aktif otomatis setelah disetujui.');" @endif
               class="relative shrink-0">
                <img data-student-avatar src="{{ $avatarUrl }}" alt="Avatar"
                     class="w-[56px] h-[56px] rounded-full border-[2.5px] border-white bg-white object-cover">
                @if (! $isPending)
                    <span class="absolute -right-0.5 -bottom-0.5 w-6 h-6 rounded-full bg-[#0A74FF] border-2 border-white text-white flex items-center justify-center">
                        <x-ui.icon name="edit" class="w-3 h-3" strokeWidth="2.5" />
                    </span>
                @endif
            </a>
            <div class="min-w-0 flex-1">
                <div class="text-[16px] font-black text-[#121316] truncate">{{ $student->user?->name ?? 'Siswa PKL' }}</div>
                <div class="text-[12px] font-semibold text-[#121316] truncate">{{ $student->school?->name ?? '-' }}</div>
            </div>
            @if ($isPending)
                <span class="px-3 py-1.5 rounded-full bg-[#121316] text-[#C8FF3E] text-[10.5px] font-extrabold whitespace-nowrap shrink-0">
                    PENDING
                </span>
            @else
                <a href="{{ route('student.biodata') }}" class="inline-flex items-center gap-1 px-3.5 py-2 rounded-full bg-[#121316] text-[#C8FF3E] text-xs font-extrabold whitespace-nowrap shrink-0">
                    <span>Profil</span>
                    <x-ui.icon name="chevron-right" class="w-3.5 h-3.5" strokeWidth="2.5" />
                </a>
            @endif
        </div>
    </section>

    <div class="px-4 lg:px-0 space-y-4">
        @if ($isPending)
            <div class="p-4 rounded-[22px] bg-[#D97706] text-white text-xs font-bold flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl bg-[#121316] text-[#C8FF3E] flex items-center justify-center shrink-0">
                    <x-ui.icon name="lock" class="w-4 h-4" />
                </span>
                <span>Akun Anda masih berstatus <strong>{{ $statusVal }}</strong>. Semua fitur presensi, jurnal, izin, tagihan, dan profil terkunci sampai disetujui Admin.</span>
            </div>
        @else
            {{-- PKL Progress Card --}}
            <div class="bg-white rounded-[24px] p-5 space-y-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <div class="text-[11px] font-extrabold text-[#0A74FF]">PKL &middot; {{ $isAlumni ? 'Selesai PKL (Alumni)' : 'Periode PKL Aktif' }}</div>
                        <div class="text-[17px] font-black text-[#121316] mt-0.5 gs-tabular">Hari ke-{{ $elapsedDays }} dari {{ $totalDays }} hari</div>
                        <div class="inline-flex items-center gap-1.5 mt-2 px-3 py-1 rounded-full bg-[#EAF2FF] text-[#121316] text-[11px] font-bold">
                            <span>Mentor: {{ $student->mentor?->name ?? 'Belum ditentukan' }}</span>
                        </div>
                    </div>
                    <div class="w-16 h-16 rounded-full border-[5px] border-[#E2E8F0] flex flex-col items-center justify-center shrink-0">
                        <span class="text-[13px] font-black text-[#121316] gs-tabular leading-none">{{ $progressPct }}%</span>
                        <span class="text-[8px] font-extrabold text-[#64748B] tracking-wider mt-0.5">PROGRES</span>
                    </div>
                </div>

                <div class="pt-3 border-t border-[#F1F5F9] grid grid-cols-3 text-center divide-x divide-[#F1F5F9]">
                    <div>
                        <div class="text-[18px] font-black text-[#121316] gs-tabular">{{ $hadirCount }}</div>
                        <div class="text-[11px] font-semibold text-[#64748B]">Hadir</div>
                    </div>
                    <div>
                        <div class="text-[18px] font-black text-[#121316] gs-tabular">{{ $journalCount }}</div>
                        <div class="text-[11px] font-semibold text-[#64748B]">Jurnal</div>
                    </div>
                    <div>
                        <div class="text-[18px] font-black text-[#121316] gs-tabular">#{{ $elapsedDays }}</div>
                        <div class="text-[11px] font-semibold text-[#64748B]">/{{ $totalDays }} Hari</div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Grouped Menu: AKUN --}}
        <div>
            <div class="px-1 pb-2 text-[11px] font-extrabold uppercase tracking-wider text-[#64748B]">Akun</div>
            <div class="bg-white rounded-[24px] divide-y divide-[#F1F5F9] overflow-hidden">
                @foreach ([
                    ['route' => route('student.biodata'), 'icon' => 'users', 'label' => 'Profil Saya', 'locked' => $isPending],
                    ['route' => route('student.biodata').'#avatar-picker', 'icon' => 'image', 'label' => 'Ganti Avatar / Foto Profil', 'locked' => $isPending],
                    ['route' => route('student.guide'), 'icon' => 'book', 'label' => 'Panduan Aplikasi', 'locked' => false],
                ] as $row)
                    <a href="{{ $row['locked'] ? '#' : $row['route'] }}"
                       @if ($row['locked']) onclick="event.preventDefault(); showStudentLockToast('{{ $isPending ? 'Akun PKL Anda masih menunggu persetujuan Admin. Semua fitur akan aktif otomatis setelah disetujui.' : 'Anda sudah berstatus Alumni PKL. Akses absen & pengajuan izin sudah ditutup.' }}');" @endif
                       class="flex items-center justify-between gap-3 px-4 py-3.5 transition {{ $row['locked'] ? 'opacity-55 cursor-not-allowed' : 'hover:bg-[#F8FAFC]' }}">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-[#EAF2FF] text-[#0A74FF] flex items-center justify-center shrink-0">
                                <x-ui.icon :name="$row['icon']" class="w-4 h-4" />
                            </span>
                            <span class="text-[13.5px] font-extrabold text-[#121316]">{{ $row['label'] }}</span>
                        </div>
                        @if ($row['locked'])
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-[#121316] text-[#C8FF3E] text-[10px] font-extrabold">
                                <x-ui.icon name="lock" class="w-3 h-3" />
                                <span>Terkunci</span>
                            </span>
                        @else
                            <x-ui.icon name="chevron-right" class="w-4 h-4 text-[#64748B]" />
                        @endif
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Grouped Menu: PRESENSI & AKTIVITAS --}}
        <div>
            <div class="px-1 pb-2 text-[11px] font-extrabold uppercase tracking-wider text-[#64748B]">Presensi &amp; Aktivitas</div>
            <div class="bg-white rounded-[24px] divide-y divide-[#F1F5F9] overflow-hidden">
                @foreach ([
                    ['route' => route('student.attendances'), 'icon' => 'bar-chart', 'label' => 'Riwayat Presensi', 'locked' => $isPending],
                    ['route' => route('student.journals'), 'icon' => 'book', 'label' => 'Jurnal & Logbook Harian', 'locked' => $isPending],
                    ['route' => route('student.leave.index'), 'icon' => 'calendar', 'label' => 'Izin & Sakit', 'locked' => $isAttendanceLocked],
                    ['route' => route('student.payments'), 'icon' => 'wallet', 'label' => 'Tagihan & Kwitansi', 'locked' => $isPending],
                    ['route' => route('student.testimonials'), 'icon' => 'star', 'label' => 'Kirim Testimoni PKL', 'locked' => $isPending],
                ] as $row)
                    <a href="{{ $row['locked'] ? '#' : $row['route'] }}"
                       @if ($row['locked']) onclick="event.preventDefault(); showStudentLockToast('{{ $isPending ? 'Akun PKL Anda masih menunggu persetujuan Admin. Semua fitur akan aktif otomatis setelah disetujui.' : 'Anda sudah berstatus Alumni PKL. Akses absen & pengajuan izin sudah ditutup.' }}');" @endif
                       class="flex items-center justify-between gap-3 px-4 py-3.5 transition {{ $row['locked'] ? 'opacity-55 cursor-not-allowed' : 'hover:bg-[#F8FAFC]' }}">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-[#EAF2FF] text-[#0A74FF] flex items-center justify-center shrink-0">
                                <x-ui.icon :name="$row['icon']" class="w-4 h-4" />
                            </span>
                            <span class="text-[13.5px] font-extrabold text-[#121316]">{{ $row['label'] }}</span>
                        </div>
                        @if ($row['locked'])
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-[#121316] text-[#C8FF3E] text-[10px] font-extrabold">
                                <x-ui.icon name="lock" class="w-3 h-3" />
                                <span>Terkunci</span>
                            </span>
                        @else
                            <x-ui.icon name="chevron-right" class="w-4 h-4 text-[#64748B]" />
                        @endif
                    </a>
                @endforeach
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full h-[50px] rounded-full bg-[#E11D48] hover:bg-[#BE123C] text-white text-xs font-extrabold inline-flex items-center justify-center gap-2 cursor-pointer transition">
                <x-ui.icon name="logout" class="w-4 h-4" strokeWidth="2.2" />
                <span>Keluar dari Akun (Logout)</span>
            </button>
        </form>
    </div>
</div>
@endsection
