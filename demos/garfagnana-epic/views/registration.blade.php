@extends($demoViewNamespace.'::layout')

@section('content')
@php
    $t = fn ($key) => __($translationKey.$key);
    $money = fn ($v) => '€ '.number_format($v, 2, ',', '.');
@endphp
<main id="content" class="registration-page"><div class="container registration-shell">
    <div class="registration-heading">
        <a class="back-link dark-link" href="{{ route($routePrefix.'race', ['demo' => $demoSlug, 'race' => $race['slug']]) }}">{{ $t('reg_back') }}</a>
        <h1>{{ $t('reg_h1') }}</h1>
        <p>{{ $registrationOpen ? $t('reg_open_intro') : $t('reg_intro') }}</p>
    </div>
    <div class="registration-layout">
        <div class="registration-form-card">
            <h2>{{ $t('reg_form_title') }}</h2>
            @if($errors->any())<div class="form-errors" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            @include('demo.registration-fields')
        </div>
        <aside class="registration-aside">
            <p class="aside-label">{{ $t('reg_selected') }}</p>
            <h3>{{ $race['name'] }}</h3>
            <p>{{ $race['km'] }} km, {{ $race['dplus'] }} m D+</p>
            <p>{{ $race['line'] }}</p>
            <div class="aside-rule"></div>
            <div class="aside-row"><span>{{ $t('race_when') }}</span><b>{{ $race['when'] }}</b></div>
            <div class="aside-row"><span>{{ $t('race_start') }}</span><b>{{ $race['start'] }}</b></div>
            <div class="aside-row"><span>{{ $t('reg_base_price') }}</span><b>{{ $money($registrationPrice) }}</b></div>
            <p class="aside-foot">{{ $t('reg_aside_note') }}</p>
        </aside>
    </div>
</div></main>
@endsection
