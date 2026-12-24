<x-layouts.app :seo="$seo" page="Apartments">
    <x-sections.page-header
        eyebrow="Jpos Apartments"
        title="Serviced apartments for short lets and long stays."
        intro="Fully furnished homes with 24/7 power backup, free WiFi and Netflix, hosted by a team that answers."
        image="apartments/hero-grey-lounge-wide"
        :breadcrumbs="[['label' => 'Apartments', 'url' => null]]" />

    <section class="bg-cream pb-24 lg:pb-32" aria-labelledby="results-title">
        <div class="container-site">
            {{-- Search --}}
            <div class="relative z-10 -mt-8 lg:-mt-10">
                <x-forms.stay-search :search="$search" />
            </div>

            @if ($search->errors->isNotEmpty())
                <div class="mt-6 flex items-start gap-3 rounded-sm border-l-2 border-brass-dark bg-white px-5 py-4 text-sm text-ink" role="alert">
                    <x-ui.icon name="alert" :size="18" class="mt-0.5 shrink-0 text-brass-dark" />
                    <div>
                        <p class="font-semibold">Some of your search could not be used.</p>
                        <ul class="mt-1 text-ink/80">
                            @foreach ($search->errors->all() as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            {{-- Quick filters --}}
            <div class="mt-10 flex flex-col gap-6 border-b border-border pb-6 lg:flex-row lg:items-end lg:justify-between">
                <div class="flex flex-col gap-4">
                    <nav aria-label="Filter by location">
                        <ul class="flex flex-wrap gap-2">
                            <li>
                                <a href="{{ route('apartments.index', $search->with(['location' => null])) }}"
                                   @class(['filter-chip', 'is-active' => $search->location === null])
                                   @if ($search->location === null) aria-current="true" @endif>All locations</a>
                            </li>
                            @foreach (config('jpos.locations') as $key => $city)
                                <li>
                                    <a href="{{ route('apartments.index', $search->with(['location' => $key])) }}"
                                       @class(['filter-chip', 'is-active' => $search->location === $key])
                                       @if ($search->location === $key) aria-current="true" @endif>{{ $city }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </nav>
                    <nav aria-label="Filter by bedrooms">
                        <ul class="flex flex-wrap gap-2">
                            @foreach ([null => 'Any size', 1 => '1+ bedroom', 2 => '2+ bedrooms', 3 => '3+ bedrooms'] as $count => $label)
                                @php($value = $count === '' ? null : $count)
                                <li>
                                    <a href="{{ route('apartments.index', $search->with(['bedrooms' => $value])) }}"
                                       @class(['filter-chip', 'is-active' => $search->bedrooms === $value])
                                       @if ($search->bedrooms === $value) aria-current="true" @endif>{{ $label }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </nav>
                </div>

                <form method="GET" action="{{ route('apartments.index') }}" class="flex items-center gap-3" x-data>
                    @foreach ($search->with(['sort' => null]) as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach
                    <label for="sort" class="text-sm text-ink/75">Sort by</label>
                    <select id="sort" name="sort" class="field min-h-11 w-auto pr-10 text-sm" x-on:change="$el.form.submit()">
                        @foreach (\App\Content\ApartmentSearch::SORTS as $key => $label)
                            <option value="{{ $key }}" @selected(($search->sort ?? 'recommended') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <noscript><button type="submit" class="btn-outline min-h-11">Apply</button></noscript>
                </form>
            </div>

            <div class="mt-8 flex flex-wrap items-baseline justify-between gap-3">
                <h2 id="results-title" class="text-heading" aria-live="polite">
                    {{ $apartments->count() }} {{ \Illuminate\Support\Str::plural('apartment', $apartments->count()) }}
                    @if ($search->location) in {{ config('jpos.locations')[$search->location] }} @endif
                    @if ($search->nights()) <span class="text-ink/70">for {{ $search->nights() }} {{ \Illuminate\Support\Str::plural('night', $search->nights()) }}</span> @endif
                </h2>
                @if ($search->isFiltered() || $search->sort)
                    <a href="{{ route('apartments.index') }}" class="link-underline inline-flex min-h-11 items-center text-sm font-semibold text-brass-dark">Clear search</a>
                @endif
            </div>

            @if ($apartments->isNotEmpty())
                <div class="mt-10 grid gap-x-6 gap-y-14 sm:grid-cols-2 lg:grid-cols-3" data-stagger="0.12">
                    @foreach ($apartments as $apartment)
                        <x-cards.apartment :apartment="$apartment" :query="$search->toQuery()" data-reveal-item />
                    @endforeach
                </div>
            @else
                <div class="mt-10 grid items-center gap-8 rounded-md bg-white p-8 ring-1 ring-border lg:grid-cols-12 lg:p-12">
                    <div class="lg:col-span-7">
                        <p class="eyebrow text-brass-dark">No match yet</p>
                        <p class="mt-3 font-display text-title">
                            @if ($search->location && $total > 0)
                                We have no apartments listed in {{ config('jpos.locations')[$search->location] }} for this search right now.
                            @else
                                No apartment matches every part of your search.
                            @endif
                        </p>
                        <p class="mt-4 text-ink/75">Tell us your dates and group size and our hosting team will tell you what is available, including homes not yet listed here.</p>
                    </div>
                    <div class="flex flex-wrap gap-3 lg:col-span-5 lg:justify-end">
                        <a href="{{ \App\Support\WhatsApp::link('Apartments search') }}" target="_blank" rel="noopener" class="btn-ink">
                            <x-ui.icon name="whatsapp" :size="18" /> Ask on WhatsApp<span class="sr-only"> (opens in a new tab)</span>
                        </a>
                        <a href="{{ route('apartments.index') }}" class="btn-outline">See all apartments</a>
                    </div>
                </div>
            @endif

            {{-- Why book direct --}}
            <div class="mt-24 grid gap-px overflow-hidden rounded-md bg-border sm:grid-cols-2 lg:grid-cols-4" data-stagger="0.08">
                @foreach ([
                    ['icon' => 'bolt', 'title' => '24/7 power backup', 'text' => 'Stay connected and comfortable through every outage.'],
                    ['icon' => 'wifi', 'title' => 'Free WiFi', 'text' => 'Included in every apartment.'],
                    ['icon' => 'tv', 'title' => 'Netflix ready', 'text' => 'Settle in with your favourite shows.'],
                    ['icon' => 'key', 'title' => 'Book direct', 'text' => config('jpos.apartments.direct_booking_incentive')],
                ] as $perk)
                    <div class="bg-white p-6 lg:p-8" data-reveal-item>
                        <x-ui.icon :name="$perk['icon']" :size="22" class="text-brass-dark" />
                        <p class="mt-4 font-display text-xl">{{ $perk['title'] }}</p>
                        <p class="mt-1.5 text-sm text-ink/75">{{ $perk['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
