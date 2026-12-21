@php
    $hero = $company->getFirstMedia('hero');
@endphp

<x-layout :title="$company->meta_title ?: $company->name" :description="$company->meta_description ?: $company->short_description" :owner="$company">
    <section class="bg-navy px-4 pb-16 pt-10 sm:px-6 lg:pb-20 lg:pt-14">
        <div @class(['mx-auto grid max-w-site items-center gap-12', 'lg:grid-cols-2' => $hero])>
            <div>
                <x-dynamic-component :component="$company->icon" class="icon size-12" :style="'color: '.$company->accent_color" aria-hidden="true" />
                <h1 class="mt-5 text-4xl font-extrabold leading-[1.1] text-white lg:text-[54px]">{{ $company->name }}</h1>
                <p class="mt-3 text-xl font-semibold text-cyan">{{ $company->tagline }}</p>
                <p class="mt-5 max-w-2xl text-lg leading-relaxed text-slate-300">{{ $company->description ?: $company->short_description }}</p>
                @unless ($company->is_coming_soon)
                    <a href="{{ \App\Support\WhatsApp::forCompany($company) }}" target="_blank" rel="noopener" class="btn mt-8 bg-cyan text-navy hover:bg-white">
                        <x-lucide-message-circle class="icon size-6" aria-hidden="true" />
                        {{ $company->cta_label }}
                    </a>
                @endunless
            </div>
            @if ($hero)
                <img src="{{ $hero->getUrl('web') }}" alt="{{ $hero->getCustomProperty('alt') ?: $company->name }}" width="1200" height="900" fetchpriority="high" class="aspect-[4/3] w-full rounded-card object-cover">
            @endif
        </div>
    </section>

    @if ($company->is_coming_soon)
        <section id="contact" class="scroll-mt-4 px-4 py-14 sm:px-6 lg:py-20">
            <div class="mx-auto grid max-w-site gap-10 lg:grid-cols-[1fr_1.3fr]">
                <div>
                    <x-section-heading :title="__('site.companies.coming_soon')" />
                    <p class="mt-4 max-w-2xl text-lg leading-relaxed text-body">{{ __('site.companies.coming_soon_text', ['company' => $company->name]) }}</p>
                </div>
                <div id="enquiry" class="scroll-mt-4 rounded-card border border-line bg-white p-5 sm:p-8">
                    <x-enquiry-form :company="$company" notify />
                </div>
            </div>
        </section>
    @else
        <section class="px-4 pt-14 sm:px-6 lg:pt-20">
            <div class="mx-auto max-w-site">
                <x-section-heading :title="__('site.companies.services')" />
                @if ($company->services->isEmpty())
                    <p class="mt-4 max-w-2xl text-lg leading-relaxed text-body">{{ __('site.companies.no_services') }}</p>
                @else
                    <ul class="mt-8 grid gap-4 sm:grid-cols-2">
                        @foreach ($company->services as $service)
                            <li class="rounded-card border border-line bg-white p-6">
                                <h3 class="text-lg font-bold">{{ $service->title }}</h3>
                                @if ($service->description)
                                    <p class="mt-1.5 leading-relaxed text-muted">{{ $service->description }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>

        <x-company-details :company="$company" />
        <x-contact-section :company="$company" />
    @endif

    @if ($others->isNotEmpty())
        <nav class="px-4 pb-16 sm:px-6" aria-labelledby="other-companies">
            <div class="mx-auto max-w-site border-t border-line pt-8">
                <h2 id="other-companies" class="text-lg font-extrabold">{{ __('site.companies.others') }}</h2>
                <ul class="mt-4 flex flex-wrap gap-3">
                    @foreach ($others as $other)
                        <li>
                            <a href="{{ $other->url }}" class="inline-flex min-h-11 items-center gap-2 rounded-full border border-line bg-white px-5 font-semibold hover:border-cyan">
                                <x-dynamic-component :component="$other->icon" class="icon size-5 text-teal" aria-hidden="true" />
                                {{ $other->short_name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </nav>
    @endif
</x-layout>
