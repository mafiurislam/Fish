@php
    $seoStore = \App\Support\SeoHelper::storeProfile();

    $seoTitle = trim($__env->yieldContent('title', $seoStore['meta_title']));
    if ($seoTitle === '') {
        $seoTitle = $seoStore['meta_title'];
    }

    $seoDescription = trim($__env->yieldContent('meta_description', $seoStore['meta_description']));
    if ($seoDescription === '') {
        $seoDescription = $seoStore['meta_description'];
    }

    $seoKeywords = trim($__env->yieldContent('meta_keywords', $seoStore['meta_keywords']));
    if ($seoKeywords === '') {
        $seoKeywords = $seoStore['meta_keywords'];
    }

    $isNoIndexRoute = request()->routeIs(
        'cart.*',
        'checkout.*',
        'login',
        'register',
        'account.*',
        'admin.*'
    ) || request()->filled('q');

    $defaultRobots = $isNoIndexRoute
        ? 'noindex, nofollow'
        : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';

    $seoRobots = trim($__env->yieldContent('meta_robots', $defaultRobots));

    $seoCanonical = trim($__env->yieldContent('canonical_url', ''));
    if ($seoCanonical === '') {
        $seoCanonical = url()->current();
    }

    $seoOgType = trim($__env->yieldContent('og_type', 'website'));
    $seoOgImage = trim($__env->yieldContent('og_image', $seoStore['og_image_url']));
    $seoOgImageAlt = trim($__env->yieldContent('og_image_alt', $seoTitle));
@endphp

    <!-- Primary SEO Meta Tags -->
    <title>{{ $seoTitle }}</title>
    <meta name="title" content="{{ $seoTitle }}">
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="keywords" content="{{ $seoKeywords }}">
    <meta name="robots" content="{{ $seoRobots }}">
    <meta name="googlebot" content="{{ $seoRobots }}">
    <meta name="author" content="{{ $seoStore['name'] }} ({{ $seoStore['founder'] }})">
    <meta name="application-name" content="{{ $seoStore['short_name'] }}">
    <meta name="theme-color" content="#059669">
    <meta name="format-detection" content="telephone=yes">

    <!-- Local SEO & Geo Meta Tags (Aligned with Google Business Profile) -->
    <meta name="geo.region" content="IN-WB">
    <meta name="geo.placename" content="Alipurduar, West Bengal">
    <meta name="geo.position" content="26.4892;89.5271">
    <meta name="ICBM" content="26.4892, 89.5271">

    <!-- Search Engine Ownership Verification (Configurable from Admin Settings) -->
    @if(!empty($seoStore['google_site_verification']))
        <meta name="google-site-verification" content="{{ $seoStore['google_site_verification'] }}">
    @endif
    @if(!empty($seoStore['bing_site_verification']))
        <meta name="msvalidate.01" content="{{ $seoStore['bing_site_verification'] }}">
    @endif

    <!-- Canonical & Hreflang -->
    <link rel="canonical" href="{{ $seoCanonical }}">
    <link rel="alternate" hreflang="en-IN" href="{{ $seoCanonical }}">
    <link rel="alternate" hreflang="x-default" href="{{ $seoCanonical }}">

    <!-- Favicons, Apple Touch Icon & Web App Manifest -->
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/favicon-192x192.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    <!-- Open Graph / Facebook / WhatsApp Meta Tags -->
    <meta property="og:type" content="{{ $seoOgType }}">
    <meta property="og:site_name" content="{{ $seoStore['short_name'] }} ({{ $seoStore['name'] }})">
    <meta property="og:locale" content="en_IN">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $seoCanonical }}">
    <meta property="og:image" content="{{ $seoOgImage }}">
    <meta property="og:image:secure_url" content="{{ $seoOgImage }}">
    <meta property="og:image:alt" content="{{ $seoOgImageAlt }}">
    @stack('og_extra')

    <!-- Twitter / X Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoOgImage }}">
    <meta name="twitter:image:alt" content="{{ $seoOgImageAlt }}">

    <!-- Global JSON-LD Structured Data (Organization, LocalBusiness/PetStore & WebSite SearchAction) -->
    <script type="application/ld+json">{!! \App\Support\SeoHelper::encodeJsonLd(\App\Support\SeoHelper::globalGraph()) !!}</script>
    @stack('structured_data')

    @if(!empty($seoStore['google_analytics_id']))
        <!-- Google Analytics 4 -->
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($seoStore['google_analytics_id']) }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', @json($seoStore['google_analytics_id']));
        </script>
    @endif
