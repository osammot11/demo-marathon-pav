@extends($demoViewNamespace.'::layout')
@section('title', __($translationKey.'bt_title').' | '.$demo['name'])
@section('scripts')
    <script src="{{ app(\App\Services\DemoRegistry::class)->assetUrl($demo, 'qr.js') }}" defer></script>
    <script src="{{ app(\App\Services\DemoRegistry::class)->assetUrl($demo, 'bonifico.js') }}" defer></script>
@endsection
@section('content')
@php
    $registry = app(\App\Services\DemoRegistry::class);
    $t = fn ($key) => __($translationKey.$key);
    $config = ['locale' => $locale, 'prices' => ['4km' => $registry->price($demo, '4km'), 'miglio' => $registry->price($demo, 'miglio'), 'combinata' => $registry->price($demo, 'combinata')], 'strings' => $t('js') + ['name' => $t('bt_name'), 'race_label' => $t('bt_race'), 'remove' => $t('bt_remove'), 'copied' => $t('bt_copied')], 'office' => route($routePrefix.'page', ['demo' => $demoSlug, 'page' => 'segreteria'])];
@endphp
<main id="content" class="tool-page"><div class="container">
    <h1>{{ $t('bt_title') }}</h1>
    <p class="lead">{{ $t('bt_lead') }}</p>
    <form class="transfer" data-transfer>
        <div class="transfer-form">
            <label for="team">{{ $t('bt_team') }}</label>
            <input id="team" type="text" maxlength="60" autocomplete="off" data-team required>
            <h2>{{ $t('bt_athletes') }}</h2>
            <div data-rows></div>
            <button class="button button-line" type="button" data-add>{{ $t('bt_add') }}</button>
            <div class="why"><h2>{{ $t('bt_why_title') }}</h2><p>{{ $t('bt_why') }}</p></div>
        </div>
        <div class="transfer-slip" aria-live="polite">
            <h2>{{ $t('bt_ready') }}</h2>
            <div class="qr" data-qr role="img" aria-label="QR"></div>
            <p>{{ $t('bt_scan') }}</p>
            <dl>
                <div><dt>{{ $t('bt_amount') }}</dt><dd class="slip-amount" data-amount></dd></div>
                <div><dt>{{ $t('bt_reason') }}</dt><dd><span data-ref></span><button type="button" data-copy="ref">{{ $t('bt_copy') }}</button></dd></div>
                <div><dt>{{ $t('bt_payee') }}</dt><dd data-payee></dd></div>
                <div><dt>{{ $t('bt_iban') }}</dt><dd><span data-iban></span><button type="button" data-copy="iban">{{ $t('bt_copy') }}</button></dd></div>
            </dl>
            <p class="warning">{{ $t('bt_fake') }}</p>
            <button class="button" type="submit">{{ $t('bt_register') }}</button>
            <p class="fine">{{ $t('bt_register_note') }}</p>
        </div>
    </form>
</div></main>
<script type="application/json" id="demo-config">@json($config)</script>
@endsection
