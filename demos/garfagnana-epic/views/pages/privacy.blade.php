@extends($demoViewNamespace.'::layout')
@section('content')
@php
    $registry = app(\App\Services\DemoRegistry::class);
    $t = fn ($key) => __($translationKey.$key);
    $img = fn ($f) => $registry->assetUrl($demo, 'images/'.$f);
@endphp
@section('title', $t('privacy_h1').' | '.$demo['name'])
<main id="content">
    <section class="page-hero"><div class="container"><a class="back-link" href="{{ $homeUrl }}">{{ $demo['name'] }}</a><h1>{{ $t('privacy_h1') }}</h1></div></section>
    <section class="section container narrow-block"><p class="detail-lead">{{ $t('privacy_demo_text') }}</p></section>
</main>
@endsection
