@props(['item', 'routes', 'first' => false, 'last' => false, 'heading' => false])

@php $mine = old('item_id') == $item->id; @endphp
<div class="flex flex-wrap items-center gap-2 rounded-xl border border-mist bg-white p-3" x-data="{ editing: {{ $errors->any() && $mine ? 'true' : 'false' }} }">
    <div class="min-w-0 flex-1">
        <p class="text-sm font-medium {{ $item->is_enabled ? '' : 'text-ink/45 line-through' }}">{{ $item->label }}</p>
        @unless ($heading)
            <p class="truncate text-xs text-ink/55">{{ $item->route_name ? ($routes[$item->route_name] ?? $item->route_name) : $item->url }}@if ($item->note) · {{ $item->note }}@endif</p>
        @endunless
    </div>
    <form method="POST" action="{{ route('admin.navigation.move', $item) }}" class="flex">
        @csrf
        <button type="submit" name="direction" value="up" class="btn-ghost px-2" @disabled($first) title="Move up"><x-ui.icon name="arrow-up" :size="14" /><span class="sr-only">Move {{ $item->label }} up</span></button>
        <button type="submit" name="direction" value="down" class="btn-ghost px-2" @disabled($last) title="Move down"><x-ui.icon name="arrow-down" :size="14" /><span class="sr-only">Move {{ $item->label }} down</span></button>
    </form>
    <form method="POST" action="{{ route('admin.navigation.toggle', $item) }}">@csrf<button type="submit" class="btn-ghost px-2 text-xs">{{ $item->is_enabled ? 'Hide' : 'Show' }}</button></form>
    <button type="button" class="btn-light px-3 text-xs" x-on:click="editing = ! editing" x-bind:aria-expanded="editing">Edit</button>

    <div x-show="editing" x-cloak class="w-full border-t border-mist pt-3">
        <form method="POST" action="{{ route('admin.navigation.update', $item) }}" class="grid gap-3 sm:grid-cols-2">
            @csrf @method('PUT')
            <input type="hidden" name="item_id" value="{{ $item->id }}">
            <x-admin.field name="label" label="Label" :value="$item->label" :id="'nav-label-'.$item->id" :use-old="$mine" required />
            @unless ($heading)
                <x-admin.field name="note" label="Note under the label" :value="$item->note" :id="'nav-note-'.$item->id" :use-old="$mine" help="Shown in dropdown menus only." />
                <x-admin.field name="route_name" label="Page" type="select" :options="['' => 'Another address'] + $routes" :value="$item->route_name" :id="'nav-route-'.$item->id" :use-old="$mine" />
                <x-admin.field name="url" label="Or an address" :value="$item->url" :id="'nav-url-'.$item->id" :use-old="$mine" placeholder="/apartments?location=lagos" />
            @endunless
            <div class="flex flex-wrap gap-2 sm:col-span-2">
                <button type="submit" class="btn-primary">Save link</button>
                @unless ($item->is_system)
                    <button type="submit" form="nav-delete-{{ $item->id }}" class="btn-ghost text-danger">Delete</button>
                @endunless
            </div>
        </form>
        @unless ($item->is_system)
            <form id="nav-delete-{{ $item->id }}" method="POST" action="{{ route('admin.navigation.destroy', $item) }}">@csrf @method('DELETE')</form>
        @endunless
    </div>
</div>
