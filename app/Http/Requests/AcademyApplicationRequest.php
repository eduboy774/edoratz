<?php

namespace App\Http\Requests;

use App\Rules\TanzanianPhone;
use App\Support\Phone;
use Illuminate\Validation\Rule;

/** The Edora Academy application form (FR-15). */
class AcademyApplicationRequest extends PublicFormRequest
{
    /** Higher than for enquiries, because classmates often apply from one college network. */
    protected function hourlyLimit(): int
    {
        return 20;
    }

    protected function formId(): string
    {
        return 'apply';
    }

    protected function fields(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', new TanzanianPhone],
            'email' => ['required', 'string', 'email', 'max:255'],
            'gender' => ['nullable', Rule::in(['female', 'male'])],
            'region' => ['required', Rule::in(config('edora.regions'))],
            'institution' => ['required', 'string', 'max:150'],
            'course' => ['required', 'string', 'max:150'],
            'graduation_year' => ['required', 'integer', 'between:1970,'.(now()->year + 1)],
            // FR-18: a closed program is refused even if someone edits the form
            'program_id' => ['required', 'integer', Rule::exists('academy_programs', 'id')->where('is_open', true)],
            'motivation' => ['required', 'string', 'max:1500'],
            'cv' => ['required', 'file', 'mimes:pdf', 'extensions:pdf', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            ...parent::messages(),
            'program_id.exists' => __('site.apply.program_closed'),
            'cv.mimes' => __('site.apply.cv_invalid'),
            'cv.extensions' => __('site.apply.cv_invalid'),
            'cv.max' => __('site.apply.cv_invalid'),
            'cv.uploaded' => __('site.apply.cv_invalid'),
        ];
    }

    /** @return array<string, mixed> */
    public function application(): array
    {
        return [
            ...$this->safe()->except(['cv', self::HONEYPOT]),
            'phone' => Phone::normalize($this->validated('phone')),
        ];
    }
}
