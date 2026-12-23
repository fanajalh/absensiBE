@props([
    'label',
    'value',
    'tone' => 'white', // lime, white, dark, blue
    'valueColor' => null,
])

@php
    $wrapper = match ($tone) {
        'lime' => 'bg-[#C8FF3E] text-[#121316]',
        'dark' => 'bg-[#121316] text-white',
        'blue' => 'bg-[#005EE0] text-white',
        default => 'bg-white text-[#121316]',
    };
    $labelClass = match ($tone) {
        'lime' => 'text-[#121316]',
        'dark' => 'text-[#CBD5E1]',
        'blue' => 'text-[#EAF2FF]',
        default => 'text-[#475569]',
    };
    $valClass = $valueColor ?: match ($tone) {
        'dark' => 'text-[#C8FF3E]',
        'blue' => 'text-white',
        default => 'text-[#121316]',
    };
@endphp

<div {{ $attributes->merge(['class' => 'rounded-[20px] p-4 ' . $wrapper]) }}>
    <div class="text-[10.5px] font-extrabold uppercase tracking-wider {{ $labelClass }}">{{ $label }}</div>
    <div class="mt-1 text-2xl sm:text-3xl font-black gs-tabular {{ $valClass }}">{{ $value }}</div>
</div>
