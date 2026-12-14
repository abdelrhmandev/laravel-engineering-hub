<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">

@php
    $seo = $seo ?? null;
    $seoTranslation = $seo?->translate;

    $siteName = $appTitle ?? config('app.name');
    $defaultTitle = $defaultTitle ?? $siteName;
    $locale = app()->getLocale();

    $absolute = fn(?string $path) => $path
        ? (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])
            ? $path
            : url(Storage::url($path)))
        : null;

    // Basic SEO
    $metaTitle = $seoTranslation?->meta_title ?: $defaultTitle;
    $metaDescription = $seoTranslation?->meta_description ?: $siteDescription ?? null;
    $metaDescription = $metaDescription ? \Illuminate\Support\Str::limit(strip_tags($metaDescription), 160, '') : null;
    $metaKeywords = $seoTranslation?->meta_keywords;

    // Canonical (no query string fallback)
    $canonical = $seo?->canonical_url ?: url()->current();

    // Open Graph
    $ogTitle = $seoTranslation?->og_title ?: $metaTitle;
    $ogDescription = $seoTranslation?->og_description ?: $metaDescription;
    $ogImage = $absolute($seo?->og_image ?: $defaultOgImage ?? null);

    // Twitter
    $twitterTitle = $seoTranslation?->twitter_title ?: $ogTitle;
    $twitterDescription = $seoTranslation?->twitter_description ?: $ogDescription;
    $twitterImage = $absolute($seo?->twitter_image) ?: $ogImage;

    // Robots (staging يتحكم فيه ALLOW_INDEXING في .env)
    $allowIndexing = config('app.allow_indexing', true);
    $indexable = $allowIndexing && !$seo?->no_index;
    $followable = $allowIndexing && !$seo?->no_follow;

    $robots =
        ($indexable ? 'index' : 'noindex') .
        ', ' .
        ($followable ? 'follow' : 'nofollow') .
        ($indexable ? ', max-image-preview:large, max-snippet:-1' : '');

    // Optional: pass $alternates = ['en' => url, 'ar' => url] from the controller
    $alternates = $alternates ?? [];

    $jsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => $siteName,
        'url' => url('/'),
    ];
@endphp

{{-- Basic SEO --}}
<title>{{ $metaTitle }}</title>

@if ($metaDescription)
    <meta name="description" content="{{ $metaDescription }}">
@endif

@if ($metaKeywords)
    <meta name="keywords" content="{{ $metaKeywords }}">
@endif

<link rel="canonical" href="{{ $canonical }}">
<meta name="robots" content="{{ $robots }}">

{{-- Hreflang --}}
@foreach ($alternates as $lang => $href)
    <link rel="alternate" hreflang="{{ $lang }}" href="{{ $href }}">
@endforeach
@if (!empty($alternates))
    <link rel="alternate" hreflang="x-default"
        href="{{ $alternates[config('app.fallback_locale')] ?? reset($alternates) }}">
@endif

{{-- Open Graph --}}
<meta property="og:type" content="{{ $ogType ?? 'website' }}">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:locale" content="{{ str_replace('-', '_', $locale) }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:title" content="{{ $ogTitle }}">

@if ($ogDescription)
    <meta property="og:description" content="{{ $ogDescription }}">
@endif

@if ($ogImage)
    <meta property="og:image" content="{{ $ogImage }}">
@endif

{{-- Twitter --}}
<meta name="twitter:card" content="{{ $twitterImage ? 'summary_large_image' : 'summary' }}">
<meta name="twitter:title" content="{{ $twitterTitle }}">

@if ($twitterDescription)
    <meta name="twitter:description" content="{{ $twitterDescription }}">
@endif

@if ($twitterImage)
    <meta name="twitter:image" content="{{ $twitterImage }}">
@endif

{{-- Favicon --}}
@if (!empty($faviconUrl))
    <link rel="icon" href="{{ $faviconUrl }}" type="image/png" sizes="any">
    <link rel="apple-touch-icon" href="{{ $faviconUrl }}">
@endif

{{-- Structured data --}}
<script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>

{{-- Page-level hints (preload / preconnect) --}}
@stack('head')
