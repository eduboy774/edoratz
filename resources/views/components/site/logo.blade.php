@props(['name' => 'GROUP'])

{{-- Ring-and-E mark with wordmark. Pass name="TONICS" etc. for a company logo. --}}
<span {{ $attributes->class('flex items-center gap-2.5 sm:gap-3') }}>
    <svg class="size-10 shrink-0 sm:size-11" viewBox="0 0 100 100" aria-hidden="true">
        <circle cx="50" cy="53" r="40" fill="#0B1224" stroke="#22D3EE" stroke-width="7" />
        <rect x="42" y="4" width="16" height="20" fill="#0B1224" />
        <line x1="50" y1="5" x2="50" y2="28" stroke="#F5A623" stroke-width="7" stroke-linecap="round" />
        <text x="50" y="69" text-anchor="middle" font-family="Poppins, sans-serif" font-weight="700" font-size="44" fill="#FFFFFF">E</text>
    </svg>
    <span class="whitespace-nowrap text-lg font-extrabold tracking-[2px] text-white sm:text-2xl sm:tracking-[3px]">
        EDORA <span class="font-medium text-cyan">{{ $name }}</span>
    </span>
</span>
