@php($head = \App\Content\PageContent::section('blog.index', 'header'))
<x-layouts.app :seo="$seo" page="Insights">
    <x-sections.page-header :image="\App\Content\Banners::headerImage('insights_header', $head['image']['src'])" :eyebrow="$head['eyebrow']" :title="$head['title']"
        :intro="$head['intro']"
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
                <p class="text-lead text-ink/75">{{ $head['empty'] }}</p>
            @endif
        </div>
    </section>
</x-layouts.app>
