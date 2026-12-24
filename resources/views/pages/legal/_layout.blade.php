{{-- Shared legal page shell. Expects $seo, $title, $intro, $updated and $sections (key, heading, body). --}}
<x-layouts.app :seo="$seo" :page="$title">
    @if ($previewing ?? false)
        <p class="fixed inset-x-0 bottom-0 z-50 bg-brass px-4 py-3 text-center text-sm font-medium text-ink" role="status">Preview including unpublished changes. Visitors still see the published version.</p>
    @endif
    <x-sections.page-header eyebrow="Legal" :title="$title" :intro="$intro" image="apartments/hallway-wardrobe" :breadcrumbs="[['label' => $title, 'url' => null]]" />

    <section class="bg-cream py-16 lg:py-24">
        <div class="container-site grid gap-12 lg:grid-cols-12 lg:gap-10">
            <nav class="hidden lg:col-span-3 lg:block" aria-label="On this page">
                <ol class="sticky top-28 space-y-1 text-sm">
                    @foreach ($sections as $section)
                        <li><a href="#{{ $section['key'] }}" class="inline-flex min-h-9 items-center text-ink/75 hover:text-ink">{{ $loop->iteration }}. {{ $section['heading'] }}</a></li>
                    @endforeach
                </ol>
            </nav>
            <div class="prose-jpos lg:col-span-8 lg:col-start-5">
                <p class="text-sm text-ink/70">Last updated {{ \Carbon\CarbonImmutable::parse($updated)->format('j F Y') }}</p>
                @foreach ($sections as $section)
                    <h2 id="{{ $section['key'] }}" class="scroll-mt-28">{{ $loop->iteration }}. {{ $section['heading'] }}</h2>
                    @foreach (\App\Content\LegalText::blocks($section['body']) as $block)
                        @if ($block['type'] === 'list')
                            <ul>@foreach ($block['html'] as $item)<li>{{ $item }}</li>@endforeach</ul>
                        @elseif ($block['type'] === 'h3')
                            <h3>{{ $block['html'] }}</h3>
                        @else
                            <p>{{ $block['html'] }}</p>
                        @endif
                    @endforeach
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
