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
    <meta name="theme-color" content="#0b0b0b">
    <title>@yield('title', $title)</title>
    <link rel="icon" type="image/svg+xml" href="{{ $registry->assetUrl($demo, 'favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&family=Roboto+Condensed:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ $registry->assetUrl($demo, 'site.css') }}">
    <script src="{{ $registry->assetUrl($demo, 'site.js') }}" defer></script>
</head>
<body>
    <a class="skip-link" href="#content">{{ $t('nav_main') }}</a>
    <div class="test-mode-banner">{{ $t('test_mode_label') }}</div>
    <header class="site-header">
        <a class="brand" href="{{ $homeUrl }}" aria-label="Garfagnana EPIC 2027"><img src="{{ $registry->assetUrl($demo, 'images/logo.png') }}" width="174" height="83" alt="Garfagnana EPIC"></a>
        <nav class="desktop-nav" aria-label="{{ $t('nav_main') }}">
            <a href="{{ $homeUrl }}#eventi">{{ $t('nav_events') }}</a>
            <a href="{{ $homeUrl }}#quote">{{ $t('nav_quotes') }}</a>
            <a href="{{ $homeUrl }}#epic">{{ $t('nav_epic') }}</a>
            <a href="{{ $pageUrl('winter') }}">{{ $t('nav_winter') }}</a>
            <a href="{{ $pageUrl('come-arrivare') }}">{{ $t('nav_travel') }}</a>
            <a href="{{ $homeUrl }}#faq">{{ $t('nav_faq') }}</a>
        </nav>
        <div class="header-actions">
            <a class="lang-link" href="{{ $switchUrl }}" hreflang="{{ $locale === 'en' ? 'it' : 'en' }}" aria-label="{{ $t('language_label') }}">{{ $locale === 'en' ? 'IT' : 'EN' }}</a>
            <a class="button button-small" href="{{ $homeUrl }}#eventi">{{ $t('nav_register') }}</a>
            <button class="menu-toggle" type="button" aria-label="{{ $t('menu_open') }}" aria-expanded="false" aria-controls="mobile-nav" data-open-label="{{ $t('menu_open') }}" data-close-label="{{ $t('menu_close') }}"><span></span><span></span><span></span></button>
        </div>
    </header>
    <nav id="mobile-nav" class="mobile-nav" aria-label="{{ $t('nav_main') }}" hidden>
        <a href="{{ $homeUrl }}#eventi">{{ $t('nav_events') }}</a>
        <a href="{{ $homeUrl }}#quote">{{ $t('nav_quotes') }}</a>
        <a href="{{ $homeUrl }}#epic">{{ $t('nav_epic') }}</a>
        <a href="{{ $pageUrl('winter') }}">{{ $t('nav_winter') }}</a>
        <a href="{{ $pageUrl('come-arrivare') }}">{{ $t('nav_travel') }}</a>
        <a href="{{ $homeUrl }}#faq">{{ $t('nav_faq') }}</a>
        <a href="{{ $pageUrl('contatti') }}">{{ $t('nav_contact') }}</a>
    </nav>
    @yield('content')
    <footer class="site-footer">
        <div class="footer-brand"><img src="{{ $registry->assetUrl($demo, 'images/logo.png') }}" width="174" height="83" alt="Garfagnana EPIC" loading="lazy"><p>{{ $t('footer_tagline') }}</p></div>
        <div><strong>{{ $t('footer_explore') }}</strong><a href="{{ $homeUrl }}#eventi">{{ $t('nav_events') }}</a><a href="{{ $pageUrl('winter') }}">{{ $t('nav_winter') }}</a><a href="{{ $pageUrl('come-arrivare') }}">{{ $t('nav_travel') }}</a><a href="{{ $pageUrl('contatti') }}">{{ $t('nav_contact') }}</a><a href="{{ $pageUrl('privacy') }}">{{ $t('footer_privacy') }}</a><a href="{{ $pageUrl('osservazioni') }}">{{ $t('notes_h1') }}</a></div>
        <div><strong>{{ $t('footer_event') }}</strong><p>{{ $t('footer_event_text') }}</p><a href="https://garfagnanaepic.com/" target="_blank" rel="noopener">{{ $t('footer_official') }} ↗</a><div class="sponsor"><span>{{ $t('footer_sponsor') }}</span><img src="{{ $registry->assetUrl($demo, 'images/idrotherm.png') }}" width="210" height="39" alt="Idrotherm 2000" loading="lazy"></div></div>
        <div class="footer-bottom">{{ $t('footer_demo') }}</div>
    </footer>
</body>
</html>
