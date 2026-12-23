@props([
    'variant' => 'default', // default, soft, dark, glass
    'padding' => 'p-6',
    'hover' => false,
])

@php
    $styles = [
        'default' => 'bg-white border border-[#E2E8F0] text-[#121316]',
        'soft'    => 'bg-[#F2F6FC] border border-[#DBEAFE] text-[#121316]',
        'dark'    => 'bg-[#121316] border border-[#23262E] text-white',
        'glass'   => 'bg-white border border-[#E2E8F0] text-[#121316]',
    ];

    $classes = 'rounded-bento ' . ($styles[$variant] ?? $styles['default']) . ' ' . $padding . ($hover ? ' gs-card-hover' : '');
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</div>
