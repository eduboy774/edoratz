@props(['companies', 'heading' => 'h3'])

<ul {{ $attributes->class('grid gap-5 sm:grid-cols-2 lg:grid-cols-4') }}>
    @foreach ($companies as $company)
        <li class="relative flex flex-col gap-3.5 rounded-card border-2 border-line bg-white p-7 transition-colors hover:border-cyan">
            <div class="flex items-start justify-between gap-3">
                <x-company-icon :company="$company" />
                @if ($company->is_coming_soon)
                    <span class="rounded-full bg-amber px-3 py-1 text-xs font-bold">{{ __('site.companies.coming_soon') }}</span>
                @endif
            </div>
            <{{ $heading }} class="text-2xl font-extrabold">{{ $company->name }}</{{ $heading }}>
            <p class="font-semibold text-teal">{{ $company->tagline }}</p>
            <p class="leading-relaxed text-muted">{{ $company->short_description }}</p>
            {{-- The link covers the whole card --}}
            <a href="{{ $company->url }}" class="mt-auto inline-flex min-h-11 items-center gap-2 font-bold underline underline-offset-4 after:absolute after:inset-0 after:rounded-card">
                {{ __('site.companies.learn_more') }}
                <span class="sr-only">{{ __('site.companies.about', ['company' => $company->name]) }}</span>
                <x-lucide-arrow-right class="icon size-5" aria-hidden="true" />
            </a>
        </li>
    @endforeach
</ul>
