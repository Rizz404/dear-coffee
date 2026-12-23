<x-cafe-stage :cafe="$cafe" :locale="$locale" :supported-locales="$supportedLocales" :labels="$labels" :stage-copy="$stageCopy" :narration="$narration" :scene="$scene" :nav-items="$navItems" :terms="$terms" :nav="false" :title="$labels['staff_heading'].' · '.$cafe->name">
    <div class="stage-panels">
        <section class="stage-content @container" aria-label="{{ $labels['staff_heading'] }}">
            <div class="panel-head">
                <h2>{{ $labels['staff_heading'] }}</h2>
                <a href="{{ route('cafe.show', ['cafeSlug' => $cafe->slug, 'lang' => $locale]) }}" data-stage-exit data-tour-line="{{ $narration['tour_home'] }}" class="panel-close">{{ $stageCopy['back'] }}</a>
            </div>
            @include('cafe.narrator', ['text' => $stageCopy['staff_intro']])

            <div class="mt-6 flex flex-wrap gap-3">
                <button type="button" data-hero-quick-message="{{ $labels['nav_staff_q'] }}" class="stage-action">{{ $labels['staff_heading'] }}</button>
                @if($staffLinks['whatsapp_url'])<a href="{{ $staffLinks['whatsapp_url'] }}" target="_blank" rel="noopener" class="wizard-secondary">{{ $wizard['whatsapp'] }}</a>@endif
                @if($staffLinks['phone_url'])<a href="{{ $staffLinks['phone_url'] }}" class="wizard-secondary">{{ $wizard['call_cafe'] }}</a>@endif
                @if($staffLinks['email_url'])<a href="{{ $staffLinks['email_url'] }}" class="wizard-secondary">{{ $wizard['email_cafe'] }}</a>@endif
            </div>

            <div class="staff-location">
                <h3>{{ $stageCopy['location'] }}</h3>
                <p>{{ $cafe->address }}, {{ $cafe->city }}, {{ $cafe->country }}</p>
                @if($cafe->phone)<p>{{ $cafe->phone }}</p>@endif
                @if($cafe->email)<p>{{ $cafe->email }}</p>@endif
                @if($cafe->instagram)<p>{{ $cafe->instagram }}</p>@endif
            </div>
        </section>
    </div>
</x-cafe-stage>
