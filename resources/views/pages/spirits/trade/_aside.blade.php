@php($aside = \App\Content\PageContent::section('spirits.forms', 'aside'))
<div class="rounded-md bg-cask p-7 text-cream" data-surface="dark">
    <p class="eyebrow text-brass">{{ $aside['eyebrow'] }}</p>
    <p class="mt-4 font-display text-xl">{{ $aside['title'] }}</p>
    <p class="mt-3 text-sm text-cream/75">{{ $aside['text'] }}</p>
    <div class="mt-6">@include('pages.spirits._trade-notice')</div>
</div>
<div class="rounded-md bg-white p-7 ring-1 ring-border">
    <p class="eyebrow text-brass-dark">{{ $aside['talk'] }}</p>
    <ul class="mt-4 space-y-2 text-sm">
        <li><a href="{{ \App\Support\WhatsApp::link($page) }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center gap-2 font-semibold hover:text-brass-dark"><x-ui.icon name="whatsapp" :size="18" /> {{ $aside['whatsapp'] }}<span class="sr-only"> (opens in a new tab)</span></a></li>
        <li><a href="tel:{{ preg_replace('/[^\d+]/', '', config('jpos.contact.phone_primary')) }}" class="inline-flex min-h-11 items-center gap-2 font-semibold hover:text-brass-dark"><x-ui.icon name="phone" :size="18" /> {{ config('jpos.contact.phone_primary') }}</a></li>
        <li><a href="mailto:{{ config('jpos.contact.email') }}" class="inline-flex min-h-11 items-center gap-2 font-semibold break-all hover:text-brass-dark"><x-ui.icon name="mail" :size="18" /> {{ config('jpos.contact.email') }}</a></li>
    </ul>
</div>
