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
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9"/>
        </svg>
    </a>
@else
    <span {{ $attributes->merge(['class' => $classes]) }}>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9"/>
        </svg>
    </span>
@endif
