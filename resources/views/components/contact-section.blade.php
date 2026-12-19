@props(['company' => null])

@php($whatsapp = $company ? \App\Support\WhatsApp::forCompany($company) : \App\Support\WhatsApp::link())

<section id="contact" class="scroll-mt-4 px-4 py-16 sm:px-6 lg:py-20">
    <div class="mx-auto grid max-w-site gap-10 lg:grid-cols-[1fr_1.3fr]">
        <div>
            <x-section-heading :label="__('site.contact.label')" :title="__('site.contact.title')" />
            <p class="mt-4 text-[17px] leading-relaxed text-muted">{{ __('site.contact.text') }}</p>

            <dl class="mt-7 space-y-4 text-[17px]">
                <div>
                    <dt class="text-muted">{{ __('site.contact.phone') }}</dt>
                    <dd class="flex flex-wrap gap-x-6 text-xl font-bold">
                        @foreach (config('edora.phones') as $phone => $tel)
                            <a href="tel:{{ $tel }}" class="inline-flex min-h-11 items-center hover:text-teal">{{ $phone }}</a>
                        @endforeach
                    </dd>
                </div>
                <div>
                    <dt class="text-muted">{{ __('site.contact.email') }}</dt>
                    <dd class="text-xl font-bold">
                        @if ($email = config('edora.email'))
                            <a href="mailto:{{ $email }}" class="inline-flex min-h-11 items-center hover:text-teal">{{ $email }}</a>
                        @else
                            [TBC]
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-muted">{{ __('site.contact.location') }}</dt>
                    <dd class="text-xl font-bold">{{ config('edora.address') }}</dd>
                </div>
            </dl>
        </div>

        {{-- Phase 4 puts the enquiry form here (FR-10) --}}
        <div class="flex flex-col items-start justify-center rounded-card border border-line bg-white p-7 sm:p-10">
            <h3 class="text-2xl font-extrabold">{{ __('site.contact.card_title') }}</h3>
            <p class="mt-3 max-w-md leading-relaxed text-muted">{{ __('site.contact.card_text') }}</p>
            <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn mt-6 bg-navy text-white hover:bg-teal">
                <x-lucide-message-circle class="icon size-6" aria-hidden="true" />
                {{ $company?->cta_label ?? __('site.whatsapp.button') }}
            </a>
        </div>
    </div>
</section>
