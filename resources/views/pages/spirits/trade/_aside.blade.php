<div class="rounded-md bg-cask p-7 text-cream" data-surface="dark">
    <p class="eyebrow text-brass">Trade only</p>
    <p class="mt-4 font-display text-xl">We supply registered businesses, not individual buyers.</p>
    <p class="mt-3 text-sm text-cream/75">There is no online checkout or public price list. Our team replies with pricing, availability and terms for your business.</p>
    <div class="mt-6">@include('pages.spirits._trade-notice')</div>
</div>
<div class="rounded-md bg-white p-7 ring-1 ring-border">
    <p class="eyebrow text-brass-dark">Prefer to talk?</p>
    <ul class="mt-4 space-y-2 text-sm">
        <li><a href="{{ \App\Support\WhatsApp::link($page) }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center gap-2 font-semibold hover:text-brass-dark"><x-ui.icon name="whatsapp" :size="18" /> WhatsApp our trade team<span class="sr-only"> (opens in a new tab)</span></a></li>
        <li><a href="tel:{{ preg_replace('/[^\d+]/', '', config('jpos.contact.phone_primary')) }}" class="inline-flex min-h-11 items-center gap-2 font-semibold hover:text-brass-dark"><x-ui.icon name="phone" :size="18" /> {{ config('jpos.contact.phone_primary') }}</a></li>
        <li><a href="mailto:{{ config('jpos.contact.email') }}" class="inline-flex min-h-11 items-center gap-2 font-semibold break-all hover:text-brass-dark"><x-ui.icon name="mail" :size="18" /> {{ config('jpos.contact.email') }}</a></li>
    </ul>
</div>
