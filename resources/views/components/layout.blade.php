{{-- "owner" is the page or company whose share image is used --}}
@props(['title' => null, 'description' => null, 'noindex' => false, 'owner' => null])

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-seo :title="$title" :description="$description" :noindex="$noindex" :owner="$owner" />
    <meta name="theme-color" content="#0B1224">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <script>document.documentElement.classList.add('js')</script>
    {{-- The text and heading fonts load first, so the top of the page does not jump (NF-01) --}}
    @foreach ([400, 800] as $weight)
        <link rel="preload" as="font" type="font/woff2" href="{{ Vite::asset("node_modules/@fontsource/poppins/files/poppins-latin-{$weight}-normal.woff2") }}" crossorigin>
    @endforeach
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-analytics />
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
