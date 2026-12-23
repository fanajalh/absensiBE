@props([
    'name',
    'class' => 'w-4 h-4',
    'strokeWidth' => '2',
])

@php
    $icons = [
        'arrow-left' => ['type' => 'stroke', 'paths' => ['M19 12H5', 'M12 19l-7-7 7-7']],
        'arrow-right' => ['type' => 'stroke', 'paths' => ['M5 12h14', 'M12 5l7 7-7 7']],
        'arrow-up-right' => ['type' => 'stroke', 'paths' => ['M7 17L17 7', 'M7 7h10v10']],
        'chevron-down' => ['type' => 'stroke', 'paths' => ['M6 9l6 6 6-6']],
        'download' => ['type' => 'stroke', 'paths' => ['M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2', 'M7 10l5 5 5-5', 'M12 15V3']],
        'printer' => ['type' => 'stroke', 'paths' => ['M6 9V2h12v7', 'M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2', 'M6 14h12v8H6z']],
        'laptop' => ['type' => 'stroke', 'paths' => ['M3 6a2 2 0 012-2h14a2 2 0 012 2v9H3V6z', 'M2 18h20']],
        'home' => ['type' => 'stroke', 'paths' => ['M3 10.5L12 3l9 7.5', 'M5 9.5V20a1 1 0 001 1h12a1 1 0 001-1V9.5', 'M9 21v-6h6v6']],
        'command' => ['type' => 'stroke', 'paths' => ['M18 3a3 3 0 00-3 3v12a3 3 0 003 3 3 3 0 003-3 3 3 0 00-3-3H6a3 3 0 00-3 3 3 3 0 003 3 3 3 0 003-3V6a3 3 0 00-3-3 3 3 0 00-3 3 3 3 0 003 3h12a3 3 0 003-3 3 3 0 00-3-3z']],
        'star' => ['type' => 'fill', 'paths' => ['M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z']],
        'sparkle' => ['type' => 'fill', 'paths' => ['M12 2l1.8 5.2L19 9l-5.2 1.8L12 16l-1.8-5.2L5 9l5.2-1.8L12 2z', 'M19 15l.9 2.6L22.5 18.5l-2.6.9L19 22l-.9-2.6-2.6-.9 2.6-.9L19 15z']],
        'search' => ['type' => 'stroke', 'paths' => ['M21 21l-4.35-4.35', 'M11 19a8 8 0 100-16 8 8 0 000 16z']],
        'mail' => ['type' => 'stroke', 'paths' => ['M3 8l7.89 5.26a2 2 0 002.22 0L21 8', 'M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z']],
        'bell' => ['type' => 'stroke', 'paths' => ['M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5', 'M15 17v1a3 3 0 11-6 0v-1']],
        'globe' => ['type' => 'stroke', 'paths' => ['M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'M3.6 9h16.8', 'M3.6 15h16.8', 'M12 3a15 15 0 010 18', 'M12 3a15 15 0 000 18']],
        'logout' => ['type' => 'stroke', 'paths' => ['M17 16l4-4m0 0l-4-4m4 4H7', 'M13 16v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1']],
        'plus' => ['type' => 'stroke', 'paths' => ['M12 5v14', 'M5 12h14']],
        'check' => ['type' => 'stroke', 'paths' => ['M5 13l4 4L19 7']],
        'clock' => ['type' => 'stroke', 'paths' => ['M12 8v4l3 3', 'M21 12a9 9 0 11-18 0 9 9 0 0118 0z']],
        'map-pin' => ['type' => 'stroke', 'paths' => ['M12 21s-7-5.686-7-11a7 7 0 1114 0c0 5.314-7 11-7 11z', 'M12 13a3 3 0 100-6 3 3 0 000 6z']],
        'users' => ['type' => 'stroke', 'paths' => ['M17 20h5v-2a3 3 0 00-5.356-1.857', 'M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857', 'M7 20H2v-2a3 3 0 015.356-1.857', 'M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0', 'M15 7a3 3 0 11-6 0 3 3 0 016 0z']],
        'school' => ['type' => 'stroke', 'paths' => ['M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16', 'M3 21h18', 'M9 7h1', 'M14 7h1', 'M9 11h1', 'M14 11h1', 'M9 21v-4h6v4']],
        'book' => ['type' => 'stroke', 'paths' => ['M4 19.5A2.5 2.5 0 016.5 17H20', 'M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z']],
        'calendar' => ['type' => 'stroke', 'paths' => ['M8 7V3m8 4V3', 'M3 11h18', 'M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z']],
        'folder' => ['type' => 'stroke', 'paths' => ['M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z']],
        'wallet' => ['type' => 'stroke', 'paths' => ['M3 7a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7z', 'M16 12h2']],
        'image' => ['type' => 'stroke', 'paths' => ['M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14', 'M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z']],
        'shield' => ['type' => 'stroke', 'paths' => ['M12 2l7 4v6c0 5-3.5 9.74-7 10-3.5-.26-7-5-7-10V6l7-4z', 'M9 12l2 2 4-4']],
        'trash' => ['type' => 'stroke', 'paths' => ['M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7', 'M10 11v6', 'M14 11v6', 'M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3', 'M4 7h16']],
        'phone' => ['type' => 'stroke', 'paths' => ['M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6A19.79 19.79 0 012.12 4.18 2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.362 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.338 1.85.573 2.81.7A2 2 0 0122 16.92z']],
        'sun-burst' => ['type' => 'stroke', 'paths' => ['M12 3v18', 'M3 12h18', 'M5.636 5.636l12.728 12.728', 'M18.364 5.636L5.636 18.364']],
        'refresh' => ['type' => 'stroke', 'paths' => ['M4 4v5h5', 'M20 20v-5h-5', 'M20 9a8 8 0 00-14.9-3L4 9', 'M4 15a8 8 0 0014.9 3L20 15']],
    ];
    $icon = $icons[$name] ?? $icons['sparkle'];
    $isFill = $icon['type'] === 'fill';
@endphp

<svg {{ $attributes->merge(['class' => $class . ' shrink-0']) }}
     viewBox="0 0 24 24"
     @if ($isFill)
         fill="currentColor"
     @else
         fill="none"
         stroke="currentColor"
         stroke-width="{{ $strokeWidth }}"
         stroke-linecap="round"
         stroke-linejoin="round"
     @endif
     aria-hidden="true">
    @foreach ($icon['paths'] as $d)
        <path d="{{ $d }}" />
    @endforeach
</svg>
