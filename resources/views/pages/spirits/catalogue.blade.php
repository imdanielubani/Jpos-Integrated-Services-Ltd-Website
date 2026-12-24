<x-layouts.app :seo="$seo" page="Spirits catalogue">
    <x-sections.page-header image="spirits/band-teeling-bar"
        eyebrow="Premium Spirits · Catalogue"
        title="The trade portfolio."
        intro="Every brand we supply, with its style and origin. Pricing and pack sizes are shared with trade buyers on request."
        :breadcrumbs="[['label' => 'Spirits', 'url' => route('spirits.index')], ['label' => 'Catalogue', 'url' => null]]" />

    <section class="bg-cream px-2 pt-2 sm:px-3 sm:pt-3" aria-labelledby="catalogue-title">
        <div class="grain relative isolate overflow-hidden rounded-frame bg-cask text-cream" data-surface="dark">
            <div class="spirits-glow pointer-events-none absolute inset-0 -z-10" aria-hidden="true"></div>
            <div class="container-site py-14 lg:py-20">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                    <h2 id="catalogue-title" class="text-heading" aria-live="polite">{{ $brands->count() }} {{ \Illuminate\Support\Str::plural('expression', $brands->count()) }}@if ($category) <span class="text-cream/70">in {{ $category }}</span>@endif</h2>
                    <nav aria-label="Filter by category">
                        <ul class="flex flex-wrap gap-2">
                            <li><a href="{{ route('spirits.brands') }}" @class(['inline-flex min-h-11 items-center rounded-full px-4 text-sm ring-1 transition-colors', 'bg-brass text-ink ring-brass' => ! $category, 'text-cream/85 ring-cream/15 hover:bg-cream/10' => $category]) @if (! $category) aria-current="true" @endif>All</a></li>
                            @foreach ($categories as $item)
                                <li><a href="{{ route('spirits.brands', ['category' => $item]) }}" @class(['inline-flex min-h-11 items-center rounded-full px-4 text-sm ring-1 transition-colors', 'bg-brass text-ink ring-brass' => $category === $item, 'text-cream/85 ring-cream/15 hover:bg-cream/10' => $category !== $item]) @if ($category === $item) aria-current="true" @endif>{{ $item }}</a></li>
                            @endforeach
                        </ul>
                    </nav>
                </div>

                <ol class="mt-12 grid grid-cols-2 gap-x-3 gap-y-12 sm:grid-cols-3 lg:grid-cols-4 lg:gap-x-5" data-stagger="0.05">
                    @foreach ($brands as $brand)
                        <li data-reveal-item><x-cards.bottle :brand="$brand" detail sizes="(min-width: 1024px) 22vw, (min-width: 640px) 30vw, 45vw" /></li>
                    @endforeach
                </ol>

                <div class="mt-20 border-t border-cream/10 pt-14">
                    <h2 class="text-title">Order for your business</h2>
                    <div class="mt-10">@include('pages.spirits._ctas')</div>
                    <div class="mt-10">@include('pages.spirits._trade-notice')</div>
                </div>
            </div>
        </div>
    </section>
    <div class="h-3 bg-cream"></div>
</x-layouts.app>
