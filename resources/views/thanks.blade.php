<x-layout :title="__('site.thanks.title')" noindex>
    <section class="px-4 py-16 sm:px-6 lg:py-24">
        <div class="mx-auto max-w-2xl">
            <x-lucide-circle-check class="icon size-14 text-teal" aria-hidden="true" />
            <h1 class="mt-5 text-4xl font-extrabold leading-[1.1] lg:text-[54px]">{{ __('site.thanks.title') }}</h1>
            <p class="mt-5 text-lg leading-relaxed text-body">
                {{ __($enquiry->company->is_coming_soon ? 'site.thanks.notify' : 'site.thanks.text', ['name' => $enquiry->name, 'company' => $enquiry->company->name]) }}
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ \App\Support\WhatsApp::forEnquiry($enquiry) }}" target="_blank" rel="noopener" class="btn bg-navy text-white hover:bg-teal">
                    <x-lucide-message-circle class="icon size-6" aria-hidden="true" />
                    {{ __('site.thanks.whatsapp') }}
                </a>
                <a href="{{ route('home') }}" class="btn border-2 border-line bg-white text-navy hover:border-cyan">{{ __('site.nav.home') }}</a>
            </div>
        </div>
    </section>
</x-layout>
