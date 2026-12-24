<x-admin.layout title="Apartments" section="apartments" heading="Serviced apartments" subheading="Apartments shown on the website, in this order. Only published apartments are visible to guests.">
    <x-slot:subnav><x-admin.apartments-nav /></x-slot:subnav>

    <x-admin.page-head title="All apartments">
        <x-slot:actions>
            <form method="GET" class="flex gap-2">
                <label for="status" class="sr-only">Status</label>
                <select id="status" name="status" class="input w-auto" onchange="this.form.requestSubmit()">
                    <option value="">Every status</option>
                    @foreach (\App\Models\Apartment::STATUSES as $key => $label)
                        <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                    @endforeach
                    @can('apartments.delete')<option value="deleted" @selected($status === 'deleted')>Deleted</option>@endcan
                </select>
            </form>
            @can('apartments.manage')
                <a href="{{ route('admin.apartments.create') }}" class="btn-primary"><x-ui.icon name="plus" :size="16" /> Add apartment</a>
            @endcan
        </x-slot:actions>
    </x-admin.page-head>

    @if ($apartments->isEmpty())
        <x-admin.empty title="No apartments here">{{ $status ? 'Nothing has this status.' : 'Add the first apartment to show it on the website.' }}</x-admin.empty>
    @else
        <form method="POST" action="{{ route('admin.apartments.reorder') }}" x-data="sortableList(@js($apartments->pluck('id')))">
            @csrf
            <ul class="grid gap-3">
                @foreach ($apartments as $apartment)
                    <li class="card flex flex-wrap items-center gap-4 p-4 sm:p-4" x-bind:style="`order: ${items.indexOf({{ $apartment->id }})}`">
                        <div class="h-16 w-24 shrink-0 overflow-hidden rounded-xl bg-mist">
                            @if ($apartment->images->first())
                                <x-ui.picture :src="$apartment->images->first()->src" alt="" sizes="96px" class="size-full object-cover" />
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="font-medium">{{ $apartment->name }}</p>
                            <p class="text-sm text-ink/65">{{ $apartment->area ?: $apartment->city }} · {{ $apartment->bedrooms ?? 'Studio' }} {{ $apartment->bedrooms ? \Illuminate\Support\Str::plural('bedroom', $apartment->bedrooms) : '' }} · {{ $apartment->images_count }} {{ \Illuminate\Support\Str::plural('photo', $apartment->images_count) }}
                                @if ($apartment->nightly_rate) · {{ \App\Support\Money::naira($apartment->nightly_rate) }} a night @endif</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            @if ($apartment->featured)<span class="chip bg-brass/20 text-[#6b5120]">Featured</span>@endif
                            @if ($apartment->trashed())
                                <span class="chip bg-danger/10 text-danger">Deleted</span>
                            @else
                                <x-admin.status :status="$apartment->status" :label="\App\Models\Apartment::STATUSES[$apartment->status]" />
                            @endif
                            @if ($apartment->open_enquiries_count)
                                <a href="{{ route('admin.bookings.index', ['apartment' => $apartment->id]) }}" class="chip bg-info/12 text-info">{{ $apartment->open_enquiries_count }} open {{ \Illuminate\Support\Str::plural('enquiry', $apartment->open_enquiries_count) }}</a>
                            @endif
                        </div>
                        <div class="flex items-center gap-1">
                            @if ($apartment->trashed())
                                @can('apartments.delete')
                                    <button type="submit" form="restore-{{ $apartment->id }}" class="btn-light">Restore</button>
                                @endcan
                            @else
                                @can('apartments.manage')
                                    <template x-if="items.length > 1">
                                        <span class="flex">
                                            <button type="button" class="btn-ghost px-2" x-on:click="up(items.indexOf({{ $apartment->id }}))" title="Move up"><x-ui.icon name="arrow-up" :size="16" /><span class="sr-only">Move {{ $apartment->name }} up</span></button>
                                            <button type="button" class="btn-ghost px-2" x-on:click="down(items.indexOf({{ $apartment->id }}))" title="Move down"><x-ui.icon name="arrow-down" :size="16" /><span class="sr-only">Move {{ $apartment->name }} down</span></button>
                                        </span>
                                    </template>
                                @endcan
                                <a href="{{ route('admin.apartments.edit', $apartment) }}" class="btn-light"><x-ui.icon name="edit" :size="16" /> Edit</a>
                                @if ($apartment->isPublished())
                                    <a href="{{ route('apartments.show', $apartment->slug) }}" target="_blank" rel="noopener" class="btn-ghost px-2" title="View on the website"><x-ui.icon name="eye" :size="16" /><span class="sr-only">View {{ $apartment->name }} on the website</span></a>
                                @endif
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
            <template x-for="id in items" :key="id"><input type="hidden" name="order[]" :value="id"></template>
            @can('apartments.manage')
                @if (! $status && $apartments->count() > 1)
                    <button type="submit" class="btn-light mt-4">Save order</button>
                @endif
            @endcan
        </form>
        @foreach ($apartments->filter->trashed() as $apartment)
            <form id="restore-{{ $apartment->id }}" method="POST" action="{{ route('admin.apartments.restore', $apartment->id) }}" class="hidden">@csrf</form>
        @endforeach
    @endif
</x-admin.layout>
