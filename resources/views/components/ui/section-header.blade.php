@props([
    'eyebrow' => null,
    'title',
    'accent' => null,
    'subtitle' => null,
    'align' => 'left', // left, center
])

<div {{ $attributes->merge(['class' => $align === 'center' ? 'text-center max-w-2xl mx-auto' : 'max-w-2xl']) }}>
    @if ($eyebrow)
        <div class="inline-flex items-center gap-2 mb-3">
            <span class="w-5 h-[2px] bg-brand-600 rounded-full"></span>
            <span class="text-[11px] font-bold uppercase tracking-[0.18em] text-brand-600">{{ $eyebrow }}</span>
        </div>
    @endif
    <h2 class="text-3xl sm:text-4xl lg:text-[2.75rem] font-extrabold text-ink-950 leading-[1.1] gs-display">
        {{ $title }}
        @if ($accent)
            <span class="text-brand-600">{{ $accent }}</span>
        @endif
    </h2>
    @if ($subtitle)
        <p class="mt-3 text-sm sm:text-base text-ink-500 leading-relaxed">{{ $subtitle }}</p>
    @endif
</div>
