@props(['scene', 'title'])
{{-- The title card of a page, laid over one of the cafe's illustrations. --}}
<div class="page-head" style="--scene: url('{{ asset('images/scenes/'.$scene.'.svg') }}')">
    <div class="page-title">
        <h1>{{ $title }}</h1>
        {{ $slot }}
    </div>
</div>
