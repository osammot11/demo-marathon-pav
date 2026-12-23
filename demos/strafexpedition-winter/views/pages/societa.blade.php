@extends($demoViewNamespace.'::layout')
@section('title', __($translationKey.'so_title').' | '.$demo['name'])
@section('scripts')
    <script src="{{ app(\App\Services\DemoRegistry::class)->assetUrl($demo, 'dati.js') }}" defer></script>
    <script src="{{ app(\App\Services\DemoRegistry::class)->assetUrl($demo, 'societa.js') }}" defer></script>
@endsection
@section('content')
@php
    $t = fn ($key) => __($translationKey.$key);
    $live = require base_path('demos/strafexpedition-winter/support.php');
    $config = ['locale' => $locale, 'cap' => $live['cap'], 'fees' => $live['fees'], 'early' => $live['early'], 'clubMin' => $live['club_min'], 'raceDay' => $live['race_day'], 'strings' => $t('js'), 'office' => route($routePrefix.'page', ['demo' => $demoSlug, 'page' => 'segreteria'])];
@endphp
<main id="content" class="tool-page"><div class="container" data-club>
    <div data-editor>
        <h1>{{ $t('so_title') }}</h1>
        <p class="lead">{{ $t('so_lead') }}</p>
        <div class="club-layout">
            <div>
                <div class="club-fields">
                    <label>{{ $t('so_club') }}<input type="text" maxlength="80" autocomplete="off" data-name></label>
                    <label>{{ $t('so_contact') }}<input type="text" maxlength="80" autocomplete="off" data-contact></label>
                    <label>{{ $t('so_email') }}<input type="email" maxlength="120" autocomplete="off" data-email></label>
                </div>
                <div class="list-head"><h2>{{ $t('so_athletes') }} <span data-count></span></h2>
                    <div class="actions"><button class="button button-small" type="button" data-add>{{ $t('so_add') }}</button><button class="button button-line button-small" type="button" data-paste-open aria-expanded="false" aria-controls="paste">{{ $t('so_paste') }}</button></div>
                </div>
                <section class="paste" id="paste" data-paste hidden>
                    <h3>{{ $t('so_paste_title') }}</h3>
                    <p id="paste-help">{{ $t('so_paste_help') }}</p>
                    <button class="plain-button" type="button" data-paste-sample>{{ $t('so_paste_sample') }}</button>
                    <div data-paste-errors aria-live="polite"></div>
                    <textarea rows="6" spellcheck="false" aria-label="{{ $t('so_paste_title') }}" aria-describedby="paste-help" data-paste-text></textarea>
                    <label class="file-line">{{ $t('so_file') }}<input type="file" accept=".csv,.txt,text/csv" data-paste-file></label>
                    <div class="actions"><button class="button button-small" type="button" data-paste-add>{{ $t('so_paste_add') }}</button><button class="button button-line button-small" type="button" data-paste-close>{{ $t('so_close') }}</button></div>
                </section>
                <p class="notice" data-notice role="status"></p>
                <ol class="athletes" data-athletes></ol>
                <div class="order-bar"><p><strong data-bar-total></strong> <span data-bar-count></span></p><a class="button button-small" href="#ordine">{{ $t('so_go') }}</a></div>
            </div>
            <aside class="order-box" id="ordine">
                <h2>{{ $t('so_order') }}</h2>
                <fieldset class="date-switch"><legend>{{ $t('so_when') }}</legend>
                    <label><input type="radio" name="period" value="early" data-period> <span>{{ $t('so_when_early') }}</span></label>
                    <label><input type="radio" name="period" value="late" data-period> <span>{{ $t('so_when_late') }}</span></label>
                </fieldset>
                <div class="rate" data-rate aria-live="polite"></div>
                <dl class="order-lines" data-lines></dl>
                <p class="order-total"><span>{{ $t('so_total') }}</span><strong data-total></strong></p>
                <p class="order-certs" data-certs></p>
                <button class="button" type="button" data-pay>{{ $t('so_pay') }}</button>
                <p class="form-problem" data-problem role="alert"></p>
                <p class="fine">{{ $t('so_pay_note') }}</p>
            </aside>
        </div>
    </div>
    <section class="receipt" data-done hidden></section>
</div></main>
<script type="application/json" id="demo-config">@json($config)</script>
@endsection
