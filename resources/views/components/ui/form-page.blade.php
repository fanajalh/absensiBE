@props([
    'badge' => 'Tambah Data',
    'title',
    'subtitle' => null,
    'backUrl',
    'backLabel' => 'Kembali',
])

<div class="max-w-4xl mx-auto space-y-5">
    <section class="bg-[#0A74FF] rounded-[28px] p-5 sm:p-6 text-white space-y-3">
        <a href="{{ $backUrl }}"
           class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#005EE0] hover:bg-[#004EB8] text-[#C8FF3E] text-xs font-extrabold transition">
            <x-ui.icon name="arrow-left" class="w-3.5 h-3.5" strokeWidth="2.4" />
            <span>{{ $backLabel }}</span>
        </a>
        <div>
            <h2 class="text-2xl font-black tracking-tight text-white">{{ $title }}</h2>
            @if ($subtitle)
                <p class="text-xs sm:text-sm text-[#EAF2FF] mt-0.5">{{ $subtitle }}</p>
            @endif
        </div>
    </section>

    <div class="bg-white rounded-[26px] border border-[#E2E8F0] p-6 sm:p-8">
        {{ $slot }}
    </div>
</div>
