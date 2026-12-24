@extends('cafe.layout')

@php
    $pageTitle = $labels['menu_heading'].' · '.$cafe->name;
    $categories = $menuItems->groupBy('category');
    $lastOrder = session('coffee_orders.'.$cafe->id);
@endphp

@section('content')
    <x-page-head scene="counter" :title="$labels['menu_heading']">
        <p class="scene-intro">{{ $menuNarrations['menu'] ?? $stageCopy['menu_empty'] }}</p>
    </x-page-head>

    <div class="wrap page-body">
        @if ($categories->count() > 1 || $lastOrder)
            <nav class="chips" aria-label="{{ $stageCopy['category'] }}">
                @foreach ($categories as $category => $group)
                    <a href="#category-{{ $category }}">{{ $terms['category'][$category] ?? Str::headline($category) }}</a>
                @endforeach
                @if ($lastOrder)
                    <a href="{{ route('coffee-orders.show', ['cafeSlug' => $cafe->slug, 'reference' => $lastOrder, 'lang' => $locale]) }}" class="is-marked">{{ __('coffee.track') }}</a>
                @endif
            </nav>
        @endif

        @foreach ($categories as $category => $group)
            <section class="group" id="category-{{ $category }}">
                <h2>{{ $terms['category'][$category] ?? Str::headline($category) }}</h2>
                <div class="cards">
                    @foreach ($group as $item)
                        <a href="{{ route('cafe.menu-item', ['cafeSlug' => $cafe->slug, 'itemSlug' => $item->slug, 'lang' => $locale]) }}" class="card">
                            @if ($item->image_source)
                                <img src="{{ $item->image_source }}" alt="" loading="lazy">
                            @else
                                <span class="card-blank"></span>
                            @endif
                            <strong>{{ $item->translatedName($locale) }}</strong>
                            <span>{{ $cafe->currency }} {{ number_format((float) $item->price, 0, ',', '.') }}</span>
                            @if ($item->is_sold_out)
                                <em>{{ $stageCopy['sold_out'] }}</em>
                            @endif
                        </a>
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>
@endsection
