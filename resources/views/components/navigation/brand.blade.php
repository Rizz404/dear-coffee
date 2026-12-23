@props([
    'name' => null,
    'caption' => 'Cafe admin',
])

<div {{ $attributes }}>
    <p class="font-display text-lg leading-tight font-black">{{ $name }}</p>
    <p class="text-xs text-muted">{{ $caption }}</p>
</div>
