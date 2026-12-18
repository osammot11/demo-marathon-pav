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
    $nextDate = $ti < 2 ? $t('dates')[['2027-02-01', '2027-03-01'][$ti]] : null;
    $next = fn ($slug) => $nextDate ? str_replace([':date', ':price'], [$nextDate, $money($live['prices'][$slug][$ti + 1])], $t('tier_next_on')) : null;
    $capOf = fn ($slug) => $slug === 'epic-ostello' ? $live['caps']['epic-ostello'] : ($slug === 'epic-tenda' ? $live['caps']['epic'] : ($live['caps'][$slug] ?? null));
    $seats = function ($slug) use ($live, $t, $capOf) {
        $left = $live['left'][$slug];
        if ($left === null) return $t('card_unlimited');
        return $left > 0 ? $left.' '.$t('card_of').' '.$capOf($slug) : $t('card_soldout');
    };
    $tierRows = ['epic-tenda', 'epic-ostello', 'epic-day', 'epic-trail'];
@endphp
<main id="content">
    <section class="hero" style="--hero-image:url('{{ $img('hero.jpg') }}')">
        <div class="container hero-inner">
            <h1>{{ $t('hero_title') }} <span>{{ $t('hero_title_dim') }}</span></h1>
            <div class="hero-foot">
                <p class="hero-lead">{{ $t('hero_sub') }} {{ $t('hero_lead') }}</p>
                <div class="hero-actions">
                    <a class="button" href="#eventi">{{ $t('hero_cta') }}</a>
                    <a class="button button-ghost" href="#quote">{{ $t('hero_cta2') }}</a>
                </div>
            </div>
        </div>
    </section>

    <section class="statement container" id="eventi">
        <h2 class="label-heading">{{ $t('events_title') }}</h2>
        <p class="statement-text">{{ $t('events_lead') }} {{ $t('open_line') }}</p>
    </section>

    <section class="container event-grid">
        @php($epic = $races['epic-tenda'])
        <article class="event-panel">
            <img src="{{ $img('epic.jpg') }}" width="800" height="533" loading="lazy" alt="">
            <h3>EPIC</h3>
            <p class="panel-line">{{ $epic['line'] }}</p>
            <dl class="data-row">
                <div><dt>{{ $t('lbl_date') }}</dt><dd>{{ $epic['when'] }}</dd></div>
                <div><dt>{{ $t('lbl_distance') }}</dt><dd>{{ $epic['km'] }} km</dd></div>
                <div><dt>{{ $t('lbl_climb') }}</dt><dd>{{ $epic['dplus'] }} m</dd></div>
            </dl>
            <dl class="data-row">
                <div><dt>{{ $t('compare_tent') }}</dt><dd>{{ $money($live['price']['epic-tenda']) }}</dd></div>
                <div><dt>{{ $t('compare_hostel') }}</dt><dd>{{ $money($live['price']['epic-ostello']) }}</dd></div>
                <div><dt>{{ $t('lbl_seats') }}</dt><dd>{{ $seats('epic-tenda') }}</dd></div>
            </dl>
            <p class="panel-note">{{ $t('compare_beds') }}: {{ $live['left']['epic-ostello'] }} {{ $t('card_of') }} {{ $live['caps']['epic-ostello'] }}.@if($nextDate) {{ $t('lbl_next') }} {{ $nextDate }}.@endif</p>
            <div class="panel-actions">
                <a class="panel-button" href="{{ $raceUrl('epic-tenda') }}">{{ $t('compare_tent') }}</a>
                <a class="panel-button" href="{{ $raceUrl('epic-ostello') }}">{{ $t('compare_hostel') }}</a>
            </div>
        </article>
        @foreach(['epic-day', 'epic-trail', 'epic-kids'] as $slug)
        @php($r = $races[$slug])
        <article class="event-panel">
            <img src="{{ $img($r['image']) }}" width="800" height="533" loading="lazy" alt="">
            <h3>{{ $r['short'] }}</h3>
            <p class="panel-line">{{ $r['line'] }}</p>
            <dl class="data-row">
                <div><dt>{{ $t('lbl_date') }}</dt><dd>{{ $r['when'] }}</dd></div>
                <div><dt>{{ $t('lbl_distance') }}</dt><dd>{{ $r['km'] }} km</dd></div>
                <div><dt>{{ $t('lbl_climb') }}</dt><dd>{{ $r['dplus'] }} m</dd></div>
            </dl>
            <dl class="data-row">
                <div><dt>{{ $t('lbl_price') }}</dt><dd>{{ $money($live['price'][$slug]) }}</dd></div>
                <div><dt>{{ $t('lbl_seats') }}</dt><dd>{{ $seats($slug) }}</dd></div>
                <div><dt>{{ $t('lbl_next') }}</dt><dd>{{ $slug !== 'epic-kids' && $nextDate ? $nextDate : '—' }}</dd></div>
            </dl>
            <div class="panel-actions"><a class="panel-button" href="{{ $raceUrl($slug) }}">{{ $t('card_link') }}</a></div>
        </article>
        @endforeach
    </section>

    <section class="container winter-note">
        <h3>{{ $t('winter_title') }}</h3>
        <p>{{ $t('winter_text') }} <a class="text-link" href="{{ $pageUrl('winter') }}">{{ $t('winter_link') }}</a></p>
    </section>

    <section class="big-word" id="quote" style="--hero-image:url('{{ $img('day.jpg') }}')">
        <div class="container">
            <h2>{{ $t('nav_quotes') }}</h2>
            <p class="big-word-text">{{ $t('quotes_lead') }}</p>
        </div>
    </section>
    <section class="container tier-block">
        <div class="table-wrap"><table class="tier-table">
            <thead><tr><th>{{ $t('tier_event') }}</th>@foreach($t('tier_labels') as $i => $label)<th class="{{ $i === $ti ? 'is-current' : '' }}">{{ $label }}@if($i === $ti) <span>({{ strtolower($t('tier_current')) }})</span>@endif</th>@endforeach</tr></thead>
            <tbody>
            @foreach($tierRows as $slug)
                <tr><th scope="row">{{ $races[$slug]['name'] }}</th>@foreach($live['prices'][$slug] as $i => $p)<td class="{{ $i === $ti ? 'is-current' : '' }}">{{ $money($p) }}</td>@endforeach</tr>
            @endforeach
            </tbody>
        </table></div>
        <p class="fine">{{ $t('tier_note') }} {{ $nextDate ? $t('tier_next_change').': '.$nextDate.'.' : $t('tier_next_none').'.' }}</p>
    </section>

    <section class="statement container" id="epic">
        <h2 class="label-heading">{{ $t('epic_title') }}</h2>
        <p class="statement-text">{{ $t('epic_lead') }}</p>
    </section>
    <section class="container">
        <dl class="schedule">
            @foreach($t('epic_days') as $day)
                <div><dt>{{ $day['d'] }}</dt><dd><strong>{{ $day['h'] }}</strong>{{ $day['p'] }}</dd></div>
            @endforeach
        </dl>
    </section>

    <section class="container gear">
        <img src="{{ $img('rider.jpg') }}" width="900" height="599" loading="lazy" alt="">
        <div>
            <h3>{{ $t('gear_title') }}</h3>
            <p>{{ $t('gear_text') }}</p>
            <dl class="data-row">@foreach($t('gear_items') as $item)<div><dt>{{ $item[0] }}</dt><dd>{{ $item[1] }}</dd></div>@endforeach</dl>
            <p class="fine">{{ $t('gear_note') }}</p>
        </div>
    </section>

    <section class="statement container">
        <h2 class="label-heading">{{ $t('req_title') }}</h2>
        <div>
            <ul class="tick-list">@foreach($t('req_items') as $item)<li>{{ $item }}</li>@endforeach</ul>
            <p class="fine">{{ $t('req_note') }}</p>
        </div>
    </section>

    <section class="statement container" id="faq">
        <h2 class="label-heading">{{ $t('faq_title') }}</h2>
        <div class="faq">@foreach($t('faq') as $item)<details><summary>{{ $item['q'] }}</summary><p>{{ $item['a'] }}</p></details>@endforeach</div>
    </section>

    <section class="cta-band" style="--cta-image:url('{{ $img('lake.jpg') }}')"><div class="container">
        <h2>{{ $t('cta_title') }}</h2><p>{{ $t('cta_text') }}</p>
        <a class="button" href="#eventi">{{ $t('hero_cta') }}</a>
    </div></section>

    <aside class="next-bar" aria-label="{{ $t('bar_label') }}">
        <span class="next-label">{{ $t('bar_label') }}</span>
        <span class="next-when">{{ $live['before_opening'] ? $t('bar_when') : $t('bar_open') }}</span>
        @if($live['before_opening'])
            <span class="next-count" data-countdown="2027-01-06T23:01:00Z" data-mode="short" data-prefix="{{ $t('count_prefix') }}" data-and="{{ $t('count_and') }}" data-units='@json($t('count_units'))' data-done="{{ $t('count_done') }}"></span>
        @endif
        <a class="next-button" href="#eventi">{{ $t('nav_register') }}</a>
    </aside>
</main>
@endsection
