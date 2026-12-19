<x-layout :title="$page->meta_title ?: $page->title" :description="$page->meta_description">
    <x-page-hero :title="$page->highlighted_title" />

    <section class="px-4 py-14 sm:px-6 lg:py-20">
        <div class="rich-text mx-auto max-w-site">{{ $page->safe_body }}</div>
    </section>
</x-layout>
