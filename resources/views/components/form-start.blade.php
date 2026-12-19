@use('App\Http\Requests\PublicFormRequest')

{{-- The top of every public form: CSRF token, error summary and the spam trap (FR-13) --}}
@csrf

@if ($errors->any())
    <div role="alert" class="rounded-button border border-red-700 bg-red-50 p-4 font-semibold text-red-800">
        {{ $errors->first('form') ?: $errors->first(PublicFormRequest::HONEYPOT) ?: __('site.form.check') }}
    </div>
@endif

<div class="hidden" aria-hidden="true">
    <label for="{{ PublicFormRequest::HONEYPOT }}">{{ __('site.form.leave_empty') }}</label>
    <input type="text" id="{{ PublicFormRequest::HONEYPOT }}" name="{{ PublicFormRequest::HONEYPOT }}" tabindex="-1" autocomplete="off">
</div>
