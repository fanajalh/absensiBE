@props([
    'action',
    'month',
    'prevUrl',
    'nextUrl',
    'name' => 'month',
])

<div {{ $attributes->merge(['class' => 'no-print inline-flex items-center gap-1.5 p-1.5 rounded-full bg-[#005EE0] shrink-0']) }}>
    <a href="{{ $prevUrl }}"
       title="Bulan Sebelumnya"
       class="w-9 h-9 rounded-full bg-[#121316] hover:bg-[#23262E] text-white flex items-center justify-center transition">
        <x-ui.icon name="arrow-left" class="w-4 h-4" strokeWidth="2.4" />
    </a>
    <form method="GET" action="{{ $action }}" class="inline-flex items-center">
        <input type="month" name="{{ $name }}" value="{{ $month }}" onchange="this.form.submit()"
               class="px-3.5 py-1.5 rounded-full bg-white text-[#121316] text-xs font-extrabold cursor-pointer outline-none gs-tabular">
    </form>
    <a href="{{ $nextUrl }}"
       title="Bulan Berikutnya"
       class="w-9 h-9 rounded-full bg-[#C8FF3E] hover:bg-[#B8F522] text-[#121316] flex items-center justify-center transition">
        <x-ui.icon name="arrow-right" class="w-4 h-4" strokeWidth="2.4" />
    </a>
</div>
