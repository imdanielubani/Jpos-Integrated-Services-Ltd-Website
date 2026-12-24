@php
    $content = \App\Content\PageContent::for('about');
    [$head, $story, $div, $val] = [$content['header'], $content['story'], $content['divisions'], $content['values']];
    $divisions = collect(['apartments' => 'apartments.index', 'spirits' => 'spirits.index', 'property' => 'real-estate.index'])
        ->map(fn (string $route, string $key): array => [
            'eyebrow' => $div["{$key}_eyebrow"], 'title' => $div["{$key}_title"], 'text' => $div["{$key}_text"],
            'image' => $div["{$key}_image"]['src'], 'url' => route($route), 'cta' => $div["{$key}_link"],
        ])->values()->all();
    $values = collect(range(1, 4))->map(fn (int $i): array => ['title' => $val["item{$i}_title"], 'text' => $val["item{$i}_text"]])->all();
@endphp

<x-layouts.app :seo="$seo" page="About">
    <x-sections.page-header :eyebrow="$head['eyebrow']" :title="$head['title']" :intro="$head['intro']"
        :image="\App\Content\Banners::headerImage('about_header', $head['image']['src'])" :breadcrumbs="[['label' => 'About', 'url' => null]]" />

    <section class="bg-cream section-y" aria-labelledby="story-title">
        <div class="container-site grid-site gap-y-10">
            <div class="col-span-full lg:col-span-5">
                <p class="eyebrow text-brass-dark" data-reveal>{{ $story['eyebrow'] }}</p>
                <h2 id="story-title" class="mt-5 text-title" data-reveal="lines">{{ $story['title'] }}</h2>
            </div>
            <div class="col-span-full space-y-5 text-lead text-ink/80 lg:col-span-6 lg:col-start-7" data-reveal>
                @foreach (\App\Support\TextList::paragraphs($story['body']) as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-cream pb-24 lg:pb-32" aria-labelledby="divisions-title">
        <div class="container-site">
            <h2 id="divisions-title" class="sr-only">Our divisions</h2>
            <div class="space-y-3">
                @foreach ($divisions as $i => $division)
                    <article @class(['grid overflow-hidden rounded-md bg-white ring-1 ring-border lg:grid-cols-2'])>
                        <div @class(['relative min-h-72 overflow-hidden bg-ink', 'lg:order-2' => $i % 2 === 1])>
                            <x-ui.picture :src="$division['image']" alt="" sizes="(min-width: 1024px) 50vw, 100vw" class="absolute inset-0 h-full w-full object-cover" />
                        </div>
                        <div class="flex flex-col justify-center p-8 lg:p-14" data-reveal>
                            <p class="eyebrow text-brass-dark">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }} · {{ $division['eyebrow'] }}</p>
                            <h3 class="mt-4 text-title">{{ $division['title'] }}</h3>
                            <p class="mt-4 text-ink/80">{{ $division['text'] }}</p>
                            <a href="{{ $division['url'] }}" class="link-underline mt-8 inline-flex min-h-11 items-center gap-2 self-start text-sm font-semibold">{{ $division['cta'] }} <x-ui.icon name="arrow-right" :size="16" /></a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-cream px-2 pb-3 sm:px-3" aria-labelledby="values-title">
        <div class="grain relative isolate overflow-hidden rounded-frame bg-ink text-cream" data-surface="dark">
            <div class="container-site section-y">
                <p class="eyebrow text-brass" data-reveal>{{ $val['eyebrow'] }}</p>
                <h2 id="values-title" class="mt-5 max-w-2xl text-title" data-reveal="lines">{{ $val['title'] }}</h2>
                <ul class="mt-12 grid gap-px overflow-hidden rounded-md bg-cream/10 sm:grid-cols-2 lg:grid-cols-4" data-stagger="0.08">
                    @foreach ($values as $value)
                        <li class="bg-ink p-7" data-reveal-item>
                            <p class="font-display text-xl text-brass">{{ $value['title'] }}</p>
                            <p class="mt-2 text-sm text-cream/75">{{ $value['text'] }}</p>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-12 flex flex-wrap gap-3" data-reveal>
                    <a href="{{ route('contact') }}" class="header-cta inline-flex"><span>{{ $val['contact_button'] }}</span><span class="header-cta-tile" aria-hidden="true"><x-ui.icon name="arrow-right" :size="16" /></span></a>
                    <a href="{{ config('jpos.social.instagram') }}" target="_blank" rel="noopener" class="btn-outline-light min-h-14"><x-ui.icon name="instagram" :size="18" /> {{ $val['instagram_button'] }}<span class="sr-only"> (opens in a new tab)</span></a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
