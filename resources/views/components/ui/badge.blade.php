@props([
    'tone' => 'brand', // brand, slate, success, warning, danger, dark
])

@php
    $tones = [
        'brand'   => 'bg-[#0A74FF] text-white border-[#0A74FF]',
        'lime'    => 'bg-[#C8FF3E] text-[#121316] border-[#C8FF3E]',
        'slate'   => 'bg-[#334155] text-white border-[#334155]',
        'success' => 'bg-[#059669] text-white border-[#059669]',
        'warning' => 'bg-[#D97706] text-white border-[#D97706]',
        'danger'  => 'bg-[#E11D48] text-white border-[#E11D48]',
        'dark'    => 'bg-[#121316] text-[#C8FF3E] border-[#121316]',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider border ' . ($tones[$tone] ?? $tones['brand'])]) }}>
    {{ $slot }}
</span>
