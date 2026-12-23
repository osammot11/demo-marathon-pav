@extends($demoViewNamespace.'::layout')

@section('content')
@php
    $registry = app(\App\Services\DemoRegistry::class);
    $t = fn ($key) => __($translationKey.$key);
    $live = require base_path('demos/strafexpedition-winter/support.php');
    $pageUrl = fn ($page) => route($routePrefix.'page', ['demo' => $demoSlug, 'page' => $page]);
    $raceUrl = fn ($slug) => route($routePrefix.'race', ['demo' => $demoSlug, 'race' => $slug]);
    $img = fn ($f) => $registry->assetUrl($demo, 'images/'.$f);
    $eur = fn ($v) => $locale === 'en' ? '€'.number_format($v, 0) : number_format($v, 0).' €';
@endphp
<main id="content">
    <section class="hero" style="--photo:url('{{ $img('hero.webp') }}')"><div class="container">
        <h1>{{ $t('hero_title') }}</h1>
        <div class="hero-foot">
            <p class="hero-lead">{{ $t('hero_lead') }}</p>
            <div class="actions"><a class="button" href="{{ $pageUrl('societa') }}">{{ $t('hero_cta') }}</a><a class="button button-line" href="{{ route($routePrefix.'registration', ['demo' => $demoSlug, 'race' => '10k']) }}">{{ $t('hero_cta2') }}</a></div>
        </div>
    </div></section>

    <section class="on-blue"><div class="section container club-block">
        <h2>{{ $t('club_title') }}</h2>
        <div class="club-cols">
            <div><p class="club-lead">{{ $t('club_lead') }}</p>
                <div class="actions"><a class="button" href="{{ $pageUrl('societa') }}">{{ $t('club_cta') }}</a><a class="button button-line" href="{{ $pageUrl('segreteria') }}">{{ $t('club_cta2') }}</a></div></div>
            <ol>@foreach($t('club_steps') as $step)<li><h3>{{ $step[0] }}</h3><p>{{ $step[1] }}</p></li>@endforeach</ol>
        </div>
    </div></section>

    <section class="courses" id="percorsi" aria-label="{{ $t('races_title') }}">
        @foreach(['10k' => $races['10k'], '20k' => $races['20k']] as $slug => $r)
        <article class="course">
            <div class="course-map" style="--photo:url('{{ $img($r['map']) }}')"></div>
            <dl class="course-start"><dt>{{ $t('lbl_start') }}</dt><dd>{{ $r['start'] }}</dd></dl>
            <h2>{{ $r['short'] }}</h2>
            <p>{{ $r['line'] }}</p>
            <dl class="facts">
                <div><dt>{{ $t('lbl_climb') }}</dt><dd>{{ $r['climb'] }}</dd></div>
                <div><dt>{{ $t('lbl_max') }}</dt><dd>{{ $r['max'] }}</dd></div>
                <div><dt>{{ $t('lbl_aid') }}</dt><dd>{{ $r['aid'] }}</dd></div>
            </dl>
            <a class="button button-panel" href="{{ $raceUrl($slug) }}">{{ $t('race_link') }} {{ $r['short'] }}</a>
        </article>
        @endforeach
    </section>

    <section class="big-word" id="quote" style="--photo:url('{{ $img('10k.webp') }}')"><div class="container">
        <h2>{{ $t('fees_title') }}</h2>
        <p>{{ $t('fees_lead') }}</p>
    </div></section>
    <section class="container fee-block">
        <table class="fee-table"><thead><tr><th>{{ $t('fees_race') }}</th><th>{{ $t('fees_early') }}</th><th>{{ $t('fees_late') }}</th><th>{{ $t('fees_club') }}</th></tr></thead><tbody>
            @foreach(['10k', '20k'] as $key)<tr><th scope="row">{{ $races[$key]['short'] }}</th><td data-label="{{ $t('fees_early') }}">{{ $eur($live['fees']['early'][$key]) }}</td><td data-label="{{ $t('fees_late') }}">{{ $eur($live['fees']['late'][$key]) }}</td><td class="is-club" data-label="{{ $t('fees_club') }}">{{ $eur($live['fees']['club'][$key]) }}</td></tr>@endforeach
        </tbody></table>
        <div class="fee-notes"><p>{{ $t('fees_included') }}</p><p>{{ __($translationKey.'fees_left', ['left' => $live['left'], 'cap' => $live['cap']]) }}</p></div>
    </section>

    <section class="section container" id="programma">
        <h2>{{ $t('program_title') }}</h2>
        <div class="program">@foreach($t('program') as $day)<div><h3>{{ $day[0] }}</h3><table>@foreach($day[1] as $row)<tr><th scope="row">{{ $row[0] }}</th><td>{{ $row[1] }}</td></tr>@endforeach</table></div>@endforeach</div>
    </section>

    <section class="place" style="--photo:url('{{ $img('altopiano.webp') }}')"><div class="container"><h2>{{ $t('place_title') }}</h2><p>{{ $t('place_text') }}</p></div></section>

    <section class="section container split">
        <h2>{{ $t('faq_title') }}</h2>
        <div class="faq">@foreach($t('faq') as $item)<details><summary>{{ $item[0] }}</summary><p>{{ $item[1] }}</p></details>@endforeach</div>
    </section>

    <section class="ending on-blue"><div class="container">
        <p class="ending-date">{{ $t('end_dim') }}</p>
        <h2>{{ $t('end_title') }}</h2>
        <div class="actions"><a class="button" href="{{ $pageUrl('societa') }}">{{ $t('hero_cta') }}</a><a class="button button-line" href="{{ route($routePrefix.'registration', ['demo' => $demoSlug, 'race' => '10k']) }}">{{ $t('hero_cta2') }}</a></div>
    </div></section>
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
