<x-layout>
    {{-- Hero only. Phase 3 adds About, company cards, the Academy band and the contact form. --}}
    <section class="bg-navy px-4 pb-20 pt-12 sm:px-6 lg:pb-24 lg:pt-16">
        <div class="mx-auto grid max-w-site items-center gap-12 lg:grid-cols-[1.25fr_1fr]">
            <div>
                <p class="inline-flex rounded-full border border-navy-line px-4 py-2 text-xs font-semibold uppercase tracking-[2px] text-cyan sm:text-sm">
                    {{ __('site.hero.label') }}
                </p>
                <h1 class="mt-5 text-4xl font-extrabold leading-[1.1] text-white lg:text-[54px]">
                    {{ __('site.hero.title') }} <span class="text-amber">{{ __('site.hero.highlight') }}</span>
                </h1>
                <p class="mt-5 max-w-xl text-lg leading-relaxed text-slate-300">{{ __('site.hero.text') }}</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('companies.index') }}" class="btn bg-cyan text-navy hover:bg-white">{{ __('site.hero.explore') }}</a>
                    <a href="{{ route('contact') }}" class="btn border-2 border-navy-line text-white hover:border-cyan">{{ __('site.hero.contact') }}</a>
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
</x-layout>
