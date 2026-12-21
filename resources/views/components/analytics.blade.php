{{-- Visitor statistics (FR-22). Only on the live site, so tests and local work are not counted. --}}
@php($id = app()->isProduction() ? app(\App\Settings\SiteSettings::class)->analytics_id : null)

@if ($id && str_starts_with($id, 'G-'))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $id }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', {{ Js::from($id) }});
    </script>
@elseif ($id)
    <script defer data-domain="{{ $id }}" src="https://plausible.io/js/script.js"></script>
@endif
