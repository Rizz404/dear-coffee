<x-site :title="config('app.name')" :locale="$locale" :supported-locales="$supportedLocales" :sound-on="$opening['sound_on']" :sound-off="$opening['sound_off']" :footer="$demoNote">
    <main class="hero" style="--scene: url('{{ asset('images/scenes/terrace.svg') }}')">
        <div class="ask">
            <div class="ask-head">
                <h1>{{ config('app.name') }}</h1>
                <p>{{ $opening['tagline'] }}</p>
            </div>

            <div class="ask-actions">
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
        </div>
    </main>
</x-site>
