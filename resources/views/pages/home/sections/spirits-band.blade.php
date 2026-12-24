@php($verified = \App\Support\AgeGate::passed(request()))

<section id="spirits" class="scroll-mt-4 bg-cream px-2 pt-3 sm:px-3 sm:pt-4" aria-labelledby="spirits-title">
    <div class="grain relative isolate overflow-hidden rounded-frame bg-cask text-cream" data-surface="dark">
        <div class="spirits-glow pointer-events-none absolute inset-0 -z-10" aria-hidden="true"></div>

        <div class="container-site section-y relative">
            <div class="grid-site items-end gap-y-8">
                <div class="col-span-full lg:col-span-7">
                    <p class="eyebrow mb-6 text-brass" data-reveal>Premium Spirits <span class="mx-2 text-brass/50" aria-hidden="true">·</span> Trade only</p>
                    <h2 id="spirits-title" class="text-display" data-reveal="lines">A portfolio poured with intent.</h2>
                </div>
                <div class="col-span-full lg:col-span-4 lg:col-start-9" data-reveal>
                    <p class="text-lead text-cream/80">
                        Cognac, Champagne, tequila, mezcal, vodka and Irish whiskey, selected for the hotels, restaurants, bars and retailers we supply across Nigeria.
                    </p>
                </div>
            </div>

            @if ($verified)
                <ol class="mt-14 grid grid-cols-2 gap-x-3 gap-y-10 sm:grid-cols-3 lg:mt-20 lg:grid-cols-5 lg:gap-x-4 lg:gap-y-14" data-stagger="0.05">
                    @foreach ($brands->sortBy('sort_order') as $brand)
                        <li data-reveal-item>
                            <a href="{{ route('spirits.brand', $brand->slug) }}" class="group block">
                                <span class="bottle-plinth relative flex aspect-[4/5] items-end justify-center overflow-hidden rounded-md px-5 pt-6">
                                    @if ($brand->image)
                                        <x-ui.picture :src="$brand->image" :alt="$brand->name.' bottle'"
                                                      sizes="(min-width: 1024px) 15vw, (min-width: 640px) 28vw, 45vw"
                                                      class="bottle-image relative z-10 h-[88%] w-auto object-contain object-bottom" />
                                    @else
                                        <span class="relative z-10 mb-auto mt-auto text-center font-display text-3xl leading-tight text-cream/90 italic">{{ $brand->name }}</span>
                                    @endif
                                    <span class="absolute inset-x-4 bottom-0 h-px bg-linear-to-r from-transparent via-brass/50 to-transparent" aria-hidden="true"></span>
                                </span>
                                <span class="mt-4 flex items-start justify-between gap-3">
                                    <span>
                                        <span class="block font-display text-xl leading-snug text-cream transition-colors duration-500 group-hover:text-brass">{{ $brand->name }}</span>
                                        <span class="mt-1 block text-sm text-cream/70">{{ $brand->style }}</span>
                                    </span>
                                    <x-ui.icon name="arrow-up-right" :size="16" class="mt-1.5 shrink-0 text-brass opacity-0 transition-opacity duration-500 group-hover:opacity-100" />
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ol>

                <div class="mt-16 flex flex-col gap-8 border-t border-cream/10 pt-8 lg:flex-row lg:items-center lg:justify-between" data-reveal>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('spirits.quote') }}" class="header-cta inline-flex">
                            <span>Request a quote</span>
                            <span class="header-cta-tile" aria-hidden="true"><x-ui.icon name="arrow-right" :size="16" /></span>
                        </a>
                        <a href="{{ route('spirits.distributor') }}" class="btn-outline-light min-h-14">Become a distributor</a>
                    </div>
                    <p class="max-w-md text-xs leading-relaxed text-cream/70">{{ config('jpos.spirits.responsible_drinking') }} {{ config('jpos.spirits.trade_notice') }}</p>
                </div>
            @else
                {{-- Age gate: bottles stay hidden until the visitor confirms they are 18 or over. --}}
                <div class="relative mt-14 overflow-hidden rounded-md lg:mt-20" data-reveal>
                    <ol class="pointer-events-none grid select-none grid-cols-2 gap-3 blur-lg sm:grid-cols-3 lg:grid-cols-5" aria-hidden="true" inert>
                        @foreach (range(1, 5) as $i)
                            <li class="bottle-plinth flex aspect-[4/5] items-end justify-center rounded-md pb-6">
                                <span class="block h-3/5 w-1/4 rounded-t-full bg-cream/10"></span>
                            </li>
                        @endforeach
                    </ol>
                    <div class="absolute inset-0 flex items-center justify-center bg-cask/60 p-6">
                        <form method="POST" action="{{ route('spirits.age.confirm') }}" class="max-w-md text-center">
                            @csrf
                            <input type="hidden" name="redirect" value="{{ route('home', absolute: false) }}#spirits">
                            <p class="eyebrow text-brass">Age confirmation</p>
                            <p class="mt-4 font-display text-heading text-cream">Please confirm you are {{ config('jpos.spirits.minimum_age') }} or over to view our spirits portfolio.</p>
                            <div class="mt-7 flex flex-wrap justify-center gap-3">
                                <button type="submit" name="confirm" value="yes" class="btn-brass">I am {{ config('jpos.spirits.minimum_age') }} or over</button>
                                <button type="submit" name="confirm" value="no" class="btn-outline-light">I am under {{ config('jpos.spirits.minimum_age') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
