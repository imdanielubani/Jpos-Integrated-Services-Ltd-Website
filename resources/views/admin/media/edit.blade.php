<x-admin.layout :title="$item->original_name" section="content" heading="Media details" :subheading="$item->original_name">
    <x-slot:subnav><x-admin.content-nav /></x-slot:subnav>
    <a href="{{ route('admin.media.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm text-ink/70 hover:text-ink"><x-ui.icon name="arrow-left" :size="14" /> Back to the library</a>

    <div class="grid gap-4 lg:grid-cols-5">
        <section class="card lg:col-span-3">
            @if ($item->isImage())
                <img src="{{ $item->url(1200) }}" alt="{{ $item->alt }}" class="w-full rounded-xl bg-mist">
            @else
                <a href="{{ $item->url() }}" target="_blank" rel="noopener" class="btn-light"><x-ui.icon name="document" :size="16" /> Open the document</a>
            @endif
            <dl class="mt-5 grid gap-3 text-sm sm:grid-cols-3">
                <div><dt class="text-ink/60">Type</dt><dd>{{ $item->mime }}</dd></div>
                <div><dt class="text-ink/60">Size</dt><dd>{{ \Illuminate\Support\Number::fileSize($item->size) }}</dd></div>
                @if ($item->width)<div><dt class="text-ink/60">Dimensions</dt><dd>{{ $item->width }} × {{ $item->height }}</dd></div>@endif
                <div class="sm:col-span-3"><dt class="text-ink/60">Address</dt><dd class="break-all"><code class="text-xs">{{ $item->url() }}</code></dd></div>
            </dl>
        </section>

        <div class="space-y-4 lg:col-span-2">
            <section class="card">
                <form method="POST" action="{{ route('admin.media.update', $item) }}" class="space-y-4">
                    @csrf @method('PUT')
                    <x-admin.field name="alt" :label="$item->isImage() ? 'Image description' : 'Title'" :value="$item->alt" :required="$item->isImage()" help="Describe what is shown, for example: Living room with a green velvet sofa." />
                    <x-admin.field name="description" label="Internal note" type="textarea" rows="2" :value="$item->description" />
                    <x-admin.field name="folder" label="Folder" type="select" :options="\App\Models\Media::FOLDERS" :value="$item->folder" />
                    <button type="submit" class="btn-primary w-full">Save details</button>
                </form>
            </section>

            <section class="card">
                <h3 class="text-lg">Where it is used</h3>
                @if ($uses)
                    <ul class="mt-3 list-disc space-y-1 pl-5 text-sm">@foreach ($uses as $use)<li>{{ $use }}</li>@endforeach</ul>
                    <p class="mt-3 text-xs text-ink/60">Files in use cannot be deleted.</p>
                @else
                    <p class="mt-2 text-sm text-ink/65">Not used on the website.</p>
                    <div x-data="confirmAction">
                        <form method="POST" action="{{ route('admin.media.destroy', $item) }}" class="mt-4">
                            @csrf @method('DELETE')
                            <button type="button" class="btn-danger w-full" x-on:click="ask($event)"><x-ui.icon name="trash" :size="16" /> Delete file</button>
                        </form>
                        <x-admin.confirm title="Delete this file?">It will be removed from the library permanently. This cannot be undone.</x-admin.confirm>
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-admin.layout>
