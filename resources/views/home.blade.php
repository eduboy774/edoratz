<x-layout :title="$page->meta_title" :description="$page->meta_description" :owner="$page">
    <section class="bg-navy px-4 pb-20 pt-12 sm:px-6 lg:pb-24 lg:pt-16">
        <div class="mx-auto grid max-w-site items-center gap-12 lg:grid-cols-[1.25fr_1fr]">
            <div>
                <p class="inline-flex rounded-full border border-navy-line px-4 py-2 text-xs font-semibold uppercase tracking-[2px] text-cyan sm:text-sm">
                    {{ __('site.hero.label') }}
                </p>
                <h1 class="mt-5 text-4xl font-extrabold leading-[1.1] text-white lg:text-[54px]">{{ $page->highlighted_title }}</h1>
                <div class="mt-5 max-w-xl space-y-4 text-lg leading-relaxed text-slate-300">{{ $page->safe_body }}</div>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#companies" class="btn bg-cyan text-navy hover:bg-white">{{ __('site.hero.explore') }}</a>
                    <a href="#contact" class="btn border-2 border-navy-line text-white hover:border-cyan">{{ __('site.hero.contact') }}</a>
                </div>
            </div>

            <ul class="grid grid-cols-3 gap-3 sm:gap-3.5">
                @foreach ($companies as $company)
                    {{-- A single tile left over on the last row stretches across it --}}
                    @php($wide = $loop->last && $loop->iteration % 3 === 1)
                    @php($highlight = $company->slug === 'academy')
                    <li @class(['col-span-3' => $wide])>
                        <a href="{{ $company->url }}"
                           @class([
                               'flex h-full items-center justify-center gap-2 rounded-[20px] border-2 p-3 text-center text-[13px] font-semibold sm:text-sm',
                               'min-h-24 flex-col' => ! $wide,
                               'border-cyan bg-cyan text-navy hover:border-white' => $highlight,
                               'border-navy-light bg-navy-light text-white hover:border-cyan' => ! $highlight,
                           ])>
                            <x-dynamic-component :component="$company->icon"
                                class="icon size-8 shrink-0"
                                :style="'color: '.($highlight ? '#0B1224' : $company->accent_color)"
                                aria-hidden="true" />
                            {{ $company->short_name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section id="about" class="px-4 py-16 sm:px-6 lg:py-[72px]">
        <div class="mx-auto grid max-w-site gap-8 lg:grid-cols-[1fr_1.25fr] lg:gap-10">
            <x-section-heading :label="__('site.about.label')" :title="__('site.about.title')" />
            <div>
                <p class="text-lg leading-[1.7] text-body">{{ __('site.about.text') }}</p>
                <ul class="mt-7 grid gap-4 sm:grid-cols-3">
                    @foreach (__('site.about.values') as $value)
                        <li class="rounded-2xl border border-line bg-white p-[18px]">
                            <h3 class="font-bold">{{ $value['title'] }}</h3>
                            <p class="mt-1 text-[15px] leading-normal text-muted">{{ $value['text'] }}</p>
                        </li>
                    @endforeach
                </ul>
                <a href="{{ route('about') }}" class="mt-5 inline-flex min-h-11 items-center gap-2 font-bold underline underline-offset-4 hover:text-teal">
                    {{ __('site.about.more') }} <x-lucide-arrow-right class="icon size-5" aria-hidden="true" />
                </a>
            </div>
        </div>
    </section>

    @if ($companies->isNotEmpty())
        <section id="companies" class="scroll-mt-8 px-4 pb-20 sm:px-6">
            <div class="mx-auto max-w-site">
                <x-section-heading :label="__('site.companies.label')"
                    :title="trans_choice('site.companies.title', $companies->count(), ['number' => Number::spell($companies->count(), locale: app()->getLocale())])" />
                <x-company-cards :companies="$companies" class="mt-8" />
            </div>
        </section>
    @endif

    <section id="academy" class="bg-navy px-4 py-16 sm:px-6 lg:py-20">
        <div class="mx-auto grid max-w-site items-center gap-12 lg:grid-cols-[1.15fr_1fr]">
            <div>
                <x-section-heading dark :label="__('site.academy.label')" :title="__('site.academy.title')" />
                <p class="mt-5 text-lg leading-relaxed text-slate-300">{{ __('site.academy.text') }}</p>
                <a href="{{ route('academy') }}" class="btn mt-7 bg-amber text-navy hover:bg-white">{{ __('site.academy.button') }}</a>
            </div>
            <ol class="space-y-3.5">
                @foreach (__('site.academy.steps') as $step)
                    <li class="flex items-start gap-4 rounded-[18px] bg-navy-light px-5 py-5">
                        <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-cyan font-extrabold text-navy" aria-hidden="true">{{ $loop->iteration }}</span>
                        <div>
                            <h3 class="font-bold text-white">{{ $step['title'] }}</h3>
                            <p class="mt-0.5 text-[15px] text-slate-300">{{ $step['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <x-contact-section />
</x-layout>
