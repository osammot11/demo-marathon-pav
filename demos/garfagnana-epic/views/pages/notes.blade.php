@extends($demoViewNamespace.'::layout')
@section('content')
@php
    $registry = app(\App\Services\DemoRegistry::class);
    $t = fn ($key) => __($translationKey.$key);
    $img = fn ($f) => $registry->assetUrl($demo, 'images/'.$f);
@endphp
@section('title', $t('notes_h1').' | '.$demo['name'])
<main id="content">
    <section class="page-hero"><div class="container"><a class="back-link" href="{{ $homeUrl }}">← {{ $demo['name'] }}</a><p class="eyebrow">DEMO</p><h1>{{ $t('notes_h1') }}</h1><p class="hero-lead">{{ $t('notes_lead') }}</p></div></section>
    <section class="section container">
        <ol class="notes-list">@foreach($t('notes_rows') as $row)<li class="note-{{ $row[2] }}"><span class="badge">{{ $t('notes_'.$row[2]) }}</span><h3>{{ $row[0] }}</h3><p>{{ $row[1] }}</p></li>@endforeach</ol>
        <p class="callout">{{ $t('notes_next') }}</p><p class="fine">{{ $t('notes_currency') }}</p>
    </section>
</main>
@endsection
