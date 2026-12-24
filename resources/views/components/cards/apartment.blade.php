@props([
    'apartment',
    'query' => [],          // search parameters to carry into the detail page
    'sizes' => '(min-width: 1024px) 30vw, (min-width: 640px) 50vw, 100vw',
])

@php($url = route('apartments.show', ['slug' => $apartment->slug, ...$query]))

<article {{ $attributes->class(['group relative flex flex-col']) }}>
    <a href="{{ $url }}" class="relative block overflow-hidden rounded-sm bg-ink" tabindex="-1" aria-hidden="true">
        <div class="media-zoom aspect-[4/5]">
            <x-ui.picture :src="$apartment->photos[0]['src']" :alt="$apartment->photos[0]['alt']" :sizes="$sizes" class="h-full w-full object-cover" />
        </div>
        <span class="absolute right-4 bottom-4 flex size-12 items-center justify-center rounded-full bg-cream text-ink opacity-0 transition-all duration-500 group-hover:translate-y-0 group-hover:opacity-100 lg:translate-y-2">
            <x-ui.icon name="arrow-up-right" :size="18" />
        </span>
    </a>

    <div class="flex flex-1 flex-col pt-5">
        <p class="eyebrow flex items-center gap-2 text-brass-dark">
            <x-ui.icon name="map-pin" :size="14" /> {{ $apartment->area === $apartment->city ? $apartment->city : "{$apartment->area}, {$apartment->city}" }}
        </p>
        <h3 class="mt-2 text-heading">
            <a href="{{ $url }}" class="link-underline">{{ $apartment->name }}</a>
        </h3>
        <ul class="mt-3 flex flex-wrap gap-x-5 gap-y-1 text-sm text-ink/75">
            @if ($apartment->bedrooms)
                <li class="flex items-center gap-1.5"><x-ui.icon name="bed" :size="16" /> {{ $apartment->bedrooms }} {{ \Illuminate\Support\Str::plural('bedroom', $apartment->bedrooms) }}</li>
            @endif
            @if ($apartment->max_guests)
                <li class="flex items-center gap-1.5"><x-ui.icon name="users" :size="16" /> Up to {{ $apartment->max_guests }} guests</li>
            @endif
            <li class="flex items-center gap-1.5"><x-ui.icon name="sparkle" :size="16" /> {{ $apartment->key_amenity }}</li>
        </ul>
        <div class="mt-5 flex flex-wrap items-end justify-between gap-x-4 gap-y-2 border-t border-border pt-4">
            <p class="text-sm whitespace-nowrap text-ink/75">
                @if ($apartment->rates['nightly'])
                    From <span class="font-display text-xl font-medium text-ink">{{ \App\Support\Money::naira($apartment->rates['nightly']) }}</span> / night
                @else
                    <span class="font-display text-lg font-medium text-ink">Rates on request</span>
                @endif
            </p>
            <a href="{{ $url }}" class="inline-flex min-h-11 items-center gap-1.5 text-sm font-semibold whitespace-nowrap text-brass-dark">
                View apartment <x-ui.icon name="arrow-right" :size="16" class="transition-transform duration-500 group-hover:translate-x-1" />
                <span class="sr-only">: {{ $apartment->name }}</span>
            </a>
        </div>
    </div>
</article>
