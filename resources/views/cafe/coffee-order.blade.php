@extends('cafe.layout')

@php($pageTitle = __('coffee.title').' · '.$cafe->name)

@section('content')
    <x-page-head narrow scene="counter" :title="__('coffee.simulation')" />

    <div class="wrap page-body is-narrow">
        <a href="{{ route('cafe.menu', ['cafeSlug' => $cafe->slug, 'lang' => $locale]) }}" class="back-link">{{ __('coffee.back') }}</a>
        <div class="panel">
            <p class="mt-3 text-sm leading-relaxed soft-text">{{ __('coffee.demo_note') }}</p>

            @if ($errors->any())
                <div role="alert" class="coffee-alert mt-4">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @isset($order)
                <div data-coffee-tracker
                    data-status-url="{{ route('coffee-orders.status', ['cafeSlug' => $cafe->slug, 'reference' => $order->reference, 'lang' => $locale]) }}"
                    data-status="{{ $snapshot['status'] }}"
                    data-queued="{{ __('coffee.queued') }}"
                    data-brewing="{{ __('coffee.brewing') }}"
                    data-ready="{{ __('coffee.ready') }}"
                    data-retry="{{ __('coffee.retry') }}"
                    data-expired="{{ __('coffee.expired') }}">
                    <div class="coffee-layout">
                    <div>
                    <p class="mt-6 text-sm soft-text">{{ __('coffee.number') }}</p>
                    <p class="coffee-number">{{ $snapshot['number'] }}</p>
                    <p class="mt-3 font-semibold">{{ $order->item_name }}</p>
                    <p class="mt-1 text-sm soft-text">{{ __('coffee.one_cup') }} · {{ $order->currency }} {{ number_format((float) $order->price, 0, ',', '.') }}</p>
                    </div>

                    <div class="coffee-machine" data-state="{{ $snapshot['status'] }}" style="--coffee-progress: {{ $snapshot['progress'] / 100 }}" aria-hidden="true">
                        <span class="coffee-machine-spout"></span>
                        <span class="coffee-stream"></span>
                        <div class="coffee-cup"><span class="coffee-fill"></span></div>
                        <span class="coffee-saucer"></span>
                    </div>

                    <div>
                    <ol class="mt-5 flex flex-wrap gap-3 text-sm" aria-label="{{ __('coffee.progress') }}">
                        @foreach (['queued', 'brewing', 'ready'] as $step)
                            <li data-coffee-step="{{ $step }}" @if($snapshot['status'] === $step) aria-current="step" @endif class="coffee-step">{{ __('coffee.'.$step) }}</li>
                        @endforeach
                    </ol>
                    <p class="mt-4 font-semibold" data-coffee-status role="status">{{ __('coffee.'.$snapshot['status']) }}</p>
                    <p class="mt-2 text-sm" data-coffee-queue @if($snapshot['status'] !== 'queued') hidden @endif>{{ __('coffee.queue_position') }}: <span data-coffee-position>{{ $snapshot['queue_position'] }}</span></p>
                    <label class="mt-4 block text-sm" for="coffee-progress">{{ __('coffee.progress') }} · <span data-coffee-percent>{{ $snapshot['progress'] }}</span>%</label>
                    <progress id="coffee-progress" class="coffee-progress mt-2 w-full" max="100" value="{{ $snapshot['progress'] }}"></progress>
                    <p class="mt-3 text-sm soft-text">{{ __('coffee.duration') }}</p>
                    <p class="mt-3 text-sm" data-coffee-ready @if($snapshot['status'] !== 'ready') hidden @endif>{{ __('coffee.ready_note') }}</p>
                    <p class="mt-3 coffee-alert" data-coffee-error role="alert" hidden></p>
                    <noscript><p class="mt-3 text-sm">{{ __('coffee.retry') }}</p></noscript>
                    </div>
                    </div>
                </div>
            @else
                <h2 class="panel-title">{{ __('coffee.summary') }}</h2>
                <p class="mt-4 text-lg font-semibold">{{ $menuItem->translatedName($locale) }}</p>
                <p class="mt-2 text-sm soft-text">{{ __('coffee.one_cup') }}</p>
                <p class="detail-price mt-4">{{ $cafe->currency }} {{ number_format((float) $menuItem->price, 0, ',', '.') }}</p>
                <p class="mt-3 text-sm soft-text">{{ __('coffee.duration') }}</p>
                <form method="POST" action="{{ route('coffee-orders.store', ['cafeSlug' => $cafe->slug, 'lang' => $locale]) }}" class="mt-6" data-coffee-order-form>
                    @csrf
                    <input type="hidden" name="menu_item_id" value="{{ $menuItem->id }}">
                    <input type="hidden" name="request_key" value="{{ old('request_key', $requestKey) }}">
                    <input type="hidden" name="locale" value="{{ $locale }}">
                    <button type="submit" class="button">{{ __('coffee.confirm') }}</button>
                </form>
            @endisset
        </div>
    </div>
@endsection
