@props(['page'])

{{-- Floating WhatsApp button and the cookie notice share one corner, so
     the button steps aside while the notice is open. --}}
<div x-data="cookieConsent" x-on:jpos:cookie-settings.window="reopen()" class="contents">
    <a href="{{ \App\Support\WhatsApp::link($page) }}" target="_blank" rel="noopener"
       class="whatsapp-float fixed right-4 bottom-4 z-40 flex size-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-[0_10px_30px_-8px_rgb(37_211_102_/_0.6)] hover:bg-[#1ebe5b] transition-transform duration-300 hover:scale-105 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ink sm:right-6 sm:bottom-6"
       :class="open && 'max-sm:hidden'"
       aria-label="Chat with Jpos on WhatsApp (opens in a new tab)">
        <x-ui.icon name="whatsapp" :size="26" />
    </a>

    <section x-show="open" x-cloak x-transition.opacity.duration.300ms
             class="fixed inset-x-2 bottom-2 z-50 rounded-md bg-ink p-5 text-cream shadow-lift sm:inset-x-auto sm:right-24 sm:bottom-6 sm:max-w-md sm:p-6"
             data-surface="dark" role="region" aria-label="Cookie notice">
        <p class="font-display text-lg">Cookies on this site</p>
        <p class="mt-2 text-sm text-cream/80">
            We use only the essential cookies the site needs to work, such as keeping forms secure and remembering your age confirmation. We do not use advertising or tracking cookies.
            <a href="{{ route('privacy') }}#cookies" class="link-underline font-semibold text-cream">Privacy policy</a>
        </p>
        <div class="mt-4 flex flex-wrap gap-2">
            <button type="button" class="btn-brass min-h-11" x-on:click="choose('all')">Accept all</button>
            <button type="button" class="btn-outline-light min-h-11" x-on:click="choose('essential')">Essential only</button>
        </div>
    </section>
</div>
