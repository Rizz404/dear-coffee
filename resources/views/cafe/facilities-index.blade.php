<x-cafe-stage :cafe="$cafe" :locale="$locale" :supported-locales="$supportedLocales" :labels="$labels" :stage-copy="$stageCopy" :narration="$narration" :scene="$scene" :nav-items="$navItems" :terms="$terms" :nav="false" :title="$labels['facilities_heading'].' · '.$cafe->name">
    <div class="stage-panels">
        <section class="stage-content @container" aria-label="{{ $labels['facilities_heading'] }}">
            <div class="panel-head">
                <h2>{{ $labels['facilities_heading'] }}</h2>
                <a href="{{ route('cafe.show', ['cafeSlug' => $cafe->slug, 'lang' => $locale]) }}" data-stage-exit data-tour-line="{{ $narration['tour_home'] }}" class="panel-close">{{ $stageCopy['back'] }}</a>
            </div>
            @if ($sceneNarrations['facilities'])
                @include('cafe.narrator', ['text' => $sceneNarrations['facilities']])
            @endif

            <div class="facility-grid">
                @forelse ($facilities as $item)
                    <a href="{{ route('cafe.facility', ['cafeSlug' => $cafe->slug, 'facilityId' => $item->id, 'lang' => $locale]) }}" data-stage-exit class="facility-card">
                        <span class="facility-card-photo">
                            @if ($item->image_source)
                                <img src="{{ $item->image_source }}" alt="" loading="lazy">
                            @endif
                            <span class="facility-card-icon"><x-facility-icon :name="$item->iconName()" /></span>
                        </span>
                        <span class="facility-card-body">
                            <span class="facility-card-title">{{ $item->translatedTitle($locale) }}</span>
                            <span class="facility-card-text">{{ $item->translatedBody($locale) }}</span>
                        </span>
                    </a>
                @empty
                    <p class="bg-stone-50 p-4 text-stone-500">{{ $stageCopy['empty'] }}</p>
                @endforelse
            </div>
        </section>
    </div>
</x-cafe-stage>
