{{--
    The frame of every admin page. The menu comes from the server (navItems, set
    by a view composer); the cafe name comes from the signed-in account.
    Slots: default, actions (buttons beside the heading). Shows session('status')
    as a success alert.
--}}
@props([
    'title' => null,
    'navItems' => [],
])

@php($cafe = auth()->user()?->currentCafe())

<x-layouts.base :title="$title" :cafe-name="$cafe?->name">
    <div x-data="adminShell" class="min-h-dvh lg:pl-60">
        {{-- Desktop sidebar --}}
        <aside class="fixed inset-y-0 left-0 z-30 hidden w-60 flex-col gap-[3px] border-r-[3px] border-grout bg-grout lg:flex">
            <div class="tile-motif h-14 shrink-0" aria-hidden="true"></div>
            <x-navigation.brand :name="$cafe?->name" class="bg-surface px-4 py-4" />
            <div class="flex-1 overflow-y-auto bg-surface">
                <x-navigation.admin-sidebar :items="$navItems" />
            </div>
            <form method="POST" action="{{ route('admin.logout') }}" class="bg-surface">
                @csrf
                <button type="submit" class="w-full px-4 py-3.5 text-left text-sm font-semibold text-muted hover:bg-surface-hover">Log out</button>
            </form>
        </aside>

        {{-- Mobile drawer (< lg) --}}
        <div x-show="drawerOpen" x-cloak x-on:keydown.escape.window="closeDrawer()" class="fixed inset-0 z-40 lg:hidden">
            <div class="fixed inset-0 bg-overlay" x-on:click="closeDrawer()" aria-hidden="true"></div>
            <div id="admin-drawer" role="dialog" aria-modal="true" aria-label="Admin menu" class="fixed inset-y-0 left-0 flex w-64 max-w-[85vw] flex-col gap-[3px] bg-grout">
                <div class="flex items-center justify-between bg-surface px-4 py-4">
                    <x-navigation.brand :name="$cafe?->name" />
                    <button type="button" x-on:click="closeDrawer()" class="-m-1 rounded-control p-2 text-muted hover:text-text">
                        <x-ui.icon name="x-mark" label="Close menu" />
                    </button>
                </div>
                <div class="flex-1 overflow-y-auto">
                    <x-navigation.admin-sidebar :items="$navItems" />
                </div>
                <form method="POST" action="{{ route('admin.logout') }}" class="bg-surface">
                    @csrf
                    <button type="submit" class="w-full px-4 py-3.5 text-left text-sm font-semibold text-muted hover:bg-surface-hover">Log out</button>
                </form>
            </div>
        </div>

        <div class="flex min-h-dvh flex-col">
            <header class="sticky top-0 z-20 flex h-14 items-center gap-3 border-b-[3px] border-grout bg-surface px-4 lg:hidden">
                <button
                    type="button"
                    x-on:click="openDrawer()"
                    aria-controls="admin-drawer"
                    x-bind:aria-expanded="drawerOpen"
                    class="-ml-1 rounded-control p-2 text-text hover:bg-surface-muted"
                >
                    <x-ui.icon name="bars-3" label="Open menu" />
                </button>
                <p class="truncate font-display text-base font-black">{{ $cafe?->name }}</p>
            </header>

            <main id="main-content" tabindex="-1" class="flex-1 focus:outline-none">
                <div class="mx-auto max-w-6xl px-4 py-6 md:px-6">
                    <div class="mb-[3px] flex flex-wrap items-center justify-between gap-3 bg-primary px-5 py-5 text-on-primary">
                        <h1 class="font-display text-3xl font-black tracking-tight">{{ $title ?? 'Dashboard' }}</h1>
                        @isset($actions)
                            <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
                        @endisset
                    </div>

                    @if (session('status'))
                        <x-ui.alert class="my-4">{{ session('status') }}</x-ui.alert>
                    @endif

                    <div class="mt-4">{{ $slot }}</div>
                </div>
            </main>
        </div>
    </div>
</x-layouts.base>
