<?php

namespace App\Http\Requests;

use App\Models\Company;
use App\Rules\TanzanianPhone;
use App\Support\Phone;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** The enquiry form (FR-10) and the shorter "Notify me" form (FR-04). */
class EnquiryRequest extends PublicFormRequest
{
    protected function hourlyLimit(): int
    {
        return 5;
    }

    protected function formId(): string
    {
        return 'enquiry';
    }

    protected function fields(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', new TanzanianPhone],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'company_id' => ['required', 'integer', Rule::exists('companies', 'id')->where('is_active', true)],
            'service_id' => [
                'nullable', 'integer',
                Rule::exists('services', 'id')->where('company_id', $this->integer('company_id'))->where('is_active', true),
            ],
            // "Notify me" has no message box
            'message' => [Rule::requiredIf(! $this->company()?->is_coming_soon), 'nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [...parent::messages(), 'service_id.exists' => __('site.form.service_mismatch')];
    }

    /** @return array<string, mixed> */
    public function enquiry(): array
    {
        $data = $this->safe()->only(['name', 'email', 'company_id', 'service_id', 'message']);

        $data['message'] ??= __('site.form.notify_message', ['company' => $this->company()->name]);

        return [
            ...$data,
            'phone' => Phone::normalize($this->validated('phone')),
            'source_page' => Str::limit(parse_url(url()->previous(), PHP_URL_PATH) ?: '/', 255, ''),
            'ip' => $this->ip(),
        ];
    }

    private function company(): ?Company
    {
        return once(fn () => Company::visible()->find($this->integer('company_id')));
    }
}
