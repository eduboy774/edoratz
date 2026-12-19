<x-layout :title="__('site.received.title')" noindex>
    <section class="px-4 py-16 sm:px-6 lg:py-24">
        <div class="mx-auto max-w-2xl">
            <x-lucide-circle-check class="icon size-14 text-teal" aria-hidden="true" />
            <h1 class="mt-5 text-4xl font-extrabold leading-[1.1] lg:text-[54px]">{{ __('site.received.title') }}</h1>
            <p class="mt-5 text-lg leading-relaxed text-body">
                {{ __('site.received.text', ['name' => $application->full_name, 'program' => $application->program->title]) }}
            </p>
            <dl class="mt-7 rounded-card border border-line bg-white p-6">
                <dt class="text-muted">{{ __('site.received.reference') }}</dt>
                <dd class="mt-1 text-3xl font-extrabold">{{ $application->reference }}</dd>
            </dl>
            <p class="mt-5 leading-relaxed text-muted">{{ __('site.received.keep') }}</p>
            <a href="{{ route('home') }}" class="btn mt-7 bg-navy text-white hover:bg-teal">{{ __('site.nav.home') }}</a>
        </div>
    </section>
</x-layout>
