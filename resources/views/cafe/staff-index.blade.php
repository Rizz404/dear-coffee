@extends('cafe.layout')

@php($pageTitle = $labels['staff_heading'].' · '.$cafe->name)

@section('content')
    <x-page-head narrow scene="backbar" :title="$labels['staff_heading']">
        <p class="scene-intro">{{ $stageCopy['staff_intro'] }}</p>
    </x-page-head>

    <div class="wrap page-body is-narrow">
        <div class="actions is-first">
            <button type="button" class="button" data-hero-quick-message="{{ $labels['nav_staff_q'] }}">{{ $labels['staff_heading'] }}</button>
            @if ($staffLinks['whatsapp_url'])<a href="{{ $staffLinks['whatsapp_url'] }}" target="_blank" rel="noopener" class="button is-quiet">{{ $wizard['whatsapp'] }}</a>@endif
            @if ($staffLinks['phone_url'])<a href="{{ $staffLinks['phone_url'] }}" class="button is-quiet">{{ $wizard['call_cafe'] }}</a>@endif
            @if ($staffLinks['email_url'])<a href="{{ $staffLinks['email_url'] }}" class="button is-quiet">{{ $wizard['email_cafe'] }}</a>@endif
        </div>

        <div class="panel">
            <h2>{{ $stageCopy['location'] }}</h2>
            <p>{{ collect([$cafe->address, $cafe->city, $cafe->country])->filter()->implode(', ') }}</p>
            @if ($cafe->phone)<p>{{ $cafe->phone }}</p>@endif
            @if ($cafe->email)<p>{{ $cafe->email }}</p>@endif
            @if ($cafe->instagram)<p>{{ $cafe->instagram }}</p>@endif
        </div>
    </div>
@endsection
