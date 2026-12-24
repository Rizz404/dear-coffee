@props(['title', 'locale', 'supportedLocales', 'soundOn', 'soundOff', 'cafe' => null, 'navItems' => [], 'navLabel' => null, 'footer' => null, 'current' => null])
{{-- The guest website frame: header with plain navigation, the page, a short footer. --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $locale) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @fonts
    @vite(['resources/css/site.css', 'resources/js/app.js'])
</head>
<body class="site antialiased">
    @php
        $section = ['menu-item' => 'menu', 'seating-area' => 'seating', 'facility' => 'facilities'][$current] ?? $current;
        $links = collect($navItems)->where('key', '!=', 'reservation');
        $reserve = collect($navItems)->firstWhere('key', 'reservation');
    @endphp
    <header class="site-header">
        <div class="wrap">
            <a href="{{ $cafe ? route('cafe.show', ['cafeSlug' => $cafe->slug, 'lang' => $locale]) : url('/') }}" class="site-brand">{{ $cafe->name ?? config('app.name') }}</a>

            @if ($links->isNotEmpty())
                <nav class="site-nav" aria-label="{{ $navLabel }}">
                    @foreach ($links as $item)
                        <a href="{{ $item['href'] }}" @if($item['key'] === $section) aria-current="page" @endif>{{ $item['label'] }}</a>
                    @endforeach
                </nav>
            @endif

            <div class="site-tools">
                <nav aria-label="Language" class="site-lang">
                    @foreach ($supportedLocales as $code)
                        <a href="?lang={{ $code }}" lang="{{ $code }}" aria-label="{{ ['id' => 'Bahasa Indonesia', 'en' => 'English', 'ja' => '日本語'][$code] }}" @if($code === $locale) aria-current="true" @endif>{{ strtoupper($code) }}</a>
                    @endforeach
                </nav>
                <x-sound-toggle :on="$soundOn" :off="$soundOff" />

                @if ($reserve)
                    <a href="{{ $reserve['href'] }}" class="button" @if($section === 'reservation') aria-current="page" @endif>{{ $reserve['label'] }}</a>
                    <details class="site-burger">
                        <summary aria-label="{{ $navLabel }}">
                            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                        </summary>
                        <div class="site-panel">
                            @foreach ($links as $item)
                                <a href="{{ $item['href'] }}" @if($item['key'] === $section) aria-current="page" @endif>{{ $item['label'] }}</a>
                            @endforeach
                            <a href="{{ $reserve['href'] }}" class="button" @if($section === 'reservation') aria-current="page" @endif>{{ $reserve['label'] }}</a>
                            <x-sound-toggle :on="$soundOn" :off="$soundOff" />
                        </div>
                    </details>
                @endif
            </div>
        </div>
    </header>

    {{ $slot }}

    @if ($footer)
        <footer class="site-footer">
            <div class="wrap">{{ $footer }}</div>
        </footer>
    @endif
</body>
</html>
