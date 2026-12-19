{{-- Turns itself off while sending, so a slow connection does not send the form twice --}}
<div>
    <button type="submit" class="btn w-full bg-navy text-white hover:bg-teal disabled:bg-muted sm:w-auto" x-bind:disabled="sending">
        <span x-show="! sending">{{ $slot }}</span>
        <span x-show="sending" x-cloak class="js-only">{{ __('site.form.sending') }}</span>
    </button>
    <p class="mt-4 text-[15px] text-muted">
        {{ __('site.form.privacy') }}
        <a href="{{ route('privacy') }}" class="font-semibold text-teal underline underline-offset-4">{{ __('site.nav.privacy') }}</a>
    </p>
</div>
