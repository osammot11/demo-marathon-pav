@extends($demoViewNamespace.'::layout')

@section('content')
@php
    $registry = app(\App\Services\DemoRegistry::class);
    $t = fn ($key) => __($translationKey.$key);
    $live = require base_path('demos/'.$demoSlug.'/support.php');
    $pageUrl = fn ($page) => route($routePrefix.'page', ['demo' => $demoSlug, 'page' => $page]);
    $raceUrl = fn ($slug) => route($routePrefix.'race', ['demo' => $demoSlug, 'race' => $slug]);
    $money = fn ($v) => '€ '.number_format($v, 0, ',', '.');
    $img = fn ($f) => $registry->assetUrl($demo, 'images/'.$f);
    $ti = $live['tier_index'];
    $tierDates = array_keys($t('dates'));
    $nextDate = fn () => $ti < 2 ? $t('dates')[['2027-02-01', '2027-03-01'][$ti]] : null;
    $tierRows = ['epic-tenda', 'epic-ostello', 'epic-day', 'epic-trail'];
    $seats = function ($slug) use ($live, $t) {
        $left = $live['left'][$slug];
        return $left === null ? $t('card_unlimited') : ($left > 0 ? $t('card_seats').': '.$left.' '.$t('card_of').' '.($slug === 'epic-ostello' ? $live['caps']['epic-ostello'] : ($slug === 'epic-tenda' ? $live['caps']['epic'] : $live['caps'][$slug])) : $t('card_soldout'));
    };
