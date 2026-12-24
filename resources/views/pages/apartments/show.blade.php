<x-layouts.app :seo="$seo" :page="$apartment->name">
    <article>
        <section class="bg-cream pt-28 pb-12 lg:pt-36" aria-labelledby="apartment-title">
            <div class="container-site">
                <x-ui.breadcrumbs class="mb-6" :items="[
                    ['label' => 'Apartments', 'url' => route('apartments.index', $search->toQuery())],
                    ['label' => $apartment->name, 'url' => null],
                ]" />

                <div class="mb-8 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                    <div>
                        <p class="eyebrow flex items-center gap-2 text-brass-dark">
                            <x-ui.icon name="map-pin" :size="14" /> {{ $apartment->area === $apartment->city ? $apartment->city : "{$apartment->area}, {$apartment->city}" }}
                        </p>
                        <h1 id="apartment-title" class="mt-3 text-display">{{ $apartment->name }}</h1>
                    </div>
                    <ul class="flex flex-wrap gap-x-6 gap-y-2 text-sm text-ink/80">
                        @if ($apartment->bedrooms)
                            <li class="flex items-center gap-2"><x-ui.icon name="bed" :size="18" class="text-brass-dark" /> {{ $apartment->bedrooms }} {{ \Illuminate\Support\Str::plural('bedroom', $apartment->bedrooms) }}</li>
                        @endif
                        @if ($apartment->bathrooms)
                            <li class="flex items-center gap-2"><x-ui.icon name="bath" :size="18" class="text-brass-dark" /> {{ $apartment->bathrooms }} {{ \Illuminate\Support\Str::plural('bathroom', $apartment->bathrooms) }}</li>
                        @endif
                        @if ($apartment->max_guests)
                            <li class="flex items-center gap-2"><x-ui.icon name="users" :size="18" class="text-brass-dark" /> Up to {{ $apartment->max_guests }} guests</li>
                        @endif
                    </ul>
                </div>

                @include('partials.gallery', ['photos' => $apartment->photos, 'label' => $apartment->name])
            </div>
        </section>

        <section class="bg-cream pb-24 lg:pb-32">
            <div class="container-site grid gap-14 lg:grid-cols-12 lg:gap-10">
                <div class="lg:col-span-7">
                    <p class="font-display text-title text-balance">{{ $apartment->summary }}</p>
                    <div class="prose-jpos mt-8 space-y-5 text-ink/80">
                        @foreach ($apartment->description as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    @if ($apartment->amenities)
                        <section class="mt-14 border-t border-border pt-10" aria-labelledby="amenities-title">
                            <h2 id="amenities-title" class="text-heading">What this home offers</h2>
                            <ul class="mt-6 grid gap-x-8 gap-y-4 sm:grid-cols-2">
                                @foreach ($apartment->amenities as $amenity)
                                    <li class="flex items-start gap-3 text-ink/85"><x-ui.icon name="check" :size="18" class="mt-0.5 shrink-0 text-brass-dark" /> {{ $amenity }}</li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    @if ($apartment->house_rules)
                        <section class="mt-14 border-t border-border pt-10" aria-labelledby="rules-title">
                            <h2 id="rules-title" class="text-heading">House rules</h2>
                            <ul class="mt-6 space-y-3">
                                @foreach ($apartment->house_rules as $rule)
                                    <li class="flex items-start gap-3 text-ink/85"><x-ui.icon name="info" :size="18" class="mt-0.5 shrink-0 text-brass-dark" /> {{ $rule }}</li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    <section class="mt-14 border-t border-border pt-10" aria-labelledby="where-title">
                        <h2 id="where-title" class="text-heading">Where you will stay</h2>
                        <p class="mt-4 text-ink/80">This home is in {{ $apartment->city }}. The exact address and arrival directions are shared once your stay is confirmed, to protect the privacy of our guests.</p>
                    </section>
                </div>

                <aside id="stay-panel" class="scroll-mt-24 lg:col-span-5 lg:col-start-8" aria-label="Book this apartment">
                    <div class="lg:sticky lg:top-28">
                        @include('pages.apartments.partials.stay-panel')
                    </div>
                </aside>
            </div>
        </section>

        @if ($related->isNotEmpty())
            <section class="border-t border-border bg-cream py-20 lg:py-28" aria-labelledby="related-title">
                <div class="container-site">
                    <div class="flex flex-wrap items-end justify-between gap-4">
                        <h2 id="related-title" class="text-title">You may also like</h2>
                        <a href="{{ route('apartments.index') }}" class="link-underline inline-flex min-h-11 items-center gap-2 text-sm font-semibold">All apartments <x-ui.icon name="arrow-right" :size="16" /></a>
                    </div>
                    <div class="mt-10 grid gap-x-6 gap-y-14 sm:grid-cols-2 lg:grid-cols-3" data-stagger="0.12">
                        @foreach ($related as $other)
                            <x-cards.apartment :apartment="$other" :query="$search->toQuery()" data-reveal-item />
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    </article>

    {{-- Phones: keep booking one tap away until the stay panel is on screen. --}}
    <div x-data="{ hidden: false }"
         x-init="new IntersectionObserver(([e]) => hidden = e.isIntersecting, { rootMargin: '0px 0px -30% 0px' }).observe(document.getElementById('stay-panel'))"
         :class="hidden && 'translate-y-full opacity-0 pointer-events-none'"
         class="mobile-book-bar fixed inset-x-0 bottom-0 z-30 flex items-center justify-between gap-4 border-t border-border bg-white/95 px-5 py-3 backdrop-blur transition-all duration-300 lg:hidden">
        <p class="font-display text-lg leading-tight">
            @if (! empty($apartment->rates['nightly']))
                {{ \App\Support\Money::naira($apartment->rates['nightly']) }} <span class="font-sans text-xs text-ink/70">/ night</span>
            @else
                Rates on request
            @endif
        </p>
        <a href="#stay-panel" class="btn-ink min-h-11 shrink-0 px-5">Choose dates</a>
    </div>
</x-layouts.app>
