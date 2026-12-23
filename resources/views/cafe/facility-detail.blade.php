<x-cafe-stage :cafe="$cafe" :locale="$locale" :supported-locales="$supportedLocales" :labels="$labels" :stage-copy="$stageCopy" :narration="$narration" :scene="$scene" :nav-items="$navItems" :terms="$terms" :nav="false" :title="$facility->translatedTitle($locale).' · '.$cafe->name">
    @php
        $title = $facility->translatedTitle($locale);
        $facilityUrl = fn ($item) => route('cafe.facility', ['cafeSlug' => $cafe->slug, 'facilityId' => $item->id, 'lang' => $locale]);
    @endphp

    <div class="stage-panels">
        <section class="stage-content @container" aria-label="{{ $title }}">
            <article class="detail-scene">
                <div class="panel-head">
                    <h2>{{ $title }}</h2>
                    <a href="{{ route('cafe.facilities', ['cafeSlug' => $cafe->slug, 'lang' => $locale]) }}" data-stage-exit class="panel-close">{{ $stageCopy['back_facilities'] }}</a>
                </div>

                @if ($facility->image_source)
                    <div class="facility-hero">
                        <img src="{{ $facility->image_source }}" alt="{{ $title }}">
                        <span class="facility-card-icon"><x-facility-icon :name="$facility->iconName()" /></span>
                    </div>
                @endif
                @include('cafe.narrator', ['text' => $facility->translatedBody($locale)])

                <div class="mt-6 flex flex-wrap gap-2">
                    <button type="button" class="stage-action" data-hero-quick-message="{{ str_replace(':name', $title, $stageCopy['ask_facility_q']) }}">{{ $stageCopy['ask_facility'] }}</button>
                </div>

                @if ($facilities->count() > 1)
                    <nav class="panel-pager" aria-label="{{ $labels['facilities_heading'] }}">
                        <a href="{{ $facilityUrl($previousFacility) }}" data-stage-exit class="detail-scene-step" rel="prev">{{ $stageCopy['prev_facility'] }}</a>
                        <a href="{{ $facilityUrl($nextFacility) }}" data-stage-exit class="detail-scene-step" rel="next">{{ $stageCopy['next_facility'] }}</a>
                        <span>{{ $stageCopy['facility_counter'] }} {{ $facilityIndex + 1 }} / {{ $facilities->count() }}</span>
                    </nav>
                @endif
            </article>
        </section>
    </div>
</x-cafe-stage>
