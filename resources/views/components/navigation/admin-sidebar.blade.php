{{-- The admin menu. "items" is a list of ['route' => ..., 'label' => ...]; the current section is highlighted. --}}
@props([
    'items',
])

<nav class="grid gap-[3px] border-b-[3px] border-grout bg-grout text-sm" aria-label="Admin">
    @foreach ($items as $item)
        @php
            $section = str_ends_with($item['route'], '.index') ? substr($item['route'], 0, -5) : $item['route'];
            $current = request()->routeIs($section.'*');
        @endphp
        <a
            href="{{ route($item['route']) }}"
            @if ($current) aria-current="page" @endif
            class="block px-4 py-3.5 font-display font-bold {{ $current ? 'bg-accent text-on-accent' : 'bg-surface text-text hover:bg-surface-hover' }}"
        >{{ $item['label'] }}</a>
    @endforeach
</nav>
