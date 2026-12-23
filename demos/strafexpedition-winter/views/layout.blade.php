@php($registry = app(\App\Services\DemoRegistry::class))
@php($t = fn ($key) => __($translationKey.$key))
@php($pageUrl = fn ($page) => route($routePrefix.'page', ['demo' => $demoSlug, 'page' => $page]))
<!doctype html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $t('meta_description') }}">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#0f0f0f">
    <title>@yield('title', $title)</title>
    <link rel="icon" type="image/svg+xml" href="{{ $registry->assetUrl($demo, 'favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=Outfit:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ $registry->assetUrl($demo, 'site.css') }}">
    <script src="{{ $registry->assetUrl($demo, 'site.js') }}" defer></script>
    @yield('scripts')
</head>
<body>
    <a class="skip-link" href="#content">{{ $t('nav_main') }}</a>
    <div class="demo-banner">{{ $t('demo_banner') }} <a href="{{ $pageUrl('vostre-richieste') }}">{{ $t('demo_banner_link') }}</a></div>
    <header class="site-header"><div class="container header-row">
        <a class="brand" href="{{ $homeUrl }}"><img src="{{ $registry->assetUrl($demo, 'images/logo.webp') }}" width="718" height="438" alt="StrafeXpedition Winter"></a>
        <nav class="desktop-nav" aria-label="{{ $t('nav_main') }}">
            <a href="{{ $homeUrl }}#percorsi">{{ $t('nav_races') }}</a>
            <a href="{{ $homeUrl }}#programma">{{ $t('nav_program') }}</a>
            <a href="{{ $pageUrl('regolamento') }}">{{ $t('nav_rules') }}</a>
            <a href="{{ $pageUrl('segreteria') }}">{{ $t('nav_office') }}</a>
        </nav>
        <div class="header-actions">
            <a class="lang-link" href="{{ $switchUrl }}" aria-label="{{ $t('language_label') }}">{{ $locale === 'en' ? 'IT' : 'EN' }}</a>
            <a class="button button-white" href="{{ $pageUrl('societa') }}">{{ $t('nav_club') }}</a>
            <button class="menu-toggle" type="button" aria-label="{{ $t('menu_open') }}" aria-expanded="false" aria-controls="mobile-nav" data-open-label="{{ $t('menu_open') }}" data-close-label="{{ $t('menu_close') }}"><span></span><span></span></button>
        </div>
    </div></header>
    <nav id="mobile-nav" class="mobile-nav" aria-label="{{ $t('nav_main') }}" hidden>
        <a href="{{ $pageUrl('societa') }}">{{ $t('nav_club') }}</a>
        <a href="{{ route($routePrefix.'registration', ['demo' => $demoSlug, 'race' => '10k']) }}">{{ $t('nav_single') }}</a>
        <a href="{{ $homeUrl }}#percorsi">{{ $t('nav_races') }}</a>
        <a href="{{ $homeUrl }}#programma">{{ $t('nav_program') }}</a>
        <a href="{{ $pageUrl('regolamento') }}">{{ $t('nav_rules') }}</a>
        <a href="{{ $pageUrl('segreteria') }}">{{ $t('nav_office') }}</a>
        <a href="{{ $pageUrl('contatti') }}">{{ $t('nav_contact') }}</a>
    </nav>
    @yield('content')
    @yield('bar')
    <footer class="site-footer"><div class="container footer-grid">
        <img src="{{ $registry->assetUrl($demo, 'images/logo.webp') }}" width="718" height="438" alt="StrafeXpedition Winter" loading="lazy">
        <div><h2>{{ $t('footer_org') }}</h2><p>{{ $t('contact_org') }}</p><p>{{ $t('contact_place') }}</p><p><a href="https://www.strafexpedition.it/strafexpedition-winter-ghel/" target="_blank" rel="noopener">{{ $t('contact_site') }}</a></p></div>
        <div><h2>{{ $t('footer_pages') }}</h2><ul>
            <li><a href="{{ $pageUrl('societa') }}">{{ $t('nav_club') }}</a></li>
            <li><a href="{{ $pageUrl('segreteria') }}">{{ $t('nav_office') }}</a></li>
            <li><a href="{{ $pageUrl('vostre-richieste') }}">{{ $t('ri_title') }}</a></li>
            <li><a href="{{ $pageUrl('regolamento') }}">{{ $t('nav_rules') }}</a></li>
            <li><a href="{{ $pageUrl('contatti') }}">{{ $t('nav_contact') }}</a></li>
            <li><a href="{{ $pageUrl('privacy') }}">{{ $t('privacy_title') }}</a></li>
        </ul></div>
        <p class="footer-note">{{ $t('footer_demo') }}</p>
    </div></footer>
</body>
</html>
