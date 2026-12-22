@extends($demoViewNamespace.'::layout')
@section('title', __($translationKey.'contact_title').' | '.$demo['name'])
@section('content')
@php($t = fn ($key) => __($translationKey.$key))
<main id="content">
    <section class="page-hero"><div class="container"><h1>{{ $t('contact_title') }}</h1><p class="hero-lead">{{ $t('contact_lead') }}</p></div></section>
    <section class="container section-after-hero"><h2>{{ $t('contact_org') }}</h2><p>{{ $t('contact_address') }}</p><p><a class="text-link" href="mailto:{{ $t('contact_email') }}">{{ $t('contact_email') }}</a></p><p><a class="text-link" href="https://siciliaopenwater.com/eventi/donnalucata/" target="_blank" rel="noopener">{{ $t('contact_circuit') }}</a></p></section>
</main>
@endsection
