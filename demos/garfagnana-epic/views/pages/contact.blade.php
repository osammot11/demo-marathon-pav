@extends($demoViewNamespace.'::layout')
@section('content')
@php
    $registry = app(\App\Services\DemoRegistry::class);
    $t = fn ($key) => __($translationKey.$key);
    $img = fn ($f) => $registry->assetUrl($demo, 'images/'.$f);
@endphp
@section('title', $t('contact_h1').' | '.$demo['name'])
<main id="content">
    <section class="page-hero"><div class="container"><a class="back-link" href="{{ $homeUrl }}">← {{ $demo['name'] }}</a><p class="eyebrow">{{ $t('contact_kicker') }}</p><h1>{{ $t('contact_h1') }}</h1><p class="hero-lead">{{ $t('contact_lead') }}</p></div></section>
    <section class="section container"><article class="info-card narrow"><h2>{{ $t('contact_company') }}</h2><p>{{ $t('contact_address') }}</p><p>{{ $t('contact_email_label') }}: {{ $t('contact_email') }}</p><p class="fine">{{ $t('contact_note') }}</p><a class="button" href="https://garfagnanaepic.com/contatti/" target="_blank" rel="noopener">{{ $t('contact_official') }} ↗</a></article></section>
</main>
@endsection
