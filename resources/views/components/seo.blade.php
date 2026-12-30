@props([
    'title' => null,
    'description' => null,
    'keywords' => null,
    'canonical' => null,
    'image' => null,
    'type' => 'website',
    'noindex' => false,
    'schemaType' => 'WebPage',
])

@php
    $siteName = config('seo.site_name', 'CalMathics');
    $baseUrl = url('/');
    $pageTitle = $title ?: config('seo.default_title');
    if (! str_contains($pageTitle, $siteName)) {
        $pageTitle = $pageTitle.' | '.$siteName;
    }

    $pageDescription = $description ?: config('seo.default_description');
    $canonicalUrl = $canonical ?: url()->current();

    $imagePath = $image ?: config('seo.image');
    $imageUrl = str_starts_with($imagePath, 'http') ? $imagePath : asset($imagePath);

    $pageKeywords = is_string($keywords) ? explode(',', $keywords) : ($keywords ?: []);
    $keywordList = collect(config('seo.keywords', []))
        ->merge($pageKeywords)
        ->map(fn ($keyword) => trim((string) $keyword))
        ->filter()
        ->unique()
        ->values()
        ->all();

    $organisationId = $baseUrl.'/#organization';
    $websiteId = $baseUrl.'/#website';

    $graph = [
        [
            '@type' => 'EducationalOrganization',
            '@id' => $organisationId,
            'name' => $siteName,
            'url' => $baseUrl,
            'logo' => asset('favicon.svg'),
            'image' => $imageUrl,
            'email' => config('seo.contact_email'),
            'description' => config('seo.default_description'),
            'areaServed' => [
                '@type' => 'Country',
                'name' => 'Ghana',
            ],
            'sameAs' => array_values(array_filter(config('seo.same_as', []))),
        ],
        [
            '@type' => 'WebSite',
            '@id' => $websiteId,
            'url' => $baseUrl,
            'name' => $siteName,
            'description' => config('seo.default_description'),
            'inLanguage' => 'en-GH',
            'publisher' => ['@id' => $organisationId],
        ],
        [
            '@type' => $schemaType,
            '@id' => $canonicalUrl.'#webpage',
            'url' => $canonicalUrl,
            'name' => $pageTitle,
            'description' => $pageDescription,
            'isPartOf' => ['@id' => $websiteId],
            'about' => ['@id' => $organisationId],
            'inLanguage' => 'en-GH',
            'primaryImageOfPage' => [
                '@type' => 'ImageObject',
                'url' => $imageUrl,
            ],
        ],
    ];

    $structuredData = [
        '@context' => 'https://schema.org',
        '@graph' => $graph,
    ];
@endphp

@if ($noindex)
    <meta name="robots" content="noindex, nofollow">
@else
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1">
@endif

<link rel="canonical" href="{{ $canonicalUrl }}">
<meta name="keywords" content="{{ implode(', ', $keywordList) }}">

@if (config('seo.google_verification'))
    <meta name="google-site-verification" content="{{ config('seo.google_verification') }}">
@endif

@if (config('seo.bing_verification'))
    <meta name="msvalidate.01" content="{{ config('seo.bing_verification') }}">
@endif

<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:type" content="{{ $type }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $pageDescription }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="og:image" content="{{ $imageUrl }}">
<meta property="og:image:alt" content="{{ config('seo.image_alt', $siteName) }}">
<meta property="og:locale" content="{{ config('seo.locale', 'en_GH') }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $pageTitle }}">
<meta name="twitter:description" content="{{ $pageDescription }}">
<meta name="twitter:image" content="{{ $imageUrl }}">
<meta name="twitter:image:alt" content="{{ config('seo.image_alt', $siteName) }}">

<script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
