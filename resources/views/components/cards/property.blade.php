@props([
    'property',
    'sizes' => '(min-width: 1024px) 30vw, (min-width: 640px) 50vw, 100vw',
])

@php
    $url = route('real-estate.show', $property->slug);
    $type = \App\Content\PropertyRepository::TYPES[$property->type] ?? $property->type;
@endphp

<article {{ $attributes->class(['group relative flex flex-col']) }}>
    <a href="{{ $url }}" class="relative block overflow-hidden rounded-sm bg-ink" tabindex="-1" aria-hidden="true">
        <div class="media-zoom aspect-[4/3]">
            <x-ui.picture :src="$property->photos[0]['src']" :alt="$property->photos[0]['alt']" :sizes="$sizes" class="h-full w-full object-cover" />
        </div>
        <span class="absolute top-4 left-4 rounded-xs bg-cream px-2.5 py-1 text-[0.6875rem] font-semibold tracking-wider text-ink uppercase">{{ $type }}</span>
    </a>
    <div class="flex flex-1 flex-col pt-5">
        <p class="eyebrow flex items-center gap-2 text-brass-dark">
            <x-ui.icon name="map-pin" :size="14" /> {{ $property->area ? "{$property->area}, {$property->city}" : $property->city }}
        </p>
        <h3 class="mt-2 text-heading"><a href="{{ $url }}" class="link-underline">{{ $property->title }}</a></h3>
        <div class="mt-5 flex flex-wrap items-end justify-between gap-x-4 gap-y-2 border-t border-border pt-4">
            <p class="font-display text-xl font-medium text-ink">
                {{ $property->price ? \App\Support\Money::naira($property->price) : 'Price on request' }}
            </p>
            <a href="{{ $url }}" class="inline-flex min-h-11 items-center gap-1.5 text-sm font-semibold whitespace-nowrap text-brass-dark">
                View property <x-ui.icon name="arrow-right" :size="16" class="transition-transform duration-500 group-hover:translate-x-1" />
                <span class="sr-only">: {{ $property->title }}</span>
            </a>
        </div>
    </div>
</article>
