<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $locale) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="stage-page antialiased">
    <main class="stage opening-floor">
        <div class="stage-loader" data-stage-loader role="status"><p>{{ $opening['loading'] }}</p></div>

        <section class="opening-title" aria-labelledby="opening-title">
            <div class="stage-tools">
                <nav aria-label="Language" class="stage-lang">
                    @foreach ($supportedLocales as $code)
                        <a href="?lang={{ $code }}" lang="{{ $code }}" aria-label="{{ ['id' => 'Bahasa Indonesia', 'en' => 'English', 'ja' => '日本語'][$code] }}" @if($code === $locale) aria-current="true" @endif>{{ $code }}</a>
                    @endforeach
                </nav>
                <x-sound-toggle :on="$opening['sound_on']" :off="$opening['sound_off']" />
            </div>
            <h1 id="opening-title">
                @foreach (explode(' ', config('app.name')) as $word)
                    <span>{{ $word }}</span>
                @endforeach
            </h1>
            <p>{{ $opening['tagline'] }}</p>
            <p class="stage-demo">{{ $demoNote }}</p>
        </section>

        <div class="opening-motifs" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i></div>

        <div class="opening-enter">
            @forelse ($cafes as $cafe)
                <a href="{{ route('cafe.show', ['cafeSlug' => $cafe->slug, 'lang' => $locale]) }}" class="opening-button" data-stage-exit>
                    {{ str_replace(':name', $cafe->name, $opening['enter']) }}
                    <svg viewBox="0 0 48 24" width="56" height="28" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12h42M34 3l11 9-11 9"/></svg>
                </a>
            @empty
                <p class="opening-empty">{{ $opening['empty'] }}</p>
            @endforelse
        </div>

        @if ($cafes->count() === 1)
            <ul class="opening-links">
                @foreach (['menu' => 'cafe.menu', 'seating' => 'cafe.seating', 'reservation' => 'cafe.reservation', 'staff' => 'cafe.staff'] as $key => $route)
                    <li><a data-stage-exit href="{{ route($route, ['cafeSlug' => $cafes->first()->slug, 'lang' => $locale]) }}">{{ $opening[$key] }}</a></li>
                @endforeach
            </ul>
        @endif
    </main>
</body>
</html>
