<x-layouts.app :seo="$seo" page="List your property">
    <x-sections.form-page eyebrow="Jpos Real Estate · Property owners" title="List your property with Jpos."
        intro="Selling or letting a home, land or commercial space? Share the details and our property team will contact you to arrange a visit."
        image="real-estate/band-aerial-neighbourhood"
        :breadcrumbs="[['label' => 'Real estate', 'url' => route('real-estate.index')], ['label' => 'List your property', 'url' => null]]"
        :action="route('real-estate.list.store')" :outcome="$outcome" outcome-title="Property listing request" page="List your property" submit="Send property details">

        <fieldset class="grid gap-6 sm:grid-cols-2">
            <legend class="mb-6 font-display text-heading">About you</legend>
            <x-forms.input name="name" label="Full name" required autocomplete="name" class="sm:col-span-2" />
            <x-forms.input name="email" type="email" label="Email" required autocomplete="email" />
            <x-forms.input name="phone" type="tel" label="Phone or WhatsApp" required autocomplete="tel" />
            <x-forms.select name="relationship" label="Your relationship to the property" :options="\App\Http\Requests\RealEstate\ListPropertyRequest::RELATIONSHIPS" required class="sm:col-span-2" />
        </fieldset>

        <fieldset class="mt-12 grid gap-6 sm:grid-cols-2">
            <legend class="mb-6 font-display text-heading">About the property</legend>
            <x-forms.select name="type" label="Listing type" :options="\App\Content\PropertyRepository::TYPES" required />
            <x-forms.input name="city" label="City" required autocomplete="address-level2" />
            <x-forms.input name="area" label="Area or neighbourhood" required class="sm:col-span-2" />
            <x-forms.input name="bedrooms" type="number" label="Bedrooms" min="0" max="30" inputmode="numeric" />
            <x-forms.input name="price" label="Asking price or rent" hint="In naira. Leave blank if you would like advice." />
            <x-forms.input name="title_document" label="Title document" hint="For example, Certificate of Occupancy." class="sm:col-span-2" />
            <x-forms.textarea name="description" label="Describe the property" required rows="5" class="sm:col-span-2" hint="Size, condition, features and anything a buyer or tenant should know." />
        </fieldset>

        <x-slot:aside>
            <div class="rounded-md bg-white p-7 ring-1 ring-border">
                <p class="eyebrow text-brass-dark">What happens next</p>
                <ol class="mt-5 space-y-4 text-sm text-ink/80">
                    <li class="flex gap-3"><span class="font-semibold text-brass-dark">1</span> We call you to talk through the property and your goals.</li>
                    <li class="flex gap-3"><span class="font-semibold text-brass-dark">2</span> We visit, review documents and agree how it will be marketed.</li>
                    <li class="flex gap-3"><span class="font-semibold text-brass-dark">3</span> Your listing goes live with photographs taken for it.</li>
                </ol>
            </div>
            <div class="rounded-md bg-ink p-7 text-cream" data-surface="dark">
                <p class="eyebrow text-brass">Photos and documents</p>
                <p class="mt-3 text-sm text-cream/80">Please do not upload documents here. Our team will tell you how to share photographs and title documents securely once we have spoken.</p>
                <a href="{{ \App\Support\WhatsApp::link('List your property') }}" target="_blank" rel="noopener" class="mt-5 inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-brass"><x-ui.icon name="whatsapp" :size="18" /> WhatsApp the property team<span class="sr-only"> (opens in a new tab)</span></a>
            </div>
        </x-slot:aside>
    </x-sections.form-page>
</x-layouts.app>
