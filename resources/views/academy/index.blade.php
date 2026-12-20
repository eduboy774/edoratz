@php($canApply = $programs->contains('is_open', true))

<x-layout :title="$company?->meta_title ?: __('site.academy.label')" :description="$company?->meta_description ?: __('site.academy.text')" :owner="$company">
    <x-page-hero :title="__('site.academy.title')" :text="__('site.academy.text')">
        <div class="mt-8 flex flex-wrap gap-3">
            @if ($canApply)
                <a href="{{ route('academy.apply') }}" class="btn bg-amber text-navy hover:bg-white">{{ __('site.academy.apply') }}</a>
            @endif
            <a href="#contact" class="btn border-2 border-navy-line text-white hover:border-cyan">{{ __('site.academy.ask') }}</a>
        </div>
    </x-page-hero>

    <section class="px-4 pt-14 sm:px-6 lg:pt-20">
        <div class="mx-auto max-w-site">
            <x-section-heading :title="__('site.academy.who_title')" />
            <ul class="mt-8 grid gap-4 sm:grid-cols-3">
                @foreach (__('site.academy.who') as $item)
                    <li class="flex gap-3 rounded-card border border-line bg-white p-6 leading-relaxed text-body">
                        <x-lucide-check class="icon mt-0.5 size-6 shrink-0 text-teal" aria-hidden="true" />
                        {{ $item }}
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section id="programs" class="scroll-mt-4 px-4 pt-14 sm:px-6 lg:pt-20">
        <div class="mx-auto max-w-site">
            <x-section-heading :title="__('site.academy.programs')" />
            @if ($programs->isEmpty())
                <p class="mt-4 max-w-2xl text-lg leading-relaxed text-body">{{ __('site.academy.no_programs') }}</p>
            @else
                <ul class="mt-8 grid gap-4 md:grid-cols-2">
                    @foreach ($programs as $program)
                        <li class="flex flex-col rounded-card border border-line bg-white p-6 sm:p-7">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <h3 class="text-xl font-bold">{{ $program->title }}</h3>
                                <span @class(['rounded-full px-3 py-1 text-sm font-semibold', 'bg-teal text-white' => $program->is_open, 'bg-line text-body' => ! $program->is_open])>
                                    {{ __($program->is_open ? 'site.academy.open' : 'site.academy.closed') }}
                                </span>
                            </div>
                            @if ($program->description)
                                <p class="mt-2 leading-relaxed text-muted">{{ $program->description }}</p>
                            @endif
                            <dl class="mt-5 grid grid-cols-2 gap-x-4 gap-y-3">
                                @foreach ([
                                    'track' => $program->track,
                                    'duration' => $program->duration,
                                    'mode' => __('site.academy.modes.'.$program->mode->value),
                                    'intake' => $program->intake_date?->translatedFormat('j F Y') ?? '[TBC]',
                                ] as $key => $detail)
                                    @if ($detail)
                                        <div>
                                            <dt class="text-sm text-muted">{{ __('site.academy.'.$key) }}</dt>
                                            <dd class="font-semibold">{{ $detail }}</dd>
                                        </div>
                                    @endif
                                @endforeach
                            </dl>
                            @if ($program->is_open)
                                <div class="mt-auto pt-6">
                                    <a href="{{ route('academy.apply', ['program' => $program->id]) }}" aria-label="{{ __('site.academy.apply') }}: {{ $program->title }}" class="btn bg-navy text-white hover:bg-teal">{{ __('site.academy.apply') }}</a>
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>

    <section class="px-4 pt-14 sm:px-6 lg:pt-20">
        <div class="mx-auto max-w-site">
            <x-section-heading :title="__('site.academy.how_title')" />
            <ol class="mt-8 grid gap-4 md:grid-cols-3">
                @foreach (__('site.academy.how') as $step)
                    <li class="rounded-card border border-line bg-white p-6">
                        <span class="flex size-10 items-center justify-center rounded-full bg-cyan font-extrabold" aria-hidden="true">{{ $loop->iteration }}</span>
                        <h3 class="mt-4 text-lg font-bold">{{ $step['title'] }}</h3>
                        <p class="mt-1.5 leading-relaxed text-muted">{{ $step['text'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    @if ($company)
        <x-company-details :company="$company" />
    @endif

    <x-contact-section :company="$company" />
</x-layout>
