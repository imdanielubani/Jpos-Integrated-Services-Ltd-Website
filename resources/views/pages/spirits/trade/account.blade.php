<x-layouts.app :seo="$seo" page="Spirits trade account">
    <x-sections.form-page image="spirits/band-neft-pour" eyebrow="Premium Spirits · Trade account" title="Open a trade account."
        intro="For hotels, restaurants, bars and retailers who order regularly. Once approved, your account makes repeat orders simpler."
        :breadcrumbs="[['label' => 'Spirits', 'url' => route('spirits.index')], ['label' => 'Trade account', 'url' => null]]"
        :action="route('spirits.trade.store')" :outcome="$outcome" outcome-title="Trade account application" page="Spirits trade account" submit="Send application">

        @include('pages.spirits.trade._contact-fields', ['withType' => true])

        <fieldset class="mt-12 grid gap-6 sm:grid-cols-2">
            <legend class="mb-6 font-display text-heading">Your account</legend>
            <x-forms.input name="registration" label="CAC registration number" />
            <x-forms.input name="monthly_volume" label="Expected monthly volume" hint="A rough figure is fine." />
            <x-forms.textarea name="message" label="Anything else we should know?" class="sm:col-span-2" />
        </fieldset>

        <x-slot:aside>@include('pages.spirits.trade._aside', ['page' => 'Spirits trade account'])</x-slot:aside>
    </x-sections.form-page>
</x-layouts.app>
