@php
    $facts = array_filter([
        'House' => $brand->house,
        'Category' => $brand->category,
        'Style' => $brand->style,
        'Origin' => $brand->origin,
        'Strength' => $brand->abv ? $brand->abv.'% ABV' : null,
        'Bottle sizes' => $brand->sizes ? implode(', ', $brand->sizes) : null,
    ]);
@endphp

<x-layouts.app :seo="$seo" :page="$brand->name">
    <div class="bg-cream px-2 pt-2 sm:px-3 sm:pt-3">
        <article class="grain relative isolate overflow-hidden rounded-frame bg-cask text-cream" data-surface="dark" aria-labelledby="brand-title">
            <div class="spirits-glow pointer-events-none absolute inset-0 -z-10" aria-hidden="true"></div>
            <div class="container-site pt-32 pb-20 lg:pt-40 lg:pb-28">
                <x-ui.breadcrumbs tone="dark" class="mb-10" :items="[
                    ['label' => 'Spirits', 'url' => route('spirits.index')],
                    ['label' => 'Catalogue', 'url' => route('spirits.brands')],
                    ['label' => $brand->name, 'url' => null],
                ]" />

                <div class="grid gap-12 lg:grid-cols-12 lg:gap-10">
                    <div class="lg:col-span-5">
                        <div class="bottle-plinth relative flex aspect-[4/5] items-end justify-center overflow-hidden rounded-md px-10 pt-10 lg:sticky lg:top-28">
                            @if ($brand->image)
                                <x-ui.picture :src="$brand->image" :alt="$brand->name.' bottle'" sizes="(min-width: 1024px) 36vw, 90vw" loading="eager" fetchpriority="high"
                                              class="bottle-image relative z-10 h-[90%] w-auto object-contain object-bottom" />
                            @else
                                <x-ui.bottle-illustration :name="$brand->name" :style="$brand->category" class="bottle-image relative z-10 h-[90%] w-auto" />
                            @endif
                            <span class="absolute inset-x-6 bottom-0 h-px bg-linear-to-r from-transparent via-brass/60 to-transparent" aria-hidden="true"></span>
                        </div>
                    </div>

                    <div class="lg:col-span-6 lg:col-start-7">
                        <p class="eyebrow text-brass">{{ $brand->house }}</p>
                        <h1 id="brand-title" class="mt-4 text-display">{{ $brand->name }}</h1>
                        <p class="mt-3 text-lead text-cream/75">{{ $brand->style }}</p>

                        <p class="mt-10 text-lg leading-relaxed text-cream/85">{{ $brand->story }}</p>

                        <dl class="mt-10 grid grid-cols-2 gap-px overflow-hidden rounded-md bg-cream/10">
                            @foreach ($facts as $label => $value)
                                <div class="bg-cask px-5 py-4">
                                    <dt class="text-xs font-semibold tracking-wide text-cream/60 uppercase">{{ $label }}</dt>
                                    <dd class="mt-1 text-cream">{{ $value }}</dd>
                                </div>
                            @endforeach
                        </dl>

                        @if ($brand->tasting_notes)
                            <section class="mt-12" aria-labelledby="notes-title">
                                <h2 id="notes-title" class="text-heading">Tasting notes</h2>
                                <p class="mt-3 text-cream/80">{{ $brand->tasting_notes }}</p>
                            </section>
                        @endif

                        @if ($brand->serving)
                            <section class="mt-12" aria-labelledby="serve-title">
                                <h2 id="serve-title" class="text-heading">How to serve</h2>
                                <ul class="mt-4 space-y-3">
                                    @foreach ($brand->serving as $serve)
                                        <li class="flex items-start gap-3 text-cream/85"><x-ui.icon name="glass" :size="18" class="mt-0.5 shrink-0 text-brass" /> {{ $serve }}</li>
                                    @endforeach
                                </ul>
                            </section>
                        @endif

                        @if ($brand->awards)
                            <section class="mt-12" aria-labelledby="awards-title">
                                <h2 id="awards-title" class="text-heading">Recognition</h2>
                                <ul class="mt-4 space-y-2 text-cream/85">
                                    @foreach ($brand->awards as $award)<li>{{ $award }}</li>@endforeach
                                </ul>
                            </section>
                        @endif

                        @if ($brand->trade_use)
                            <section class="mt-12 rounded-md bg-cream/[0.05] p-6 ring-1 ring-cream/10" aria-labelledby="trade-use-title">
                                <h2 id="trade-use-title" class="eyebrow text-brass">For the trade</h2>
                                <p class="mt-3 text-cream/85">{{ $brand->trade_use }}</p>
                            </section>
                        @endif

                        <div class="mt-10 flex flex-wrap gap-3">
                            <a href="{{ route('spirits.quote', ['brand' => $brand->slug]) }}" class="header-cta inline-flex">
                                <span>Request a quote</span>
                                <span class="header-cta-tile" aria-hidden="true"><x-ui.icon name="arrow-right" :size="16" /></span>
                            </a>
                            <a href="{{ route('spirits.distributor') }}" class="btn-outline-light min-h-14">Become a distributor</a>
                        </div>

                        @if ($brand->source)
                            <p class="mt-8 text-xs text-cream/60">Product information is based on the producer's published details. <a href="{{ $brand->source }}" target="_blank" rel="noopener nofollow" class="link-underline inline-block py-1 text-cream/80">Source<span class="sr-only"> (opens in a new tab)</span></a></p>
                        @endif
                        <div class="mt-6">@include('pages.spirits._trade-notice')</div>
                    </div>
                </div>

                @if ($related->isNotEmpty())
                    <section class="mt-24 border-t border-cream/10 pt-14" aria-labelledby="related-title">
                        <h2 id="related-title" class="text-title">Also in the portfolio</h2>
                        <ol class="mt-10 grid grid-cols-2 gap-x-3 gap-y-10 sm:grid-cols-3 lg:gap-x-5" data-stagger="0.06">
                            @foreach ($related as $other)
                                <li data-reveal-item><x-cards.bottle :brand="$other" detail /></li>
                            @endforeach
                        </ol>
                    </section>
                @endif
            </div>
        </article>
    </div>
    <div class="h-3 bg-cream"></div>
</x-layouts.app>
