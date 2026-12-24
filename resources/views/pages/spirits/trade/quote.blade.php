@php($head = \App\Content\PageContent::section('spirits.forms', 'quote'))
<x-layouts.app :seo="$seo" page="Spirits quote">
    <x-sections.form-page :image="$head['image']['src']" :eyebrow="$head['eyebrow']" :title="$head['title']"
        :intro="$head['intro']"
        :breadcrumbs="[['label' => 'Spirits', 'url' => route('spirits.index')], ['label' => 'Request a quote', 'url' => null]]"
        :action="route('spirits.quote.store')" :outcome="$outcome" outcome-title="Quote request" page="Spirits quote" :submit="$head['submit']">

        @include('pages.spirits.trade._contact-fields', ['withType' => true])

        <fieldset class="mt-12">
            <legend class="mb-2 font-display text-heading">Brands</legend>
            <p class="mb-6 text-sm text-ink/70">Choose every brand you would like pricing for.</p>
            @php($chosen = old('brands', $preselected))
            <ul class="grid gap-3 sm:grid-cols-2" @error('brands') aria-describedby="f-brands-error" @enderror>
                @foreach ($brands as $brand)
                    <li>
                        <label class="flex min-h-14 cursor-pointer items-center gap-3 rounded-sm border border-border bg-white px-4 py-3 has-[:checked]:border-ink has-[:checked]:ring-1 has-[:checked]:ring-ink">
                            <input type="checkbox" name="brands[]" value="{{ $brand->slug }}" @checked(in_array($brand->slug, $chosen, true)) class="size-5 shrink-0 accent-ink">
                            <span><span class="block font-medium">{{ $brand->name }}</span><span class="block text-xs text-ink/70">{{ $brand->style }}</span></span>
                        </label>
                    </li>
                @endforeach
            </ul>
            @error('brands')<p id="f-brands-error" class="field-error">{{ $message }}</p>@enderror
        </fieldset>

        <fieldset class="mt-12 grid gap-6 sm:grid-cols-2">
            <legend class="mb-6 font-display text-heading">Your order</legend>
            <x-forms.input name="volume" label="Estimated volume" hint="For example, 5 cases of each, or 60 bottles a month." />
            <x-forms.select name="frequency" label="How often you order" :options="\App\Http\Requests\Spirits\QuoteRequest::FREQUENCIES" />
            <x-forms.textarea name="message" label="Anything else we should know?" class="sm:col-span-2" />
        </fieldset>

        <x-slot:aside>@include('pages.spirits.trade._aside', ['page' => 'Spirits quote'])</x-slot:aside>
    </x-sections.form-page>
</x-layouts.app>
