@props([
    'badge' => 'Panel Admin',
    'title',
    'subtitle' => null,
])

<section {{ $attributes->merge(['class' => 'bg-[#0A74FF] rounded-[28px] p-5 sm:p-6 text-white space-y-5']) }}>
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="min-w-0">
            <h2 class="text-2xl font-black tracking-tight text-white">{{ $title }}</h2>
            @if ($subtitle)
                <p class="text-xs sm:text-sm text-[#EAF2FF] mt-0.5">{{ $subtitle }}</p>
            @endif
        </div>
        @isset($actions)
            <div class="flex flex-wrap items-center gap-2 shrink-0">{{ $actions }}</div>
        @endisset
    </div>

    @if (trim($slot) !== '')
        {{ $slot }}
    @endif
</section>
