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
        'primary' => 'bg-brand-600 hover:bg-brand-700 text-white shadow-sm shadow-brand-600/20',
        'dark'    => 'bg-ink-950 hover:bg-ink-900 text-white',
        'outline' => 'bg-white border border-slate-200 hover:border-brand-300 hover:bg-brand-50/60 text-ink-950',
        'soft'    => 'bg-brand-50 hover:bg-brand-100 text-brand-700',
        'ghost'   => 'bg-white/10 hover:bg-white/20 text-white border border-white/20 backdrop-blur-sm',
        'danger'  => 'bg-rose-600 hover:bg-rose-700 text-white',
    ];

    $arrowBg = match($variant) {
        'primary', 'dark', 'danger' => 'bg-white/15 text-white',
        'ghost' => 'bg-white text-ink-950',
        default => 'bg-brand-600 text-white',
    };

    $classes = $base . ' ' . ($sizes[$size] ?? $sizes['md']) . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        <span>{{ $slot }}</span>
        @if ($arrow)
            <span class="w-6 h-6 rounded-full inline-flex items-center justify-center {{ $arrowBg }}">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9"/>
                </svg>
            </span>
        @endif
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        <span>{{ $slot }}</span>
        @if ($arrow)
            <span class="w-6 h-6 rounded-full inline-flex items-center justify-center {{ $arrowBg }}">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9"/>
                </svg>
            </span>
        @endif
    </button>
@endif
