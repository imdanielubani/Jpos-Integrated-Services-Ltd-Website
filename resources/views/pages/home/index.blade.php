<x-layouts.app :seo="$seo" page="Home" surface="hero">
    {{-- Wording, pictures, order and visibility are managed in Content → Pages (App\Content\HomeSections). --}}
    @foreach ($sections as $section)
        @include('pages.home.sections.'.$section['key'], ['text' => $section['text']])
        @if ($loop->first)
            <x-sections.promo-banner />
        @endif
    @endforeach
</x-layouts.app>
