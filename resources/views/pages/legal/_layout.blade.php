{{-- Shared legal page shell. Expects $seo, $title, $intro, $sections (id => [heading, blocks]). --}}
<x-layouts.app :seo="$seo" :page="$title">
    <x-sections.page-header eyebrow="Legal" :title="$title" :intro="$intro" image="apartments/hallway-wardrobe" :breadcrumbs="[['label' => $title, 'url' => null]]" />

    <section class="bg-cream py-16 lg:py-24">
        <div class="container-site grid gap-12 lg:grid-cols-12 lg:gap-10">
            <nav class="hidden lg:col-span-3 lg:block" aria-label="On this page">
                <ol class="sticky top-28 space-y-1 text-sm">
                    @foreach ($sections as $id => $section)
                        <li><a href="#{{ $id }}" class="inline-flex min-h-9 items-center text-ink/75 hover:text-ink">{{ $loop->iteration }}. {{ $section[0] }}</a></li>
                    @endforeach
                </ol>
            </nav>
            <div class="prose-jpos lg:col-span-8 lg:col-start-5">
                <p class="text-sm text-ink/70">Last updated {{ \Carbon\CarbonImmutable::parse(config('jpos.legal_updated'))->format('j F Y') }}</p>
                @foreach ($sections as $id => $section)
                    <h2 id="{{ $id }}" class="scroll-mt-28">{{ $loop->iteration }}. {{ $section[0] }}</h2>
                    @foreach ($section[1] as $block)
                        @if (is_array($block))
                            <ul>@foreach ($block as $item)<li>{!! $item !!}</li>@endforeach</ul>
                        @else
                            <p>{!! $block !!}</p>
                        @endif
                    @endforeach
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
