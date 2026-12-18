@extends($demoViewNamespace.'::layout')
@section('content')
@php
    $registry = app(\App\Services\DemoRegistry::class);
    $t = fn ($key) => __($translationKey.$key);
    $img = fn ($f) => $registry->assetUrl($demo, 'images/'.$f);
@endphp
@section('title', $t('winter_h1').' | '.$demo['name'])
<main id="content">
    <section class="page-hero" style="--hero-image:url('{{ $img('winter.jpg') }}')"><div class="container"><a class="back-link" href="{{ $homeUrl }}">{{ $demo['name'] }}</a><h1>{{ $t('winter_h1') }}</h1><p class="hero-lead">{{ $t('winter_lead') }}</p></div></section>
    <section class="section container narrow-block">
        <div class="text-rows">@foreach($t('winter_cards') as $card)<div><h2>{{ $card['t'] }}</h2><p class="event-meta">{{ $card['d'] }}</p><p>{{ $card['p'] }}</p></div>@endforeach</div>
        <p class="detail-lead">{{ $t('winter_result') }}</p>
        <h2>{{ $t('winter_stay') }}</h2><p>{{ $t('winter_stay_text') }}</p>
        <p>{{ $t('winter_next') }}</p>
    </section>
</main>
@endsection
