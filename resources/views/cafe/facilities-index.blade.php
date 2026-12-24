@extends('cafe.layout')

@php($pageTitle = $labels['facilities_heading'].' · '.$cafe->name)

@section('content')
    <x-page-head scene="terrace" :title="$labels['facilities_heading']">
        @if ($sceneNarrations['facilities'])
            <p class="scene-intro">{{ $sceneNarrations['facilities'] }}</p>
        @endif
    </x-page-head>

    <div class="wrap page-body">
        <div class="cards is-three">
            @forelse ($facilities as $item)
                <a href="{{ route('cafe.facility', ['cafeSlug' => $cafe->slug, 'facilityId' => $item->id, 'lang' => $locale]) }}" class="card">
                    <span class="card-media">
                        @if ($item->image_source)
                            <img src="{{ $item->image_source }}" alt="" loading="lazy">
                        @else
                            <span class="card-blank"></span>
                        @endif
                        <span class="card-icon"><x-facility-icon :name="$item->iconName()" /></span>
                    </span>
                    <strong>{{ $item->translatedTitle($locale) }}</strong>
                    <span class="card-text">{{ $item->translatedBody($locale) }}</span>
                </a>
            @empty
                <p>{{ $stageCopy['empty'] }}</p>
            @endforelse
        </div>
    </div>
@endsection
