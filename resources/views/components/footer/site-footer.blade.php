@props(['spirits' => false])

@php
    $contact = config('jpos.contact');
    $tel = fn (string $number): string => 'tel:'.preg_replace('/\s+/', '', $number);
    $divisions = [
        ['label' => 'Serviced Apartments', 'url' => route('apartments.index')],
        ['label' => 'Premium Spirits', 'url' => route('spirits.index')],
        ['label' => 'Real Estate', 'url' => route('real-estate.index')],
        ['label' => 'List your property', 'url' => route('real-estate.list')],
        ['label' => 'Trade account', 'url' => route('spirits.trade')],
    ];
    $company = [
        ['label' => 'About us', 'url' => route('about')],
        ['label' => 'Insights', 'url' => route('blog.index')],
        ['label' => 'FAQ', 'url' => route('faq')],
        ['label' => 'Contact us', 'url' => route('contact')],
    ];
@endphp

<footer class="px-2 pt-3 pb-2 sm:px-3 sm:pt-4 sm:pb-3" aria-labelledby="footer-heading">
    <div class="grain relative overflow-hidden rounded-frame bg-ink text-cream" data-surface="dark">
        <h2 id="footer-heading" class="sr-only">Site footer</h2>

        {{-- Closing call to action --}}
        <div class="container-site pt-16 pb-14 lg:pt-24 lg:pb-20">
            <div class="grid-site items-end gap-y-10">
                <div class="col-span-full lg:col-span-8" data-reveal>
                    <p class="font-display text-display text-cream">
                        Stay. Pour. Build.
                        <span class="block text-cream/45">One name behind all three.</span>
                    </p>
                </div>
                <div class="col-span-full flex flex-wrap gap-3 lg:col-span-4 lg:justify-end" data-reveal>
                    <a href="{{ route('apartments.index') }}" class="header-cta inline-flex">
                        <span>Book a Stay</span>
                        <span class="header-cta-tile" aria-hidden="true"><x-ui.icon name="arrow-right" :size="16" /></span>
                    </a>
                    <a href="{{ route('contact') }}" class="btn-outline-light min-h-14">Talk to us</a>
                </div>
            </div>
        </div>

        <div class="mx-5 border-t border-cream/10 sm:mx-8 lg:mx-12" aria-hidden="true"></div>

        <div class="container-site py-14 lg:py-16">
            <div class="grid-site gap-y-12">
                {{-- Brand --}}
                <div class="col-span-full sm:col-span-8 lg:col-span-4">
                    <a href="{{ route('home') }}" class="inline-block text-brass" aria-label="{{ config('jpos.name') }} home page">
                        <x-brand.logo class="w-36" />
                    </a>
                    <p class="mt-6 max-w-sm text-sm leading-relaxed text-cream/75">{{ config('jpos.description') }}</p>
                </div>

                <nav class="col-span-2 sm:col-span-3 lg:col-span-2 lg:col-start-6" aria-labelledby="footer-divisions">
                    <h3 id="footer-divisions" class="footer-label">Divisions</h3>
                    <ul class="mt-4">
                        @foreach ($divisions as $link)
                            <li><a href="{{ $link['url'] }}" class="footer-link">{{ $link['label'] }}</a></li>
                        @endforeach
                    </ul>
                </nav>

                <nav class="col-span-2 sm:col-span-2 lg:col-span-2" aria-labelledby="footer-company">
                    <h3 id="footer-company" class="footer-label">Company</h3>
                    <ul class="mt-4">
                        @foreach ($company as $link)
                            <li><a href="{{ $link['url'] }}" class="footer-link">{{ $link['label'] }}</a></li>
                        @endforeach
                    </ul>
                </nav>

                <div class="col-span-full sm:col-span-3 lg:col-span-3">
                    <h3 class="footer-label">Get in touch</h3>
                    <address class="mt-4 text-sm not-italic">
                        <span class="footer-link cursor-default hover:text-cream/85">{{ $contact['address'] ?? $contact['city'] }}</span>
                        <a href="{{ $tel($contact['phone_primary']) }}" class="footer-link">{{ $contact['phone_primary'] }}</a>
                        <a href="{{ $tel($contact['phone_secondary']) }}" class="footer-link">{{ $contact['phone_secondary'] }}</a>
                        <a href="mailto:{{ $contact['email'] }}" class="footer-link break-all">{{ $contact['email'] }}</a>
                        <a href="{{ \App\Support\WhatsApp::link('Footer') }}" target="_blank" rel="noopener" class="footer-link gap-2 text-brass hover:text-cream">
                            <x-ui.icon name="whatsapp" :size="16" /> WhatsApp us<span class="sr-only"> (opens in a new tab)</span>
                        </a>
                    </address>
                </div>
            </div>
        </div>

        {{-- Oversized mark --}}
        <div class="pointer-events-none relative px-5 sm:px-8 lg:px-12" aria-hidden="true">
            <div class="footer-wordmark text-cream">
                <x-brand.logo variant="mark" class="w-full" />
            </div>
        </div>

        {{-- Notices and legal --}}
        <div class="container-site relative border-t border-cream/10 py-6">
            <p class="flex items-start gap-2 text-xs leading-relaxed text-cream/70">
                <x-ui.icon name="glass" :size="16" class="mt-px shrink-0 text-brass" />
                <span><strong class="font-semibold text-cream/85">Responsible drinking.</strong> {{ config('jpos.spirits.responsible_drinking') }} {{ config('jpos.spirits.trade_notice') }}</span>
            </p>
            @if (config('jpos.spirits.regulatory_notice'))
                <p class="mt-2 text-xs text-cream/70">{{ config('jpos.spirits.regulatory_notice') }}</p>
            @endif
            <div class="mt-5 flex flex-col gap-3 text-[0.6875rem] font-semibold tracking-[0.14em] text-cream/60 uppercase lg:flex-row lg:items-center lg:justify-between">
                <p>&copy; {{ now()->year }} {{ config('jpos.copyright') ?: config('jpos.name') }}</p>
                <ul class="flex flex-wrap gap-x-6">
                    <li><a href="{{ route('privacy') }}" class="inline-flex min-h-10 items-center hover:text-cream">Privacy Policy</a></li>
                    <li><a href="{{ route('terms') }}" class="inline-flex min-h-10 items-center hover:text-cream">Terms &amp; Conditions</a></li>
                    <li><button type="button" x-data x-on:click="$dispatch('jpos:cookie-settings')" class="inline-flex min-h-10 cursor-pointer items-center font-semibold tracking-[0.14em] uppercase hover:text-cream">Cookie settings</button></li>
                </ul>
                <ul class="flex flex-wrap gap-x-6" aria-label="Social media">
                    <li><a href="{{ config('jpos.social.instagram') }}" target="_blank" rel="noopener" class="inline-flex min-h-10 items-center hover:text-brass">Instagram<span class="sr-only"> (opens in a new tab)</span></a></li>
                    <li><a href="{{ config('jpos.social.threads') }}" target="_blank" rel="noopener" class="inline-flex min-h-10 items-center hover:text-brass">Threads<span class="sr-only"> (opens in a new tab)</span></a></li>
                    <li><a href="{{ \App\Support\WhatsApp::link('Footer') }}" target="_blank" rel="noopener" class="inline-flex min-h-10 items-center hover:text-brass">WhatsApp<span class="sr-only"> (opens in a new tab)</span></a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>
