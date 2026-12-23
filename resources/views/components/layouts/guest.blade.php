{{-- A single card on a tiled floor, for sign-in. --}}
@props([
    'title' => null,
])

<x-layouts.base :title="$title" class="tile-floor flex items-center justify-center">
    <main id="main-content" tabindex="-1" class="w-full max-w-sm p-4 focus:outline-none">
        <div class="grid gap-[3px] border-[3px] border-grout bg-grout">
            {{ $slot }}
        </div>
    </main>
</x-layouts.base>
