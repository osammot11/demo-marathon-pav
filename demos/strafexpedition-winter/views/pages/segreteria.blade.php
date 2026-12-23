@extends($demoViewNamespace.'::layout')
@section('title', __($translationKey.'of_title').' | '.$demo['name'])
@section('scripts')
    <script src="{{ app(\App\Services\DemoRegistry::class)->assetUrl($demo, 'dati.js') }}" defer></script>
    <script src="{{ app(\App\Services\DemoRegistry::class)->assetUrl($demo, 'segreteria.js') }}" defer></script>
@endsection
@section('content')
@php
    $t = fn ($key) => __($translationKey.$key);
    $events = require base_path('demos/strafexpedition-winter/circuito.php');
    $page = fn ($slug) => route($routePrefix.'page', ['demo' => $demoSlug, 'page' => $slug]);
    $urls = ['circuit' => $page('circuito'), 'office' => $page('segreteria')];
    $config = ['locale' => $locale, 'events' => $events, 'urls' => $urls, 'strings' => $t('js')];
    $current = in_array(request('gara'), array_column($events, 'slug'), true) ? request('gara') : $events[0]['slug'];
@endphp
<main id="content" class="tool-page"><div class="container" data-office>
    @include($demoViewNamespace.'::pages._scelta-gara')
    <h1>{{ $t('of_title') }}</h1>
    <p class="lead" data-lead>{{ $t('of_lead') }}</p>
    <div class="actions"><button class="button" type="button" data-csv>{{ $t('of_csv') }}</button><button class="button button-line" type="button" data-reset>{{ $t('of_reset') }}</button></div>
    <dl class="facts facts-office" data-totals></dl>
    <section class="office-panel" data-clubs></section>
    <section class="office-panel" data-todo></section>
    <section class="office-panel" data-list></section>
    <section class="office-panel" data-rules></section>
</div></main>
<script type="application/json" id="demo-config">@json($config)</script>
@endsection
