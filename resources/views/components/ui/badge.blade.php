@props([
    'tone' => 'brand', // brand, slate, success, warning, danger, dark
])

@php
    $tones = [
        'brand'   => 'bg-brand-50 text-brand-700 border-brand-100',
        'slate'   => 'bg-slate-100 text-ink-700 border-slate-200/80',
        'success' => 'bg-emerald-50 text-emerald-700 border-emerald-200/70',
        'warning' => 'bg-amber-50 text-amber-700 border-amber-200/70',
        'danger'  => 'bg-rose-50 text-rose-700 border-rose-200/70',
        'dark'    => 'bg-white/10 text-white border-white/15',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider border ' . ($tones[$tone] ?? $tones['brand'])]) }}>
    {{ $slot }}
</span>
