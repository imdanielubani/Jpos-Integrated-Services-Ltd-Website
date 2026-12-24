@props([
    'title',                 // what the visitor sent, e.g. "Property enquiry"
    'reference' => null,     // the saved lead reference, e.g. JL-27B4KQ
    'summary' => [],         // label => value rows to show back
    'whatsapp' => '',        // prefilled WhatsApp message (no personal contact details)
    'page' => 'Website',
])

{{-- Shown after a form has been saved to the team's enquiry inbox. --}}
<div class="rounded-md bg-white p-6 ring-1 ring-border sm:p-10" role="status">
    <div class="flex items-start gap-4">
        <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-brass/20 text-brass-dark">
            <x-ui.icon name="check" :size="22" />
        </span>
        <div>
            <p class="eyebrow text-brass-dark">Received</p>
            <h2 class="mt-2 text-title">Thank you. Your {{ \Illuminate\Support\Str::lower($title) }} has reached our team.</h2>
            <p class="mt-3 max-w-2xl text-ink/80">We will reply using the contact details you gave us. If you need an answer sooner, message us on WhatsApp or call, and mention your reference.</p>
            @if ($reference)
                <p class="mt-5 inline-flex items-center gap-3 rounded-sm bg-cream px-4 py-2.5">
                    <span class="text-xs font-semibold tracking-wide text-ink/70 uppercase">Reference</span>
                    <span class="font-mono text-lg font-semibold tracking-wider text-ink">{{ $reference }}</span>
                </p>
            @endif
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
            <x-ui.icon name="whatsapp" :size="18" /> Message us on WhatsApp<span class="sr-only"> (opens in a new tab)</span>
        </a>
        @foreach (array_filter([config('jpos.contact.phone_primary'), config('jpos.contact.phone_secondary')]) as $phone)
            <a href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}" class="btn-outline"><x-ui.icon name="phone" :size="18" /> {{ $phone }}</a>
        @endforeach
    </div>
    {{ $slot }}
</div>
