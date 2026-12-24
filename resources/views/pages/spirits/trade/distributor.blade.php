<x-layouts.app :seo="$seo" page="Spirits distributor">
    <x-sections.form-page image="spirits/band-teeling-bar" eyebrow="Premium Spirits · Distribution" title="Distribute the portfolio in your region."
        intro="For established distributors and wholesalers in Nigeria. Tell us about your company, your reach and the brands you already carry."
        :breadcrumbs="[['label' => 'Spirits', 'url' => route('spirits.index')], ['label' => 'Become a distributor', 'url' => null]]"
        :action="route('spirits.distributor.store')" :outcome="$outcome" outcome-title="Distributor application" page="Spirits distributor" submit="Send application">

        @include('pages.spirits.trade._contact-fields', ['legend' => 'Your company', 'businessLabel' => 'Company name'])

        <fieldset class="mt-12 grid gap-6 sm:grid-cols-2">
            <legend class="mb-6 font-display text-heading">Your distribution</legend>
            <x-forms.input name="regions" label="Regions or states you cover" required class="sm:col-span-2" hint="For example, FCT, Nasarawa and Niger." />
            <x-forms.input name="registration" label="CAC registration number" />
            <x-forms.input name="years" type="number" label="Years in business" min="0" max="100" inputmode="numeric" />
            <x-forms.input name="current_brands" label="Brands you currently distribute" class="sm:col-span-2" />
            <x-forms.select name="storage" label="Do you have bonded or secure storage?" :options="['yes' => 'Yes', 'no' => 'No']" />
            <x-forms.textarea name="message" label="Tell us more about your business" class="sm:col-span-2" />
        </fieldset>

        <x-slot:aside>@include('pages.spirits.trade._aside', ['page' => 'Spirits distributor'])</x-slot:aside>
    </x-sections.form-page>
</x-layouts.app>