@endphp
<main id="content">
    <section class="hero" style="--hero-image:url('{{ $img('hero.jpg') }}')">
        <div class="container hero-grid">
            <div class="hero-copy">
                <p class="eyebrow">{{ $t('hero_kicker') }}</p>
                <h1><span>{{ $t('hero_h1_a') }}</span> <em>{{ $t('hero_h1_b') }}</em></h1>
                <p class="hero-lead">{{ $t('hero_lead') }}</p>
                <div class="hero-actions">
                    <a class="button" href="#eventi">{{ $t('hero_cta') }} <span aria-hidden="true">→</span></a>
                    <a class="button button-ghost" href="#quote">{{ $t('hero_cta2') }}</a>
                </div>
            </div>
            <aside class="countdown" @if($live['before_opening']) data-countdown="2027-01-06T23:01:00Z" data-done="{{ $t('count_done') }}" @else data-countdown="2000-01-01T00:00:00Z" data-done="{{ $t('count_done') }}" @endif aria-label="{{ $t('open_label') }}">
                <span class="aside-label">{{ $t('open_label') }}</span>
                <strong class="open-date">{{ $t('open_value') }}</strong>
                <p>{{ $t('count_label') }}</p>
                <div class="countdown-grid">
                    <div><b data-unit="days">00</b><span>{{ $t('count_days') }}</span></div>
                    <div><b data-unit="hours">00</b><span>{{ $t('count_hours') }}</span></div>
                    <div><b data-unit="minutes">00</b><span>{{ $t('count_minutes') }}</span></div>
                    <div><b data-unit="seconds">00</b><span>{{ $t('count_seconds') }}</span></div>
                </div>
                <small>{{ $t('open_note') }}</small>
            </aside>
        </div>
    </section>

    <section class="stats-band"><div class="container stats-grid">
        @foreach($t('stats') as $s)<div><b>{{ $s['n'] }}<small>{{ $s['u'] }}</small></b><span>{{ $s['l'] }}</span></div>@endforeach
    </div></section>

    <section class="section container" id="eventi">
        <p class="eyebrow dark">{{ $t('events_kicker') }}</p>
        <h2>{{ $t('events_title') }}</h2>
        <p class="section-lead">{{ $t('events_lead') }}</p>
        <div class="event-grid">
            {{-- EPIC: un solo riquadro con le due opzioni di pernottamento --}}
            <article class="event-card event-card-wide">
                <img src="{{ $img('epic.jpg') }}" width="800" height="533" loading="lazy" alt="{{ $races['epic-tenda']['name'] }}">
                <div class="event-body">
                    <p class="eyebrow dark">{{ $races['epic-tenda']['eyebrow'] }} · {{ $races['epic-tenda']['when'] }}</p>
                    <h3>EPIC <b>{{ $races['epic-tenda']['km'] }} {{ $t('miles') }}</b> <small>{{ $races['epic-tenda']['dplus'] }} {{ $t('dplus') }}</small></h3>
                    <p>{{ $races['epic-tenda']['line'] }}</p>
                    <div class="compare">
                        <div><span>{{ $t('compare_tent') }}</span><strong>{{ $money($live['price']['epic-tenda']) }}</strong>@if($nextDate())<small>{{ str_replace([':date', ':price'], [$nextDate(), $money($live['prices']['epic-tenda'][$ti + 1])], $t('tier_next_on')) }}</small>@endif<a class="button button-small" href="{{ $raceUrl('epic-tenda') }}">{{ $t('compare_choose') }}</a></div>
                        <div><span>{{ $t('compare_hostel') }}</span><strong>{{ $money($live['price']['epic-ostello']) }}</strong>@if($nextDate())<small>{{ str_replace([':date', ':price'], [$nextDate(), $money($live['prices']['epic-ostello'][$ti + 1])], $t('tier_next_on')) }}</small>@endif<a class="button button-small" href="{{ $raceUrl('epic-ostello') }}">{{ $t('compare_choose') }}</a></div>
                    </div>
                    <p class="seats"><b>{{ $seats('epic-tenda') }}</b> · {{ $t('compare_beds') }}: {{ $live['left']['epic-ostello'] }} {{ $t('card_of') }} {{ $live['caps']['epic-ostello'] }}</p>
                </div>
            </article>
            @foreach(['epic-day', 'epic-trail', 'epic-kids'] as $slug)
            @php($r = $races[$slug])
            <article class="event-card">
                <img src="{{ $img($r['image']) }}" width="800" height="533" loading="lazy" alt="{{ $r['name'] }}">
                <div class="event-body">
                    <p class="eyebrow dark">{{ $r['eyebrow'] }} · {{ $r['when'] }}</p>
                    <h3>{{ $r['short'] }} <b>{{ $r['km'] }} {{ $t('miles') }}</b> <small>{{ $r['dplus'] }} {{ $t('dplus') }}</small></h3>
                    <p>{{ $r['line'] }}</p>
                    <p class="price-line"><span>{{ $t('card_now') }}</span><strong>{{ $money($live['price'][$slug]) }}</strong>@if($slug !== 'epic-kids' && $nextDate())<small>{{ str_replace([':date', ':price'], [$nextDate(), $money($live['prices'][$slug][$ti + 1])], $t('tier_next_on')) }}</small>@endif</p>
                    <p class="seats"><b>{{ $seats($slug) }}</b></p>
                    <a class="button button-small" href="{{ $raceUrl($slug) }}">{{ $t('card_link') }} →</a>
                </div>
            </article>
            @endforeach
        </div>
        <div class="winter-strip">
            <div><p class="eyebrow dark">{{ $t('winter_kicker') }}</p><h3>{{ $t('winter_title') }}</h3><p>{{ $t('winter_text') }}</p></div>
            <a class="button button-ghost-dark" href="{{ $pageUrl('winter') }}">{{ $t('winter_link') }} →</a>
        </div>
    </section>

    <section class="section-dark" id="quote"><div class="container">
        <p class="eyebrow">{{ $t('quotes_kicker') }}</p>
        <h2>{{ $t('quotes_title') }}</h2>
        <p class="section-lead">{{ $t('quotes_lead') }}</p>
        <div class="table-wrap"><table class="tier-table">
            <thead><tr><th>{{ $t('tier_event') }}</th>@foreach($t('tier_labels') as $i => $label)<th class="{{ $i === $ti ? 'is-current' : '' }}">{{ $label }}@if($i === $ti)<em>{{ $t('tier_current') }}</em>@endif</th>@endforeach</tr></thead>
            <tbody>
            @foreach($tierRows as $slug)
                <tr><th scope="row">{{ $races[$slug]['name'] }}</th>@foreach($live['prices'][$slug] as $i => $p)<td class="{{ $i === $ti ? 'is-current' : '' }}">{{ $money($p) }}</td>@endforeach</tr>
            @endforeach
            </tbody>
        </table></div>
        <p class="fine">{{ $t('tier_note') }} @if($nextDate())<b>{{ $t('tier_next_change') }}: {{ $nextDate() }}</b>@else<b>{{ $t('tier_next_none') }}</b>@endif</p>
    </div></section>

    <section class="section container" id="epic">
        <p class="eyebrow dark">{{ $t('epic_kicker') }}</p>
        <h2>{{ $t('epic_title') }}</h2>
        <p class="section-lead">{{ $t('epic_lead') }}</p>
        <ol class="days">@foreach($t('epic_days') as $day)<li><span>{{ $day['d'] }}</span><h3>{{ $day['h'] }}</h3><p>{{ $day['p'] }}</p></li>@endforeach</ol>
        <div class="gear">
            <img src="{{ $img('rider.jpg') }}" width="900" height="599" loading="lazy" alt="">
            <div>
                <p class="eyebrow dark">{{ $t('gear_kicker') }}</p>
                <h3>{{ $t('gear_title') }}</h3>
                <p>{{ $t('gear_text') }}</p>
                <ul class="gear-list">@foreach($t('gear_items') as $item)<li><span>{{ $item[0] }}</span><b>{{ $item[1] }}</b></li>@endforeach</ul>
                <p class="callout">{{ $t('gear_note') }}</p>
            </div>
        </div>
    </section>

    <section class="section-light"><div class="container narrow-block">
        <p class="eyebrow dark">{{ $t('req_kicker') }}</p>
        <h2>{{ $t('req_title') }}</h2>
        <ul class="tick-list">@foreach($t('req_items') as $item)<li>{{ $item }}</li>@endforeach</ul>
        <p class="fine">{{ $t('req_note') }}</p>
    </div></section>

    <section class="section container narrow-block" id="faq">
        <p class="eyebrow dark">{{ $t('faq_kicker') }}</p>
        <h2>{{ $t('faq_title') }}</h2>
        <div class="faq">@foreach($t('faq') as $item)<details><summary>{{ $item['q'] }}</summary><p>{{ $item['a'] }}</p></details>@endforeach</div>
    </section>

    <section class="cta-band" style="--cta-image:url('{{ $img('lake.jpg') }}')"><div class="container">
        <h2>{{ $t('cta_title') }}</h2><p>{{ $t('cta_text') }}</p>
        <a class="button" href="#eventi">{{ $t('hero_cta') }} →</a>
    </div></section>
</main>
@endsection
