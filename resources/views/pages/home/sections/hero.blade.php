@php($hero = \App\Support\ResponsiveImage::make('apartments/hero-grey-lounge-wide'))

@push('preload')
    <link rel="preload" as="image" href="{{ $hero->url(1280) }}" imagesrcset="{{ $hero->srcset() }}" imagesizes="100vw" fetchpriority="high">
@endpush

<section class="relative isolate bg-cream px-2 pt-2 text-cream sm:px-3 sm:pt-3" data-hero data-surface="dark" aria-labelledby="hero-title">
    <div class="relative isolate flex min-h-[calc(88svh-0.5rem)] flex-col justify-end overflow-hidden rounded-frame lg:min-h-[calc(100svh-0.75rem)]">
        <div class="absolute inset-0 -z-10 bg-ink" data-hero-media>
            <x-ui.picture src="apartments/hero-grey-lounge-wide"
                          alt="Living room in a Jpos serviced apartment in Abuja, with a modular grey sofa, sculpted wall panels and warm cove lighting"
                          sizes="100vw" loading="eager" fetchpriority="high"
                          class="h-full w-full scale-105 object-cover object-[60%_center]" />
            {{-- Walkthrough of a Jpos apartment; starts after the poster image has loaded. --}}
            <video x-data="heroVideo" x-ref="video" class="hero-video absolute inset-0 h-full w-full object-cover"
                   muted loop playsinline preload="none" aria-hidden="true" tabindex="-1"
                   poster="{{ $hero->url(1280) }}">
                <source src="{{ asset('videos/jpos-apartment-walkthrough.mp4') }}" type="video/mp4">
            </video>
            <div class="absolute inset-0 bg-linear-to-t from-ink via-ink/55 to-ink/25"></div>
            <div class="absolute inset-0 bg-linear-to-r from-ink/70 via-ink/10 to-transparent"></div>
        </div>

        <button type="button" x-data="heroVideoToggle" x-show="available" x-cloak x-on:click="toggle()"
                class="absolute right-4 bottom-4 z-10 flex size-11 items-center justify-center rounded-full bg-ink/60 text-cream backdrop-blur transition-colors hover:bg-ink lg:right-8 lg:bottom-24"
                :aria-label="playing ? 'Pause background video' : 'Play background video'">
            <x-ui.icon name="pause" :size="16" x-show="playing" />
            <x-ui.icon name="play" :size="16" x-show="!playing" />
        </button>

        <div class="container-site pt-40 pb-10 lg:pb-32">
            <div class="grid-site items-end gap-y-8">
                <div class="col-span-full lg:col-span-8">
                    <p class="eyebrow mb-6 text-brass" data-hero-item>
                        Jpos Apartments · Abuja · Lagos · Benin City
                    </p>
                    <h1 id="hero-title" class="text-hero font-medium text-cream" data-hero-title>
                        <span class="text-cream/60">Serviced apartments,</span>
                        curated for the way you stay.
                    </h1>
                </div>
                <div class="col-span-full lg:col-span-4 lg:pb-2">
                    <p class="max-w-md text-lead text-cream/80" data-hero-item>
                        Fully furnished homes with 24/7 power, fast WiFi and a hosting team that answers. Stay for a weekend, a month or longer.
                    </p>
                    <div class="mt-7 flex flex-wrap gap-3" data-hero-item>
                        <a href="#stay-search" class="btn-brass">Find your stay <x-ui.icon name="arrow-right" :size="16" /></a>
                        <a href="#divisions" class="btn-outline-light">Explore Jpos Integrated</a>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- Search panel overlaps the bottom edge of the hero on large screens --}}
    <div id="stay-search" class="relative z-10 scroll-mt-28 pt-6 pb-4 lg:-mt-16 lg:pt-0">
        <div class="container-site" data-hero-item>
            <x-forms.stay-search />
        </div>
    </div>
</section>
