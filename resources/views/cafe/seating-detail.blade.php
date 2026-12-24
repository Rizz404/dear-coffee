@extends('cafe.layout')

@php
    $areaName = $seatingArea->translatedName($locale);
    $pageTitle = $areaName.' · '.$cafe->name;
    $primaryImage = $seatingArea->images->first();
    $areaUrl = fn ($area) => route('cafe.seating-area', ['cafeSlug' => $cafe->slug, 'areaSlug' => $area->slug, 'lang' => $locale]);
    $capacity = ($seatingArea->min_guests > 1 ? $seatingArea->min_guests.'–' : '').$seatingArea->max_guests.' '.$stageCopy['guests_unit'];
@endphp

@section('content')
    <article class="wrap detail">
        <a href="{{ route('cafe.seating', ['cafeSlug' => $cafe->slug, 'lang' => $locale]) }}" class="back-link">{{ $labels['seating_heading'] }}</a>

        <div class="detail-grid">
            <div data-detail-gallery class="min-w-0">
                <div class="detail-photo">
                    @if ($primaryImage)
                        <img src="{{ $primaryImage->image_source }}" alt="{{ $primaryImage->alt_text }}" data-detail-gallery-main>
                    @else
                        <p>{{ $stageCopy['no_photo'] }}</p>
                    @endif
                </div>
                @if ($seatingArea->images->count() > 1)
                    <ul class="thumbs" aria-label="{{ $stageCopy['gallery'] }}">
                        @foreach ($seatingArea->images as $imageIndex => $image)
                            <li>
                                <button type="button" data-detail-thumb data-src="{{ $image->image_source }}" data-alt="{{ $image->alt_text }}" aria-label="{{ $stageCopy['photo'] }} {{ $imageIndex + 1 }}" @if($imageIndex === 0) aria-current="true" @endif>
                                    <img src="{{ $image->image_source }}" alt="" loading="lazy">
                                </button>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="min-w-0">
                <h1>{{ $areaName }}</h1>
                <p class="scene-intro">{{ $seatingNarrations['area'][$seatingArea->slug] }}</p>

                <div class="actions">
                    <a href="{{ route('cafe.reservation', ['cafeSlug' => $cafe->slug, 'lang' => $locale, 'area' => $seatingArea->slug]) }}" class="button">{{ $stageCopy['reserve_area'] }}</a>
                    <button type="button" class="button is-quiet" data-hero-quick-message="{{ str_replace(':name', $areaName, $stageCopy['ask_area_q']) }}">{{ $stageCopy['ask_area'] }}</button>
                </div>
                <p class="detail-small">{{ $stageCopy['availability_note'] }}</p>

                <dl class="facts">
                    <div><dt>{{ $stageCopy['type'] }}</dt><dd>{{ $terms['area_type'][$seatingArea->area_type] ?? Str::headline($seatingArea->area_type) }}</dd></div>
                    <div><dt>{{ $stageCopy['capacity'] }}</dt><dd>{{ $capacity }}</dd></div>
                    <div>
                        <dt>{{ $stageCopy['fee'] }}</dt>
                        <dd>@if ((float) $seatingArea->reservation_fee > 0){{ $cafe->currency }} {{ number_format((float) $seatingArea->reservation_fee, 0, ',', '.') }} {{ $stageCopy['per_table'] }}@else{{ $stageCopy['free'] }}@endif</dd>
                    </div>
                    @if ($seatingArea->minimum_spend && (float) $seatingArea->minimum_spend > 0)
                        <div><dt>{{ $stageCopy['min_spend'] }}</dt><dd>{{ $cafe->currency }} {{ number_format((float) $seatingArea->minimum_spend, 0, ',', '.') }}</dd></div>
                    @endif
                </dl>

                @if (! empty($seatingArea->features))
                    <h2 class="detail-sub">{{ $stageCopy['features'] }}</h2>
                    <ul class="tags">
                        @foreach ($seatingArea->features as $feature)
                            <li>{{ $terms['feature'][$feature] ?? Str::headline($feature) }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        @if ($seatingAreas->count() > 1)
            <nav class="pager" aria-label="{{ $labels['seating_heading'] }}">
                <a href="{{ $areaUrl($previousArea) }}" rel="prev"><span>{{ $stageCopy['prev_area'] }}</span>{{ $previousArea->translatedName($locale) }}</a>
                <p>{{ $stageCopy['area_counter'] }} {{ $areaIndex + 1 }} / {{ $seatingAreas->count() }}</p>
                <a href="{{ $areaUrl($nextArea) }}" rel="next"><span>{{ $stageCopy['next_area'] }}</span>{{ $nextArea->translatedName($locale) }}</a>
            </nav>
        @endif
    </article>
@endsection
