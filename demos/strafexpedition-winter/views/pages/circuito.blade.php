@extends($demoViewNamespace.'::layout')
@section('title', __($translationKey.'ci_title').' | '.$demo['name'])
@section('scripts')
    <script src="{{ app(\App\Services\DemoRegistry::class)->assetUrl($demo, 'dati.js') }}" defer></script>
    <script src="{{ app(\App\Services\DemoRegistry::class)->assetUrl($demo, 'circuito.js') }}" defer></script>
@endsection
@section('content')
@php
    $t = fn ($key) => __($translationKey.$key);
    $live = require base_path('demos/strafexpedition-winter/support.php');
    $events = require base_path('demos/strafexpedition-winter/circuito.php');
    $page = fn ($slug) => route($routePrefix.'page', ['demo' => $demoSlug, 'page' => $slug]);
    $urls = ['circuit' => $page('circuito'), 'office' => $page('segreteria')];
    $config = ['locale' => $locale, 'events' => $events, 'urls' => $urls, 'today' => $live['today'], 'strings' => $t('js')];
    $current = null;
@endphp
<main id="content" class="tool-page"><div class="container" data-circuit>
    @include($demoViewNamespace.'::pages._scelta-gara')
    <h1>{{ $t('ci_title') }}</h1>
    <p class="lead">{{ $t('ci_lead') }}</p>
    <div class="actions"><button class="button" type="button" data-csv>{{ $t('ci_all_csv') }}</button><button class="button button-line" type="button" data-reset>{{ $t('of_reset') }}</button></div>
    <dl class="facts facts-circuit" data-totals></dl>
    <section class="office-panel" data-races></section>
    <section class="office-panel" data-deadlines></section>
    <section class="office-panel" data-shared></section>
    <section class="office-panel" data-renewals></section>
    <section class="office-panel">
        <h2>{{ $t('ci_add_title') }}</h2>
        <p class="panel-lead">{{ $t('ci_add_text') }}</p>
        <form class="add-race" data-add novalidate>
            <label>{{ $t('ci_add_name') }}<input name="name" maxlength="60" autocomplete="off"></label>
            <label>{{ $t('ci_add_place') }}<input name="place" maxlength="60" autocomplete="off"></label>
            <label>{{ $t('ci_add_date') }}<input name="date" type="date"></label>
            <label>{{ $t('ci_add_cap') }}<input name="cap" type="number" min="1" max="20000" inputmode="numeric"></label>
            <button class="button" type="submit">{{ $t('ci_add_button') }}</button>
        </form>
        <p data-add-message role="status"></p>
    </section>
</div></main>
<script type="application/json" id="demo-config">@json($config)</script>
@endsection
