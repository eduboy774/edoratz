@php
    $hero = $company->getFirstMedia('hero');
    $photos = $company->getMedia('photos');
    $alt = fn ($photo) => $photo->getCustomProperty('alt') ?: $company->name;
    $whatsapp = \App\Support\WhatsApp::forCompany($company);
@endphp

<x-layout :title="$company->meta_title ?: $company->name" :description="$company->meta_description ?: $company->short_description">
    <section class="bg-navy px-4 pb-16 pt-10 sm:px-6 lg:pb-20 lg:pt-14">
        <div @class(['mx-auto grid max-w-site items-center gap-12', 'lg:grid-cols-2' => $hero])>
            <div>
                <x-dynamic-component :component="$company->icon" class="icon size-12" :style="'color: '.$company->accent_color" aria-hidden="true" />
                <h1 class="mt-5 text-4xl font-extrabold leading-[1.1] text-white lg:text-[54px]">{{ $company->name }}</h1>
                <p class="mt-3 text-xl font-semibold text-cyan">{{ $company->tagline }}</p>
                <p class="mt-5 max-w-2xl text-lg leading-relaxed text-slate-300">{{ $company->description ?: $company->short_description }}</p>
                @unless ($company->is_coming_soon)
                    <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn mt-8 bg-cyan text-navy hover:bg-white">
                        <x-lucide-message-circle class="icon size-6" aria-hidden="true" />
                        {{ $company->cta_label }}
                    </a>
                @endunless
            </div>
            @if ($hero)
                <img src="{{ $hero->getUrl('web') }}" alt="{{ $alt($hero) }}" class="aspect-[4/3] w-full rounded-card object-cover">
            @endif
        </div>
    </section>

    @if ($company->is_coming_soon)
        {{-- Phase 4 replaces this button with the "Notify me" form (FR-04) --}}
        <section class="px-4 py-14 sm:px-6 lg:py-20">
            <div class="mx-auto max-w-site">
                <x-section-heading :title="__('site.companies.coming_soon')" />
                <p class="mt-4 max-w-2xl text-lg leading-relaxed text-body">{{ __('site.companies.coming_soon_text', ['company' => $company->name]) }}</p>
                <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn mt-7 bg-navy text-white hover:bg-teal">{{ __('site.companies.notify') }}</a>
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

        @if ($company->points->isNotEmpty())
            <section class="px-4 pt-14 sm:px-6 lg:pt-20">
                <div class="mx-auto max-w-site">
                    <x-section-heading :title="__('site.companies.why', ['company' => $company->name])" />
                    <ul class="mt-8 grid gap-x-10 gap-y-7 sm:grid-cols-2">
                        @foreach ($company->points as $point)
                            <li class="flex gap-4">
                                <x-lucide-check class="icon mt-0.5 size-6 shrink-0 text-teal" aria-hidden="true" />
                                <div>
                                    <h3 class="text-lg font-bold">{{ $point->title }}</h3>
                                    <p class="mt-1 leading-relaxed text-muted">{{ $point->text }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>
        @endif

        @if ($photos->isNotEmpty())
            <section class="px-4 pt-14 sm:px-6 lg:pt-20">
                <div class="mx-auto max-w-site">
                    <x-section-heading :title="__('site.companies.photos')" />
                    <ul class="mt-8 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
                        @foreach ($photos as $photo)
                            <li>
                                <a href="{{ $photo->getUrl('web') }}" class="block">
                                    <img src="{{ $photo->getUrl('thumb') }}" alt="{{ $alt($photo) }}" width="600" height="450" loading="lazy" class="aspect-[4/3] w-full rounded-2xl object-cover">
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>
        @endif

        @if ($company->faqs->isNotEmpty())
            <section class="px-4 pt-14 sm:px-6 lg:pt-20">
                <div class="mx-auto max-w-site">
                    <x-section-heading :title="__('site.companies.faqs')" />
                    <x-faqs :faqs="$company->faqs" class="mt-8 max-w-3xl" />
                </div>
            </section>
        @endif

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
