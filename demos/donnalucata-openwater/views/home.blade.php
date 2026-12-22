@extends($demoViewNamespace.'::layout')

@section('content')
@php
    $registry = app(\App\Services\DemoRegistry::class);
    $t = fn ($key) => __($translationKey.$key);
    $live = require base_path('demos/donnalucata-openwater/support.php');
    $pageUrl = fn ($page) => route($routePrefix.'page', ['demo' => $demoSlug, 'page' => $page]);
    $raceUrl = fn ($slug) => route($routePrefix.'race', ['demo' => $demoSlug, 'race' => $slug]);
    $img = fn ($f) => $registry->assetUrl($demo, 'images/'.$f);
    $fee = fn ($slug) => $locale === 'en' ? '€'.number_format($registry->price($demo, $slug), 0) : number_format($registry->price($demo, $slug), 0).' €';
    $seats = fn ($slug) => $live['left'][$slug] > 0 ? $live['left'][$slug].' '.$t('of').' '.$live['cap'] : $t('soldout');
@endphp
<main id="content">
    <section class="hero" style="--photo:url('{{ $img('hero.webp') }}')"><div class="container">
        <h1>{{ $t('hero_title') }} <span>{{ $t('hero_title_2') }}</span></h1>
        <p class="hero-lead">{{ $t('hero_lead') }}</p>
        <div class="actions"><a class="button" href="{{ $pageUrl('bonifico') }}">{{ $t('hero_cta') }}</a><a class="button button-light" href="#gare">{{ $t('hero_cta2') }}</a></div>
    </div></section>

    <section class="tour"><div class="container tour-grid">
        <div><h2>{{ $t('tour_title') }}</h2><p>{{ $t('tour_lead') }}</p></div>
        <ul>@foreach($t('tour_steps') as $step)<li><a href="{{ $pageUrl($step[0]) }}">{{ $step[1] }}</a><p>{{ $step[2] }}</p></li>@endforeach</ul>
    </div></section>

    <section class="section container" id="gare">
        <h2>{{ $t('races_title') }}</h2>
        <p class="lead">{{ $t('races_lead') }}</p>
        <div class="race-pair">
            @foreach(['4km', 'miglio'] as $slug)
            @php($r = $races[$slug])
            <article>
                <img src="{{ $img($r['image']) }}" width="846" height="497" loading="lazy" alt="{{ $t('race_course') }}, {{ $r['name'] }}">
                <h3>{{ $r['name'] }}</h3>
                <p>{{ $r['trophy'] }}. {{ $r['line'] }}</p>
                <dl class="facts">
                    <div><dt>{{ $t('lbl_start') }}</dt><dd>{{ $r['start'] }}</dd></div>
                    <div><dt>{{ $t('lbl_fee') }}</dt><dd>{{ $fee($slug) }}</dd></div>
                    <div><dt>{{ $t('lbl_left') }}</dt><dd>{{ $seats($slug) }}</dd></div>
                </dl>
                <a class="text-link" href="{{ $raceUrl($slug) }}">{{ $t('race_link') }}</a>
            </article>
            @endforeach
        </div>
        <div class="combo">
            <h3>{{ $t('combo_title') }}</h3>
            <p>{{ $t('combo_text') }}</p>
            <a class="text-link" href="{{ $raceUrl('combinata') }}">{{ $t('combo_link') }}</a>
        </div>
    </section>

    <section class="pay" style="--photo:url('{{ $img('mare.webp') }}')"><div class="pay-photo" role="presentation"></div><div class="pay-text">
        <h2>{{ $t('pay_title') }}</h2>
        <ol>@foreach($t('pay_steps') as $step)<li><strong>{{ $step[0] }}</strong><p>{{ $step[1] }}</p></li>@endforeach</ol>
        <div class="actions"><a class="button" href="{{ $pageUrl('bonifico') }}">{{ $t('pay_transfer') }}</a><a class="button button-line" href="{{ route($routePrefix.'registration', ['demo' => $demoSlug, 'race' => '4km']) }}">{{ $t('pay_card') }}</a></div>
        <p class="fine">{{ $t('pay_note') }}</p>
    </div></section>

    <section class="section container" id="programma">
        <h2>{{ $t('program_title') }}</h2>
        <p class="lead">{{ $t('program_lead') }}</p>
        <div class="program">@foreach($t('program') as $part)<div><h3>{{ $part[0] }}</h3><table>@foreach($part[1] as $row)<tr><th scope="row">{{ $row[0] }}</th><td>{{ $row[1] }}</td></tr>@endforeach</table></div>@endforeach</div>
    </section>

    <section class="section container split rule">
        <h2>{{ $t('faq_title') }}</h2>
        <div class="faq">@foreach($t('faq') as $item)<details><summary>{{ $item[0] }}</summary><p>{{ $item[1] }}</p></details>@endforeach</div>
    </section>

    <section class="place"><img src="{{ $img('sabir.webp') }}" width="800" height="600" loading="lazy" alt="Sabir Beach Club"><div><h2>{{ $t('place_title') }}</h2><p>{{ $t('place_text') }}</p></div></section>
</main>
@endsection
