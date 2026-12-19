<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

/** Spam protection shared by the forms visitors fill in (FR-13). */
abstract class PublicFormRequest extends FormRequest
{
    /** People never see this field, so only a bot fills it in. */
    public const HONEYPOT = 'subject_line';

    /** Submissions allowed per IP address per hour. */
    abstract protected function hourlyLimit(): int;

    /** The id of the box around the form, so a visitor with errors lands on the form and not at the top of the page. */
    abstract protected function formId(): string;

    /** @return array<string, array<int, mixed>> */
    abstract protected function fields(): array;

    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [...$this->fields(), self::HONEYPOT => ['prohibited']];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [self::HONEYPOT.'.prohibited' => __('site.form.blocked')];
    }

    /** Counts only valid submissions, so correcting a mistake never uses up someone's limit. */
    protected function passedValidation(): void
    {
        $key = static::class.'|'.$this->ip();

        if (RateLimiter::tooManyAttempts($key, $this->hourlyLimit())) {
            throw ValidationException::withMessages(['form' => __('site.form.too_many')])
                ->redirectTo($this->getRedirectUrl());
        }

        RateLimiter::hit($key, 3600);
    }

    protected function getRedirectUrl(): string
    {
        return url()->previous().'#'.$this->formId();
    }
}
