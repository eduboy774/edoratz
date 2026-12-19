@props(['company'])

{{-- Why choose us, photos and questions. Each shows only when the admin has filled it in. --}}
@php($photos = $company->getMedia('photos'))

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
                            <img src="{{ $photo->getUrl('thumb') }}" alt="{{ $photo->getCustomProperty('alt') ?: $company->name }}" width="600" height="450" loading="lazy" class="aspect-[4/3] w-full rounded-2xl object-cover">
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
