@extends($demoViewNamespace.'::layout')
@section('title', __($translationKey.'ri_title').' | '.$demo['name'])
@section('content')
@php
    $t = fn ($key) => __($translationKey.$key);
    $pageUrl = fn ($page) => route($routePrefix.'page', ['demo' => $demoSlug, 'page' => $page]);
@endphp
<main id="content">
    <section class="page-hero"><div class="container"><h1>{{ $t('ri_title') }}</h1><p class="hero-lead">{{ $t('ri_lead') }}</p></div></section>
    <section class="container section-after-hero">
        <dl class="status-rows is-large">@foreach($t('ri_rows') as $row)<div><dt>{{ $row[0] }}</dt><dd>{{ $row[1] }}@if($row[2])<br><a class="text-link" href="{{ $pageUrl($row[2]) }}">{{ $row[3] }}</a>@endif</dd></div>@endforeach</dl>
        <h2>{{ $t('ri_deal_title') }}</h2><p class="measure">{{ $t('ri_deal') }}</p>
        <h2>{{ $t('ri_circuit_title') }}</h2><p class="measure">{{ $t('ri_circuit') }}</p><p><a class="text-link" href="{{ $pageUrl('circuito') }}">{{ $t('ri_circuit_link') }}</a></p>
        <h2>{{ $t('ri_status_title') }}</h2>
        <dl class="status-rows">@foreach($t('ri_status') as $row)<div><dt>{{ $row[0] }}</dt><dd>{{ $row[1] }}</dd></div>@endforeach</dl>
    </section>
</main>
@endsection
