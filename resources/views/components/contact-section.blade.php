@props(['company' => null])
@inject('settings', 'App\Settings\SiteSettings')

<section id="contact" class="scroll-mt-4 px-4 py-16 sm:px-6 lg:py-20">
    <div class="mx-auto grid max-w-site gap-10 lg:grid-cols-[1fr_1.3fr]">
        <div>
            <x-section-heading :label="__('site.contact.label')" :title="__('site.contact.title')" />
            <p class="mt-4 text-[17px] leading-relaxed text-muted">{{ __('site.contact.text') }}</p>

            <dl class="mt-7 space-y-4 text-[17px]">
                <div>
                    <dt class="text-muted">{{ __('site.contact.phone') }}</dt>
                    <dd class="flex flex-wrap gap-x-6 text-xl font-bold">
                        @foreach ($settings->phones as $phone)
                            <a href="tel:{{ \App\Support\Phone::normalize($phone) }}" class="inline-flex min-h-11 items-center hover:text-teal">{{ $phone }}</a>
                        @endforeach
                    </dd>
                </div>
                <div>
                    <dt class="text-muted">{{ __('site.contact.email') }}</dt>
                    <dd class="text-xl font-bold">
                        @if ($email = $settings->email)
                            <a href="mailto:{{ $email }}" class="inline-flex min-h-11 items-center hover:text-teal">{{ $email }}</a>
                        @else
                            [TBC]
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-muted">{{ __('site.contact.location') }}</dt>
                    <dd class="text-xl font-bold">{{ $settings->address }}</dd>
                </div>
            </dl>
        </div>

        <div id="enquiry" class="scroll-mt-4 rounded-card border border-line bg-white p-5 sm:p-8">
            <h3 class="text-2xl font-extrabold">{{ __('site.contact.card_title') }}</h3>
            <x-enquiry-form :company="$company" class="mt-6" />
        </div>
    </div>
</section>
