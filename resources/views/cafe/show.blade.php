@php
    $link = fn (string $route, array $extra = []) => route($route, ['cafeSlug' => $cafe->slug, 'lang' => $locale, ...$extra]);
    $money = fn ($value) => $cafe->currency.' '.number_format((float) $value, 0, ',', '.');
    $featured = $menuItems->where('is_featured', true)->whenEmpty(fn () => $menuItems)->take(4);
    $hours = $cafe->opening_time && $cafe->closing_time ? substr($cafe->opening_time, 0, 5).'–'.substr($cafe->closing_time, 0, 5) : null;
    $address = collect([$cafe->address, $cafe->city])->filter()->implode(', ');
    $shortcuts = [
        ['url' => $link('cafe.menu'), 'label' => $labels['chip_menu'], 'image' => $featured->first()?->image_source],
        ['url' => $link('cafe.seating'), 'label' => $labels['chip_seating'], 'image' => $seatingAreas->first()?->images->first()?->image_source],
        ['url' => $link('cafe.reservation'), 'label' => $labels['chip_reservation'], 'image' => $seatingAreas->last()?->images->first()?->image_source],
        ['url' => $link('cafe.info'), 'label' => $stageCopy['hours'], 'image' => asset('images/scenes/window.svg')],
    ];
@endphp
<x-site :cafe="$cafe" :title="$cafe->name" :locale="$locale" :supported-locales="$supportedLocales" :nav-items="$navItems" :nav-label="$stageCopy['navigation']" :sound-on="$stageCopy['sound_on']" :sound-off="$stageCopy['sound_off']" :footer="$cafe->name.' · '.$stageCopy['demo_note']">
    <main data-stage data-scene="{{ $scene }}">
        <section class="hero" style="--scene: url('{{ asset('images/scenes/terrace.svg') }}')">
            <div class="ask">
                <div class="ask-head">
                    <h1>{{ $stageCopy['ask_heading'] }}</h1>
                    <p>{{ str_replace(':cafe', $cafe->name, $stageCopy['ask_sub']) }}</p>
                </div>
                <div data-chat-widget>
                    @include('cafe.chat', ['placeholder' => $stageCopy['ask_example'], 'send' => $stageCopy['ask_button']])
                </div>
            </div>

            <ul class="picks">
                @foreach ($shortcuts as $shortcut)
                    <li>
                        <a href="{{ $shortcut['url'] }}">
                            @if ($shortcut['image'])
                                <img src="{{ $shortcut['image'] }}" alt="">
                            @else
                                <span class="pick-blank"></span>
                            @endif
                            <strong>{{ $shortcut['label'] }}</strong>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>

        @if ($featured->isNotEmpty())
            <section class="section" aria-labelledby="featured-title">
                <div class="wrap">
                    <div class="section-head">
                        <h2 id="featured-title">{{ $stageCopy['featured'] }}</h2>
                        <a href="{{ $link('cafe.menu') }}" class="section-link">{{ $stageCopy['see_all'] }}</a>
                    </div>
                    <div class="cards">
                        @foreach ($featured as $item)
                            <a href="{{ $link('cafe.menu-item', ['itemSlug' => $item->slug]) }}" class="card">
                                @if ($item->image_source)
                                    <img src="{{ $item->image_source }}" alt="" loading="lazy">
                                @else
                                    <span class="card-blank"></span>
                                @endif
                                <strong>{{ $item->translatedName($locale) }}</strong>
                                <span>{{ $money($item->price) }}@if ($item->is_sold_out) · {{ $stageCopy['sold_out'] }}@endif</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @if ($seatingAreas->isNotEmpty())
            <section class="section" aria-labelledby="seating-title">
                <div class="wrap">
                    <div class="section-head">
                        <h2 id="seating-title">{{ $labels['seating_heading'] }}</h2>
                        <a href="{{ $link('cafe.seating') }}" class="section-link">{{ $stageCopy['see_all'] }}</a>
                    </div>
                    <div class="cards">
                        @foreach ($seatingAreas->take(4) as $area)
                            <a href="{{ $link('cafe.seating-area', ['areaSlug' => $area->slug]) }}" class="card">
                                @if ($area->images->first())
                                    <img src="{{ $area->images->first()->image_source }}" alt="" loading="lazy">
                                @else
                                    <span class="card-blank"></span>
                                @endif
                                <strong>{{ $area->translatedName($locale) }}</strong>
                                <span>{{ $terms['area_type'][$area->area_type] ?? Str::headline($area->area_type) }} · {{ $area->min_guests > 1 ? $area->min_guests.'–' : '' }}{{ $area->max_guests }} {{ $stageCopy['guests_unit'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <section class="section" aria-labelledby="visit-title">
            <div class="wrap">
                <div class="section-head">
                    <h2 id="visit-title">{{ $labels['info_heading'] }}</h2>
                    <a href="{{ $link('cafe.info') }}" class="section-link">{{ $stageCopy['see_all'] }}</a>
                </div>
                @if ($about = $cafe->translatedDescription($locale))
                    <p class="visit-about">{{ $about }}</p>
                @endif
                <div class="visit">
                    @if ($hours)
                        <div><h3>{{ $stageCopy['hours'] }}</h3><p>{{ $hours }}</p></div>
                    @endif
                    @if ($address)
                        <div><h3>{{ $stageCopy['info_address'] }}</h3><p>{{ $address }}</p></div>
                    @endif
                    <div>
                        <h3>{{ $stageCopy['info_contact'] }}</h3>
                        @if ($staffLinks['whatsapp_url'])<a href="{{ $staffLinks['whatsapp_url'] }}" target="_blank" rel="noopener">{{ $wizard['whatsapp'] }}</a>@endif
                        @if ($staffLinks['phone_url'])<a href="{{ $staffLinks['phone_url'] }}">{{ $cafe->phone }}</a>@endif
                        @if ($staffLinks['email_url'])<a href="{{ $staffLinks['email_url'] }}">{{ $cafe->email }}</a>@endif
                    </div>
                </div>
            </div>
        </section>
    </main>
    <noscript><p class="site-noscript">{{ $stageCopy['connection_error'] }} {{ $cafe->phone }}</p></noscript>
</x-site>
