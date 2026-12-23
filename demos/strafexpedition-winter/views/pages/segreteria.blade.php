@extends($demoViewNamespace.'::layout')
@section('title', __($translationKey.'of_title').' | '.$demo['name'])
@section('scripts')
    <script src="{{ app(\App\Services\DemoRegistry::class)->assetUrl($demo, 'dati.js') }}" defer></script>
    <script src="{{ app(\App\Services\DemoRegistry::class)->assetUrl($demo, 'segreteria.js') }}" defer></script>
@endsection
@section('content')
@php
    $t = fn ($key) => __($translationKey.$key);
    $live = require base_path('demos/strafexpedition-winter/support.php');
    $config = ['locale' => $locale, 'cap' => $live['cap'], 'fees' => $live['fees'], 'early' => $live['early'], 'clubMin' => $live['club_min'], 'raceDay' => $live['race_day'], 'strings' => $t('js')];
@endphp
<main id="content" class="tool-page"><div class="container" data-office>
    <h1>{{ $t('of_title') }}</h1>
    <p class="lead">{{ $t('of_lead') }}</p>
    <div class="actions"><button class="button" type="button" data-csv>{{ $t('of_csv') }}</button><button class="button button-line" type="button" data-reset>{{ $t('of_reset') }}</button></div>
    <dl class="facts facts-office" data-totals></dl>
    <section class="office-panel" data-clubs></section>
    <section class="office-panel" data-todo></section>
    <section class="office-panel" data-list></section>
</div></main>
<script type="application/json" id="demo-config">@json($config)</script>
@endsection
