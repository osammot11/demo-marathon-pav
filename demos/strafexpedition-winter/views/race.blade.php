@extends($demoViewNamespace.'::layout')

@section('content')
@php
    $registry = app(\App\Services\DemoRegistry::class);
    $t = fn ($key) => __($translationKey.$key);
    $live = require base_path('demos/strafexpedition-winter/support.php');
    $key = $race['key'];
    $other = $key === '10k' ? '20k' : '10k';
    $img = fn ($f) => $registry->assetUrl($demo, 'images/'.$f);
    $pageUrl = fn ($page) => route($routePrefix.'page', ['demo' => $demoSlug, 'page' => $page]);
    $eur = fn ($v) => $locale === 'en' ? '€'.number_format($v, 0) : number_format($v, 0).' €';
@endphp
<main id="content">
    <section class="page-hero has-photo" style="--photo:url('{{ $img($race['photo']) }}')"><div class="container">
        <a class="back-link" href="{{ $homeUrl }}#percorsi">{{ $t('back_races') }}</a>
        <h1>{{ $race['short'] }}</h1>
        <p class="hero-lead">{{ $race['line'] }}</p>
        <div class="actions"><a class="button" href="{{ route($routePrefix.'registration', ['demo' => $demoSlug, 'race' => $race['slug']]) }}">{{ $t('race_signup') }}</a><a class="button button-white" href="{{ $pageUrl('societa') }}">{{ $t('race_club') }}</a></div>
    </div></section>

    <section class="container"><dl class="facts facts-wide">
        <div><dt>{{ $t('lbl_start') }}</dt><dd>{{ $race['start'] }}</dd></div>
        <div><dt>{{ $t('lbl_length') }}</dt><dd>{{ $race['distance'] }}</dd></div>
        <div><dt>{{ $t('lbl_climb') }}</dt><dd>{{ $race['climb'] }}</dd></div>
        <div><dt>{{ $t('lbl_max') }}</dt><dd>{{ $race['max'] }}</dd></div>
        <div><dt>{{ $t('lbl_aid') }}</dt><dd>{{ $race['aid'] }}</dd></div>
        @if($race['time'])<div><dt>{{ $t('lbl_time') }}</dt><dd>{{ $race['time'] }}</dd></div>@endif
    </dl></section>

    <section class="section container race-detail">
        <div>
            <img src="{{ $img($race['map']) }}" width="{{ $race['mapw'] }}" height="{{ $race['maph'] }}" loading="lazy" alt="{{ $t('race_map') }} {{ $race['short'] }}">
            <p><a class="text-link" href="{{ $race['komoot'] }}" target="_blank" rel="noopener">{{ $t('race_komoot') }}</a></p>
        </div>
        <div>
            <h2>{{ $t('lbl_fee') }}</h2>
            <p class="big-fee">{{ $eur($registrationPrice) }}</p>
            <p>{{ __($translationKey.'race_fee_note', ['fee' => $eur($live['fees']['club'][$key])]) }}</p>
            <h2>{{ $t('race_sections') }}</h2><p>{{ $t('race_sections_text') }}</p>
            <h2>{{ $t('race_gear') }}</h2><ul>@foreach($race['gear'] as $item)<li>{{ $item }}</li>@endforeach</ul>
            <h2>{{ $t('race_awards') }}</h2><p>{{ $t('race_awards_text') }}</p>
            <h2>{{ $t('race_other') }}</h2><p><a class="text-link" href="{{ route($routePrefix.'race', ['demo' => $demoSlug, 'race' => $other]) }}">{{ $races[$other]['short'] }}</a></p>
        </div>
    </section>
</main>
@endsection

@section('bar')
@php
    $live = require base_path('demos/strafexpedition-winter/support.php');
    $when = $live['days'] > 1 ? __($translationKey.'bar_days', ['n' => $live['days']]) : __($translationKey.($live['days'] === 1 ? 'bar_tomorrow' : 'bar_today'));
@endphp
@if($live['days'] >= 0)
<aside class="next-bar" aria-label="{{ __($translationKey.'bar_label') }}"><p>{{ __($translationKey.'bar_text') }} <span>{{ $when }}</span></p><a class="button button-small" href="{{ route($routePrefix.'page', ['demo' => $demoSlug, 'page' => 'societa']) }}">{{ __($translationKey.'hero_cta') }}</a></aside>
@endif
@endsection
