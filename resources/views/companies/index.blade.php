<x-layout :title="__('site.companies.label')">
    <x-page-hero :title="__('site.companies.label')" :text="__('site.companies.text')" />

    <section class="px-4 py-14 sm:px-6 lg:py-20">
        <x-company-cards :companies="$companies" heading="h2" class="mx-auto max-w-site" />
    </section>
</x-layout>
