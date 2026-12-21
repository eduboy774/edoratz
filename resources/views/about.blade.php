<x-layout :title="$page->meta_title ?: $page->title" :description="$page->meta_description" :owner="$page">
    <x-page-hero :title="$page->highlighted_title" />

    <section class="px-4 py-14 sm:px-6 lg:py-20">
        <div class="rich-text mx-auto max-w-site">{{ $page->safe_body }}</div>
    </section>

    @if ($companies->isNotEmpty())
        <section class="px-4 pb-20 sm:px-6">
            <div class="mx-auto max-w-site">
                <x-section-heading :title="__('site.about.fit_title')" />
                <p class="mt-4 max-w-2xl text-lg leading-relaxed text-body">{{ __('site.about.fit_text') }}</p>
                <ul class="mt-8 grid gap-4 md:grid-cols-2">
                    @foreach ($companies as $company)
                        <li class="relative flex items-center gap-4 rounded-card border-2 border-line bg-white p-5 transition-colors hover:border-cyan">
                            <x-company-icon :company="$company" />
                            <div>
                                <h3 class="text-lg font-extrabold">
                                    <a href="{{ $company->url }}" class="after:absolute after:inset-0 after:rounded-card">{{ $company->name }}</a>
                                </h3>
                                {{-- Companies added later have no line here, so they show their tagline --}}
                                <p class="text-muted">{{ Lang::has("site.about.fit.{$company->slug}") ? __("site.about.fit.{$company->slug}") : $company->tagline }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif
</x-layout>
