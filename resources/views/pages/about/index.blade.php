@php
    $divisions = [
        ['eyebrow' => 'Hospitality', 'title' => 'Jpos Apartments', 'text' => 'Fully furnished serviced apartments for short lets and long stays, with 24/7 power backup, free WiFi and Netflix, hosted by a team that answers.', 'image' => 'apartments/living-room-grey-lounge', 'url' => route('apartments.index'), 'cta' => 'View apartments'],
        ['eyebrow' => 'Beverage supply', 'title' => 'Premium Spirits', 'text' => 'A trade only portfolio of cognac, Champagne, tequila, mezcal, vodka and Irish whiskey, supplied to businesses with '.config('jpos.spirits.partner').'.', 'image' => 'spirits/band-teeling-bar', 'url' => route('spirits.index'), 'cta' => 'Explore the portfolio'],
        ['eyebrow' => 'Property', 'title' => 'Real Estate', 'text' => 'Homes, land and commercial space to buy or rent, and a simple way for owners to list with us.', 'image' => 'real-estate/commercial-abuja-offices', 'url' => route('real-estate.index'), 'cta' => 'Explore real estate'],
    ];
    $values = [
        ['title' => 'Comfort first', 'text' => 'Every decision starts with how it feels for the guest, the buyer or the business we serve.'],
        ['title' => 'Straight answers', 'text' => 'Clear rates on request, honest availability and documents before decisions.'],
        ['title' => 'One standard', 'text' => 'The same care whether you are staying a night, stocking a bar or buying land.'],
        ['title' => 'Within reach', 'text' => 'A real team on WhatsApp and phone, not a ticket queue.'],
    ];
@endphp

<x-layouts.app :seo="$seo" page="About">
    <x-sections.page-header eyebrow="About Jpos Integrated" title="Your comfort, our priority."
        intro="Jpos Integrated Services LTD is an Abuja based company curating luxury experiences across hospitality, property and trade."
        :image="\App\Content\Banners::headerImage('about_header', 'apartments/band-green-lounge-wide')" :breadcrumbs="[['label' => 'About', 'url' => null]]" />

    <section class="bg-cream section-y" aria-labelledby="story-title">
        <div class="container-site grid-site gap-y-10">
            <div class="col-span-full lg:col-span-5">
                <p class="eyebrow text-brass-dark" data-reveal>Who we are</p>
                <h2 id="story-title" class="mt-5 text-title" data-reveal="lines">One name behind three ways to live, trade and invest.</h2>
            </div>
            <div class="col-span-full space-y-5 text-lead text-ink/80 lg:col-span-6 lg:col-start-7" data-reveal>
                <p>We host guests in serviced apartments, supply premium spirits to the hospitality trade and help people buy, rent and list property. Alongside these, we manage projects and procurement for clients who want them handled properly.</p>
                <p>The divisions are different, but the promise is the same: you deal with one team that holds every part of the business to the same standard, and that stays reachable from the first message to the last.</p>
            </div>
        </div>
    </section>

    <section class="bg-cream pb-24 lg:pb-32" aria-labelledby="divisions-title">
        <div class="container-site">
            <h2 id="divisions-title" class="sr-only">Our divisions</h2>
            <div class="space-y-3">
                @foreach ($divisions as $i => $division)
                    <article @class(['grid overflow-hidden rounded-md bg-white ring-1 ring-border lg:grid-cols-2'])>
                        <div @class(['relative min-h-72 overflow-hidden bg-ink', 'lg:order-2' => $i % 2 === 1])>
                            <x-ui.picture :src="$division['image']" alt="" sizes="(min-width: 1024px) 50vw, 100vw" class="absolute inset-0 h-full w-full object-cover" />
                        </div>
                        <div class="flex flex-col justify-center p-8 lg:p-14" data-reveal>
                            <p class="eyebrow text-brass-dark">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }} · {{ $division['eyebrow'] }}</p>
                            <h3 class="mt-4 text-title">{{ $division['title'] }}</h3>
                            <p class="mt-4 text-ink/80">{{ $division['text'] }}</p>
                            <a href="{{ $division['url'] }}" class="link-underline mt-8 inline-flex min-h-11 items-center gap-2 self-start text-sm font-semibold">{{ $division['cta'] }} <x-ui.icon name="arrow-right" :size="16" /></a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-cream px-2 pb-3 sm:px-3" aria-labelledby="values-title">
        <div class="grain relative isolate overflow-hidden rounded-frame bg-ink text-cream" data-surface="dark">
            <div class="container-site section-y">
                <p class="eyebrow text-brass" data-reveal>How we work</p>
                <h2 id="values-title" class="mt-5 max-w-2xl text-title" data-reveal="lines">What you can expect from us.</h2>
                <ul class="mt-12 grid gap-px overflow-hidden rounded-md bg-cream/10 sm:grid-cols-2 lg:grid-cols-4" data-stagger="0.08">
                    @foreach ($values as $value)
                        <li class="bg-ink p-7" data-reveal-item>
                            <p class="font-display text-xl text-brass">{{ $value['title'] }}</p>
                            <p class="mt-2 text-sm text-cream/75">{{ $value['text'] }}</p>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-12 flex flex-wrap gap-3" data-reveal>
                    <a href="{{ route('contact') }}" class="header-cta inline-flex"><span>Talk to us</span><span class="header-cta-tile" aria-hidden="true"><x-ui.icon name="arrow-right" :size="16" /></span></a>
                    <a href="{{ config('jpos.social.instagram') }}" target="_blank" rel="noopener" class="btn-outline-light min-h-14"><x-ui.icon name="instagram" :size="18" /> Follow on Instagram<span class="sr-only"> (opens in a new tab)</span></a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
