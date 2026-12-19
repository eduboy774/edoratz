@php
    $chosen = fn (string $name, $default = null) => is_scalar(old($name)) ? old($name) : $default;
    $program = (int) $chosen('program_id', request()->integer('program'));
@endphp

<x-layout :title="__('site.nav.apply')" :description="__('site.apply.text')">
    <x-page-hero :title="__('site.nav.apply')" :text="__('site.apply.text')" />

    <section id="apply" class="scroll-mt-4 px-4 py-14 sm:px-6 lg:py-20">
        <div class="mx-auto max-w-3xl">
            @if ($programs->isEmpty())
                <x-section-heading :title="__('site.apply.none_title')" />
                <p class="mt-4 text-lg leading-relaxed text-body">{{ __('site.apply.none_text') }}</p>
                <a href="{{ route('academy') }}#contact" class="btn mt-7 bg-navy text-white hover:bg-teal">{{ __('site.academy.ask') }}</a>
            @else
                <form method="post" action="{{ route('academy.store') }}" enctype="multipart/form-data" x-data="applicationForm"
                      x-on:submit="sending = true" x-on:pageshow.window="sending = false"
                      class="space-y-5 rounded-card border border-line bg-white p-5 sm:p-8">
                    <x-form-start />

                    <x-form-field name="program_id" type="select" :label="__('site.apply.program')" required>
                        <option value="">{{ __('site.form.choose') }}</option>
                        @foreach ($programs as $option)
                            <option value="{{ $option->id }}" @selected($option->id === $program)>{{ $option->title }}</option>
                        @endforeach
                    </x-form-field>

                    <x-form-field name="full_name" :label="__('site.apply.full_name')" required maxlength="100" autocomplete="name" />

                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-form-field name="phone" type="tel" :label="__('site.form.phone')" required maxlength="20" autocomplete="tel" placeholder="07XX XXX XXX" />
                        <x-form-field name="email" type="email" :label="__('site.form.email')" required maxlength="255" autocomplete="email" />

                        <x-form-field name="gender" type="select" :label="__('site.apply.gender')">
                            <option value="">{{ __('site.apply.gender_none') }}</option>
                            @foreach (['female', 'male'] as $gender)
                                <option value="{{ $gender }}" @selected($chosen('gender') === $gender)>{{ __('site.apply.genders.'.$gender) }}</option>
                            @endforeach
                        </x-form-field>
                        <x-form-field name="region" type="select" :label="__('site.apply.region')" required>
                            <option value="">{{ __('site.form.choose') }}</option>
                            @foreach (config('edora.regions') as $region)
                                <option value="{{ $region }}" @selected($chosen('region') === $region)>{{ $region }}</option>
                            @endforeach
                        </x-form-field>
                    </div>

                    <x-form-field name="institution" :label="__('site.apply.institution')" required maxlength="150" />

                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-form-field name="course" :label="__('site.apply.course')" required maxlength="150" />
                        <x-form-field name="graduation_year" type="number" :label="__('site.apply.graduation_year')" required min="1970" :max="now()->year + 1" inputmode="numeric" />
                    </div>

                    <x-form-field name="motivation" type="textarea" :label="__('site.apply.motivation')" required maxlength="1500" :hint="__('site.apply.motivation_hint')" />

                    <x-form-field name="cv" type="file" :label="__('site.apply.cv')" required accept=".pdf,application/pdf"
                        :hint="__($errors->any() ? 'site.apply.cv_again' : 'site.apply.cv_hint')"
                        :data-too-big="__('site.apply.cv_invalid')" x-on:change="checkCv($el)" />

                    <x-form-submit>{{ __('site.apply.send') }}</x-form-submit>
                </form>
            @endif
        </div>
    </section>
</x-layout>
