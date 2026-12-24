@php($verified = \App\Support\AgeGate::passed(request()))

<section id="spirits" class="grain section-y relative scroll-mt-20 overflow-hidden bg-cask text-cream" data-surface="dark" aria-labelledby="spirits-title">
    <div class="container-site relative">
        <div class="grid-site items-end gap-y-8">
            <div class="col-span-full lg:col-span-6">
                <p class="eyebrow mb-5 text-brass" data-reveal>Premium Spirits · Trade only</p>
                <h2 id="spirits-title" class="text-display" data-reveal="lines">A portfolio poured with intent.</h2>
            </div>
            <div class="col-span-full lg:col-span-5 lg:col-start-8" data-reveal>
                <p class="text-lead text-cream/80">
                    Cognac, Champagne, tequila, mezcal, vodka and Irish whiskey — selected for the hotels, restaurants, bars and retailers we supply across Nigeria.
                </p>
            </div>
        </div>

        @if ($verified)
            <ol class="mt-14 grid border-t border-cream/15 sm:grid-cols-2 lg:mt-20 lg:grid-cols-5" data-stagger="0.06">
                @foreach ($brands->sortBy('sort_order') as $brand)
                    <li class="border-b border-cream/15 sm:odd:border-r lg:border-r lg:odd:border-r lg:[&:nth-child(5n)]:border-r-0" data-reveal-item>
                        <a href="{{ route('spirits.brand', $brand->slug) }}" class="group flex h-full min-h-40 flex-col justify-between gap-6 p-6 transition-colors duration-500 hover:bg-cream/[0.04] lg:min-h-52">
                            <span class="flex items-center justify-between text-xs font-semibold tracking-wider text-cream/60">
                                {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                <x-ui.icon name="arrow-up-right" :size="16" class="text-brass opacity-0 transition-all duration-500 group-hover:opacity-100" />
                            </span>
                            <span>
                                <span class="block font-display text-[1.65rem] leading-tight text-cream transition-colors duration-500 group-hover:text-brass">{{ $brand->name }}</span>
                                <span class="mt-1.5 block text-sm text-cream/70">{{ $brand->style }}</span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ol>

            <div class="mt-12 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between" data-reveal>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('spirits.quote') }}" class="btn-brass">Request a quote <x-ui.icon name="arrow-right" :size="16" /></a>
                    <a href="{{ route('spirits.distributor') }}" class="btn-outline-light">Become a distributor</a>
                </div>
                <p class="max-w-md text-xs leading-relaxed text-cream/70">{{ config('jpos.spirits.responsible_drinking') }} {{ config('jpos.spirits.trade_notice') }}</p>
            </div>
        @else
            {{-- Age gate: brand details stay hidden until the visitor confirms they are 18 or over. --}}
            <div class="relative mt-14 overflow-hidden rounded-sm border border-cream/15 lg:mt-20" data-reveal>
                <ol class="pointer-events-none grid select-none blur-md sm:grid-cols-2 lg:grid-cols-5" aria-hidden="true" inert>
                    @foreach (range(1, 5) as $i)
                        <li class="min-h-40 border-cream/10 p-6 lg:min-h-52 lg:border-r">
                            <span class="block h-3 w-8 rounded-full bg-cream/15"></span>
                            <span class="mt-16 block h-6 w-3/4 rounded-full bg-cream/15"></span>
                            <span class="mt-3 block h-3 w-1/2 rounded-full bg-cream/10"></span>
                        </li>
                    @endforeach
                </ol>
                <div class="absolute inset-0 flex items-center justify-center bg-cask/70 p-6">
                    <form method="POST" action="{{ route('spirits.age.confirm') }}" class="max-w-md text-center">
                        @csrf
                        <input type="hidden" name="redirect" value="{{ route('home', absolute: false) }}#spirits">
                        <p class="eyebrow text-brass">Age confirmation</p>
                        <p class="mt-3 font-display text-heading text-cream">Please confirm you are {{ config('jpos.spirits.minimum_age') }} or over to view our spirits portfolio.</p>
                        <div class="mt-6 flex flex-wrap justify-center gap-3">
                            <button type="submit" name="confirm" value="yes" class="btn-brass">I am {{ config('jpos.spirits.minimum_age') }} or over</button>
                            <button type="submit" name="confirm" value="no" class="btn-outline-light">I am under {{ config('jpos.spirits.minimum_age') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
</section>
