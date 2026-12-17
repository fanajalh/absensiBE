@props([
    'label',
    'value',
    'meta' => null,
    'metaTone' => 'brand',
])

@php
    $metaColor = match($metaTone) {
        'success' => 'text-emerald-600',
        'danger'  => 'text-rose-600',
        'slate'   => 'text-ink-500',
        default   => 'text-brand-600',
    };
@endphp

<div {{ $attributes->merge(['class' => 'bg-white rounded-bento p-6 border border-slate-200/80 gs-card-hover flex flex-col justify-between']) }}>
    <div class="flex items-start justify-between gap-3">
        @isset($icon)
            <div class="w-11 h-11 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">
                {{ $icon }}
            </div>
        @endisset
        @if ($meta)
            <span class="text-xs font-bold {{ $metaColor }} text-right">{{ $meta }}</span>
        @endif
    </div>
    <div class="mt-6">
        <div class="text-[11px] font-bold uppercase tracking-wider text-ink-500">{{ $label }}</div>
        <div class="mt-1 text-3xl font-extrabold text-ink-950 gs-tabular gs-display">{{ $value }}</div>
    </div>
</div>
