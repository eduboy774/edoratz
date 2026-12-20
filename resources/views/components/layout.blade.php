@props(['title' => null, 'description' => null, 'noindex' => false])

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' | ' : '' }}Edora Group</title>
    <meta name="description" content="{{ $description ?: app(\App\Settings\SiteSettings::class)->text('seo_description') }}">
    <meta name="theme-color" content="#0B1224">
    @if ($noindex)
        <meta name="robots" content="noindex">
    @endif
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <script>document.documentElement.classList.add('js')</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-page font-sans text-navy antialiased">
    <a href="#content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-button focus:bg-cyan focus:px-5 focus:py-3 focus:font-bold">
        {{ __('site.nav.skip') }}
    </a>

    <x-site.header :companies="$companies" />

    <main id="content" class="grow">
        {{ $slot }}
    </main>

    <x-site.footer :companies="$companies" />
    <x-site.whatsapp-button />
</body>
</html>
