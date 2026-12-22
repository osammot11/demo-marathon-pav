@extends($demoViewNamespace.'::layout')
@section('title', __($translationKey.'ch_title').' | '.$demo['name'])
@section('content')
@php
    $t = fn ($key) => __($translationKey.$key);
    $pageUrl = fn ($page) => route($routePrefix.'page', ['demo' => $demoSlug, 'page' => $page]);
@endphp
<main id="content">
    <section class="page-hero"><div class="container"><h1>{{ $t('ch_title') }}</h1><p class="hero-lead">{{ $t('ch_lead') }}</p>
        <div class="actions"><a class="button" href="{{ $pageUrl('bonifico') }}">{{ $t('tour_steps')[0][1] }}</a><a class="button button-line" href="{{ $pageUrl('segreteria') }}">{{ $t('tour_steps')[1][1] }}</a></div></div></section>
    <section class="container section-after-hero">
        <table class="compare"><thead><tr><th>{{ $t('ch_topic') }}</th><th>{{ $t('ch_today') }}</th><th>{{ $t('ch_new') }}</th></tr></thead>
        <tbody>@foreach($t('ch_rows') as $row)<tr><th scope="row">{{ $row[0] }}</th><td data-label="{{ $t('ch_today') }}">{{ $row[1] }}</td><td data-label="{{ $t('ch_new') }}">{{ $row[2] }}</td></tr>@endforeach</tbody></table>
        <h2>{{ $t('ch_status_title') }}</h2>
        <dl class="status-rows">@foreach($t('ch_status') as $row)<div><dt>{{ $row[0] }}</dt><dd>{{ $row[1] }}</dd></div>@endforeach</dl>
        <h2>{{ $t('ch_next_title') }}</h2>
        <p class="measure">{{ $t('ch_next') }}</p>
    </section>
</main>
@endsection
