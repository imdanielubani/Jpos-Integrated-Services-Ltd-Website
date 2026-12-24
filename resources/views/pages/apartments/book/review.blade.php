<x-layouts.app :seo="$seo" :page="'Booking review: '.$apartment->name" :motion="false">
    <div class="bg-cream pb-24">
        @include('pages.apartments.book._layout-top', [
            'step' => 3, 'heading' => 'Review your request',
            'back' => route('apartments.book', ['slug' => $apartment->slug, 'checkin' => $details['checkin'], 'checkout' => $details['checkout'], 'guests' => $details['guests']]),
            'backLabel' => 'Edit your details',
        ])

        <div class="container-site mt-10 grid gap-12 lg:grid-cols-12 lg:gap-10">
            <div class="lg:col-span-7">
                <section class="rounded-md bg-white p-6 ring-1 ring-border sm:p-8" aria-labelledby="guest-title">
                    <h2 id="guest-title" class="text-heading">Guest details</h2>
                    <dl class="mt-6 grid gap-5 sm:grid-cols-2">
                        <div><dt class="field-label">Full name</dt><dd>{{ $details['name'] }}</dd></div>
                        <div><dt class="field-label">Email</dt><dd class="break-all">{{ $details['email'] }}</dd></div>
                        <div><dt class="field-label">Phone</dt><dd>{{ $details['phone'] }}</dd></div>
                        @if (! empty($details['arrival_time']))<div><dt class="field-label">Arrival time</dt><dd>{{ $details['arrival_time'] }}</dd></div>@endif
                        @if (! empty($details['purpose']))<div><dt class="field-label">Reason for stay</dt><dd>{{ \App\Http\Requests\BookingDetailsRequest::PURPOSES[$details['purpose']] }}</dd></div>@endif
                        @if (! empty($details['requests']))<div class="sm:col-span-2"><dt class="field-label">Requests</dt><dd class="whitespace-pre-line">{{ $details['requests'] }}</dd></div>@endif
                    </dl>
                </section>

                <section class="mt-8 rounded-md border border-border p-6 sm:p-8" aria-labelledby="next-title">
                    <h2 id="next-title" class="text-heading">What happens next</h2>
                    <ol class="mt-5 space-y-3 text-ink/80">
                        <li class="flex gap-3"><span class="font-semibold text-brass-dark">1</span> Our hosting team checks your dates and confirms the final rate.</li>
                        <li class="flex gap-3"><span class="font-semibold text-brass-dark">2</span> You receive payment details and house guidance directly from us.</li>
                        <li class="flex gap-3"><span class="font-semibold text-brass-dark">3</span> Your stay is confirmed once payment is received. No payment is taken on this website.</li>
                    </ol>
                </section>

                <form method="POST" action="{{ route('apartments.book.store', $apartment->slug) }}" class="relative mt-8">
                    @csrf
                    <x-forms.honeypot />
                    @foreach ($details as $key => $value)
                        @if ($value !== null && $value !== '')<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endif
                    @endforeach
                    <input type="hidden" name="consent" value="1">
                    <button type="submit" name="step" value="confirm" class="btn-ink w-full sm:w-auto">Send booking request <x-ui.icon name="arrow-right" :size="18" /></button>
                </form>
            </div>

            <aside class="lg:col-span-4 lg:col-start-9" aria-label="Your stay">
                <div class="lg:sticky lg:top-28">
                    @include('pages.apartments.book._summary', ['guests' => $details['guests']])
                </div>
            </aside>
        </div>
    </div>
</x-layouts.app>
