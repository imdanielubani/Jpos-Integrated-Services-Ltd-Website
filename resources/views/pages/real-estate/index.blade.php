<x-layouts.app :seo="$seo" page="Real estate">
    <x-sections.page-header
        eyebrow="Jpos Real Estate"
        title="Property in Abuja, handled with care from first viewing to final key."
        intro="Homes, land and commercial space to buy or rent, and a straightforward way for owners to list with us."
        :image="\App\Content\Banners::headerImage('real_estate_header', 'real-estate/band-aerial-neighbourhood')"
        :breadcrumbs="[['label' => 'Real estate', 'url' => null]]">
        <div class="mt-10 flex flex-wrap gap-3" data-reveal>
            <a href="{{ route('real-estate.listings') }}" class="header-cta inline-flex"><span>Browse listings</span><span class="header-cta-tile" aria-hidden="true"><x-ui.icon name="arrow-right" :size="16" /></span></a>
            <a href="{{ route('real-estate.list') }}" class="btn-outline-light min-h-14">List your property</a>
        </div>
    </x-sections.page-header>

    @include('pages.home.sections.real-estate', ['text' => app(\App\Content\HomeSections::class)->text('real-estate')])

    {{-- How we work --}}
    <section class="bg-cream px-2 pb-3 sm:px-3" aria-labelledby="process-title">
        <div class="grain relative isolate overflow-hidden rounded-frame bg-ink text-cream" data-surface="dark">
            <div class="container-site section-y">
                <div class="grid-site gap-y-8">
                    <div class="col-span-full lg:col-span-5">
                        <p class="eyebrow text-brass" data-reveal>How we work</p>
                        <h2 id="process-title" class="mt-5 text-title" data-reveal="lines">Clear steps, honest answers.</h2>
                    </div>
                    <ol class="col-span-full grid gap-px overflow-hidden rounded-md bg-cream/10 sm:grid-cols-2 lg:col-span-7" data-stagger="0.08">
                        @foreach ([
                            ['title' => 'Tell us what you need', 'text' => 'Budget, location, size and timing, for buying, renting or investing.'],
                            ['title' => 'We shortlist and arrange viewings', 'text' => 'Only properties that fit your brief, with viewings at times that suit you.'],
                            ['title' => 'Documents before decisions', 'text' => 'Title documents and terms are shared for you and your lawyer to review.'],
                            ['title' => 'We stay with you to completion', 'text' => 'From offer to handover, one team keeps the process moving.'],
                        ] as $i => $step)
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
