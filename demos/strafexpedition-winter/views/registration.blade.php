@extends($demoViewNamespace.'::layout')

@section('content')
@php
    $t = fn ($key) => __($translationKey.$key);
    $pageUrl = fn ($page) => route($routePrefix.'page', ['demo' => $demoSlug, 'page' => $page]);
@endphp
<main id="content" class="registration-page"><div class="container">
    <a class="back-link" href="{{ route($routePrefix.'race', ['demo' => $demoSlug, 'race' => $race['slug']]) }}">{{ $t('reg_back') }}</a>
    <h1>{{ $t('reg_title') }}</h1>
    <p class="lead">{{ $registrationOpen ? $t('reg_lead') : $t('reg_closed_lead') }}</p>
    <div class="registration-layout">
        <div class="registration-form-card">
            <h2>{{ $t('reg_form_title') }}</h2>
            @if($errors->any())<div class="form-errors" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            @include('demo.registration-fields')
        </div>
        <aside>
            <h2>{{ $t('reg_alt_title') }}</h2>
            <p>{{ $t('reg_alt_text') }}</p>
            <a class="button button-line" href="{{ $pageUrl('societa') }}">{{ $t('reg_alt_link') }}</a>
            <h2>{{ $t('reg_cert_title') }}</h2>
            <p>{{ $t('reg_cert_text') }}</p>
        </aside>
    </div>
</div></main>
@endsection
