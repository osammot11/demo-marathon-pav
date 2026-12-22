@extends($demoViewNamespace.'::layout')

@section('content')
@php
    $registry = app(\App\Services\DemoRegistry::class);
    $t = fn ($key) => __($translationKey.$key);
    $live = require base_path('demos/donnalucata-openwater/support.php');
    $slug = $race['slug'];
    $img = fn ($f) => $registry->assetUrl($demo, 'images/'.$f);
    $pageUrl = fn ($page) => route($routePrefix.'page', ['demo' => $demoSlug, 'page' => $page]);
    $feeOf = fn ($v) => $locale === 'en' ? '€'.number_format($v, 0) : number_format($v, 0).' €';
    $left = $live['left'][$slug];
    $program = $t('program');
@endphp
<main id="content">
    <section class="page-hero has-photo" style="--photo:url('{{ $img($race['photo']) }}')"><div class="container">
        <a class="back-link" href="{{ $homeUrl }}#gare">{{ $t('back_races') }}</a>
        <h1>{{ $race['name'] }}</h1>
        <p class="hero-lead">{{ $race['trophy'] }}. {{ $race['line'] }}</p>
        <div class="actions"><a class="button" href="{{ $pageUrl('bonifico') }}">{{ $t('pay_transfer') }}</a><a class="button button-light" href="{{ route($routePrefix.'registration', ['demo' => $demoSlug, 'race' => $slug]) }}">{{ $t('pay_card') }}</a></div>
    </div></section>

    <section class="container"><dl class="facts facts-wide">
        <div><dt>{{ $t('lbl_date') }}</dt><dd>{{ $t('date_tbd') }}</dd></div>
        <div><dt>{{ $t('lbl_distance') }}</dt><dd>{{ $race['distance'] }}</dd></div>
        <div><dt>{{ $t('lbl_laps') }}</dt><dd>{{ $race['laps'] }}</dd></div>
        <div><dt>{{ $t('lbl_start') }}</dt><dd>{{ $race['start'] }}</dd></div>
        <div><dt>{{ $t('lbl_fee') }}</dt><dd>{{ $feeOf($registrationPrice) }}</dd></div>
    </dl></section>

    <section class="section container race-detail">
        <div>
            <h2>{{ $t('race_course') }}</h2>
            <p>{{ $race['description'] }}</p>
            <img src="{{ $img($race['image']) }}" width="846" height="497" loading="lazy" alt="{{ $t('race_course') }}, {{ $race['name'] }}">
            <h2>{{ $t('race_timetable') }}</h2>
            <div class="program program-single">@foreach($race['program'] as $i)<div>@if(count($race['program']) > 1)<h3>{{ $program[$i][0] }}</h3>@endif<table>@foreach($program[$i][1] as $row)<tr><th scope="row">{{ $row[0] }}</th><td>{{ $row[1] }}</td></tr>@endforeach</table></div>@endforeach</div>
        </div>
        <aside>
            <h2>{{ $t('race_seats') }}</h2>
            <p class="seat-number">{{ $left }} <small>{{ $t('of') }} {{ $live['cap'] }}</small></p>
            <p class="fine">{{ $t('race_seats_note') }}</p>
            <h2>{{ $t('race_included') }}</h2>
            <ul>@foreach($t('included') as $item)<li>{{ $item }}</li>@endforeach @if($slug === 'combinata')<li>{{ $t('included_combo') }}</li>@endif</ul>
            <p class="fine">{{ $t('race_fee_note') }}</p>
            <h2>{{ $t('race_need') }}</h2>
            <ul>@foreach($t('needs') as $item)<li>{{ $item }}</li>@endforeach</ul>
        </aside>
    </section>

    <section class="section container rule">
        <h2>{{ $t('race_others') }}</h2>
        <ul class="link-rows">@foreach($races as $other => $r)@if((string) $other !== $slug)<li><a href="{{ route($routePrefix.'race', ['demo' => $demoSlug, 'race' => $other]) }}">{{ $r['name'] }}</a><span>{{ $r['line'] }}</span></li>@endif @endforeach</ul>
    </section>
</main>
@endsection
