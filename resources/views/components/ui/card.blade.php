@props([
    'variant' => 'default', // default, soft, dark, glass
    'padding' => 'p-6',
    'hover' => false,
])

@php
    $styles = [
        'default' => 'bg-white border border-slate-200/80 text-ink-950',
        'soft'    => 'bg-surface-soft border border-brand-100/80 text-ink-950',
        'dark'    => 'bg-ink-950 border border-white/10 text-white',
        'glass'   => 'bg-white/90 backdrop-blur-md border border-white/60 text-ink-950 shadow-lg shadow-ink-950/10',
    ];

    $classes = 'rounded-bento ' . ($styles[$variant] ?? $styles['default']) . ' ' . $padding . ($hover ? ' gs-card-hover' : '');
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</div>
