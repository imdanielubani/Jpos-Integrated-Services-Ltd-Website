@props([
    'search' => null,          // App\Content\ApartmentSearch to prefill from
    'variant' => 'panel',      // panel: elevated card · inline: flat bar on listing pages
])

@php
    $maxGuests = config('jpos.apartments.max_guests');
    $initial = [
        'location' => $search?->location ?? '',
        'checkin' => $search?->checkin?->format('Y-m-d') ?? '',
        'checkout' => $search?->checkout?->format('Y-m-d') ?? '',
        'guests' => $search?->guests ?? 2,
        'max' => $maxGuests,
    ];
    $uid = 'search-'.\Illuminate\Support\Str::random(5);
@endphp

<form method="GET" action="{{ route('apartments.index') }}"
      x-data="staySearch(@js($initial))" x-on:submit="validate($event)" novalidate
      {{ $attributes->class([
          'stay-search text-ink',
          'rounded-sm bg-white p-5 shadow-lift sm:p-6 lg:p-3' => $variant === 'panel',
          'rounded-sm border border-border bg-white p-4 lg:p-3' => $variant === 'inline',
      ]) }}
      aria-label="Search apartments">
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-[1.15fr_1fr_1fr_0.9fr_auto] lg:gap-0">
        <div class="lg:border-r lg:border-border lg:px-4 lg:py-2">
            <label for="{{ $uid }}-location" class="field-label">Location</label>
            <select id="{{ $uid }}-location" name="location" x-model="location" class="field lg:min-h-11 lg:border-0 lg:px-0 lg:shadow-none lg:focus:shadow-none">
                <option value="">All locations</option>
                @foreach (config('jpos.locations') as $key => $city)
                    <option value="{{ $key }}" @selected($initial['location'] === $key)>{{ $city }}</option>
                @endforeach
            </select>
        </div>

        <div class="lg:border-r lg:border-border lg:px-4 lg:py-2">
            <label for="{{ $uid }}-checkin" class="field-label">Arrival</label>
            <input id="{{ $uid }}-checkin" type="date" name="checkin" x-model="checkin" x-on:change="onCheckin()"
                   :min="today" value="{{ $initial['checkin'] }}"
                   :aria-invalid="errors.checkin ? 'true' : 'false'" aria-describedby="{{ $uid }}-checkin-error"
                   class="field lg:min-h-11 lg:border-0 lg:px-0 lg:shadow-none lg:focus:shadow-none">
            <p id="{{ $uid }}-checkin-error" class="field-error" x-show="errors.checkin" x-text="errors.checkin" x-cloak role="alert"></p>
        </div>

        <div class="lg:border-r lg:border-border lg:px-4 lg:py-2">
            <label for="{{ $uid }}-checkout" class="field-label">Departure</label>
            <input id="{{ $uid }}-checkout" type="date" name="checkout" x-model="checkout"
                   :min="minCheckout" value="{{ $initial['checkout'] }}"
                   :aria-invalid="errors.checkout ? 'true' : 'false'" aria-describedby="{{ $uid }}-checkout-error"
                   class="field lg:min-h-11 lg:border-0 lg:px-0 lg:shadow-none lg:focus:shadow-none">
            <p id="{{ $uid }}-checkout-error" class="field-error" x-show="errors.checkout" x-text="errors.checkout" x-cloak role="alert"></p>
        </div>

        <div class="lg:px-4 lg:py-2">
            <span id="{{ $uid }}-guests-label" class="field-label">Guests</span>
            <div class="flex h-12 items-center justify-between rounded-xs border border-border bg-white px-1 lg:h-auto lg:border-0 lg:px-0"
                 role="group" aria-labelledby="{{ $uid }}-guests-label">
                <button type="button" class="tap flex items-center justify-center rounded-full text-ink transition-colors hover:bg-cream disabled:opacity-30"
                        x-on:click="guests = Math.max(1, guests - 1)" :disabled="guests <= 1" aria-label="Fewer guests">
                    <x-ui.icon name="minus" :size="18" />
                </button>
                <output class="min-w-16 text-center text-base font-medium tabular-nums" aria-live="polite">
                    <span x-text="guests">{{ $initial['guests'] }}</span> <span x-text="guests === 1 ? 'guest' : 'guests'">guests</span>
                </output>
                <button type="button" class="tap flex items-center justify-center rounded-full text-ink transition-colors hover:bg-cream disabled:opacity-30"
                        x-on:click="guests = Math.min(max, guests + 1)" :disabled="guests >= max" aria-label="More guests">
                    <x-ui.icon name="plus" :size="18" />
                </button>
                <input type="hidden" name="guests" :value="guests" value="{{ $initial['guests'] }}">
            </div>
        </div>

        <div class="sm:col-span-2 lg:col-span-1 lg:flex lg:items-stretch lg:pl-2">
            <button type="submit" class="btn-ink h-full w-full lg:w-auto lg:px-8">
                <x-ui.icon name="search" :size="18" /> Search
            </button>
        </div>
    </div>
</form>
