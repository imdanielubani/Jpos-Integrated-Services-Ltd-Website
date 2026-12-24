<x-admin.layout title="Listings" section="real-estate" heading="Real estate" subheading="Property listings on the website. Only publish details confirmed with the owner and their documents.">
    <x-slot:subnav><x-admin.real-estate-nav /></x-slot:subnav>

    <x-admin.page-head title="Listings">
        <x-slot:actions>
            <form method="GET" class="flex gap-2">
                <label for="type" class="sr-only">Type</label>
                <select id="type" name="type" class="input w-auto" onchange="this.form.requestSubmit()">
                    <option value="">Every type</option>
                    @foreach (\App\Content\PropertyRepository::TYPES as $key => $label)
                        <option value="{{ $key }}" @selected($type === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <label for="status" class="sr-only">Status</label>
                <select id="status" name="status" class="input w-auto" onchange="this.form.requestSubmit()">
                    <option value="">Every status</option>
                    @foreach (\App\Models\Property::STATUSES as $key => $label)
                        <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                    @endforeach
                    @can('properties.delete')<option value="deleted" @selected($status === 'deleted')>Deleted</option>@endcan
                </select>
            </form>
            @can('properties.manage')
                <a href="{{ route('admin.properties.create') }}" class="btn-primary"><x-ui.icon name="plus" :size="16" /> Add listing</a>
            @endcan
        </x-slot:actions>
    </x-admin.page-head>

    @if ($properties->isEmpty())
        <x-admin.empty title="No listings here">{{ $status || $type ? 'Nothing matches these filters.' : 'The website says no listings are available until one is published.' }}</x-admin.empty>
    @else
        <ul class="grid gap-3">
            @foreach ($properties as $property)
                <li class="card flex flex-wrap items-center gap-4 p-4 sm:p-4">
                    <div class="h-16 w-24 shrink-0 overflow-hidden rounded-xl bg-mist">
                        @if ($property->images->first())
                            <x-ui.picture :src="$property->images->first()->src" alt="" sizes="96px" class="size-full object-cover" />
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="font-medium">{{ $property->title }}</p>
                        <p class="text-sm text-ink/65">{{ \App\Content\PropertyRepository::TYPES[$property->type] ?? $property->type }} · {{ $property->area ? $property->area.', ' : '' }}{{ $property->city }}
                            · {{ $property->price ? \App\Support\Money::naira($property->price).($property->price_period ? ' a '.$property->price_period : '') : 'Price on request' }}</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        @if ($property->trashed())
                            <span class="chip bg-danger/10 text-danger">Deleted</span>
                        @else
                            <x-admin.status :status="$property->status" :label="\App\Models\Property::STATUSES[$property->status]" />
                        @endif
                        @if ($property->verified)<span class="chip bg-success/12 text-success">Verified</span>@endif
                        @if ($enquiries[$property->id] ?? 0)<span class="chip bg-info/12 text-info">{{ $enquiries[$property->id] }} {{ \Illuminate\Support\Str::plural('enquiry', $enquiries[$property->id]) }}</span>@endif
                    </div>
                    @if ($property->trashed())
                        @can('properties.delete')
                            <form method="POST" action="{{ route('admin.properties.restore', $property->id) }}">@csrf<button type="submit" class="btn-light">Restore</button></form>
                        @endcan
                    @else
                        <a href="{{ route('admin.properties.edit', $property) }}" class="btn-light"><x-ui.icon name="edit" :size="16" /> Edit</a>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif
</x-admin.layout>
