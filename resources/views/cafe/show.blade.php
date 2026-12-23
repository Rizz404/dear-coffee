<x-cafe-stage :cafe="$cafe" :locale="$locale" :supported-locales="$supportedLocales" :labels="$labels" :stage-copy="$stageCopy" :narration="$narration" :scene="$scene" :nav-items="$navItems" :terms="$terms">
    <x-slot:welcome>
        <div class="stage-welcome">
            <h1>{{ $stageCopy['welcome'] }} <em>{{ $stageCopy['counter'] }}</em></h1>
            <p>{{ $stageCopy['intro'] }}</p>
            <p class="stage-demo">{{ $stageCopy['demo_note'] }}</p>
        </div>
    </x-slot:welcome>
</x-cafe-stage>
