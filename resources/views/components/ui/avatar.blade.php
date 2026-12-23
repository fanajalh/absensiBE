@props([
    'user' => null,
    'name' => null,
    'size' => 'w-9 h-9',
    'rounded' => 'rounded-full',
])

@php
    $displayName = $user?->name ?? $name ?? 'User';
    $avatarUrl = $user?->avatar_url ?? asset('avatars/male_1.svg');
@endphp

<img
    src="{{ $avatarUrl }}"
    alt="{{ $displayName }}"
    {{ $attributes->merge(['class' => "{$size} {$rounded} object-cover bg-[#EAF2FF] shrink-0"]) }}
>
