@props([
    'date',
    'highlight' => false,
])

@php
    $carbon = $date->copy()->locale('id');
    // Libur operasional Griyasoft setiap hari Senin (1) & Selasa (2)
    $isWeekend = in_array($carbon->dayOfWeekIso, [1, 2], true);
    $isToday = $carbon->isToday();
@endphp

<div {{ $attributes->merge(['class' => 'whitespace-nowrap']) }}>
    <div class="flex items-center gap-2">
        <span class="font-bold gs-tabular {{ $highlight ? 'text-[#121316]' : 'text-[#475569]' }}">
            {{ $carbon->format('d/m/Y') }}
        </span>
        @if ($isToday)
            <span class="px-2 py-0.5 rounded-full bg-[#0A74FF] text-white text-[9.5px] font-extrabold uppercase">Hari Ini</span>
        @endif
    </div>
    <div class="text-[11px] {{ $isWeekend ? 'text-[#E11D48] font-bold' : 'text-[#64748B] font-medium' }}">
        {{ $carbon->translatedFormat('l') }}
    </div>
</div>
