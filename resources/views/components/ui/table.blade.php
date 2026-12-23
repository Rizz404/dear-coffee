{{-- Data table. "columns" are the header labels (use '' for an actions column); the slot holds the <tr> rows. --}}
@props([
    'columns',
    'empty' => false,
    'emptyText' => null,
])

<div class="overflow-x-auto border-[3px] border-grout bg-surface" tabindex="0">
    <table class="stack-table w-full text-left text-sm sm:min-w-[40rem]">
        <thead class="border-b-[3px] border-grout bg-surface-muted font-display text-muted">
            <tr>
                @foreach ($columns as $column)
                    <th scope="col" class="px-4 py-3">{{ $column }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-border">
            @if ($empty)
                <tr><td colspan="{{ count($columns) }}" class="px-4 py-8 text-center text-subtle">{{ $emptyText }}</td></tr>
            @else
                {{ $slot }}
            @endif
        </tbody>
    </table>
</div>
