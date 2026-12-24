<x-admin.layout title="Media library" section="content" heading="Media library" subheading="Photos and documents used across the website. Images are resized for every screen and hidden camera details are removed.">
    <x-slot:subnav><x-admin.content-nav /></x-slot:subnav>

    <div class="grid gap-4 lg:grid-cols-3">
        <section class="card lg:order-2">
            <h3 class="text-lg">Upload</h3>
            <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label for="files" class="field-label">Files</label>
                    <input id="files" name="files[]" type="file" multiple required accept="image/jpeg,image/png,image/webp,application/pdf"
                           class="block w-full text-sm file:mr-3 file:rounded-full file:border-0 file:bg-ink file:px-4 file:py-2 file:text-sm file:font-semibold file:text-cream">
                    <p class="field-help">JPG, PNG or WebP up to 10 MB, PDF up to 15 MB. Up to 20 at a time.</p>
                    @error('files') <p class="field-error">{{ $message }}</p> @enderror
                    @error('files.*') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <x-admin.field name="folder" label="Folder" type="select" :options="\App\Models\Media::FOLDERS" :value="$folder ?? 'general'" />
                <x-admin.field name="alt" label="Image description" help="What the photo shows, for people using screen readers. You can also add it per image afterwards." />
                <button type="submit" class="btn-primary w-full"><x-ui.icon name="upload" :size="16" /> Upload</button>
            </form>
        </section>

        <div class="lg:col-span-2">
            <form method="GET" class="mb-4 flex flex-wrap gap-2">
                <label for="q" class="sr-only">Search</label>
                <input id="q" name="q" type="search" value="{{ $search }}" placeholder="Search file name or description" class="input max-w-xs">
                <label for="folder-filter" class="sr-only">Folder</label>
                <select id="folder-filter" name="folder" class="input w-auto">
                    <option value="">All folders</option>
                    @foreach (\App\Models\Media::FOLDERS as $key => $label)
                        <option value="{{ $key }}" @selected($folder === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <label for="type" class="sr-only">Type</label>
                <select id="type" name="type" class="input w-auto">
                    <option value="">Images and documents</option>
                    <option value="images" @selected($type === 'images')>Images</option>
                    <option value="documents" @selected($type === 'documents')>Documents</option>
                </select>
                <button type="submit" class="btn-light">Filter</button>
            </form>

            @if ($media->isEmpty())
                <x-admin.empty title="No files yet">Upload photos and documents here, then choose them on apartments, listings, brands and pages.</x-admin.empty>
            @else
                <ul class="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-4">
                    @foreach ($media as $item)
                        <li>
                            <a href="{{ route('admin.media.edit', $item) }}" class="group block overflow-hidden rounded-card bg-white shadow-[0_1px_2px_rgb(18_23_28/0.05)]">
                                <div class="aspect-[4/3] bg-mist">
                                    @if ($item->isImage())
                                        <img src="{{ $item->url(480) }}" alt="{{ $item->alt }}" loading="lazy" class="size-full object-cover transition-transform group-hover:scale-[1.02]">
                                    @else
                                        <div class="grid size-full place-items-center text-ink/55"><x-ui.icon name="document" :size="34" /></div>
                                    @endif
                                </div>
                                <div class="px-3 py-2.5">
                                    <p class="truncate text-sm font-medium">{{ $item->original_name }}</p>
                                    <p class="text-xs text-ink/60">{{ \App\Models\Media::FOLDERS[$item->folder] ?? $item->folder }} · {{ \Illuminate\Support\Number::fileSize($item->size) }}</p>
                                    @if ($item->isImage() && blank($item->alt))
                                        <p class="mt-1 text-xs text-warning">Needs a description</p>
                                    @endif
                                </div>
                            </a>
                        </li>
                    @endforeach
                </ul>
                <x-admin.pagination :paginator="$media" />
            @endif
        </div>
    </div>
</x-admin.layout>
