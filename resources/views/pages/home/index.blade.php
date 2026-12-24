<x-layouts.app :seo="$seo" page="Home" surface="hero">
    @if ($previewing ?? false)
        <p class="fixed inset-x-0 bottom-0 z-50 bg-brass px-4 py-3 text-center text-sm font-medium text-ink" role="status">Preview including unpublished changes. Visitors still see the published homepage.</p>
    @endif
    {{-- Order, visibility and headings are managed from the dashboard (App\Content\HomeSections). --}}
    @foreach ($sections as $section)
        @include('pages.home.sections.'.$section['key'], ['text' => $section['text']])
        @if ($loop->first)
            <x-sections.promo-banner />
        @endif
    @endforeach
</x-layouts.app>
