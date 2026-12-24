<x-layouts.app :seo="$seo" :page="$post->title">
    <article>
        <header class="bg-cream pt-28 lg:pt-36">
            <div class="container-site">
                <x-ui.breadcrumbs class="mb-8" :items="[['label' => 'Journal', 'url' => route('blog.index')], ['label' => $post->category, 'url' => null]]" />
                <div class="max-w-4xl">
                    <p class="eyebrow text-brass-dark">{{ $post->category }} <span aria-hidden="true">·</span> {{ $post->reading_minutes }} min read</p>
                    <h1 class="mt-4 text-display">{{ $post->title }}</h1>
                    <p class="mt-6 text-lead text-ink/75">{{ $post->excerpt }}</p>
                    <p class="mt-6 text-sm text-ink/70">By the {{ config('jpos.short_name') }} team · <time datetime="{{ $post->published_at }}">{{ \Carbon\CarbonImmutable::parse($post->published_at)->format('j F Y') }}</time></p>
                </div>
                <figure class="mt-12 overflow-hidden rounded-md">
                    <x-ui.picture :src="$post->image" :alt="$post->image_alt" sizes="100vw" loading="eager" fetchpriority="high" class="aspect-[21/9] w-full object-cover" />
                </figure>
            </div>
        </header>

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
                    <h2 id="more-title" class="text-title">More from the journal</h2>
                    <div class="mt-10 grid gap-x-6 gap-y-14 sm:grid-cols-2">
                        @foreach ($related as $other)<x-cards.post :post="$other" />@endforeach
                    </div>
                </div>
            </section>
        @endif
    </article>
</x-layouts.app>
