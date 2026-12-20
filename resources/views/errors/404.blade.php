<x-layout :title="__('site.not_found.title')" noindex>
    <x-page-hero :title="__('site.not_found.title')" :text="__('site.not_found.text')">
        <a href="{{ route('home') }}" class="btn mt-8 bg-cyan text-navy hover:bg-white">{{ __('site.nav.home') }}</a>
    </x-page-hero>

    <section class="px-4 py-14 sm:px-6 lg:py-20">
        <x-company-cards :companies="\App\Models\Company::visible()->get()" heading="h2" class="mx-auto max-w-site" />
    </section>
</x-layout>
