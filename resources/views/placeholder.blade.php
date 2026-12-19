@php($title ??= __($titleKey))

<x-layout :title="$title" noindex>
    <section class="px-4 py-20 sm:px-6">
        <div class="mx-auto max-w-site">
            <h1 class="text-4xl font-extrabold lg:text-[54px] lg:leading-[1.1]">{{ $title }}</h1>
            <p class="mt-5 max-w-xl text-lg leading-relaxed text-body">{{ __('site.placeholder.text') }}</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ \App\Support\WhatsApp::link() }}" target="_blank" rel="noopener" class="btn bg-navy text-white hover:bg-navy-light">WhatsApp</a>
                <a href="{{ route('home') }}" class="btn border-2 border-line bg-white text-navy hover:border-cyan">{{ __('site.placeholder.back') }}</a>
            </div>
        </div>
    </section>
</x-layout>
