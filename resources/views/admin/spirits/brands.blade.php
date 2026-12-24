<x-admin.layout title="Brands" section="spirits" heading="Premium spirits" subheading="The brand portfolio shown to verified trade visitors. Prices are never shown on the website.">
    <x-slot:subnav><x-admin.spirits-nav /></x-slot:subnav>

    <x-admin.page-head title="Brands">
        <x-slot:actions>
            <form method="GET">
                <label for="status" class="sr-only">Status</label>
                <select id="status" name="status" class="input w-auto" onchange="this.form.requestSubmit()">
                    <option value="">Every status</option>
                    @foreach (\App\Models\Brand::STATUSES as $key => $label)
                        <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                    @endforeach
                    @can('spirits.delete')<option value="deleted" @selected($status === 'deleted')>Deleted</option>@endcan
                </select>
            </form>
            @can('spirits.manage')
                <a href="{{ route('admin.brands.create') }}" class="btn-primary"><x-ui.icon name="plus" :size="16" /> Add brand</a>
            @endcan
        </x-slot:actions>
    </x-admin.page-head>

    @if ($brands->isEmpty())
        <x-admin.empty title="No brands here">{{ $status ? 'Nothing has this status.' : 'Add a brand to show it in the catalogue.' }}</x-admin.empty>
    @else
        <ul class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($brands as $brand)
                <li class="card flex gap-4 p-4 sm:p-4">
                    <div class="grid h-24 w-16 shrink-0 place-items-center overflow-hidden rounded-xl bg-cream">
                        @if ($brand->image)
                            <x-ui.picture :src="$brand->image" alt="" sizes="64px" class="max-h-full w-auto object-contain" />
                        @else
                            <x-ui.icon name="glass" :size="22" class="text-ink/40" />
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="font-medium">{{ $brand->name }}</p>
                        <p class="text-sm text-ink/65">{{ $brand->category }}@if ($brand->abv) · {{ rtrim(rtrim(number_format($brand->abv, 1), '0'), '.') }}% @endif</p>
                        <div class="mt-2 flex flex-wrap gap-1.5">
                            @if ($brand->trashed())
                                <span class="chip bg-danger/10 text-danger">Deleted</span>
                            @else
                                <x-admin.status :status="$brand->status" :label="\App\Models\Brand::STATUSES[$brand->status]" />
                            @endif
                            @if ($brand->featured)<span class="chip bg-brass/20 text-[#6b5120]">Featured</span>@endif
                        </div>
                        <div class="mt-3 flex gap-2">
                            @if ($brand->trashed())
                                @can('spirits.delete')
                                    <form method="POST" action="{{ route('admin.brands.restore', $brand->id) }}">@csrf<button type="submit" class="btn-light">Restore</button></form>
                                @endcan
                            @else
                                <a href="{{ route('admin.brands.edit', $brand) }}" class="btn-light"><x-ui.icon name="edit" :size="16" /> Edit</a>
                            @endif
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</x-admin.layout>
