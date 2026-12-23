{{-- Bordered panel. The optional heading renders as the first line; "flush" drops the padding for tables and lists. --}}
@props([
    'heading' => null,
    'flush' => false,
])

<section {{ $attributes->class(['border-[3px] border-grout bg-surface', 'p-5' => ! $flush]) }}>
    @if ($heading)
        <h2 class="font-display text-lg font-black text-text">{{ $heading }}</h2>
    @endif

    {{ $slot }}
</section>
