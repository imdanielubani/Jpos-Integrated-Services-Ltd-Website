@php
    $type = \App\Content\PropertyRepository::TYPES[$property->type] ?? $property->type;
    $facts = array_filter([
        'Listing' => $type,
        'Bedrooms' => $property->bedrooms,
        'Bathrooms' => $property->bathrooms,
        'Size' => $property->size_sqm ? number_format($property->size_sqm).' m²' : null,
        'Title' => $property->title_document,
    ]);
@endphp

<x-layouts.app :seo="$seo" :page="$property->title">
    <article>
        <x-sections.page-header title-id="property-title"
            :eyebrow="$property->area ? $property->area.', '.$property->city : $property->city"
            :title="$property->title" :image="$property->photos[0]['src'] ?? 'real-estate/for-sale-abuja-tower'"
            :breadcrumbs="[
                ['label' => 'Real estate', 'url' => route('real-estate.index')],
                ['label' => 'Listings', 'url' => route('real-estate.listings')],
                ['label' => $property->title, 'url' => null],
            ]">
            <p class="mt-10 font-display text-title lg:mt-14" data-reveal>
                {{ $property->price ? \App\Support\Money::naira($property->price) : 'Price on request' }}
                @if ($property->price && $property->price_period)<span class="font-sans text-base text-cream/70">/ {{ $property->price_period }}</span>@endif
            </p>
        </x-sections.page-header>

        @if ($property->photos)
            <section class="bg-cream pt-12 pb-12 lg:pt-16" aria-label="Photos of {{ $property->title }}">
                <div class="container-site">
                    @include('partials.gallery', ['photos' => $property->photos, 'label' => $property->title])
                </div>
            </section>
        @else
            <div class="bg-cream pt-12 lg:pt-16"></div>
        @endif

        <section class="bg-cream pb-24 lg:pb-32">
            <div class="container-site grid gap-14 lg:grid-cols-12 lg:gap-10">
                <div class="lg:col-span-7">
                    @if ($facts)
                        <dl class="grid grid-cols-2 gap-px overflow-hidden rounded-md bg-border sm:grid-cols-3">
                            @foreach ($facts as $label => $value)
                                <div class="bg-white px-5 py-4"><dt class="field-label">{{ $label }}</dt><dd class="font-medium">{{ $value }}</dd></div>
                            @endforeach
                        </dl>
                    @endif

                    <p class="mt-10 font-display text-title text-balance">{{ $property->summary }}</p>
                    <div class="mt-8 space-y-5 text-ink/80">
                        @foreach ($property->description ?? [] as $paragraph)<p>{{ $paragraph }}</p>@endforeach
                    </div>

                    @if ($property->features)
                        <section class="mt-14 border-t border-border pt-10" aria-labelledby="features-title">
                            <h2 id="features-title" class="text-heading">Features</h2>
                            <ul class="mt-6 grid gap-x-8 gap-y-4 sm:grid-cols-2">
                                @foreach ($property->features as $feature)
                                    <li class="flex items-start gap-3"><x-ui.icon name="check" :size="18" class="mt-0.5 shrink-0 text-brass-dark" /> {{ $feature }}</li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    <p class="mt-14 border-t border-border pt-8 text-sm text-ink/70">Title documents are shared on request for review by you and your lawyer. Please carry out your own checks before making any payment.</p>
                </div>

                <aside id="enquire" class="scroll-mt-28 lg:col-span-5 lg:col-start-8" aria-labelledby="enquire-title">
                    <div class="lg:sticky lg:top-28">
                        @if ($outcome)
                            <x-forms.outcome title="Property enquiry" :reference="$outcome['reference'] ?? null" :summary="$outcome['summary']" :whatsapp="$outcome['whatsapp']" :page="$property->title" />
                        @else
                            <form method="POST" action="{{ route('real-estate.enquire', $property->slug) }}" class="relative rounded-md bg-white p-6 shadow-lift ring-1 ring-border sm:p-7" novalidate>
                                @csrf
                                <x-forms.honeypot />
                                <h2 id="enquire-title" class="text-heading">Enquire about this property</h2>
                                <x-forms.error-summary />
                                <div class="mt-6 grid gap-5">
                                    <x-forms.select name="interest" label="I would like to" :options="\App\Http\Requests\RealEstate\PropertyEnquiryRequest::INTERESTS" required />
                                    <x-forms.input name="name" label="Full name" required autocomplete="name" />
                                    <x-forms.input name="email" type="email" label="Email" required autocomplete="email" />
                                    <x-forms.input name="phone" type="tel" label="Phone or WhatsApp" required autocomplete="tel" />
                                    <x-forms.textarea name="message" label="Message" rows="3" />
                                    <x-forms.consent />
                                </div>
                                <button type="submit" class="btn-ink mt-6 w-full">Send enquiry <x-ui.icon name="arrow-right" :size="18" /></button>
                                <a href="{{ \App\Support\WhatsApp::link($property->title) }}" target="_blank" rel="noopener" class="mt-4 flex min-h-11 items-center justify-center gap-2 text-sm font-semibold hover:text-brass-dark">
                                    <x-ui.icon name="whatsapp" :size="18" /> Ask on WhatsApp<span class="sr-only"> (opens in a new tab)</span>
                                </a>
                            </form>
                        @endif
                    </div>
                </aside>
            </div>
        </section>

        @if ($related->isNotEmpty())
            <section class="border-t border-border bg-cream py-20" aria-labelledby="related-title">
                <div class="container-site">
                    <h2 id="related-title" class="text-title">More listings</h2>
                    <div class="mt-10 grid gap-x-6 gap-y-14 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($related as $other)<x-cards.property :property="$other" />@endforeach
                    </div>
                </div>
            </section>
        @endif
    </article>
</x-layouts.app>
