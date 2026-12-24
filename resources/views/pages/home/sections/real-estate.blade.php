@php
    $types = \App\Content\PropertyRepository::TYPES;
    $services = collect(['sale' => 'sale', 'rent' => 'rent', 'land' => 'land', 'commercial' => 'commercial', 'off-plan' => 'offplan'])
        ->map(fn (string $field, string $type): array => ['type' => $type, 'image' => $text["{$field}_image"]['src'], 'alt' => $text["{$field}_image"]['alt'], 'line' => $text["{$field}_text"]])
        ->values()->all();
@endphp

<section class="section-y bg-cream" aria-labelledby="real-estate-title">
    <div class="container-site">
        <div class="grid-site mb-12 items-end gap-y-6 lg:mb-16">
            <div class="col-span-full lg:col-span-7">
                <p class="eyebrow mb-5 text-brass-dark" data-reveal>{{ $text['eyebrow'] }}</p>
                <h2 id="real-estate-title" class="text-display" data-reveal="lines">{{ $text['title'] }}</h2>
            </div>
            <div class="col-span-full lg:col-span-4 lg:col-start-9" data-reveal>
                <p class="text-lead text-ink/75">{{ $text['intro'] }}</p>
            </div>
        </div>

        @if ($featuredProperties->isNotEmpty())
            <div class="grid gap-x-6 gap-y-14 sm:grid-cols-2 lg:grid-cols-3" data-stagger="0.15">
                @foreach ($featuredProperties as $property)
                    <x-cards.property :property="$property" data-reveal-item />
                @endforeach
            </div>
        @else
            <ul class="scrollbar-none -mx-5 flex snap-x snap-mandatory gap-3 overflow-x-auto scroll-px-5 px-5 pb-1 sm:mx-0 sm:grid sm:grid-cols-2 sm:overflow-visible sm:px-0 sm:pb-0 lg:grid-cols-12 lg:grid-rows-[repeat(2,minmax(17rem,auto))]" data-stagger="0.1" aria-label="Property services">
                @foreach ($services as $service)
                    <li data-reveal-item @class([
                        'w-[80%] shrink-0 snap-start sm:w-auto',
                        'sm:col-span-2 lg:col-span-6 lg:row-span-2' => $loop->first,
                        'lg:col-span-3' => ! $loop->first,
                    ])>
                        <a href="{{ route('real-estate.listings', ['type' => $service['type']]) }}"
                           class="group relative isolate flex h-full min-h-80 flex-col justify-end overflow-hidden rounded-md bg-ink p-6 text-cream lg:p-8">
                            <div class="media-zoom absolute inset-0 -z-10" aria-hidden="true">
                                <x-ui.picture :src="$service['image']" :alt="$service['alt']"
                                              :sizes="$loop->first ? '(min-width: 1024px) 50vw, 100vw' : '(min-width: 1024px) 25vw, (min-width: 640px) 50vw, 100vw'"
                                              class="h-full w-full object-cover" />
                                <div class="absolute inset-0 bg-linear-to-t from-ink via-ink/45 to-ink/5"></div>
                            </div>
                            <span class="absolute top-5 left-6 text-xs font-semibold tracking-wider text-cream/80 lg:left-8">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="absolute top-4 right-4 flex size-11 items-center justify-center rounded-full bg-cream/90 text-ink opacity-0 transition-all duration-500 group-hover:opacity-100">
                                <x-ui.icon name="arrow-up-right" :size="16" />
                            </span>
                            <h3 @class(['text-cream', 'text-title' => $loop->first, 'text-heading' => ! $loop->first])>{{ $types[$service['type']] }}</h3>
                            <p @class(['mt-2 text-sm text-cream/85', 'max-w-sm text-base' => $loop->first])>{{ $service['line'] }}</p>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif

        {{-- List your property --}}
        <div class="mt-3 grid items-center gap-8 rounded-md bg-white p-6 ring-1 ring-border sm:p-8 lg:grid-cols-12 lg:p-10" data-reveal>
            <div class="lg:col-span-7">
                <p class="eyebrow text-brass-dark">{{ $text['owners_eyebrow'] }}</p>
                <p class="mt-3 font-display text-title text-ink">{{ $text['owners_title'] }}</p>
            </div>
            <div class="flex flex-wrap gap-3 lg:col-span-5 lg:justify-end">
                <a href="{{ route('real-estate.list') }}" class="btn-ink">{{ $text['owners_button'] }} <x-ui.icon name="arrow-right" :size="16" /></a>
                <a href="{{ route('real-estate.listings') }}" class="btn-outline">{{ $text['owners_browse'] }}</a>
            </div>
        </div>

        @if ($featuredProperties->isEmpty())
            <p class="mt-5 text-xs text-ink/70">{{ $text['photo_note'] }}</p>
        @endif
    </div>
</section>
