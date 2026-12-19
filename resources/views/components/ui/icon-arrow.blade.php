@props([
    'variant' => 'brand', // brand, dark, light
    'href' => null,
])

@php
    $styles = [
        'brand' => 'bg-brand-600 text-white hover:bg-brand-700',
        'dark'  => 'bg-ink-950 text-white hover:bg-brand-600',
        'light' => 'bg-white text-ink-950 border border-slate-200 hover:border-brand-300 hover:text-brand-600',
    ];
    $classes = 'w-9 h-9 rounded-full inline-flex items-center justify-center transition-colors shrink-0 ' . ($styles[$variant] ?? $styles['brand']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        <x-ui.icon name="arrow-up-right" class="w-4 h-4" strokeWidth="2.2" />
    </a>
@else
    <span {{ $attributes->merge(['class' => $classes]) }}>
        <x-ui.icon name="arrow-up-right" class="w-4 h-4" strokeWidth="2.2" />
    </span>
@endif
