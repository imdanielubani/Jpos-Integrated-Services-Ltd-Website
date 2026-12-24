@php
    use App\Support\TextList;
    $editing = $brand->exists;
@endphp

<x-admin.layout :title="$editing ? $brand->name : 'Add brand'" section="spirits" :heading="$editing ? $brand->name : 'Add a brand'" subheading="Only publish facts confirmed by the brand owner: strength, sizes and awards included.">
    <x-slot:subnav><x-admin.spirits-nav /></x-slot:subnav>
    <a href="{{ route('admin.brands.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm text-ink/70 hover:text-ink"><x-ui.icon name="arrow-left" :size="14" /> All brands</a>

    <form method="POST" action="{{ $editing ? route('admin.brands.update', $brand) : route('admin.brands.store') }}" class="grid gap-4 lg:grid-cols-3" novalidate>
        @csrf
        @if ($editing) @method('PUT') @endif
        <datalist id="categories">@foreach ($categories as $category)<option value="{{ $category }}"></option>@endforeach</datalist>

        <div class="space-y-4 lg:col-span-2">
            <section class="card space-y-4">
                <h3 class="text-lg">The brand</h3>
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.field name="name" label="Name" :value="$brand->name" required class="sm:col-span-2" />
                    <x-admin.field name="slug" label="Web address" :value="$brand->slug" help="Leave empty to build it from the name." />
                    <x-admin.field name="house" label="Producer or house" :value="$brand->house" />
                    <x-admin.field name="category" label="Category" :value="$brand->category" list="categories" required help="For example Cognac or Tequila." />
                    <x-admin.field name="style" label="Style" :value="$brand->style" placeholder="For example VSOP" />
                    <x-admin.field name="abv" label="Strength (ABV %)" type="number" step="0.1" min="0" max="100" :value="$brand->abv" />
                    <x-admin.field name="origin" label="Origin" :value="$brand->origin" />
                    <x-admin.field name="sizes" label="Bottle sizes" :value="implode(', ', $brand->sizes ?? [])" help="Separate with commas, for example 70cl, 1L." class="sm:col-span-2" />
                </div>
            </section>

            <section class="card space-y-4">
                <h3 class="text-lg">For trade buyers</h3>
                <x-admin.field name="story" label="Story" type="textarea" rows="4" :value="$brand->story" />
                <x-admin.field name="tasting_notes" label="Tasting notes" type="textarea" rows="3" :value="$brand->tasting_notes" />
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.field name="serving" label="Serving suggestions" type="textarea" rows="4" :value="TextList::toLines($brand->serving)" help="One per line." />
                    <x-admin.field name="awards" label="Awards" type="textarea" rows="4" :value="TextList::toLines($brand->awards)" help="One per line. Only awards the producer has published." />
                </div>
                <x-admin.field name="trade_use" label="Best for" type="textarea" rows="2" :value="$brand->trade_use" placeholder="Hotel bars, lounges, gifting" />
            </section>

            <section class="card space-y-4">
                <x-admin.photo-list :photos="$photos" folder="spirits" :max="1" label="Bottle photo" />
                <x-admin.field name="spec_sheet" label="Spec sheet address" type="url" :value="$brand->spec_sheet" help="Upload the PDF to the media library and paste its address here." />
                <x-admin.field name="source" label="Source of the facts" type="url" :value="$brand->source" help="The producer's page the details come from. Not shown on the website." />
            </section>
        </div>

        <aside class="space-y-4">
            <section class="card space-y-4 lg:sticky lg:top-4">
                <h3 class="text-lg">Visibility</h3>
                <x-admin.field name="status" label="Status" type="select" :options="\App\Models\Brand::STATUSES" :value="$brand->status" />
                <x-admin.toggle name="featured" label="Feature on the spirits page" :checked="$brand->featured" />
                <x-admin.field name="sort_order" label="Position" type="number" min="0" :value="$brand->sort_order" />
                @can('spirits.manage')
                    <button type="submit" class="btn-primary w-full">{{ $editing ? 'Save changes' : 'Create brand' }}</button>
                @endcan
            </section>
        </aside>
    </form>

    @if ($editing)
        @can('spirits.delete')
            <section class="card mt-4 max-w-md" x-data="confirmAction">
                <h3 class="text-lg">Delete</h3>
                <p class="mt-1 text-sm text-ink/65">Removes the brand from the catalogue. Quote requests that mention it are kept.</p>
                <form method="POST" action="{{ route('admin.brands.destroy', $brand) }}" class="mt-4">
                    @csrf @method('DELETE')
                    <button type="button" class="btn-danger" x-on:click="ask($event)"><x-ui.icon name="trash" :size="16" /> Delete brand</button>
                </form>
                <x-admin.confirm title="Delete {{ $brand->name }}?">It disappears from the catalogue straight away. You can restore it later.</x-admin.confirm>
            </section>
        @endcan
    @endif
</x-admin.layout>
