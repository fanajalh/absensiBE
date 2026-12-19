@props([
    'character' => 'welcome',
    'title' => 'Belum ada data',
    'subtitle' => null,
    'size' => 'w-32 h-32',
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center text-center py-8 px-4']) }}>
    <img src="{{ asset('images/characters/' . $character . '.svg') }}"
         alt="{{ $title }}"
         class="{{ $size }} object-contain mb-3 select-none opacity-95"
         loading="lazy">
    <div class="text-sm font-bold text-ink-950">{{ $title }}</div>
    @if ($subtitle)
        <p class="text-xs text-ink-500 mt-1 max-w-xs">{{ $subtitle }}</p>
    @endif
    @if (!$slot->isEmpty())
        <div class="mt-4">{{ $slot }}</div>
    @endif
</div>
