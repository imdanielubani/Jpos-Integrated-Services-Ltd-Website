@php
    $hero = \App\Support\ResponsiveImage::make($text['image']['src']);
    $video = $text['video'] === '' ? null : (preg_match('#^https?://#', $text['video']) ? $text['video'] : asset($text['video']));
@endphp

@push('preload')
    <link rel="preload" as="image" href="{{ $hero->url(1280) }}" imagesrcset="{{ $hero->srcset() }}" imagesizes="100vw" fetchpriority="high">
@endpush

<section class="relative isolate bg-cream px-2 pt-2 text-cream sm:px-3 sm:pt-3" data-hero data-surface="dark" aria-labelledby="hero-title">
    <div class="relative isolate flex min-h-[calc(88svh-0.5rem)] flex-col justify-end overflow-hidden rounded-frame lg:min-h-[calc(100svh-0.75rem)]">
        <div class="absolute inset-0 -z-10 bg-ink" data-hero-media>
            <x-ui.picture :src="$text['image']['src']"
                          :alt="$text['image']['alt']"
                          sizes="100vw" loading="eager" fetchpriority="high"
                          class="h-full w-full scale-105 object-cover object-[60%_center]" />
            {{-- Background video, chosen in Content → Pages; starts after the poster image has loaded. --}}
            @if ($video)
            <video x-data="heroVideo" x-ref="video" class="hero-video absolute inset-0 h-full w-full object-cover"
                   muted loop playsinline preload="none" aria-hidden="true" tabindex="-1"
                   poster="{{ $hero->url(1280) }}">
                <source src="{{ $video }}" type="{{ str_ends_with(strtolower($video), '.webm') ? 'video/webm' : 'video/mp4' }}">
            </video>
            @endif
            <div class="absolute inset-0 bg-linear-to-t from-ink via-ink/55 to-ink/25"></div>
            <div class="absolute inset-0 bg-linear-to-r from-ink/70 via-ink/10 to-transparent"></div>
        </div>

        @if ($video)
        <button type="button" x-data="heroVideoToggle" x-show="available" x-cloak x-on:click="toggle()"
                class="absolute right-4 bottom-4 z-10 flex size-11 items-center justify-center rounded-full bg-ink/60 text-cream backdrop-blur transition-colors hover:bg-ink lg:right-8 lg:bottom-24"
                :aria-label="playing ? 'Pause background video' : 'Play background video'">
            <x-ui.icon name="pause" :size="16" x-show="playing" />
            <x-ui.icon name="play" :size="16" x-show="!playing" />
        </button>
        @endif

        <div class="container-site pt-40 pb-10 lg:pb-32">
            <div class="grid-site items-end gap-y-8">
                <div class="col-span-full lg:col-span-8">
                    <p class="eyebrow mb-6 text-brass" data-hero-item>
                        {{ $text['eyebrow'] }}
                    </p>
                    <h1 id="hero-title" class="text-hero font-medium text-cream" data-hero-title>
                        <span class="text-cream/60">{{ $text['title_lead'] }}</span>
                        {{ $text['title'] }}
                    </h1>
                </div>
                <div class="col-span-full lg:col-span-4 lg:pb-2">
                    <p class="max-w-md text-lead text-cream/80" data-hero-item>
                        {{ $text['intro'] }}
                    </p>
                    <div class="mt-7 flex flex-wrap gap-3" data-hero-item>
                        <a href="{{ route('apartments.index') }}" class="btn-brass">{{ $text['primary_button'] }} <x-ui.icon name="arrow-right" :size="16" /></a>
                        <a href="{{ \App\Support\WhatsApp::link('Home', 'Hello Jpos, I would like to book an apartment.') }}" target="_blank" rel="noopener" class="btn-outline-light"><x-ui.icon name="whatsapp" :size="16" /> {{ $text['whatsapp_button'] }}<span class="sr-only"> (opens in a new tab)</span></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>
