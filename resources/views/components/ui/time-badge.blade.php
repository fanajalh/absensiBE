@props([
    'time' => null,
    'distance' => null,
    'tone' => 'brand', // brand, success, warning, dark
    'suffix' => 'WIB',
])

@php
    $iconColor = match ($tone) {
        'success' => 'text-[#059669]',
        'warning' => 'text-[#D97706]',
        'dark'    => 'text-[#121316]',
        default   => 'text-[#0A74FF]',
    };
@endphp

@if ($time)
    <div {{ $attributes->merge(['class' => 'inline-flex items-center gap-2 whitespace-nowrap']) }}>
        <span class="inline-flex items-center gap-1.5 font-bold text-[#121316] gs-tabular">
            <x-ui.icon name="clock" class="w-3.5 h-3.5 {{ $iconColor }}" />
            <span>{{ $time }}{{ $suffix ? ' ' . $suffix : '' }}</span>
        </span>
        @if ($distance !== null)
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-[#F1F5F9] text-[11px] font-bold text-[#334155] gs-tabular">
                <x-ui.icon name="map-pin" class="w-3 h-3 {{ $iconColor }}" />
                <span>{{ $distance }}m</span>
            </span>
        @endif
    </div>
@else
    <span class="text-[#94A3B8] font-semibold">-</span>
@endif
