@php
    use App\Support\TextList;
    $editing = $property->exists;
@endphp

<x-admin.layout :title="$editing ? $property->title : 'Add listing'" section="real-estate" :heading="$editing ? $property->title : 'Add a listing'" subheading="Mark a listing verified only after the title documents have been checked.">
    <x-slot:subnav><x-admin.real-estate-nav /></x-slot:subnav>
    <a href="{{ route('admin.properties.list') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm text-ink/70 hover:text-ink"><x-ui.icon name="arrow-left" :size="14" /> All listings</a>

    <form method="POST" action="{{ $editing ? route('admin.properties.update', $property) : route('admin.properties.store') }}" class="grid gap-4 lg:grid-cols-3" novalidate>
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="space-y-4 lg:col-span-2">
            <section class="card space-y-4">
                <h3 class="text-lg">The property</h3>
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.field name="title" label="Title" :value="$property->title" required class="sm:col-span-2" />
                    <x-admin.field name="slug" label="Web address" :value="$property->slug" help="Leave empty to build it from the title." class="sm:col-span-2" />
                    <x-admin.field name="type" label="Listing type" type="select" :options="\App\Content\PropertyRepository::TYPES" :value="$property->type" required />
                    <x-admin.field name="title_document" label="Title document" :value="$property->title_document" placeholder="For example Certificate of Occupancy" />
                    <x-admin.field name="city_key" label="City" type="select" :options="config('jpos.locations')" :value="$property->city_key" required />
                    <x-admin.field name="area" label="Area or district" :value="$property->area" />
                </div>
                <x-admin.field name="summary" label="Summary" type="textarea" rows="2" :value="$property->summary" required />
                <x-admin.field name="description" label="Description" type="textarea" rows="7" :value="TextList::toParagraphs($property->description)" required help="Leave a blank line between paragraphs." />
                <x-admin.field name="features" label="Features" type="textarea" rows="5" :value="TextList::toLines($property->features)" help="One per line." />
            </section>

            <section class="card space-y-4">
                <h3 class="text-lg">Price and size</h3>
                <div class="grid gap-4 sm:grid-cols-3">
                    <x-admin.field name="price" label="Price in naira" type="number" min="0" step="1000" :value="$property->price" help="Leave empty for Price on request." />
                    <x-admin.field name="price_period" label="Rent paid" type="select" :options="['' => 'Not a rental', 'year' => 'Per year', 'month' => 'Per month']" :value="$property->price_period" />
                    <x-admin.field name="size_sqm" label="Size in square metres" type="number" min="1" :value="$property->size_sqm" />
                    <x-admin.field name="bedrooms" label="Bedrooms" type="number" min="0" :value="$property->bedrooms" />
                    <x-admin.field name="bathrooms" label="Bathrooms" type="number" min="0" :value="$property->bathrooms" />
                </div>
            </section>

            <section class="card"><x-admin.photo-list :photos="$photos" folder="properties" /></section>

            <section class="card space-y-4">
                <h3 class="text-lg">Documents and map</h3>
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.field name="floor_plan" label="Floor plan address" type="url" :value="$property->floor_plan" />
                    <x-admin.field name="brochure" label="Brochure address" type="url" :value="$property->brochure" />
                    <x-admin.field name="latitude" label="Latitude" type="number" step="0.0000001" :value="$property->latitude" />
                    <x-admin.field name="longitude" label="Longitude" type="number" step="0.0000001" :value="$property->longitude" />
                </div>
                <p class="text-xs text-ink/60">Upload PDFs to the media library and paste their address here.</p>
            </section>
        </div>

        <aside class="space-y-4">
            <section class="card space-y-4 lg:sticky lg:top-4">
                <h3 class="text-lg">Visibility</h3>
                <x-admin.field name="status" label="Status" type="select" :options="\App\Models\Property::STATUSES" :value="$property->status" />
                <x-admin.toggle name="featured" label="Feature on the homepage" :checked="$property->featured" />
                <x-admin.toggle name="verified" label="Documents verified" :checked="$property->verified" help="Shows the verified badge and listing details for search engines." />
                <x-admin.field name="listed_at" label="Listed on" type="date" :value="$property->listed_at?->format('Y-m-d')" />
                <x-admin.field name="sort_order" label="Position" type="number" min="0" :value="$property->sort_order" />
                @can('properties.manage')
                    <button type="submit" class="btn-primary w-full">{{ $editing ? 'Save changes' : 'Create listing' }}</button>
                @endcan
                @if ($editing && $property->isPublished())
                    <a href="{{ route('real-estate.show', $property->slug) }}" target="_blank" rel="noopener" class="btn-light w-full"><x-ui.icon name="eye" :size="16" /> View on the website</a>
                @endif
            </section>
        </aside>
    </form>

    @if ($editing)
        @can('properties.delete')
            <section class="card mt-4 max-w-md" x-data="confirmAction">
                <h3 class="text-lg">Delete</h3>
                <p class="mt-1 text-sm text-ink/65">Removes the listing from the website. Enquiries about it are kept.</p>
                <form method="POST" action="{{ route('admin.properties.destroy', $property) }}" class="mt-4">
                    @csrf @method('DELETE')
                    <button type="button" class="btn-danger" x-on:click="ask($event)"><x-ui.icon name="trash" :size="16" /> Delete listing</button>
                </form>
                <x-admin.confirm title="Delete this listing?">It disappears from the website straight away. You can restore it later.</x-admin.confirm>
            </section>
        @endcan
    @endif
</x-admin.layout>
