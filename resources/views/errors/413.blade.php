{{-- A file too large for the server to read. The visitor's language is not known yet at this point, so both are shown. --}}
<x-layout title="413" noindex>
    <section class="px-4 py-16 sm:px-6 lg:py-24">
        <div class="mx-auto max-w-2xl">
            <h1 class="text-4xl font-extrabold leading-[1.1] lg:text-[54px]">{{ __('site.apply.too_large', locale: 'en') }}</h1>
            <p class="mt-5 text-lg leading-relaxed text-body">{{ __('site.apply.cv_invalid', locale: 'en') }}</p>
            <p lang="sw" class="mt-3 text-lg leading-relaxed text-body">{{ __('site.apply.cv_invalid', locale: 'sw') }}</p>
            <a href="{{ route('academy.apply') }}" class="btn mt-7 bg-navy text-white hover:bg-teal">{{ __('site.nav.apply', locale: 'en') }}</a>
        </div>
    </section>
</x-layout>
