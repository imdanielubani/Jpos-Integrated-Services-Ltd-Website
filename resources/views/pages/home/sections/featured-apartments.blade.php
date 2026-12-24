@if ($featuredApartments->isNotEmpty())
    <section class="section-y bg-white" aria-labelledby="featured-apartments-title">
        <div class="container-site">
            <div class="grid-site mb-12 items-end gap-y-6 lg:mb-16">
                <div class="col-span-full lg:col-span-7">
                    <p class="eyebrow mb-5 text-brass-dark" data-reveal>Featured apartments</p>
                    <h2 id="featured-apartments-title" class="text-display" data-reveal="lines">Homes our guests return to.</h2>
                </div>
                <div class="col-span-full lg:col-span-4 lg:col-start-9" data-reveal>
                    <p class="flex items-start gap-3 rounded-sm border-l-2 border-brass bg-cream px-5 py-4 text-sm text-ink/80">
                        <x-ui.icon name="key" :size="18" class="mt-0.5 text-brass-dark" />
                        <span>{{ config('jpos.apartments.direct_booking_incentive') }}</span>
                    </p>
                </div>
            </div>

            <div class="grid gap-x-6 gap-y-14 sm:grid-cols-2 lg:grid-cols-3" data-stagger="0.15">
                @foreach ($featuredApartments as $apartment)
                    <x-cards.apartment :apartment="$apartment" data-reveal-item :class="$loop->iteration === 2 ? 'lg:mt-16' : ''" />
                @endforeach
            </div>

            <div class="mt-16 flex flex-col items-start justify-between gap-6 border-t border-border pt-8 sm:flex-row sm:items-center" data-reveal>
                <p class="max-w-xl text-sm text-ink/75">
                    Ask us for current rates and availability on
                    <a href="{{ \App\Support\WhatsApp::link('Home') }}" target="_blank" rel="noopener" class="link-underline -my-2 inline-block py-2 font-semibold text-ink">WhatsApp</a>
                    or call <a href="tel:{{ preg_replace('/\s+/', '', config('jpos.contact.phone_primary')) }}" class="link-underline -my-2 inline-block py-2 font-semibold text-ink">{{ config('jpos.contact.phone_primary') }}</a>.
                </p>
                <a href="{{ route('apartments.index') }}" class="btn-outline shrink-0">View all apartments <x-ui.icon name="arrow-right" :size="16" /></a>
            </div>
        </div>
    </section>
@endif
