@php($head = \App\Content\PageContent::section('real-estate.listings', 'header'))
@php($chip = fn (bool $active) => ['filter-chip', 'is-active' => $active])

<x-layouts.app :seo="$seo" page="Property listings">
    <x-sections.page-header :image="$head['image']['src']"
        :eyebrow="$head['eyebrow']"
        :title="$head['title']"
        :intro="$head['intro']"
        :breadcrumbs="[['label' => 'Real estate', 'url' => route('real-estate.index')], ['label' => 'Listings', 'url' => null]]" />

    <section class="bg-cream pt-12 pb-24 lg:pb-32" aria-labelledby="results-title">
        <div class="container-site">
            <div class="flex flex-col gap-4 border-b border-border pb-6">
                <nav aria-label="Filter by listing type">
                    <ul class="flex flex-wrap gap-2">
                        <li><a href="{{ route('real-estate.listings', array_filter(['location' => $filter->location])) }}" @class($chip($filter->type === null))>All types</a></li>
                        @foreach (\App\Content\PropertyRepository::TYPES as $key => $label)
                            <li><a href="{{ route('real-estate.listings', array_filter(['type' => $key, 'location' => $filter->location])) }}" @class($chip($filter->type === $key)) @if ($filter->type === $key) aria-current="true" @endif>{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </nav>
                <nav aria-label="Filter by location">
                    <ul class="flex flex-wrap gap-2">
                        <li><a href="{{ route('real-estate.listings', array_filter(['type' => $filter->type])) }}" @class($chip($filter->location === null))>All locations</a></li>
                        @foreach (config('jpos.locations') as $key => $city)
                            <li><a href="{{ route('real-estate.listings', array_filter(['type' => $filter->type, 'location' => $key])) }}" @class($chip($filter->location === $key)) @if ($filter->location === $key) aria-current="true" @endif>{{ $city }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            </div>

            <h2 id="results-title" class="mt-8 text-heading" aria-live="polite">
                {{ $properties->count() }} {{ \Illuminate\Support\Str::plural('listing', $properties->count()) }}
                @if ($filter->type)<span class="text-ink/70">· {{ \App\Content\PropertyRepository::TYPES[$filter->type] }}</span>@endif
                @if ($filter->location)<span class="text-ink/70">· {{ config('jpos.locations')[$filter->location] }}</span>@endif
            </h2>

            @if ($properties->isNotEmpty())
                <div class="mt-10 grid gap-x-6 gap-y-14 sm:grid-cols-2 lg:grid-cols-3" data-stagger="0.12">
                    @foreach ($properties as $property)
                        <x-cards.property :property="$property" data-reveal-item />
                    @endforeach
                </div>
            @else
                <div class="mt-10 grid items-center gap-8 rounded-md bg-white p-8 ring-1 ring-border lg:grid-cols-12 lg:p-12">
                    <div class="lg:col-span-7">
                        <p class="eyebrow text-brass-dark">{{ $total === 0 ? 'Listings coming soon' : 'No match yet' }}</p>
                        <p class="mt-3 font-display text-title">
                            {{ $total === 0 ? 'Our first listings are being prepared.' : 'Nothing listed matches this search right now.' }}
                        </p>
                        <p class="mt-4 text-ink/75">Many properties are offered privately before they are listed. Tell us what you are looking for and our property team will contact you with options.</p>
                    </div>
                    <div class="flex flex-wrap gap-3 lg:col-span-5 lg:justify-end">
                        <a href="{{ \App\Support\WhatsApp::link('Property listings', 'Hello Jpos Integrated, I am looking for a property. Here is what I need:') }}" target="_blank" rel="noopener" class="btn-ink">
                            <x-ui.icon name="whatsapp" :size="18" /> Tell us on WhatsApp<span class="sr-only"> (opens in a new tab)</span>
                        </a>
                        <a href="{{ route('contact', ['topic' => 'property']) }}" class="btn-outline">Send an enquiry</a>
                    </div>
                </div>
            @endif

            <div class="mt-20 flex flex-col gap-6 rounded-md bg-ink p-8 text-cream sm:flex-row sm:items-center sm:justify-between lg:p-12" data-surface="dark">
                <div>
                    <p class="eyebrow text-brass">Property owners</p>
                    <p class="mt-3 font-display text-title">Selling or letting? List it with Jpos.</p>
                </div>
                <a href="{{ route('real-estate.list') }}" class="header-cta inline-flex shrink-0"><span>List your property</span><span class="header-cta-tile" aria-hidden="true"><x-ui.icon name="arrow-right" :size="16" /></span></a>
            </div>
        </div>
    </section>
</x-layouts.app>
