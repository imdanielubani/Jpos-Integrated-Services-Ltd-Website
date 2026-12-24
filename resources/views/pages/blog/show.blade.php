<x-layouts.app :seo="$seo" :page="$post->title">
    @if ($previewing ?? false)
        <p class="fixed inset-x-0 bottom-0 z-50 bg-brass px-4 py-3 text-center text-sm font-medium text-ink" role="status">Preview of the saved article. Visitors only see it once it is published and its date has arrived.</p>
    @endif
    <article>
        <x-sections.page-header :eyebrow="$post->category.' · '.$post->reading_minutes.' min read'"
            :title="$post->title" :intro="$post->excerpt" :image="$post->image"
            :breadcrumbs="[['label' => 'Insights', 'url' => route('blog.index')], ['label' => $post->category, 'url' => null]]">
            <p class="mt-10 text-sm text-cream/75 lg:mt-14" data-reveal>By the {{ config('jpos.short_name') }} team · <time datetime="{{ $post->published_at }}">{{ \Carbon\CarbonImmutable::parse($post->published_at)->format('j F Y') }}</time></p>
        </x-sections.page-header>

        <div class="bg-cream py-16 lg:py-24">
            <div class="container-site">
                <div class="prose-jpos mx-auto max-w-2xl">
                    @foreach ($post->body as $block)
                        @if (isset($block['h2']))
                            <h2>{{ $block['h2'] }}</h2>
                        @elseif (isset($block['list']))
                            <ul>@foreach ($block['list'] as $item)<li>{{ $item }}</li>@endforeach</ul>
                        @else
                            <p>{{ $block['p'] }}</p>
                        @endif
                    @endforeach
                </div>

                <aside class="mx-auto mt-16 max-w-2xl rounded-md bg-white p-8 ring-1 ring-border" aria-label="Talk to us">
                    <p class="font-display text-heading">Questions about this guide?</p>
                    <p class="mt-2 text-ink/75">Our team is a message away.</p>
                    <a href="{{ \App\Support\WhatsApp::link($post->title) }}" target="_blank" rel="noopener" class="btn-ink mt-6"><x-ui.icon name="whatsapp" :size="18" /> WhatsApp us<span class="sr-only"> (opens in a new tab)</span></a>
                </aside>
            </div>
        </div>

        @if ($related->isNotEmpty())
            <section class="border-t border-border bg-cream py-20" aria-labelledby="more-title">
                <div class="container-site">
                    <h2 id="more-title" class="text-title">More insights</h2>
                    <div class="mt-10 grid gap-x-6 gap-y-14 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($related as $other)<x-cards.post :post="$other" />@endforeach
                    </div>
                </div>
            </section>
        @endif
    </article>
</x-layouts.app>
