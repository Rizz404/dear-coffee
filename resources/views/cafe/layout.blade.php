{{-- Every cafe page: the site frame, and outside the home page the barista waiting behind a button. --}}
<x-site :cafe="$cafe" :title="$pageTitle ?? $cafe->name" :locale="$locale" :supported-locales="$supportedLocales" :nav-items="$navItems" :nav-label="$stageCopy['navigation']" :current="$scene" :sound-on="$stageCopy['sound_on']" :sound-off="$stageCopy['sound_off']" :footer="$cafe->name.' · '.$stageCopy['demo_note']">
    <main data-stage data-scene="{{ $scene }}">
        @yield('content')
    </main>

    @if ($scene !== 'home')
        <div class="dock">
            <div data-chat-widget>
                @include('cafe.chat')
            </div>
        </div>
    @endif

    <noscript><p class="site-noscript">{{ $stageCopy['connection_error'] }} {{ $cafe->phone }}</p></noscript>
</x-site>
