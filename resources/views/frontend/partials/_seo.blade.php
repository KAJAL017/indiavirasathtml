{{-- SEO Meta Tags --}}
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

@php
    $siteName = $settings->general['site_name'] ?? config('app.name');
    $metaTitle = $title ?? ($settings->seo['meta_title'] ?? $siteName);
    $metaDesc = $description ?? ($settings->seo['meta_description'] ?? '');
    $metaKeys = $keywords ?? ($settings->seo['meta_keywords'] ?? '');
    $ogImage = $image ?? (asset('storage/' . ($settings->seo['og_image'] ?? '')));
@endphp

<title>{{ $metaTitle }} | {{ $siteName }}</title>
<meta name="description" content="{{ $metaDesc }}">
<meta name="keywords" content="{{ $metaKeys }}">

{{-- Open Graph --}}
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:title" content="{{ $metaTitle }}">
<meta property="og:description" content="{{ $metaDesc }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:type" content="website">

{{-- Twitter --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $metaTitle }}">
<meta name="twitter:description" content="{{ $metaDesc }}">
<meta name="twitter:image" content="{{ $ogImage }}">

{{-- Favicon --}}
@if(!empty($settings->general['favicon']))
    <link rel="icon" type="image/x-icon" href="{{ asset('storage/' . $settings->general['favicon']) }}">
@endif

<link rel="canonical" href="{{ url()->current() }}">
