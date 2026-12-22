@extends($demoViewNamespace.'::layout')
@section('title', __($translationKey.'of_title').' | '.$demo['name'])
@section('scripts')
    <script src="{{ app(\App\Services\DemoRegistry::class)->assetUrl($demo, 'segreteria.js') }}" defer></script>
@endsection
@section('content')
@php
    $registry = app(\App\Services\DemoRegistry::class);
    $t = fn ($key) => __($translationKey.$key);
    $config = ['locale' => $locale, 'cap' => 250, 'prices' => ['4km' => $registry->price($demo, '4km'), 'miglio' => $registry->price($demo, 'miglio'), 'combinata' => $registry->price($demo, 'combinata')], 'strings' => $t('js')];
@endphp
<main id="content" class="tool-page"><div class="container" data-office>
    <h1>{{ $t('of_title') }}</h1>
    <p class="lead">{{ $t('of_lead') }}</p>
    <div class="actions"><button class="button" type="button" data-load>{{ $t('of_load') }}</button><button class="button button-line" type="button" data-csv hidden>{{ $t('of_csv') }}</button><button class="button button-line" type="button" data-reset hidden>{{ $t('of_reset') }}</button></div>
    <p class="office-summary" data-summary aria-live="polite"></p>
    <dl class="facts facts-wide" data-totals></dl>
    <div data-panels></div>
</div></main>
<script type="application/json" id="demo-config">@json($config)</script>
@endsection
