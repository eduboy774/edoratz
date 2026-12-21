@props(['name', 'label', 'type' => 'text', 'required' => false, 'value' => null, 'hint' => null, 'wrapper' => ''])

{{-- One labelled input with its error. type "select" takes its options from the slot. --}}
@php
    $error = $errors->first($name);
    $old = $type === 'file' ? null : old($name, $value);
    $old = is_scalar($old) ? $old : null;
    $describedBy = trim(($hint ? "{$name}-hint " : '').($error ? "{$name}-error" : ''));
    $field = $attributes->class(['field', 'field-invalid' => $error])->merge([
        'id' => $name,
        'name' => $name,
        'required' => $required,
        'aria-invalid' => $error ? 'true' : null,
        'aria-describedby' => $describedBy ?: null,
    ]);
@endphp

<div class="{{ $wrapper }}">
    <label for="{{ $name }}" class="mb-1.5 block font-semibold">
        {{ $label }}
        @unless ($required)
            <span class="font-normal text-muted">({{ __('site.form.optional') }})</span>
        @endunless
    </label>

    @if ($type === 'select')
        <select {{ $field }}>{{ $slot }}</select>
    @elseif ($type === 'textarea')
        <textarea rows="5" {{ $field }}>{{ $old }}</textarea>
    @else
        <input type="{{ $type }}" value="{{ $old }}" {{ $field }}>
    @endif

    @if ($hint)
        <p id="{{ $name }}-hint" class="mt-1.5 text-[15px] text-muted">{{ $hint }}</p>
    @endif
    @if ($error)
        <p id="{{ $name }}-error" class="mt-1.5 text-[15px] font-semibold text-red-700">{{ $error }}</p>
    @endif
</div>
