@extends($demoViewNamespace.'::layout')
@section('content')
@php
    $registry = app(\App\Services\DemoRegistry::class);
    $t = fn ($key) => __($translationKey.$key);
    $img = fn ($f) => $registry->assetUrl($demo, 'images/'.$f);
@endphp
@section('title', $t('travel_h1').' | '.$demo['name'])
<main id="content">
    <section class="page-hero" style="--hero-image:url('{{ $img('lake.jpg') }}')"><div class="container"><a class="back-link" href="{{ $homeUrl }}">{{ $demo['name'] }}</a><h1>{{ $t('travel_h1') }}</h1><p class="hero-lead">{{ $t('travel_lead') }}</p></div></section>
    <section class="section container narrow-block">
        <table class="route-table">@foreach($t('travel_routes') as $r)<tr><th scope="row">{{ $r[0] }}<span>{{ $r[1] }}</span></th><td>{{ $r[2] }}</td></tr>@endforeach</table>
        <h2>{{ $t('travel_sleep') }}</h2><p>{{ $t('travel_sleep_text') }}</p>
    </section>
</main>
@endsection
