{{-- Title, description, share image and schema.org details (FR-20, NF-04) --}}
@props(['title' => null, 'description' => null, 'noindex' => false, 'owner' => null])

@php
    $fullTitle = ($title ? $title.' | ' : '').'Edora Group';
    $text = $description ?: app(\App\Settings\SiteSettings::class)->text('seo_description');

    // The page's own share image, then a company's top photo, then the general one
    $photo = $owner?->getFirstMedia('share') ?? $owner?->getFirstMedia('hero');
    $image = $photo?->hasGeneratedConversion('share') ? $photo->getUrl('share') : asset('share.jpg');
@endphp

<title>{{ $fullTitle }}</title>
<meta name="description" content="{{ $text }}">
@if ($noindex)
    <meta name="robots" content="noindex">
@else
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Edora Group">
    <meta property="og:locale" content="{{ app()->getLocale() === 'sw' ? 'sw_TZ' : 'en_US' }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $text }}">
    <meta property="og:image" content="{{ $image }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $photo?->getCustomProperty('alt') ?: $fullTitle }}">
    <meta name="twitter:card" content="summary_large_image">
    {{ \App\Support\StructuredData::for($owner instanceof \App\Models\Company ? $owner : null) }}
@endif
