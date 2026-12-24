{{-- Stay summary card. Expects $apartment, $checkin, $checkout, $guests, $quote. --}}
@php($money = fn ($v) => \App\Support\Money::naira($v))

<div class="overflow-hidden rounded-md bg-white ring-1 ring-border">
    <div class="flex gap-4 border-b border-border p-5">
        <div class="w-24 shrink-0 overflow-hidden rounded-sm">
            <x-ui.picture :src="$apartment->photos[0]['src']" alt="" sizes="96px" class="aspect-square h-full w-full object-cover" />
        </div>
        <div>
            <p class="eyebrow text-brass-dark">{{ $apartment->city }}</p>
            <p class="mt-1 font-display text-xl">{{ $apartment->name }}</p>
        </div>
    </div>
    <dl class="space-y-3 p-5 text-sm">
        <div class="flex justify-between gap-4"><dt class="text-ink/70">Arrival</dt><dd class="text-right">{{ $checkin->format('D j M Y') }}</dd></div>
        <div class="flex justify-between gap-4"><dt class="text-ink/70">Departure</dt><dd class="text-right">{{ $checkout->format('D j M Y') }}</dd></div>
        <div class="flex justify-between gap-4"><dt class="text-ink/70">Guests</dt><dd>{{ $guests }}</dd></div>
        @if ($quote)
            <div class="flex justify-between gap-4 border-t border-border pt-3">
                <dt class="text-ink/70">{{ $money($quote->nightlyRate) }} × {{ $quote->nights }} {{ \Illuminate\Support\Str::plural('night', $quote->nights) }}
                    @if ($quote->band !== 'nightly')<span class="text-brass-dark">({{ $quote->band }} rate)</span>@endif</dt>
                <dd class="tabular-nums">{{ $money($quote->accommodation) }}</dd>
            </div>
            @if ($quote->cleaningFee)
                <div class="flex justify-between gap-4"><dt class="text-ink/70">Cleaning fee</dt><dd class="tabular-nums">{{ $money($quote->cleaningFee) }}</dd></div>
            @endif
            <div class="flex justify-between gap-4 border-t border-border pt-3 text-base font-semibold"><dt>Estimated total</dt><dd class="tabular-nums">{{ $money($quote->total) }}</dd></div>
            @if ($quote->cautionDeposit)
                <p class="text-xs text-ink/70">Plus a refundable caution deposit of {{ $money($quote->cautionDeposit) }}.</p>
            @endif
            <p class="text-xs text-ink/70">Final rates are confirmed by our hosting team before any payment.</p>
        @else
            <p class="border-t border-border pt-3 text-ink/75">Rates for this home are shared on request.</p>
        @endif
    </dl>
</div>
