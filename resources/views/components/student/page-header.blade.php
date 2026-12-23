@props([
    'title',
    'subtitle' => null,
    'backUrl' => null,
])

<section {{ $attributes->merge(['class' => 'bg-[#0A74FF] rounded-b-[32px] lg:rounded-[30px] px-4 sm:px-5 pt-5 pb-6 text-white']) }}>
    <div class="flex items-center justify-between gap-3 {{ $subtitle || $slot->isNotEmpty() ? 'mb-3.5' : '' }}">
        <div class="flex items-center gap-3 min-w-0">
            @if ($backUrl)
                <a href="{{ $backUrl }}"
                   class="w-9 h-9 rounded-full bg-[#2183FF] hover:bg-[#338DFF] text-white flex items-center justify-center shrink-0 transition">
                    <x-ui.icon name="arrow-left" class="w-4 h-4" strokeWidth="2.4" />
                </a>
            @endif
            <h1 class="text-[20px] sm:text-[22px] font-black tracking-tight truncate">{{ $title }}</h1>
        </div>

        @if (isset($right))
            <div class="shrink-0">{{ $right }}</div>
        @endif
    </div>

    @if ($subtitle)
        <p class="text-xs text-[#EAF2FF] leading-relaxed {{ $slot->isNotEmpty() ? 'mb-3.5' : '' }}">{{ $subtitle }}</p>
    @endif

    {{ $slot }}
</section>
