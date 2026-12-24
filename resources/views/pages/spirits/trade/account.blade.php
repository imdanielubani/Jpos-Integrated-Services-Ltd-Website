@php($head = \App\Content\PageContent::section('spirits.forms', 'trade'))
<x-layouts.app :seo="$seo" page="Spirits trade account">
    <x-sections.form-page :image="$head['image']['src']" :eyebrow="$head['eyebrow']" :title="$head['title']"
        :intro="$head['intro']"
        :breadcrumbs="[['label' => 'Spirits', 'url' => route('spirits.index')], ['label' => 'Trade account', 'url' => null]]"
        :action="route('spirits.trade.store')" :outcome="$outcome" outcome-title="Trade account application" page="Spirits trade account" :submit="$head['submit']">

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
