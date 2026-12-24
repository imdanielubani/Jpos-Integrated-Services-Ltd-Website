<section id="divisions" class="section-y scroll-mt-20 bg-cream" aria-labelledby="divisions-title">
    <div class="container-site">
        <div class="grid-site mb-12 items-end gap-y-6 lg:mb-16">
            <div class="col-span-full lg:col-span-7">
                <p class="eyebrow mb-5 text-brass-dark" data-reveal>{{ $text['eyebrow'] }}</p>
                <h2 id="divisions-title" class="text-display" data-reveal="lines">{{ $text['title'] }}</h2>
            </div>
            <p class="col-span-full text-lead text-ink/75 lg:col-span-4 lg:col-start-9" data-reveal>
                {{ $text['intro'] }}
            </p>
        </div>

        <div class="grid gap-4 lg:grid-cols-12 lg:grid-rows-2 lg:gap-5" data-stagger="0.14">
            {{-- Serviced apartments --}}
            <a href="{{ route('apartments.index') }}"
               class="group relative isolate flex min-h-[28rem] flex-col justify-end overflow-hidden rounded-sm bg-ink text-cream lg:col-span-7 lg:row-span-2 lg:min-h-[44rem]"
               data-reveal-item>
                <div class="media-zoom absolute inset-0 -z-10">
                    <x-ui.picture :src="$text['apartments_image']['src']"
                                  :alt="$text['apartments_image']['alt']"
                                  sizes="(min-width: 1024px) 58vw, 100vw" class="h-full w-full object-cover" />
                </div>
                <div class="absolute inset-0 -z-10 bg-linear-to-t from-ink/90 via-ink/30 to-transparent"></div>
                <div class="p-7 lg:p-10">
                    <p class="eyebrow mb-4 text-brass">{{ $text['apartments_label'] }}</p>
                    <h3 class="max-w-md text-title text-cream">{{ $text['apartments_title'] }}</h3>
                    <p class="mt-4 max-w-md text-cream/80">{{ $text['apartments_text'] }}</p>
                    <span class="mt-7 inline-flex items-center gap-3 text-sm font-semibold text-brass">
                        {{ $text['apartments_link'] }}
                        <span class="flex size-10 items-center justify-center rounded-full border border-brass/50 transition-all duration-500 group-hover:border-brass group-hover:bg-brass group-hover:text-ink">
                            <x-ui.icon name="arrow-right" :size="16" />
                        </span>
                    </span>
                </div>
            </a>

            {{-- Premium spirits --}}
            <a href="{{ route('spirits.index') }}"
               class="group grain relative isolate flex min-h-[22rem] flex-col justify-between overflow-hidden rounded-sm bg-cask p-7 text-cream lg:col-span-5 lg:p-10"
               data-reveal-item>
                <div class="media-zoom absolute inset-0 -z-10" aria-hidden="true">
                    <x-ui.picture :src="$text['spirits_image']['src']" alt="" sizes="(min-width: 1024px) 42vw, 100vw" class="h-full w-full object-cover object-[60%_center]" />
                    <div class="absolute inset-0 bg-linear-to-t from-cask via-cask/65 to-cask/45"></div>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <p class="eyebrow whitespace-nowrap text-brass">{{ $text['spirits_label'] }}</p>
                    <span class="shrink-0 rounded-full border border-brass/40 bg-cask/60 px-3 py-1 text-[0.6875rem] font-semibold tracking-wider whitespace-nowrap text-brass uppercase backdrop-blur-sm">{{ $text['spirits_badge'] }}</span>
                </div>
                <div>
                    <h3 class="max-w-sm text-title text-cream">{{ $text['spirits_title'] }}</h3>
                    <p class="mt-4 max-w-sm text-cream/80">{{ $text['spirits_text'] }}</p>
                    <span class="mt-7 inline-flex items-center gap-3 text-sm font-semibold text-brass">
                        {{ $text['spirits_link'] }}
                        <span class="flex size-10 items-center justify-center rounded-full border border-brass/50 transition-all duration-500 group-hover:border-brass group-hover:bg-brass group-hover:text-cask">
                            <x-ui.icon name="arrow-right" :size="16" />
                        </span>
                    </span>
                </div>
            </a>

            {{-- Real estate --}}
            <a href="{{ route('real-estate.index') }}"
               class="group relative isolate flex min-h-[22rem] flex-col justify-between overflow-hidden rounded-sm bg-ink p-7 text-cream lg:col-span-5 lg:p-10"
               data-reveal-item>
                <div class="media-zoom absolute inset-0 -z-10" aria-hidden="true">
                    <x-ui.picture :src="$text['property_image']['src']" alt="" sizes="(min-width: 1024px) 42vw, 100vw" class="h-full w-full object-cover" />
                    <div class="absolute inset-0 bg-linear-to-t from-ink via-ink/65 to-ink/45"></div>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <p class="eyebrow whitespace-nowrap text-brass">{{ $text['property_label'] }}</p>
                    <span class="shrink-0 rounded-full border border-brass/40 bg-ink/60 px-3 py-1 text-[0.6875rem] font-semibold tracking-wider whitespace-nowrap text-brass uppercase backdrop-blur-sm">{{ $text['property_badge'] }}</span>
                </div>
                <div>
                    <h3 class="max-w-sm text-title text-cream">{{ $text['property_title'] }}</h3>
                    <p class="mt-4 max-w-sm text-cream/80">{{ $text['property_text'] }}</p>
                    <span class="mt-7 inline-flex items-center gap-3 text-sm font-semibold text-brass">
                        {{ $text['property_link'] }}
                        <span class="flex size-10 items-center justify-center rounded-full border border-brass/50 transition-all duration-500 group-hover:border-brass group-hover:bg-brass group-hover:text-ink">
                            <x-ui.icon name="arrow-right" :size="16" />
                        </span>
                    </span>
                </div>
            </a>
        </div>
    </div>
</section>
