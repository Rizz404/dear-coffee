<x-site :title="config('app.name')" :locale="$locale" :supported-locales="$supportedLocales" :sound-on="$opening['sound_on']" :sound-off="$opening['sound_off']" :footer="$demoNote">
    <main class="wrap picker">
        <h1>{{ config('app.name') }}</h1>
        <p class="hero-text">{{ $opening['tagline'] }}</p>

        <div class="hero-actions">
            @forelse ($cafes as $cafe)
                <a href="{{ route('cafe.show', ['cafeSlug' => $cafe->slug, 'lang' => $locale]) }}" class="button">{{ str_replace(':name', $cafe->name, $opening['enter']) }}</a>
            @empty
                <p>{{ $opening['empty'] }}</p>
            @endforelse

            @if ($cafes->count() === 1)
                @foreach (['menu' => 'cafe.menu', 'reservation' => 'cafe.reservation'] as $key => $route)
                    <a href="{{ route($route, ['cafeSlug' => $cafes->first()->slug, 'lang' => $locale]) }}" class="button is-quiet">{{ $opening[$key] }}</a>
                @endforeach
            @endif
        </div>
    </main>
</x-site>
