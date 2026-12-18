@extends($demoViewNamespace.'::layout')

@section('content')
@php
    $registry = app(\App\Services\DemoRegistry::class);
    $t = fn ($key) => __($translationKey.$key);
    $live = require base_path('demos/'.$demoSlug.'/support.php');
    $slug = $race['slug'];
    $ti = $live['tier_index'];
    $money = fn ($v) => '€ '.number_format($v, 0, ',', '.');
    $img = fn ($f) => $registry->assetUrl($demo, 'images/'.$f);
    $raceUrl = fn ($s) => route($routePrefix.'race', ['demo' => $demoSlug, 'race' => $s]);
    $regUrl = route($routePrefix.'registration', ['demo' => $demoSlug, 'race' => $slug]);
    $isEpic = ($race['group'] ?? '') === 'epic';
    $left = $live['left'][$slug];
    $cap = $slug === 'epic-ostello' ? $live['caps']['epic-ostello'] : ($isEpic ? $live['caps']['epic'] : ($live['caps'][$slug] ?? null));
    $statusText = ! $registrationOpen ? $t('race_status_soon') : ($live['before_opening'] ? $t('race_status_before') : $t('race_status_open'));
@endphp
<main id="content">
    <section class="race-hero" style="--hero-image:url('{{ $img($race['image']) }}')">
        <div class="container">
            <a class="back-link" href="{{ $homeUrl }}#eventi">← {{ $t('back_events') }}</a>
            <p class="eyebrow">{{ $race['eyebrow'] }} · {{ $race['when'] }}</p>
            <h1>{{ $race['name'] }}</h1>
            <p class="hero-lead">{{ $race['line'] }}</p>
            <div class="hero-actions"><a class="button" href="{{ $regUrl }}">{{ $registrationOpen ? $t('race_enter') : $t('race_registration') }} →</a>
            @if($isEpic)<a class="button button-ghost" href="{{ $raceUrl($slug === 'epic-tenda' ? 'epic-ostello' : 'epic-tenda') }}">{{ $t('race_other_option') }}</a>@endif</div>
        </div>
    </section>
    <div class="race-facts"><div class="container race-facts-inner">
        <div><span>{{ $t('race_distance') }}</span><strong>{{ $race['km'] }} {{ $t('miles') }} <small>{{ $race['dplus'] }} {{ $t('dplus') }}</small></strong></div>
        <div><span>{{ $t('race_when') }}</span><strong>{{ $race['when'] }}</strong></div>
        <div><span>{{ $t('race_start') }}</span><strong>{{ $race['start'] }}</strong></div>
        <div><span>{{ $t('race_current') }}</span><strong>{{ $money($registrationPrice) }}</strong></div>
    </div></div>

    <section class="section container race-detail">
        <div>
            <p class="eyebrow dark">{{ $t('race_details') }}</p>
            <h2>{{ $race['place'] }}</h2>
            <p class="detail-lead">{{ $race['description'] }}</p>
            <h3>{{ $t('race_included') }}</h3>
            <ul class="tick-list">@foreach($race['included'] as $item)<li>{{ $item }}</li>@endforeach</ul>
            @if(! empty($race['not_included']))<h3>{{ $t('race_not_included') }}</h3><ul class="plain-list">@foreach($race['not_included'] as $item)<li>{{ $item }}</li>@endforeach</ul>@endif
            <h3>{{ $t('race_requirements') }}</h3>
            <ul class="plain-list">@foreach($race['requirements'] as $item)<li>{{ $item }}</li>@endforeach</ul>
            <a class="button" href="{{ $regUrl }}">{{ $registrationOpen ? $t('race_enter') : $t('race_registration') }} →</a>
        </div>
        <aside class="detail-panel">
            <p class="eyebrow dark">{{ $t('race_seats_title') }}</p>
            @if($left === null)
                <p class="big-number small">{{ $t('card_unlimited') }}</p>
            @else
                <p class="big-number">{{ $left }}<small> {{ $t('card_of') }} {{ $cap }}</small></p>
                <div class="meter" role="img" aria-label="{{ $left }} / {{ $cap }}"><span style="width:{{ $cap > 0 ? round(($cap - $left) / $cap * 100) : 100 }}%"></span></div>
                @if($isEpic)<p class="fine">{{ str_replace(':cap', $live['caps']['epic'], $t('race_seats_pool')) }}@if($slug === 'epic-ostello') {{ $t('race_seats_hostel') }}: {{ $live['left']['epic-ostello'] }}.@endif</p>@endif
                <p class="fine">{{ $t('race_seats_live') }}. {{ $t('race_seats_demo') }}</p>
            @endif
            <div class="registration-fact"><span>{{ $t('race_status') }}</span><strong>{{ $statusText }}</strong></div>
            @if(isset($live['prices'][$slug]) && $slug !== 'epic-kids')
                <p class="eyebrow dark">{{ $t('race_quotes') }}</p>
                <ul class="tier-list">@foreach($live['prices'][$slug] as $i => $p)<li class="{{ $i === $ti ? 'is-current' : '' }}"><span>{{ $t('tier_short')[$i] }}</span><b>{{ $money($p) }}</b></li>@endforeach</ul>
            @endif
        </aside>
    </section>

    <section class="section-light"><div class="container">
        <p class="eyebrow dark">{{ $t('race_other_events') }}</p>
        <div class="other-race-grid">
            @foreach(['epic-tenda', 'epic-day', 'epic-trail', 'epic-kids'] as $other)
                @if($other !== $slug && ! ($isEpic && $other === 'epic-tenda'))
                    <a href="{{ $raceUrl($other) }}"><span>{{ $races[$other]['km'] }} {{ $t('miles') }}</span><strong>{{ $races[$other]['short'] }}</strong><b>→</b></a>
                @endif
            @endforeach
        </div>
    </div></section>
</main>
@endsection
