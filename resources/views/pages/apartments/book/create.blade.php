<x-layouts.app :seo="$seo" :page="'Booking: '.$apartment->name" :motion="false">
    <div class="bg-cream pb-24">
        @include('pages.apartments.book._layout-top', [
            'step' => 2, 'heading' => 'Your details',
            'back' => route('apartments.show', ['slug' => $apartment->slug, ...$search->toQuery()]), 'backLabel' => 'Back to the apartment',
        ])

        <div class="container-site mt-10 grid gap-12 lg:grid-cols-12 lg:gap-10">
            <form method="POST" action="{{ route('apartments.book.store', $apartment->slug) }}" class="relative lg:col-span-7" novalidate>
                @csrf
                <x-forms.honeypot />
                <x-forms.error-summary />
                <input type="hidden" name="checkin" value="{{ $search->checkin->format('Y-m-d') }}">
                <input type="hidden" name="checkout" value="{{ $search->checkout->format('Y-m-d') }}">
                <input type="hidden" name="guests" value="{{ $guests }}">

                <fieldset class="grid gap-6 sm:grid-cols-2">
                    <legend class="mb-6 font-display text-heading">Who is staying</legend>
                    <x-forms.input name="name" label="Full name" :value="$details['name'] ?? null" required autocomplete="name" class="sm:col-span-2" />
                    <x-forms.input name="email" type="email" label="Email" :value="$details['email'] ?? null" required autocomplete="email" />
                    <x-forms.input name="phone" type="tel" label="Phone or WhatsApp" :value="$details['phone'] ?? null" required autocomplete="tel" />
                </fieldset>

                <fieldset class="mt-12 grid gap-6 sm:grid-cols-2">
                    <legend class="mb-6 font-display text-heading">About your stay</legend>
                    <x-forms.input name="arrival_time" type="time" label="Expected arrival time" :value="$details['arrival_time'] ?? null" hint="Check in is from 2:00 pm." />
                    <x-forms.select name="purpose" label="Reason for your stay" :options="\App\Http\Requests\BookingDetailsRequest::PURPOSES" :value="$details['purpose'] ?? null" />
                    <x-forms.textarea name="requests" label="Anything we should prepare?" :value="$details['requests'] ?? null" class="sm:col-span-2"
                                      hint="Airport pickup, extra bedding, early arrival or anything else." />
                </fieldset>

                <x-forms.consent class="mt-10" />

                <button type="submit" name="step" value="review" class="btn-ink mt-8 w-full sm:w-auto">Review your request <x-ui.icon name="arrow-right" :size="18" /></button>
            </form>

            <aside class="lg:col-span-4 lg:col-start-9" aria-label="Your stay">
                <div class="lg:sticky lg:top-28">
                    @include('pages.apartments.book._summary', ['checkin' => $search->checkin, 'checkout' => $search->checkout])
                </div>
            </aside>
        </div>
    </div>
</x-layouts.app>
