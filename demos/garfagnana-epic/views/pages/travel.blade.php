@extends($demoViewNamespace.'::layout')
@section('content')
@php
    $registry = app(\App\Services\DemoRegistry::class);
    $t = fn ($key) => __($translationKey.$key);
    $img = fn ($f) => $registry->assetUrl($demo, 'images/'.$f);
@endphp
@section('title', $t('travel_h1').' | '.$demo['name'])
<main id="content">
    <section class="page-hero" style="--hero-image:url('{{ $img('lake.jpg') }}')"><div class="container"><a class="back-link" href="{{ $homeUrl }}">← {{ $demo['name'] }}</a><p class="eyebrow">Gallicano (LU)</p><h1>{{ $t('travel_h1') }}</h1><p class="hero-lead">{{ $t('travel_lead') }}</p></div></section>
    <section class="section container">
        <div class="two-cards">@foreach($t('travel_routes') as $r)<article class="info-card"><p class="eyebrow dark">{{ $r[1] }}</p><h3>{{ $r[0] }}</h3><p>{{ $r[2] }}</p></article>@endforeach</div>
        <h2>{{ $t('travel_sleep') }}</h2><p class="detail-lead">{{ $t('travel_sleep_text') }}</p>
    </section>
</main>
@endsection
