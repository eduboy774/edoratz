@props(['label' => null, 'title', 'dark' => false])

<div {{ $attributes }}>
    @if ($label)
        <p @class(['text-sm font-bold uppercase tracking-[3px]', 'text-amber' => $dark, 'text-teal' => ! $dark])>{{ $label }}</p>
    @endif
    <h2 @class(['mt-3 text-[30px] font-extrabold leading-[1.15] lg:text-[40px]', 'text-white' => $dark])>{{ $title }}</h2>
</div>
