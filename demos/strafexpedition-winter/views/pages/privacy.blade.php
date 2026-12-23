@extends($demoViewNamespace.'::layout')
@section('title', __($translationKey.'privacy_title').' | '.$demo['name'])
@section('content')
@php($t = fn ($key) => __($translationKey.$key))
<main id="content"><section class="page-hero"><div class="container"><h1>{{ $t('privacy_title') }}</h1></div></section>
<section class="container section-after-hero"><p class="measure">{{ $t('privacy_text') }}</p></section></main>
@endsection
