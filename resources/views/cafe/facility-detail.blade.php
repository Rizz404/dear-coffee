@extends('cafe.layout')

@php
    $title = $facility->translatedTitle($locale);
    $pageTitle = $title.' · '.$cafe->name;
    $facilityUrl = fn ($item) => route('cafe.facility', ['cafeSlug' => $cafe->slug, 'facilityId' => $item->id, 'lang' => $locale]);
@endphp

@section('content')
    <article class="wrap detail">
        <a href="{{ route('cafe.facilities', ['cafeSlug' => $cafe->slug, 'lang' => $locale]) }}" class="back-link">{{ $stageCopy['back_facilities'] }}</a>

        <div class="{{ $facility->image_source ? 'detail-grid' : 'detail-column' }}">
            @if ($facility->image_source)
                <div class="detail-photo">
                    <img src="{{ $facility->image_source }}" alt="{{ $title }}">
                    <span class="card-icon"><x-facility-icon :name="$facility->iconName()" /></span>
                </div>
            @endif
            <div class="min-w-0">
                <h1>{{ $title }}</h1>
                <p class="scene-intro">{{ $facility->translatedBody($locale) }}</p>
                <div class="actions">
                    <button type="button" class="button" data-hero-quick-message="{{ str_replace(':name', $title, $stageCopy['ask_facility_q']) }}">{{ $stageCopy['ask_facility'] }}</button>
                </div>
            </div>
        </div>

        @if ($facilities->count() > 1)
            <nav class="pager" aria-label="{{ $labels['facilities_heading'] }}">
                <a href="{{ $facilityUrl($previousFacility) }}" rel="prev"><span>{{ $stageCopy['prev_facility'] }}</span>{{ $previousFacility->translatedTitle($locale) }}</a>
                <p>{{ $stageCopy['facility_counter'] }} {{ $facilityIndex + 1 }} / {{ $facilities->count() }}</p>
                <a href="{{ $facilityUrl($nextFacility) }}" rel="next"><span>{{ $stageCopy['next_facility'] }}</span>{{ $nextFacility->translatedTitle($locale) }}</a>
            </nav>
        @endif
    </article>
@endsection
