<x-layouts.app :seo="$seo" page="Insights">
    <x-sections.page-header :image="\App\Content\Banners::headerImage('insights_header', 'apartments/band-skylight-wide')" eyebrow="Insights" title="Notes on staying, pouring and building well."
        intro="Practical guides from the Jpos team on serviced living, the hospitality trade and property."
        :breadcrumbs="[['label' => 'Insights', 'url' => null]]" />

    <section class="bg-cream py-16 lg:py-24" aria-label="Articles">
        <div class="container-site">
            <h2 class="sr-only">Latest articles</h2>
            @if ($posts->isNotEmpty())
                <x-cards.post :post="$posts->first()" large />
                @if ($posts->count() > 1)
                    <div class="mt-10 grid gap-x-6 gap-y-12 border-t border-border pt-10 sm:grid-cols-2 sm:gap-y-14 lg:mt-20 lg:grid-cols-3 lg:pt-14" data-stagger="0.1">
                        @foreach ($posts->skip(1) as $post)
                            <x-cards.post :post="$post" data-reveal-item />
                        @endforeach
                    </div>
                @endif
            @else
                <p class="text-lead text-ink/75">New articles are on the way.</p>
            @endif
        </div>
    </section>
</x-layouts.app>
