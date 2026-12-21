@php($analytics = app(\App\Settings\SiteSettings::class)->analytics_id)

<x-layout :title="$page->meta_title ?: $page->title" :description="$page->meta_description" :owner="$page">
    <x-page-hero :title="$page->highlighted_title" />

    <section class="px-4 py-14 sm:px-6 lg:py-20">
        <div class="rich-text mx-auto max-w-site">
            {{ $page->safe_body }}
            {{-- Follows the Settings screen, so the policy is right when statistics are switched on --}}
            @if ($analytics)
                <h2>{{ __('site.privacy.statistics') }}</h2>
                <p>{{ __(str_starts_with($analytics, 'G-') ? 'site.privacy.google' : 'site.privacy.plausible') }}</p>
            @endif
        </div>
    </section>
</x-layout>
