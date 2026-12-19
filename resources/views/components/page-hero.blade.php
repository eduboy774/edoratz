@props(['title', 'text' => null])

<section class="bg-navy px-4 pb-14 pt-10 sm:px-6 lg:pb-20 lg:pt-14">
    <div class="mx-auto max-w-site">
        <h1 class="max-w-4xl text-4xl font-extrabold leading-[1.1] text-white lg:text-[54px]">{{ $title }}</h1>
        @if ($text)
            <p class="mt-5 max-w-2xl text-lg leading-relaxed text-slate-300">{{ $text }}</p>
        @endif
        {{ $slot }}
    </div>
</section>
