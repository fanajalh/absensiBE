@props([
    'variant' => 'primary', // primary, dark, outline, soft, ghost, danger
    'size' => 'md',         // sm, md, lg
    'href' => null,
    'arrow' => false,
    'type' => 'button',
])

@php
    $base = 'inline-flex items-center justify-center gap-2.5 font-semibold rounded-full transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-brand-500/30 disabled:opacity-50 select-none';

    $sizes = [
        'sm' => 'text-xs px-4 py-2',
        'md' => 'text-sm px-5 py-2.5',
        'lg' => 'text-sm px-6 py-3',
    ];

    $variants = [
        'primary' => 'bg-[#0A74FF] hover:bg-[#005EE0] text-white',
        'lime'    => 'bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316]',
        'dark'    => 'bg-[#121316] hover:bg-[#23262E] text-white',
        'outline' => 'bg-white border border-[#CBD5E1] hover:border-[#0A74FF] hover:bg-[#EAF2FF] text-[#121316]',
        'soft'    => 'bg-[#EAF2FF] hover:bg-[#DBEAFE] text-[#0A74FF]',
        'ghost'   => 'bg-[#1E293B] hover:bg-[#334155] text-white border border-[#334155]',
        'danger'  => 'bg-[#E11D48] hover:bg-[#BE123C] text-white',
    ];

    $arrowBg = match($variant) {
        'primary' => 'bg-[#005EE0] text-[#C8FF3E]',
        'lime'    => 'bg-[#121316] text-[#C8FF3E]',
        'dark'    => 'bg-[#23262E] text-[#C8FF3E]',
        'danger'  => 'bg-[#BE123C] text-white',
        'ghost'   => 'bg-[#C8FF3E] text-[#121316]',
        default   => 'bg-[#0A74FF] text-white',
    };

    $classes = $base . ' ' . ($sizes[$size] ?? $sizes['md']) . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        <span>{{ $slot }}</span>
        @if ($arrow)
            <span class="w-6 h-6 rounded-full inline-flex items-center justify-center {{ $arrowBg }}">
                <x-ui.icon name="arrow-up-right" class="w-3.5 h-3.5" strokeWidth="2.2" />
            </span>
        @endif
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        <span>{{ $slot }}</span>
        @if ($arrow)
            <span class="w-6 h-6 rounded-full inline-flex items-center justify-center {{ $arrowBg }}">
                <x-ui.icon name="arrow-up-right" class="w-3.5 h-3.5" strokeWidth="2.2" />
            </span>
        @endif
    </button>
@endif
