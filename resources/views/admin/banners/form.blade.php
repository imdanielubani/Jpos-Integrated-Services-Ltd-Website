<x-admin.layout :title="$banner->exists ? 'Edit banner' : 'Add banner'" section="content" heading="Website content" subheading="Header photos sit behind the page title, so choose a calm image without text.">
    <x-slot:subnav><x-admin.content-nav /></x-slot:subnav>
    <a href="{{ route('admin.banners.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm text-ink/70 hover:text-ink"><x-ui.icon name="arrow-left" :size="14" /> All banners</a>

    <form method="POST" action="{{ $banner->exists ? route('admin.banners.update', $banner) : route('admin.banners.store') }}" class="grid gap-4 lg:grid-cols-3" novalidate>
        @csrf
        @if ($banner->exists) @method('PUT') @endif
        <div class="space-y-4 lg:col-span-2">
            <section class="card space-y-4">
                <x-admin.field name="placement" label="Where it shows" type="select" :options="\App\Models\Banner::PLACEMENTS" :value="$banner->placement" required />
                <x-admin.field name="title" label="Title" :value="$banner->title" required help="Shown in the homepage strip. For header photos it is only a name for the team." />
                <x-admin.field name="description" label="Text" type="textarea" rows="2" :value="$banner->description" help="Homepage strip only." />
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.field name="link_url" label="Button link" :value="$banner->link_url" placeholder="/apartments" help="Homepage strip only." />
                    <x-admin.field name="link_label" label="Button text" :value="$banner->link_label" placeholder="Find out more" />
                </div>
            </section>
            <section class="card">
                <x-admin.photo-list :photos="$photos" folder="banners" :max="1" label="Photo" />
            </section>
        </div>
        <aside class="space-y-4">
            <section class="card space-y-4 lg:sticky lg:top-4">
                <h3 class="text-lg">Schedule</h3>
                <x-admin.toggle name="is_enabled" label="Banner switched on" :checked="$banner->is_enabled" />
                <x-admin.field name="starts_at" label="Starts" type="datetime-local" :value="$banner->starts_at?->timezone($tz)->format('Y-m-d\TH:i')" help="Lagos time. Leave empty to start now." />
                <x-admin.field name="ends_at" label="Ends" type="datetime-local" :value="$banner->ends_at?->timezone($tz)->format('Y-m-d\TH:i')" help="Leave empty to keep it running." />
                <button type="submit" class="btn-primary w-full">Save banner</button>
            </section>
        </aside>
    </form>

    @if ($banner->exists)
        <section class="card mt-4 max-w-md" x-data="confirmAction">
            <form method="POST" action="{{ route('admin.banners.destroy', $banner) }}">
                @csrf @method('DELETE')
                <button type="button" class="btn-danger" x-on:click="ask($event)"><x-ui.icon name="trash" :size="16" /> Delete banner</button>
            </form>
            <x-admin.confirm title="Delete this banner?">The page goes back to its standard photo.</x-admin.confirm>
        </section>
    @endif
</x-admin.layout>
