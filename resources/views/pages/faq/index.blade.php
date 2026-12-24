<x-layouts.app :seo="$seo" page="FAQ">
    <x-sections.page-header :image="\App\Content\Banners::headerImage('faq_header', 'apartments/dining-nook')" eyebrow="FAQ" title="Frequently asked questions."
        intro="Quick answers about staying with us, trading with our spirits division and working with us on property."
        :breadcrumbs="[['label' => 'FAQ', 'url' => null]]" />

    <section class="bg-cream py-16 lg:py-24">
        <div class="container-site grid gap-12 lg:grid-cols-12 lg:gap-10">
            <nav class="lg:col-span-3" aria-label="FAQ topics">
                <ul class="flex flex-wrap gap-2 lg:sticky lg:top-28 lg:flex-col lg:gap-1">
                    @foreach ($groups->keys() as $topic)
                        <li><a href="#{{ \Illuminate\Support\Str::slug($topic) }}" class="filter-chip lg:w-full lg:justify-start lg:rounded-sm lg:border-0 lg:bg-transparent lg:px-0 lg:hover:text-brass-dark">{{ $topic }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <div class="space-y-16 lg:col-span-8 lg:col-start-5">
                @foreach ($groups as $topic => $items)
                    <section id="{{ \Illuminate\Support\Str::slug($topic) }}" class="scroll-mt-28" aria-labelledby="{{ \Illuminate\Support\Str::slug($topic) }}-title">
                        <h2 id="{{ \Illuminate\Support\Str::slug($topic) }}-title" class="text-title">{{ $topic }}</h2>
                        <div class="mt-6 divide-y divide-border border-y border-border">
                            @foreach ($items as $faq)
                                <details class="group">
                                    <summary class="flex min-h-16 cursor-pointer list-none items-center justify-between gap-6 py-5 font-display text-xl [&::-webkit-details-marker]:hidden">
                                        {{ $faq->question }}
                                        <span class="flex size-9 shrink-0 items-center justify-center rounded-full ring-1 ring-border transition-transform duration-300 group-open:rotate-45" aria-hidden="true"><x-ui.icon name="plus" :size="16" /></span>
                                    </summary>
                                    <p class="max-w-2xl pb-6 text-ink/80">{{ $faq->answer }}</p>
                                </details>
                            @endforeach
                        </div>
                    </section>
                @endforeach

                <div class="rounded-md bg-ink p-8 text-cream lg:p-10" data-surface="dark">
                    <p class="font-display text-title">Still have a question?</p>
                    <p class="mt-3 text-cream/75">Our team is happy to help on WhatsApp or by phone.</p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ \App\Support\WhatsApp::link('FAQ') }}" target="_blank" rel="noopener" class="btn-brass"><x-ui.icon name="whatsapp" :size="18" /> WhatsApp us<span class="sr-only"> (opens in a new tab)</span></a>
                        <a href="{{ route('contact') }}" class="btn-outline-light">Contact page</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
