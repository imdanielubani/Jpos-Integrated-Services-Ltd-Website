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
        ['label' => 'Journal', 'url' => route('blog.index')],
        ['label' => 'Questions & answers', 'url' => route('faq')],
        ['label' => 'Contact', 'url' => route('contact')],
    ];
@endphp

<footer class="grain relative overflow-hidden bg-ink text-cream" data-surface="dark" aria-labelledby="footer-heading">
    <h2 id="footer-heading" class="sr-only">Site footer</h2>

    {{-- Closing call to action --}}
    <div class="container-site border-b border-cream/10 py-16 lg:py-24">
        <div class="grid-site items-end gap-y-10">
            <div class="col-span-full lg:col-span-7" data-reveal>
                <p class="eyebrow mb-5 text-brass">Stay · Trade · Invest</p>
                <p class="font-display text-display text-cream">
                    One brand for where you stay, what you pour and where you build.
                </p>
            </div>
            <div class="col-span-full flex flex-wrap gap-3 lg:col-span-4 lg:col-start-9 lg:justify-end" data-reveal>
                <a href="{{ route('apartments.index') }}" class="btn-brass">Book a Stay <x-ui.icon name="arrow-right" :size="16" /></a>
                <a href="{{ route('contact') }}" class="btn-outline-light">Talk to us</a>
            </div>
        </div>
    </div>

    <div class="container-site py-14 lg:py-20">
        <div class="grid-site gap-y-12">
            {{-- Brand --}}
            <div class="col-span-full sm:col-span-8 lg:col-span-4">
                <a href="{{ route('home') }}" class="inline-block text-brass" aria-label="{{ config('jpos.name') }} — home">
                    <x-brand.logo class="w-44" />
                </a>
                <p class="mt-7 max-w-sm text-sm leading-relaxed text-cream/75">{{ config('jpos.description') }}</p>
                <ul class="mt-7 flex items-center gap-2" aria-label="Social media">
                    <li>
                        <a href="{{ config('jpos.social.instagram') }}" target="_blank" rel="noopener" class="tap flex items-center justify-center rounded-full border border-cream/15 text-cream/80 transition-colors hover:border-brass hover:text-brass">
                            <x-ui.icon name="instagram" :size="18" /><span class="sr-only">Instagram (opens in a new tab)</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ config('jpos.social.threads') }}" target="_blank" rel="noopener" class="tap flex items-center justify-center rounded-full border border-cream/15 text-cream/80 transition-colors hover:border-brass hover:text-brass">
                            <x-ui.icon name="threads" :size="18" /><span class="sr-only">Threads (opens in a new tab)</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ \App\Support\WhatsApp::link('Footer') }}" target="_blank" rel="noopener" class="tap flex items-center justify-center rounded-full border border-cream/15 text-cream/80 transition-colors hover:border-brass hover:text-brass">
                            <x-ui.icon name="whatsapp" :size="18" /><span class="sr-only">WhatsApp (opens in a new tab)</span>
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Divisions --}}
            <nav class="col-span-2 sm:col-span-3 lg:col-span-2 lg:col-start-6" aria-labelledby="footer-divisions">
                <h3 id="footer-divisions" class="eyebrow text-cream/60">Divisions</h3>
                <ul class="mt-5 space-y-1">
                    @foreach ($divisions as $link)
                        <li><a href="{{ $link['url'] }}" class="link-underline inline-flex min-h-10 items-center text-sm text-cream/85 hover:text-cream">{{ $link['label'] }}</a></li>
                    @endforeach
                </ul>
            </nav>

            {{-- Company --}}
            <nav class="col-span-2 sm:col-span-2 lg:col-span-2" aria-labelledby="footer-company">
                <h3 id="footer-company" class="eyebrow text-cream/60">Company</h3>
                <ul class="mt-5 space-y-1">
                    @foreach ($company as $link)
                        <li><a href="{{ $link['url'] }}" class="link-underline inline-flex min-h-10 items-center text-sm text-cream/85 hover:text-cream">{{ $link['label'] }}</a></li>
                    @endforeach
                </ul>
            </nav>

            {{-- Contact --}}
            <div class="col-span-full sm:col-span-3 lg:col-span-3">
                <h3 class="eyebrow text-cream/60">Get in touch</h3>
                <address class="mt-5 space-y-4 text-sm not-italic text-cream/85">
                    <p class="flex items-start gap-3">
                        <x-ui.icon name="map-pin" :size="18" class="mt-0.5 text-brass" />
                        <span>{{ $contact['address'] ?? $contact['city'] }}</span>
                    </p>
                    <p class="flex items-start gap-3">
                        <x-ui.icon name="phone" :size="18" class="mt-0.5 text-brass" />
                        <span class="flex flex-col">
                            <a href="{{ $tel($contact['phone_primary']) }}" class="link-underline self-start">{{ $contact['phone_primary'] }}</a>
                            <a href="{{ $tel($contact['phone_secondary']) }}" class="link-underline mt-1 self-start">{{ $contact['phone_secondary'] }}</a>
                        </span>
                    </p>
                    <p class="flex items-start gap-3">
                        <x-ui.icon name="mail" :size="18" class="mt-0.5 text-brass" />
                        <a href="mailto:{{ $contact['email'] }}" class="link-underline break-all">{{ $contact['email'] }}</a>
                    </p>
                </address>
                <a href="{{ \App\Support\WhatsApp::link('Footer') }}" target="_blank" rel="noopener" class="btn-outline-light mt-7">
                    <x-ui.icon name="whatsapp" :size="18" /> WhatsApp us
                </a>
            </div>
        </div>
    </div>

    {{-- Notices and legal --}}
    <div class="border-t border-cream/10">
        <div class="container-site py-8">
            <div class="flex flex-col gap-4 text-xs leading-relaxed text-cream/70 lg:flex-row lg:items-start lg:justify-between lg:gap-12">
                <div class="max-w-3xl space-y-2">
                    <p class="flex items-start gap-2">
                        <x-ui.icon name="glass" :size="16" class="mt-px text-brass" />
                        <span><strong class="font-semibold text-cream/85">Responsible drinking.</strong> {{ config('jpos.spirits.responsible_drinking') }} {{ config('jpos.spirits.trade_notice') }}</span>
                    </p>
                    @if (config('jpos.spirits.regulatory_notice'))
                        <p>{{ config('jpos.spirits.regulatory_notice') }}</p>
                    @endif
                </div>
                <ul class="flex shrink-0 flex-wrap gap-x-6 gap-y-1">
                    <li><a href="{{ route('privacy') }}" class="link-underline inline-flex min-h-10 items-center hover:text-cream">Privacy policy</a></li>
                    <li><a href="{{ route('terms') }}" class="link-underline inline-flex min-h-10 items-center hover:text-cream">Terms and conditions</a></li>
                    <li><a href="{{ route('sitemap') }}" class="link-underline inline-flex min-h-10 items-center hover:text-cream">Sitemap</a></li>
                </ul>
            </div>
            <p class="mt-6 text-xs text-cream/60">&copy; {{ now()->year }} {{ config('jpos.name') }}. All rights reserved.</p>
        </div>
    </div>
</footer>
