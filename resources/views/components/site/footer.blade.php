@props(['companies'])
@inject('settings', 'App\Settings\SiteSettings')

@php($link = 'inline-flex min-h-11 items-center text-slate-300 hover:text-white')

{{-- Extra bottom padding keeps the floating WhatsApp button off the last line --}}
<footer class="bg-navy px-4 pb-24 pt-12 text-[15px] text-slate-300 sm:px-6">
    <div class="mx-auto grid max-w-site gap-10 sm:grid-cols-2 lg:grid-cols-[280px_1fr_1fr_auto]">
        <div class="sm:col-span-2 lg:col-span-1">
            <x-site.logo />
            <p class="mt-4 max-w-sm leading-relaxed">{{ $settings->text('footer_text') }}</p>
            @if ($settings->socialLinks())
                <ul class="mt-2 flex flex-wrap gap-x-6">
                    @foreach ($settings->socialLinks() as $name => $url)
                        <li><a href="{{ $url }}" target="_blank" rel="noopener" class="{{ $link }} font-semibold">{{ $name }}</a></li>
                    @endforeach
                </ul>
            @endif
        </div>

        <nav aria-labelledby="footer-companies" class="lg:col-span-2">
            <h2 id="footer-companies" class="font-bold text-amber">{{ __('site.nav.companies') }}</h2>
            <ul class="mt-2 grid grid-cols-1 gap-x-8 lg:grid-cols-2">
                @foreach ($companies as $company)
                    <li>
                        <a href="{{ $company->url }}" class="{{ $link }}">{{ $company->name }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div>
            <h2 class="font-bold text-amber">{{ __('site.footer.call') }}</h2>
            <ul class="mt-2">
                @foreach ($settings->phones as $phone)
                    <li><a href="tel:{{ \App\Support\Phone::normalize($phone) }}" class="{{ $link }} font-semibold text-white">{{ $phone }}</a></li>
                @endforeach
            </ul>
            <h2 class="mt-4 font-bold text-amber">{{ __('site.footer.visit') }}</h2>
            <p class="mt-2">{{ $settings->address }}</p>
        </div>
    </div>

    <div class="mx-auto mt-10 flex max-w-site flex-wrap items-center justify-between gap-x-8 gap-y-2 border-t border-navy-line pt-6">
        <p>© {{ date('Y') }} Edora Group</p>
        <ul class="flex flex-wrap gap-x-6">
            <li><a href="{{ route('about') }}" class="{{ $link }}">{{ __('site.nav.about') }}</a></li>
            <li><a href="{{ route('contact') }}" class="{{ $link }}">{{ __('site.nav.contact') }}</a></li>
            <li><a href="{{ route('privacy') }}" class="{{ $link }}">{{ __('site.nav.privacy') }}</a></li>
        </ul>
    </div>
</footer>
