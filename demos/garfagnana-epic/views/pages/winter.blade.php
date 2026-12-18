@extends($demoViewNamespace.'::layout')
@section('content')
@php
    $registry = app(\App\Services\DemoRegistry::class);
    $t = fn ($key) => __($translationKey.$key);
    $img = fn ($f) => $registry->assetUrl($demo, 'images/'.$f);
@endphp
@section('title', $t('winter_h1').' | '.$demo['name'])
<main id="content">
    <section class="page-hero" style="--hero-image:url('{{ $img('winter.jpg') }}')"><div class="container"><a class="back-link" href="{{ $homeUrl }}">← {{ $demo['name'] }}</a><p class="eyebrow">2026</p><h1>{{ $t('winter_h1') }}</h1><p class="hero-lead">{{ $t('winter_lead') }}</p></div></section>
    <section class="section container">
        <div class="two-cards">@foreach($t('winter_cards') as $card)<article class="info-card"><p class="eyebrow dark">{{ $card['d'] }}</p><h3>{{ $card['t'] }}</h3><p>{{ $card['p'] }}</p></article>@endforeach</div>
        <p class="callout">{{ $t('winter_result') }}</p>
        <h2>{{ $t('winter_stay') }}</h2><p class="detail-lead">{{ $t('winter_stay_text') }}</p>
        <p class="detail-lead">{{ $t('winter_next') }}</p>
    </section>
</main>
@endsection
