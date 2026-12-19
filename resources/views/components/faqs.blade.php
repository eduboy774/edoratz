@props(['faqs'])

{{-- <details> opens without JavaScript (NF-09) --}}
<div {{ $attributes->class('space-y-3') }}>
    @foreach ($faqs as $faq)
        <details class="group rounded-card border border-line bg-white px-6 open:border-cyan">
            <summary class="flex min-h-16 cursor-pointer list-none items-center justify-between gap-4 py-4 font-bold [&::-webkit-details-marker]:hidden">
                {{ $faq->question }}
                <x-lucide-chevron-down class="icon size-5 shrink-0 text-teal transition-transform group-open:rotate-180" aria-hidden="true" />
            </summary>
            <p class="whitespace-pre-line pb-6 leading-relaxed text-body">{{ $faq->answer }}</p>
        </details>
    @endforeach
</div>
