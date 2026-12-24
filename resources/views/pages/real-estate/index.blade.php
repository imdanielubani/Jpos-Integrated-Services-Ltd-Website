@php($c = \App\Content\PageContent::for('real-estate.index'))
<x-layouts.app :seo="$seo" page="Real estate">
    <x-sections.page-header
        :eyebrow="$c['header']['eyebrow']"
        :title="$c['header']['title']"
        :intro="$c['header']['intro']"
        :image="\App\Content\Banners::headerImage('real_estate_header', $c['header']['image']['src'])"
        :breadcrumbs="[['label' => 'Real estate', 'url' => null]]">
        <div class="mt-10 flex flex-wrap gap-3" data-reveal>
            <a href="{{ route('real-estate.listings') }}" class="header-cta inline-flex"><span>{{ $c['header']['primary_button'] }}</span><span class="header-cta-tile" aria-hidden="true"><x-ui.icon name="arrow-right" :size="16" /></span></a>
            <a href="{{ route('real-estate.list') }}" class="btn-outline-light min-h-14">{{ $c['header']['secondary_button'] }}</a>
        </div>
    </x-sections.page-header>

    @include('pages.home.sections.real-estate', ['text' => app(\App\Content\HomeSections::class)->text('real-estate')])

    {{-- How we work --}}
    <section class="bg-cream px-2 pb-3 sm:px-3" aria-labelledby="process-title">
        <div class="grain relative isolate overflow-hidden rounded-frame bg-ink text-cream" data-surface="dark">
            <div class="container-site section-y">
                <div class="grid-site gap-y-8">
                    <div class="col-span-full lg:col-span-5">
                        <p class="eyebrow text-brass" data-reveal>{{ $c['process']['eyebrow'] }}</p>
                        <h2 id="process-title" class="mt-5 text-title" data-reveal="lines">{{ $c['process']['title'] }}</h2>
                    </div>
                    <ol class="col-span-full grid gap-px overflow-hidden rounded-md bg-cream/10 sm:grid-cols-2 lg:col-span-7" data-stagger="0.08">
                        @foreach (range(1, 4) as $n)
                            @php($i = $n - 1)
                            @php($step = ['title' => $c['process']["item{$n}_title"], 'text' => $c['process']["item{$n}_text"]])
                            <li class="bg-ink p-7" data-reveal-item>
                                <span class="font-display text-3xl text-brass tabular-nums">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                <p class="mt-5 font-display text-xl">{{ $step['title'] }}</p>
                                <p class="mt-2 text-sm text-cream/70">{{ $step['text'] }}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
