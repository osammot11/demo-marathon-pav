@extends($demoViewNamespace.'::layout')
@section('content')
@php
    $registry = app(\App\Services\DemoRegistry::class);
    $t = fn ($key) => __($translationKey.$key);
    $img = fn ($f) => $registry->assetUrl($demo, 'images/'.$f);
@endphp
@section('title', $t('notes_h1').' | '.$demo['name'])
<main id="content">
    <section class="page-hero"><div class="container"><a class="back-link" href="{{ $homeUrl }}">{{ $demo['name'] }}</a><h1>{{ $t('notes_h1') }}</h1><p class="hero-lead">{{ $t('notes_lead') }}</p></div></section>
    <section class="section container">
        <div class="table-wrap"><table class="notes-table">
            <tbody>@foreach($t('notes_rows') as $row)<tr><th scope="row">{{ $row[0] }}</th><td>{{ $row[1] }}</td><td class="status status-{{ $row[2] }}">{{ $t('notes_'.$row[2]) }}</td></tr>@endforeach</tbody>
        </table></div>
        <p class="detail-lead">{{ $t('notes_next') }}</p><p class="fine">{{ $t('notes_currency') }}</p>
    </section>
</main>
@endsection
