<x-layouts.admin title="Dashboard">
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-6 lg:grid-cols-5">
        @foreach ([
            'menu_items' => 'Menu items',
            'seating_areas' => 'Seating areas',
            'knowledge_items' => 'Knowledge items',
            'pending_reservations' => 'Pending reservations',
            'open_handovers' => 'Open handovers',
        ] as $key => $label)
            <div @class([
                'rounded-card border p-4 sm:col-span-2 lg:col-span-1',
                'col-span-2' => $loop->last,
                'border-warning-border bg-warning-soft' => $key === 'open_handovers' && $stats[$key] > 0,
                'border-border bg-surface' => ! ($key === 'open_handovers' && $stats[$key] > 0),
            ])>
                <p class="font-display text-3xl lining-nums tabular-nums">{{ $stats[$key] }}</p>
                <p class="text-sm text-muted">{{ $label }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <x-ui.card flush>
            <div class="flex items-center justify-between border-b border-border px-4 py-3">
                <h2 class="text-base font-semibold text-text">Open handovers</h2>
                <a href="{{ route('admin.handovers.index') }}" class="text-sm font-semibold text-primary underline underline-offset-4">View all</a>
            </div>
            <div class="divide-y divide-border">
                @forelse ($openHandovers as $handover)
                    <a href="{{ route('admin.handovers.show', $handover) }}" class="block px-4 py-3 hover:bg-surface-hover">
                        <p class="text-sm font-medium text-text">{{ ucwords(str_replace('_', ' ', $handover->reason)) }}</p>
                        <p class="mt-0.5 line-clamp-1 text-xs text-muted">{{ $handover->summary }}</p>
                    </a>
                @empty
                    <p class="px-4 py-6 text-center text-sm text-subtle">No open handovers.</p>
                @endforelse
            </div>
        </x-ui.card>

        <x-ui.card flush>
            <div class="flex items-center justify-between border-b border-border px-4 py-3">
                <h2 class="text-base font-semibold text-text">Recent reservations</h2>
                <a href="{{ route('admin.reservations.index') }}" class="text-sm font-semibold text-primary underline underline-offset-4">View all</a>
            </div>
            <div class="divide-y divide-border">
                @forelse ($recentReservations as $reservation)
                    <div class="px-4 py-3">
                        <p class="text-sm font-medium text-text">{{ $reservation->guest_name }} — {{ $reservation->seatingArea->name }}</p>
                        <p class="mt-0.5 text-xs text-muted">{{ $reservation->reservation_date->toFormattedDateString() }} · {{ $reservation->time_range }} · {{ $reservation->guests }} guests · {{ ucfirst($reservation->status) }}</p>
                    </div>
                @empty
                    <p class="px-4 py-6 text-center text-sm text-subtle">No reservations yet.</p>
                @endforelse
            </div>
        </x-ui.card>
    </div>
</x-layouts.admin>
