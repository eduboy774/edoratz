@props(['company'])

@php($highlight = $company->slug === 'academy')

<span {{ $attributes->class(['inline-flex size-14 shrink-0 items-center justify-center rounded-2xl', 'bg-cyan' => $highlight, 'bg-navy' => ! $highlight]) }}>
    <x-dynamic-component :component="$company->icon"
        class="icon size-[30px]"
        :style="'color: '.($highlight ? '#0B1224' : $company->accent_color)"
        aria-hidden="true" />
</span>
