<section id="divisions" class="section-y scroll-mt-20 bg-cream" aria-labelledby="divisions-title">
    <div class="container-site">
        <div class="grid-site mb-12 items-end gap-y-6 lg:mb-16">
            <div class="col-span-full lg:col-span-7">
                <p class="eyebrow mb-5 text-brass-dark" data-reveal>Three divisions, one standard</p>
                <h2 id="divisions-title" class="text-display" data-reveal="lines">Where you stay, what you serve and where you invest.</h2>
            </div>
            <p class="col-span-full text-lead text-ink/75 lg:col-span-4 lg:col-start-9" data-reveal>
                Jpos Integrated Services brings hospitality, trade supply and property under one name, so the care you find in our apartments carries through everything we do.
            </p>
        </div>

        <div class="grid gap-4 lg:grid-cols-12 lg:grid-rows-2 lg:gap-5" data-stagger="0.14">
            {{-- Serviced apartments --}}
            <a href="{{ route('apartments.index') }}"
               class="group relative isolate flex min-h-[28rem] flex-col justify-end overflow-hidden rounded-sm bg-ink text-cream lg:col-span-7 lg:row-span-2 lg:min-h-[44rem]"
               data-reveal-item>
                <div class="media-zoom absolute inset-0 -z-10">
                    <x-ui.picture src="apartments/living-room-green-lounge"
                                  alt="Full height lounge with a green modular sofa and staircase in a Jpos duplex apartment"
                                  sizes="(min-width: 1024px) 58vw, 100vw" class="h-full w-full object-cover" />
                </div>
                <div class="absolute inset-0 -z-10 bg-linear-to-t from-ink/90 via-ink/30 to-transparent"></div>
                <div class="p-7 lg:p-10">
                    <p class="eyebrow mb-4 text-brass">01 · Serviced Apartments</p>
                    <h3 class="max-w-md text-title text-cream">Short lets and long stays, hosted properly.</h3>
                    <p class="mt-4 max-w-md text-cream/80">Finished homes in Abuja, Lagos and Benin City with dependable power, fast WiFi and a team on hand from arrival to check-out.</p>
                    <span class="mt-7 inline-flex items-center gap-3 text-sm font-semibold text-brass">
                        Explore apartments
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
                    <x-ui.picture src="spirits/band-teeling-bar" alt="" sizes="(min-width: 1024px) 42vw, 100vw" class="h-full w-full object-cover object-[60%_center]" />
                    <div class="absolute inset-0 bg-linear-to-t from-cask via-cask/65 to-cask/5"></div>
                </div>
                <div class="flex items-start justify-between gap-6">
                    <p class="eyebrow text-brass">02 · Premium Spirits</p>
                    <span class="rounded-full border border-brass/40 px-3 py-1 text-[0.6875rem] font-semibold tracking-wider text-brass uppercase">Trade · 18+</span>
                </div>
                <div>
                    <h3 class="max-w-sm text-title text-cream">A considered portfolio for the hospitality trade.</h3>
                    <p class="mt-4 max-w-sm text-cream/80">Ten international brands supplied to hotels, restaurants, bars and retailers. Strictly business to business.</p>
                    <span class="mt-7 inline-flex items-center gap-3 text-sm font-semibold text-brass">
                        Enter the trade portfolio
                        <span class="flex size-10 items-center justify-center rounded-full border border-brass/50 transition-all duration-500 group-hover:border-brass group-hover:bg-brass group-hover:text-cask">
                            <x-ui.icon name="arrow-right" :size="16" />
                        </span>
                    </span>
                </div>
            </a>

            {{-- Real estate --}}
            <a href="{{ route('real-estate.index') }}"
               class="group relative isolate grid min-h-[22rem] overflow-hidden rounded-sm border border-border bg-white sm:grid-cols-2 lg:col-span-5"
               data-reveal-item>
                <div class="media-zoom relative min-h-56 sm:order-2 sm:min-h-0">
                    <x-ui.picture src="apartments/stair-landing-skylight"
                                  alt="Stair landing with sculpted wall panels beneath an illuminated canopy ceiling"
                                  sizes="(min-width: 1024px) 21vw, (min-width: 640px) 50vw, 100vw" class="absolute inset-0 h-full w-full object-cover" />
                </div>
                <div class="flex flex-col justify-between p-7 lg:p-8">
                    <p class="eyebrow text-brass-dark">03 · Real Estate</p>
                    <div class="mt-10">
                        <h3 class="text-heading">Buy, rent, sell or list with confidence.</h3>
                        <p class="mt-3 text-sm text-ink/75">Homes, land and commercial property, with title details and a direct line to our team.</p>
                        <span class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-brass-dark">
                            View property
                            <x-ui.icon name="arrow-right" :size="16" class="transition-transform duration-500 group-hover:translate-x-1" />
                        </span>
                    </div>
                </div>
            </a>
        </div>
    </div>
</section>
