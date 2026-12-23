@extends($demoViewNamespace.'::layout')
@section('title', __($translationKey.'ru_title').' | '.$demo['name'])
@section('content')
@php($t = fn ($key) => __($translationKey.$key))
<main id="content">
    <section class="page-hero"><div class="container"><h1>{{ $t('ru_title') }}</h1><p class="hero-lead">{{ $t('ru_lead') }}</p>
        <div class="actions"><a class="button button-line" href="https://www.strafexpedition.it/strafexpedition-winter-ghel/" target="_blank" rel="noopener">{{ $t('ru_link') }}</a></div></div></section>
    <section class="container section-after-hero"><div class="rule-blocks">@foreach($t('ru_blocks') as $block)<div><h2>{{ $block[0] }}</h2><ul>@foreach($block[1] as $item)<li>{{ $item }}</li>@endforeach</ul></div>@endforeach</div></section>
</main>
@endsection
