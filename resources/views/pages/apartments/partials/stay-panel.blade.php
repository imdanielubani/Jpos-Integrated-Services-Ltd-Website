{{-- Dates, guests, a live estimate and a WhatsApp booking button. Expects $apartment, $search, $blocked. --}}
@php
    $rates = $apartment->rates ?? [];
    $initial = [
        'rates' => $rates,
        'blocked' => $blocked,
        'checkin' => $search->checkin?->format('Y-m-d') ?? '',
        'checkout' => $search->checkout?->format('Y-m-d') ?? '',
        'guests' => min($search->guests ?? 2, $apartment->max_guests ?? config('jpos.apartments.max_guests')),
        'max' => $apartment->max_guests ?? config('jpos.apartments.max_guests'),
        'apartment' => $apartment->name,
        'whatsapp' => preg_replace('/\D+/', '', (string) config('jpos.whatsapp.number')),
        'template' => $apartment->whatsapp_message ?: config('jpos.whatsapp.booking_message'),
        'track' => route('apartments.whatsapp', $apartment->slug),
        'token' => csrf_token(),
    ];
    $fallback = \App\Support\WhatsApp::link($apartment->name, \App\Support\WhatsApp::bookingMessage($apartment->name, $initial['template']));
@endphp

<div x-data="stayQuote(@js($initial))"
      class="rounded-md bg-white p-6 shadow-lift ring-1 ring-border sm:p-7" aria-labelledby="stay-panel-title">
    <div class="flex items-baseline justify-between gap-4">
        <h2 id="stay-panel-title" class="font-display text-2xl">
            @if (! empty($rates['nightly']))
                {{ \App\Support\Money::naira($rates['nightly']) }} <span class="font-sans text-sm font-normal text-ink/70">/ night</span>
            @else
                Rates on request
            @endif
        </h2>
        @if ($apartment->max_guests)
            <p class="text-sm text-ink/70">Up to {{ $apartment->max_guests }} guests</p>
        @endif
    </div>

    <div class="mt-6 grid grid-cols-2 overflow-hidden rounded-sm border border-border">
        <div class="border-r border-border p-3">
            <label for="stay-checkin" class="field-label">Arrival</label>
            <input id="stay-checkin" type="date" x-model="checkin" x-on:change="onCheckin()" :min="today"
                   value="{{ $initial['checkin'] }}" :aria-invalid="errors.checkin ? 'true' : 'false'" aria-describedby="stay-checkin-error"
                   class="field min-h-11 border-0 px-0 shadow-none focus:shadow-none">
        </div>
        <div class="p-3">
            <label for="stay-checkout" class="field-label">Departure</label>
            <input id="stay-checkout" type="date" x-model="checkout" :min="minCheckout"
                   value="{{ $initial['checkout'] }}" :aria-invalid="errors.checkout ? 'true' : 'false'" aria-describedby="stay-checkout-error"
                   class="field min-h-11 border-0 px-0 shadow-none focus:shadow-none">
        </div>
        <div class="col-span-2 flex items-center justify-between border-t border-border p-3" role="group" aria-labelledby="stay-guests-label">
            <span id="stay-guests-label" class="field-label mb-0">Guests</span>
            <div class="flex items-center gap-2">
                <button type="button" class="tap flex items-center justify-center rounded-full hover:bg-cream disabled:opacity-30"
                        x-on:click="guests = Math.max(1, guests - 1)" :disabled="guests <= 1" aria-label="Fewer guests">
                    <x-ui.icon name="minus" :size="18" />
                </button>
                <output class="min-w-16 text-center font-medium tabular-nums" aria-live="polite"><span x-text="guests">{{ $initial['guests'] }}</span> <span x-text="guests === 1 ? 'guest' : 'guests'">guests</span></output>
                <button type="button" class="tap flex items-center justify-center rounded-full hover:bg-cream disabled:opacity-30"
                        x-on:click="guests = Math.min(max, guests + 1)" :disabled="guests >= max" aria-label="More guests">
                    <x-ui.icon name="plus" :size="18" />
                </button>
            </div>
        </div>
    </div>

    <p id="stay-checkin-error" class="field-error" x-show="errors.checkin" x-text="errors.checkin" x-cloak role="alert"></p>
    <p id="stay-checkout-error" class="field-error" x-show="errors.checkout || unavailable" x-text="errors.checkout || 'These dates are not available. Please choose others.'" x-cloak role="alert"></p>

    {{-- Live estimate --}}
    <template x-if="estimate && !unavailable">
        <dl class="mt-6 space-y-3 text-sm">
            <div class="flex justify-between gap-4">
                <dt class="text-ink/75"><span x-text="money(estimate.nightlyRate)"></span> × <span x-text="estimate.nights"></span> <span x-text="estimate.nights === 1 ? 'night' : 'nights'"></span>
                    <span x-show="estimate.band !== 'nightly'" class="text-brass-dark" x-text="estimate.band === 'weekly' ? '(weekly rate)' : '(monthly rate)'"></span></dt>
                <dd class="tabular-nums" x-text="money(estimate.accommodation)"></dd>
            </div>
            <div class="flex justify-between gap-4" x-show="estimate.cleaningFee">
                <dt class="text-ink/75">Cleaning fee</dt>
                <dd class="tabular-nums" x-text="money(estimate.cleaningFee)"></dd>
            </div>
            <div class="flex justify-between gap-4 border-t border-border pt-3 text-base font-semibold">
                <dt>Estimated total</dt>
                <dd class="tabular-nums" x-text="money(estimate.total)"></dd>
            </div>
            <p class="text-xs text-ink/70" x-show="estimate.cautionDeposit">Plus a refundable caution deposit of <span x-text="money(estimate.cautionDeposit)"></span>.</p>
        </dl>
    </template>

    <a href="{{ $fallback }}" :href="whatsappHref" x-on:click="book($event)" target="_blank" rel="noopener"
       class="btn-whatsapp mt-6 w-full"><x-ui.icon name="whatsapp" :size="18" /> Book on WhatsApp<span class="sr-only"> (opens in a new tab)</span></a>
    <p class="mt-3 text-center text-xs text-ink/70">Your dates and guests are added to the message. Our team confirms availability and the final price on WhatsApp.</p>

    @if ($blocked)
        <div class="mt-6 border-t border-border pt-5">
            <p class="text-xs font-semibold tracking-wide text-ink uppercase">Nights already booked</p>
            <ul class="mt-2 space-y-1 text-sm text-ink/75">
                @foreach ($blocked as $range)
                    <li class="flex items-center gap-2"><x-ui.icon name="calendar" :size="14" class="text-brass-dark" />
                        {{ \Carbon\CarbonImmutable::parse($range['from'])->format('j M') }} to {{ \Carbon\CarbonImmutable::parse($range['to'])->format('j M Y') }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <a href="tel:{{ preg_replace('/[^\d+]/', '', (string) config('jpos.contact.phone_primary')) }}"
       class="mt-5 flex min-h-11 items-center justify-center gap-2 text-sm font-semibold text-ink hover:text-brass-dark">
        <x-ui.icon name="phone" :size="18" /> Or call {{ config('jpos.contact.phone_primary') }}
    </a>
</div>
