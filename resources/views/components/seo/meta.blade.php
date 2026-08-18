@props([
    'seo',
])

@php
    $siteName = app(\App\Support\Brand::class)->name();
    $canonical = $seo->canonical ?? url()->current();
    $robots = $seo->robots;
    $ogImage = $seo->ogImage;
    $twitterHandle = config('seo.twitter_handle');
@endphp

<link rel="canonical" href="{{ $canonical }}">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:title" content="{{ $seo->title }}">
<meta property="og:description" content="{{ $seo->description }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:type" content="{{ $seo->ogType }}">
<meta property="og:locale" content="{{ str_replace('_', '-', app()->getLocale()) }}">
@if ($ogImage)
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ $ogImage }}">
@else
    <meta name="twitter:card" content="summary">
@endif
<meta name="twitter:title" content="{{ $seo->title }}">
<meta name="twitter:description" content="{{ $seo->description }}">
@if ($twitterHandle)
    <meta name="twitter:site" content="{{ $twitterHandle }}">
@endif
@if ($robots)
    <meta name="robots" content="{{ $robots }}">
@endif
@foreach ($seo->jsonLd as $schema)
    <script type="application/ld+json">{!! json_encode(array_merge(['@context' => 'https://schema.org'], $schema), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endforeach
