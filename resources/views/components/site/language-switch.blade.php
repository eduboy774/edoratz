<div {{ $attributes->class('flex items-center') }} role="group" aria-label="{{ __('site.nav.language') }}">
    @foreach (config('edora.locales') as $code => $label)
        <a href="{{ route('language', $code) }}"
           hreflang="{{ $code }}"
           lang="{{ $code }}"
           rel="nofollow"
           aria-label="{{ $label }}"
           @if (app()->getLocale() === $code) aria-current="true" @endif
           @class([
               'inline-flex min-h-11 min-w-11 items-center justify-center text-sm font-semibold uppercase',
               'text-cyan underline underline-offset-4' => app()->getLocale() === $code,
               'text-slate-300 hover:text-white' => app()->getLocale() !== $code,
           ])>{{ $code }}</a>
    @endforeach
</div>
