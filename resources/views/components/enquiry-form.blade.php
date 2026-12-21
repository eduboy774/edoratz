@props(['company' => null, 'notify' => false])

{{--
    The enquiry form (FR-10). With "notify" it is the short "Notify me" form of a company that is not open yet (FR-04).
    $companies comes from AppServiceProvider.
--}}
@php
    $chosenCompany = (int) (is_scalar(old('company_id')) ? old('company_id') : $company?->id);
    $chosenService = (int) (is_scalar(old('service_id')) ? old('service_id') : 0);
@endphp

<form method="post" action="{{ route('enquiries.store') }}" x-data="enquiryForm" x-on:submit="sending = true"
      x-on:pageshow.window="sending = false" {{ $attributes->class('space-y-5') }}>
    <x-form-start />

    <div class="grid gap-5 sm:grid-cols-2">
        <x-form-field name="name" :label="__('site.form.name')" required maxlength="100" autocomplete="name" />
        <x-form-field name="phone" type="tel" :label="__('site.form.phone')" required maxlength="20" autocomplete="tel" placeholder="07XX XXX XXX" />
    </div>
    <x-form-field name="email" type="email" :label="__('site.form.email')" maxlength="255" autocomplete="email" />

    @if ($notify)
        <input type="hidden" name="company_id" value="{{ $company->id }}">
    @else
        <x-form-field name="company_id" type="select" :label="__('site.form.company')" required x-ref="company" x-on:change="showServices()">
            <option value="">{{ __('site.form.choose') }}</option>
            @foreach ($companies as $option)
                <option value="{{ $option->id }}" @selected($option->id === $chosenCompany)>{{ $option->name }}</option>
            @endforeach
        </x-form-field>

        {{-- Grouped by company so it works without JavaScript; with it, only the chosen company's group is kept --}}
        <div x-show="hasServices">
            <x-form-field name="service_id" type="select" :label="__('site.form.service')" x-ref="service">
                <option value="">{{ __('site.form.any_service') }}</option>
                @foreach ($companies as $option)
                    @if ($option->services->isNotEmpty())
                        <optgroup label="{{ $option->name }}" data-company="{{ $option->id }}">
                            @foreach ($option->services as $service)
                                <option value="{{ $service->id }}" @selected($service->id === $chosenService)>{{ $service->title }}</option>
                            @endforeach
                        </optgroup>
                    @endif
                @endforeach
            </x-form-field>
        </div>

        <x-form-field name="message" type="textarea" :label="__('site.form.message')" required maxlength="2000" />
    @endif

    <x-form-submit>{{ $notify ? __('site.companies.notify') : __('site.form.send') }}</x-form-submit>
</form>
