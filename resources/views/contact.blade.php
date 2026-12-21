@inject('settings', 'App\Settings\SiteSettings')
@php($place = urlencode($settings->address))

<x-layout :title="$page->meta_title ?: $page->title" :description="$page->meta_description ?: __('site.contact.text')" :owner="$page">
    <h1 class="sr-only">{{ __('site.nav.contact') }}</h1>

    <x-contact-section />

    <section class="px-4 pb-16 sm:px-6 lg:pb-20">
        <div class="mx-auto max-w-site">
            <iframe src="https://maps.google.com/maps?q={{ $place }}&z=15&output=embed"
                    title="{{ __('site.contact.map') }}"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    class="h-80 w-full rounded-card border border-line bg-white lg:h-[420px]"></iframe>
            <a href="{{ $settings->map_url ?: "https://www.google.com/maps/search/?api=1&query={$place}" }}" target="_blank" rel="noopener"
               class="mt-3 inline-flex min-h-11 items-center gap-2 font-bold underline underline-offset-4 hover:text-teal">
                {{ __('site.contact.open_map') }} <x-lucide-arrow-right class="icon size-5" aria-hidden="true" />
            </a>
        </div>
    </section>

    @if ($faqs->isNotEmpty())
        <section class="px-4 pb-20 sm:px-6">
            <div class="mx-auto max-w-3xl">
                <x-section-heading :title="__('site.companies.faqs')" />
                <x-faqs :faqs="$faqs" class="mt-8" />
            </div>
        </section>
    @endif
</x-layout>
