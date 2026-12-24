@props([
    'title',                 // what the visitor tried to do, e.g. "Booking request"
    'summary' => [],         // label => value rows to show back
    'whatsapp' => '',        // prefilled WhatsApp message (no personal contact details)
    'page' => 'Website',
])

{{-- Shown after a form passes validation while the site has no live backend.
     It states plainly that nothing was sent and offers working alternatives. --}}
<div class="rounded-md bg-white p-6 ring-1 ring-border sm:p-10">
    <div class="flex items-start gap-4">
        <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-brass/20 text-brass-dark">
            <x-ui.icon name="info" :size="22" />
        </span>
        <div>
            <p class="eyebrow text-brass-dark">Not sent yet</p>
            <h2 class="mt-2 text-title">Your {{ \Illuminate\Support\Str::lower($title) }} has not been sent.</h2>
            <p class="mt-3 max-w-2xl text-ink/80">Online {{ \Illuminate\Support\Str::lower($title) }}s are not switched on yet, so nothing was sent and nobody has been notified. Your details are correct, though: send them to our team on WhatsApp or call us and we will respond directly.</p>
        </div>
    </div>

    @if ($summary)
        <dl class="mt-8 grid gap-px overflow-hidden rounded-sm bg-border sm:grid-cols-2">
            @foreach ($summary as $label => $value)
                <div class="bg-cream/60 px-5 py-4">
                    <dt class="text-xs font-semibold tracking-wide text-ink/70 uppercase">{{ $label }}</dt>
                    <dd class="mt-1 text-ink">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
    @endif

    <div class="mt-8 flex flex-wrap gap-3">
        <a href="{{ \App\Support\WhatsApp::link($page, $whatsapp ?: null) }}" target="_blank" rel="noopener" class="btn-ink">
            <x-ui.icon name="whatsapp" :size="18" /> Send on WhatsApp<span class="sr-only"> (opens in a new tab)</span>
        </a>
        @foreach (array_filter([config('jpos.contact.phone_primary'), config('jpos.contact.phone_secondary')]) as $phone)
            <a href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}" class="btn-outline"><x-ui.icon name="phone" :size="18" /> {{ $phone }}</a>
        @endforeach
    </div>
    {{ $slot }}
</div>
