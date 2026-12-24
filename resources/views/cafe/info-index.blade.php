@extends('cafe.layout')

@php
    $pageTitle = $labels['info_heading'].' · '.$cafe->name;
    $about = $cafe->translatedDescription($locale);
    $mapUrl = $cafe->latitude && $cafe->longitude
        ? 'https://www.google.com/maps?q='.$cafe->latitude.','.$cafe->longitude
        : 'https://www.google.com/maps?q='.rawurlencode(trim($cafe->address.' '.$cafe->city));
    $sections = collect([
        'general' => ['tab' => $stageCopy['info_tab_about'], 'heading' => $stageCopy['info_about']],
        'policies' => ['tab' => $stageCopy['info_policies'], 'heading' => $stageCopy['info_policies']],
        'faq' => ['tab' => $stageCopy['info_tab_faq'], 'heading' => $stageCopy['info_faq']],
    ])->filter(fn ($section, $category) => ($infoItems[$category] ?? collect())->isNotEmpty());
@endphp

@section('content')
    <x-page-head narrow scene="window" :title="$labels['info_heading']">
        <p class="scene-intro">{{ $sceneNarrations['info'] }}</p>
    </x-page-head>

    <div class="wrap page-body is-narrow">
        @if ($about)
            <p class="lead">{{ $about }}</p>
        @endif

        <dl class="facts is-big">
            <div><dt>{{ $stageCopy['opens'] }}</dt><dd>{{ substr($cafe->opening_time ?? '', 0, 5) ?: '–' }}</dd></div>
            <div><dt>{{ $stageCopy['closes'] }}</dt><dd>{{ substr($cafe->closing_time ?? '', 0, 5) ?: '–' }}</dd></div>
        </dl>

        <div class="info-facts">
            <a href="{{ $mapUrl }}" target="_blank" rel="noopener">
                <x-info-icon name="place" />
                <span>{{ $cafe->city ?: $stageCopy['info_address'] }}</span>
            </a>
            @if ($staffLinks['whatsapp_url'])
                <a href="{{ $staffLinks['whatsapp_url'] }}" target="_blank" rel="noopener"><x-info-icon name="contact" /><span>{{ $wizard['whatsapp'] }}</span></a>
            @elseif ($cafe->phone)
                <a href="{{ $staffLinks['phone_url'] }}"><x-info-icon name="contact" /><span>{{ $cafe->phone }}</span></a>
            @endif
            @if ($cafe->instagram)
                <a href="https://instagram.com/{{ ltrim($cafe->instagram, '@') }}" target="_blank" rel="noopener"><x-info-icon name="instagram" /><span>{{ $cafe->instagram }}</span></a>
            @endif
        </div>
        <p class="detail-small">{{ collect([$cafe->address, $cafe->city, $cafe->country])->filter()->implode(', ') }}</p>

        @if ($sections->count() > 1)
            <div class="info-tabs">
                @foreach ($sections as $category => $section)
                    <input type="radio" name="info-tab" id="info-tab-{{ $category }}" class="info-tab-radio" @checked($loop->first)>
                @endforeach

                <div class="info-tablist">
                    @foreach ($sections as $category => $section)
                        <label for="info-tab-{{ $category }}">{{ $section['tab'] }}</label>
                    @endforeach
                </div>

                <div class="info-tabpanels">
                    @foreach ($sections as $category => $section)
                        <div class="info-tabpanel" data-panel="{{ $category }}">
                            @foreach ($infoItems[$category] as $item)
                                <details class="info-row">
                                    <summary>{{ $item->translatedTitle($locale) }}</summary>
                                    <p>{{ $item->translatedBody($locale) }}</p>
                                </details>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        @elseif ($sections->isNotEmpty())
            @php($only = $sections->keys()->first())
            <h2 class="detail-sub">{{ $sections[$only]['heading'] }}</h2>
            @foreach ($infoItems[$only] as $item)
                <details class="info-row">
                    <summary>{{ $item->translatedTitle($locale) }}</summary>
                    <p>{{ $item->translatedBody($locale) }}</p>
                </details>
            @endforeach
        @endif

        <div class="actions">
            <button type="button" class="button" data-hero-quick-message="{{ $labels['nav_info_q'] }}">{{ $stageCopy['info_ask'] }}</button>
        </div>
    </div>
@endsection
