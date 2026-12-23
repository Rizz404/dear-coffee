@props(['cafe', 'locale', 'supportedLocales', 'labels', 'stageCopy', 'narration', 'scene', 'navItems', 'terms' => [], 'title' => null, 'welcome' => null, 'sidebar' => null, 'nav' => true])
{{-- The tiled floor every scene shares: name tile, motif tiles, section tiles and the AI Barista conversation. --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $locale) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? $cafe->name.' · AI Barista' }}</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="stage-page antialiased">
    <main class="stage" data-stage data-scene="{{ $scene }}">
        <div class="stage-loader" data-stage-loader role="status"><p>{{ $stageCopy['loading'] }}</p></div>
        <p class="stage-tour" data-stage-tour aria-live="polite"></p>

        <header class="stage-header">
            <a href="{{ route('cafe.show', ['cafeSlug' => $cafe->slug, 'lang' => $locale]) }}" @if($scene !== 'home') data-stage-exit data-tour-line="{{ $narration['tour_home'] }}" @endif class="stage-brand">{{ $cafe->name }}</a>
            <p class="stage-place">{{ $cafe->city }} · {{ $cafe->country }}</p>
            <div class="stage-tools">
                <nav aria-label="Language" class="stage-lang">
                    @foreach ($supportedLocales as $code)
                        <a href="?lang={{ $code }}" lang="{{ $code }}" aria-label="{{ ['id' => 'Bahasa Indonesia', 'en' => 'English', 'ja' => '日本語'][$code] }}" @if($code === $locale) aria-current="true" @endif>{{ $code }}</a>
                    @endforeach
                </nav>
                <x-sound-toggle :on="$stageCopy['sound_on']" :off="$stageCopy['sound_off']" />
            </div>
        </header>

        {{ $welcome }}

        {{ $slot }}

        <div data-chat-widget>
            @include('cafe.chat')
        </div>

@if(! $nav)
@elseif($sidebar)
        {{ $sidebar }}
@else
        <aside class="stage-menu" aria-label="{{ $stageCopy['explore'] }}">
            <nav class="stage-navigation">
                @foreach ($navItems as $item)
                    <a href="{{ $item['href'] }}" data-key="{{ $item['key'] }}"
                        @if($item['exit']) data-stage-exit @if($item['tour']) data-tour-line="{{ $item['tour'] }}" @endif data-topic="{{ $item['topic'] }}" @endif
                        @if($item['key'] === $scene || ($scene === 'menu-item' && $item['key'] === 'menu') || ($scene === 'seating-area' && $item['key'] === 'seating')) aria-current="page" @endif>{{ $item['label'] }}</a>
                @endforeach
            </nav>
        </aside>
@endif

        <div class="stage-floor" aria-hidden="true"><i></i><i></i><i></i><i></i></div>

        <noscript><p class="stage-noscript">Aktifkan JavaScript untuk menggunakan navigasi dan AI Barista. {{ $cafe->phone }}</p></noscript>
    </main>
</body>
</html>
