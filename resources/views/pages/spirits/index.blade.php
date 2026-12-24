@php($c = \App\Content\PageContent::for('spirits.index'))
<x-layouts.app :seo="$seo" page="Spirits">
    <x-sections.page-header
        :eyebrow="$c['header']['eyebrow']"
        :title="$c['header']['title']"
        :intro="$c['header']['intro']"
        :image="\App\Content\Banners::headerImage('spirits_header', $c['header']['image']['src'])"
        :breadcrumbs="[['label' => 'Spirits', 'url' => null]]" />

    {{-- Trade statement --}}
    <section class="bg-cream section-y" aria-labelledby="trade-title">
        <div class="container-site grid-site gap-y-10">
            <div class="col-span-full lg:col-span-5">
                <p class="eyebrow text-brass-dark" data-reveal>{{ $c['trade']['eyebrow'] }}</p>
                <h2 id="trade-title" class="mt-5 text-title" data-reveal="lines">{{ $c['trade']['title'] }}</h2>
            </div>
            <div class="col-span-full space-y-5 text-ink/80 lg:col-span-6 lg:col-start-7" data-reveal>
                @foreach (\App\Support\TextList::paragraphs($c['trade']['body']) as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Portfolio --}}
    <section class="bg-cream px-2 sm:px-3" aria-labelledby="portfolio-title">
        <div class="grain relative isolate overflow-hidden rounded-frame bg-cask text-cream" data-surface="dark">
            <div class="spirits-glow pointer-events-none absolute inset-0 -z-10" aria-hidden="true"></div>
            <div class="container-site section-y">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                    <div>
                        <p class="eyebrow text-brass" data-reveal>{{ $c['portfolio']['eyebrow'] }}</p>
                        <h2 id="portfolio-title" class="mt-5 text-display" data-reveal="lines">{{ $brands->count() }} expressions from {{ $brands->pluck('house')->unique()->count() }} houses.</h2>
                    </div>
                    <a href="{{ route('spirits.brands') }}" class="link-underline inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-brass" data-reveal>{{ $c['portfolio']['link'] }} <x-ui.icon name="arrow-right" :size="16" /></a>
                </div>

                <ul class="mt-10 flex flex-wrap gap-2" aria-label="Categories" data-reveal>
                    @foreach ($brands->groupBy('category') as $category => $items)
                        <li>
                            <a href="{{ route('spirits.brands', ['category' => $category]) }}" class="inline-flex min-h-11 items-center gap-2 rounded-full px-4 text-sm text-cream/85 ring-1 ring-cream/15 transition-colors hover:bg-cream/10">
                                {{ $category }} <span class="text-brass tabular-nums">{{ $items->count() }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>

                <ol class="mt-12 grid grid-cols-2 gap-x-3 gap-y-10 sm:grid-cols-3 lg:grid-cols-5 lg:gap-x-4 lg:gap-y-14" data-stagger="0.05">
                    @foreach ($brands as $brand)
                        <li data-reveal-item><x-cards.bottle :brand="$brand" /></li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- Who we supply --}}
    <section class="bg-cream section-y" aria-labelledby="supply-title">
        <div class="container-site">
            <p class="eyebrow text-brass-dark" data-reveal>{{ $c['supply']['eyebrow'] }}</p>
            <h2 id="supply-title" class="mt-5 max-w-3xl text-title" data-reveal="lines">{{ $c['supply']['title'] }}</h2>
            <ul class="mt-12 grid gap-px overflow-hidden rounded-md bg-border sm:grid-cols-2 lg:grid-cols-3" data-stagger="0.06">
                @foreach (['building', 'glass', 'sparkle', 'briefcase', 'calendar', 'users'] as $i => $icon)
                    @php($item = ['icon' => $icon, 'title' => $c['supply']['item'.($i + 1).'_title'], 'text' => $c['supply']['item'.($i + 1).'_text']])
                    <li class="bg-white p-7" data-reveal-item>
                        <x-ui.icon :name="$item['icon']" :size="22" class="text-brass-dark" />
                        <p class="mt-5 font-display text-xl">{{ $item['title'] }}</p>
                        <p class="mt-1.5 text-sm text-ink/75">{{ $item['text'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Trade routes --}}
    <section class="bg-cream px-2 pb-3 sm:px-3" aria-labelledby="routes-title">
        <div class="grain relative isolate overflow-hidden rounded-frame bg-ink text-cream" data-surface="dark">
            <div class="container-site section-y">
                <h2 id="routes-title" class="max-w-2xl text-title" data-reveal="lines">{{ $c['routes']['title'] }}</h2>
                <div class="mt-12">@include('pages.spirits._ctas')</div>
                <div class="mt-12 border-t border-cream/10 pt-8">@include('pages.spirits._trade-notice')</div>
            </div>
        </div>
    </section>
</x-layouts.app>
