@php
    $link = 'inline-flex min-h-11 items-center text-[15px] text-slate-300 hover:text-white';
    $mobileLink = 'flex min-h-12 items-center gap-3 text-slate-200 hover:text-white';
@endphp

<header class="relative z-40 bg-navy px-4 sm:px-6" x-data="{ menu: false }" @keydown.escape.window="menu = false">
    <div class="mx-auto flex min-h-20 max-w-site items-center justify-between gap-4">
        <a href="{{ route('home') }}" aria-label="Edora Group" class="flex min-h-11 items-center">
            <x-site.logo />
        </a>

        {{-- Desktop --}}
        <nav class="hidden items-center gap-6 lg:flex" aria-label="{{ __('site.nav.main') }}">
            <a href="{{ route('about') }}" class="{{ $link }}">{{ __('site.nav.about') }}</a>

            <div class="relative flex items-center" x-data="{ open: false }" @click.outside="open = false" @keydown.escape="open = false">
                <a href="{{ route('companies.index') }}" class="{{ $link }}">{{ __('site.nav.companies') }}</a>
                <button type="button"
                        class="js-only inline-flex size-11 items-center justify-center text-slate-300 hover:text-white"
                        aria-controls="companies-menu"
                        aria-label="{{ __('site.nav.show_companies') }}"
                        :aria-expanded="open"
                        @click="open = ! open">
                    <x-lucide-chevron-down class="icon size-5 transition-transform" ::class="open && 'rotate-180'" aria-hidden="true" />
                </button>

                <ul id="companies-menu" x-show="open" x-transition.opacity style="display: none"
                    class="absolute left-0 top-full mt-2 w-80 rounded-card border border-navy-line bg-navy-light p-3 shadow-xl">
                    @foreach (config('edora.companies') as $slug => $company)
                        <li>
                            <a href="{{ $slug === 'academy' ? route('academy') : route('companies.show', $slug) }}"
                               class="flex items-center gap-3 rounded-button px-3 py-2.5 text-white hover:bg-navy">
                                <x-dynamic-component :component="$company['icon']" class="icon size-6 shrink-0 text-cyan" aria-hidden="true" />
                                <span>
                                    <span class="block text-[15px] font-semibold">{{ $company['name'] }}</span>
                                    <span class="block text-[13px] text-slate-300">{{ __("site.companies.{$slug}") }}</span>
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <a href="{{ route('academy') }}" class="{{ $link }}">{{ __('site.nav.academy') }}</a>
            <a href="{{ route('contact') }}" class="{{ $link }}">{{ __('site.nav.contact') }}</a>
            <x-site.language-switch />
            <a href="{{ route('contact') }}" class="inline-flex min-h-11 items-center rounded-full bg-amber px-5 text-[15px] font-bold text-navy hover:bg-white">
                {{ __('site.nav.talk_to_us') }}
            </a>
        </nav>

        {{-- Phone and tablet --}}
        <button type="button"
                class="js-only inline-flex size-12 shrink-0 items-center justify-center rounded-button text-white lg:hidden"
                aria-controls="mobile-menu"
                aria-label="{{ __('site.nav.menu') }}"
                :aria-expanded="menu"
                @click="menu = ! menu">
            <x-lucide-menu class="icon size-7" x-show="! menu" aria-hidden="true" />
            <x-lucide-x class="icon size-7" x-show="menu" x-cloak aria-hidden="true" />
        </button>
    </div>

    {{-- Stays open without JavaScript, slides down with it --}}
    <nav id="mobile-menu" x-show="menu" x-collapse x-cloak class="lg:hidden" aria-label="{{ __('site.nav.main') }}">
        <div class="mx-auto max-w-site border-t border-navy-line py-4">
            <a href="{{ route('about') }}" class="{{ $mobileLink }}">{{ __('site.nav.about') }}</a>
            <a href="{{ route('companies.index') }}" class="{{ $mobileLink }}">{{ __('site.nav.all_companies') }}</a>
            <ul class="mb-2 border-l border-navy-line pl-4 sm:columns-2">
                @foreach (config('edora.companies') as $slug => $company)
                    <li>
                        <a href="{{ $slug === 'academy' ? route('academy') : route('companies.show', $slug) }}" class="{{ $mobileLink }}">
                            <x-dynamic-component :component="$company['icon']" class="icon size-5 shrink-0 text-cyan" aria-hidden="true" />
                            {{ $company['name'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
            <a href="{{ route('contact') }}" class="{{ $mobileLink }}">{{ __('site.nav.contact') }}</a>
            <div class="mt-3 flex items-center justify-between gap-4">
                <a href="{{ route('contact') }}" class="inline-flex min-h-12 items-center rounded-full bg-amber px-6 font-bold text-navy">
                    {{ __('site.nav.talk_to_us') }}
                </a>
                <x-site.language-switch />
            </div>
        </div>
    </nav>
</header>
