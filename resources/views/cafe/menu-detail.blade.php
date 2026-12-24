@extends('cafe.layout')

@php
    $itemName = $menuItem->translatedName($locale);
    $pageTitle = $itemName.' · '.$cafe->name;
    $itemUrl = fn ($item) => route('cafe.menu-item', ['cafeSlug' => $cafe->slug, 'itemSlug' => $item->slug, 'lang' => $locale]);
    $knownTags = collect($menuItem->tags ?? [])->filter(fn ($tag) => isset($terms['tag'][$tag]));
@endphp

@section('content')
    <article class="wrap detail">
        <a href="{{ route('cafe.menu', ['cafeSlug' => $cafe->slug, 'lang' => $locale]) }}" class="back-link">{{ $labels['menu_heading'] }}</a>

        <div class="detail-grid">
            <div class="detail-photo">
                @if ($menuItem->image_source)
                    <img src="{{ $menuItem->image_source }}" alt="{{ $itemName }}">
                @else
                    <p>{{ $stageCopy['no_photo'] }}</p>
                @endif
                @if ($menuItem->is_sold_out)
                    <span class="detail-badge">{{ $stageCopy['sold_out'] }}</span>
                @endif
            </div>

            <div class="min-w-0">
                <h1>{{ $itemName }}</h1>
                <p class="detail-price">{{ $cafe->currency }} {{ number_format((float) $menuItem->price, 0, ',', '.') }}</p>
                <p class="detail-small">{{ $stageCopy['price_note'] }}</p>
                <p class="scene-intro">{{ $menuItem->translatedDescription($locale) }}</p>

                <div class="actions">
                    @if ($menuItem->category === \App\Models\MenuItem::CATEGORY_COFFEE && $menuItem->is_active && ! $menuItem->is_sold_out)
                        <a href="{{ route('coffee-orders.create', ['cafeSlug' => $cafe->slug, 'menu_item_id' => $menuItem->id, 'lang' => $locale]) }}" class="button">{{ __('coffee.title') }}</a>
                    @endif
                    <button type="button" class="button is-quiet" data-hero-quick-message="{{ str_replace(':name', $itemName, $stageCopy['ask_item_q']) }}">{{ $stageCopy['ask_item'] }}</button>
                    <a href="{{ route('cafe.reservation', ['cafeSlug' => $cafe->slug, 'lang' => $locale]) }}" class="button is-quiet">{{ $stageCopy['reserve_table'] }}</a>
                </div>

                <dl class="facts">
                    <div><dt>{{ $stageCopy['category'] }}</dt><dd>{{ $terms['category'][$menuItem->category] ?? Str::headline($menuItem->category) }}</dd></div>
                    @if ($menuItem->serving)
                        <div><dt>{{ $stageCopy['serving'] }}</dt><dd>{{ Str::ucfirst($terms['serving'][$menuItem->serving] ?? Str::headline($menuItem->serving)) }}</dd></div>
                    @endif
                    @if ($menuItem->calories)
                        <div><dt>{{ $stageCopy['calories'] }}</dt><dd>{{ $menuItem->calories }} kcal</dd></div>
                    @endif
                </dl>

                @if ($knownTags->isNotEmpty())
                    <ul class="tags">
                        @foreach ($knownTags as $tag)
                            <li class="{{ in_array($tag, ['signature', 'bestseller'], true) ? 'is-accent' : '' }}">{{ $terms['tag'][$tag] }}</li>
                        @endforeach
                    </ul>
                @endif

                @if (! empty($menuItem->allergens))
                    <h2 class="detail-sub">{{ $stageCopy['contains'] }}</h2>
                    <ul class="tags">
                        @foreach ($menuItem->allergens as $allergen)
                            <li class="is-alert">{{ Str::ucfirst($terms['allergen'][$allergen] ?? $allergen) }}</li>
                        @endforeach
                    </ul>
                @endif
                <p class="detail-small">{{ $stageCopy['allergen_note'] }}</p>
            </div>
        </div>

        @if ($menuItems->count() > 1)
            <nav class="pager" aria-label="{{ $labels['menu_heading'] }}">
                <a href="{{ $itemUrl($previousItem) }}" rel="prev"><span>{{ $stageCopy['prev_item'] }}</span>{{ $previousItem->translatedName($locale) }}</a>
                <p>{{ $stageCopy['item_counter'] }} {{ $itemIndex + 1 }} / {{ $menuItems->count() }}</p>
                <a href="{{ $itemUrl($nextItem) }}" rel="next"><span>{{ $stageCopy['next_item'] }}</span>{{ $nextItem->translatedName($locale) }}</a>
            </nav>
        @endif
    </article>
@endsection
