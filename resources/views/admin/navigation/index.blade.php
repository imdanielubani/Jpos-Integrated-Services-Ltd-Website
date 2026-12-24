<x-admin.layout title="Navigation" section="content" heading="Website content" subheading="The header menu and the footer links. Changes show on the website straight away.">
    <x-slot:subnav><x-admin.content-nav /></x-slot:subnav>

    <div class="grid gap-4 xl:grid-cols-2">
        @foreach ($menus as $menu => $items)
            <section class="card space-y-4">
                <h3 class="text-lg">{{ \App\Models\NavigationItem::MENUS[$menu] }}</h3>
                @foreach ($items as $item)
                    <div class="space-y-2 rounded-2xl bg-cream p-3">
                        <x-admin.nav-item :item="$item" :routes="$routes" :first="$loop->first" :last="$loop->last" :heading="$menu === 'footer'" />
                        @if ($item->children->isNotEmpty())
                            <div class="space-y-2 pl-4 sm:pl-6">
                                @foreach ($item->children as $child)
                                    <x-admin.nav-item :item="$child" :routes="$routes" :first="$loop->first" :last="$loop->last" />
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </section>
        @endforeach
    </div>

    <section class="card mt-4 max-w-3xl">
        <h3 class="text-lg">Add a link</h3>
        <form method="POST" action="{{ route('admin.navigation.store') }}" class="mt-4 grid gap-4 sm:grid-cols-2">
            @csrf
            @php
                $parents = $menus->flatMap(fn ($items, $menu) => $items->mapWithKeys(fn ($i) => [$i->id => \App\Models\NavigationItem::MENUS[$menu].': '.$i->label]))->all();
            @endphp
            <x-admin.field name="parent_id" label="Add to" type="select" :options="['' => 'Main menu, top level'] + $parents" :use-old="! old('item_id')" id="new-parent" />
            <x-admin.field name="label" label="Label" required :use-old="! old('item_id')" id="new-label" />
            <x-admin.field name="route_name" label="Page" type="select" :options="['' => 'Another address'] + $routes" :use-old="! old('item_id')" id="new-route" />
            <x-admin.field name="url" label="Or an address" placeholder="https://" :use-old="! old('item_id')" id="new-url" help="A path such as /faq or a full https address." />
            <x-admin.field name="note" label="Note under the label" :use-old="! old('item_id')" id="new-note" class="sm:col-span-2" />
            <div class="sm:col-span-2"><button type="submit" class="btn-primary">Add link</button></div>
        </form>
    </section>
</x-admin.layout>
