@extends('cafe.layout')

@php($pageTitle = $labels['seating_heading'].' · '.$cafe->name)

@section('content')
    <x-page-head scene="seating" :title="$labels['seating_heading']">
        <p class="scene-intro">{{ $seatingNarrations['seating'] ?? $stageCopy['seating_empty'] }}</p>
    </x-page-head>

    <div class="wrap page-body">
        <div class="cards is-wide">
            @foreach ($seatingAreas as $area)
                <a href="{{ route('cafe.seating-area', ['cafeSlug' => $cafe->slug, 'areaSlug' => $area->slug, 'lang' => $locale]) }}" class="card">
                    @if ($area->images->first())
                        <img src="{{ $area->images->first()->image_source }}" alt="" loading="lazy">
                    @else
                        <span class="card-blank"></span>
                    @endif
                    <strong>{{ $area->translatedName($locale) }}</strong>
                    <span>{{ $terms['area_type'][$area->area_type] ?? Str::headline($area->area_type) }} · {{ $area->min_guests > 1 ? $area->min_guests.'–' : '' }}{{ $area->max_guests }} {{ $stageCopy['guests_unit'] }} · @if ((float) $area->reservation_fee > 0){{ $cafe->currency }} {{ number_format((float) $area->reservation_fee, 0, ',', '.') }} {{ $stageCopy['per_table'] }}@else{{ $stageCopy['free'] }}@endif</span>
                </a>
            @endforeach
        </div>
    </div>
@endsection
