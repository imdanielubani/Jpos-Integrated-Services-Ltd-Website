@props(['name' => 'photos', 'photos' => [], 'folder' => null, 'max' => 30, 'label' => 'Photos', 'websitePhotos' => false, 'help' => 'The first photo is the main one. Each needs a short description.'])

@php
    $current = old($name) ? \App\Media\PhotoInput::forForm(old($name)) : $photos;
    $library = \App\Media\PhotoInput::library($folder, $websitePhotos);
@endphp

<div x-data="photoList(@js(['photos' => $current, 'library' => $library, 'max' => $max]))" {{ $attributes }}>
    <div class="flex flex-wrap items-center justify-between gap-2">
        <p class="field-label mb-0">{{ $label }} <span class="font-normal text-ink/60" x-text="`(${photos.length})`"></span></p>
        <button type="button" class="btn-light" x-on:click="picking = true">@if ($max == 1)<x-ui.icon name="image" :size="16" /> <span x-text="photos.length ? 'Change picture' : 'Choose a picture'">Choose a picture</span>@else<x-ui.icon name="plus" :size="16" /> Add from the media library @endif</button>
    </div>
    <p class="field-help">{{ $help }}</p>
    @error($name) <p class="field-error">{{ $message }}</p> @enderror
    @if ($errors->has($name.'.*'))
        <p class="field-error">{{ collect($errors->get($name.'.*'))->flatten()->first() }}</p>
    @endif

    <ol class="mt-3 space-y-2">
        <template x-for="(photo, index) in photos" :key="photo.src">
            <li class="flex items-center gap-3 rounded-xl border border-mist bg-white p-2">
                <img :src="photo.thumb" alt="" class="h-14 w-20 shrink-0 rounded-lg bg-mist object-cover">
                <input type="hidden" :name="`{{ $name }}[${index}][src]`" :value="photo.src">
                <label class="sr-only" :for="`{{ $name }}-alt-${index}`">Description</label>
                <input :id="`{{ $name }}-alt-${index}`" type="text" :name="`{{ $name }}[${index}][alt]`" x-model="photo.alt" maxlength="300" required
                       placeholder="Describe the photo" class="input min-h-10 flex-1 py-2">
                <div class="flex shrink-0">
                    @if ($max > 1)
                    <button type="button" class="btn-ghost min-h-10 px-2" x-on:click="up(index)" :disabled="index === 0" title="Move up"><x-ui.icon name="arrow-up" :size="16" /><span class="sr-only">Move up</span></button>
                    <button type="button" class="btn-ghost min-h-10 px-2" x-on:click="down(index)" :disabled="index === photos.length - 1" title="Move down"><x-ui.icon name="arrow-down" :size="16" /><span class="sr-only">Move down</span></button>
                    @endif
                    <button type="button" class="btn-ghost min-h-10 px-2 text-danger" x-on:click="remove(index)" title="Remove"><x-ui.icon name="close" :size="16" /><span class="sr-only">Remove</span></button>
                </div>
            </li>
        </template>
    </ol>
    <p x-show="photos.length === 0" class="mt-3 rounded-xl bg-cream px-4 py-6 text-center text-sm text-ink/65">No photos chosen.</p>

    <div x-show="picking" x-cloak class="fixed inset-0 z-50 grid place-items-center bg-ink/50 p-3" role="dialog" aria-modal="true" aria-label="Choose photos" x-on:keydown.escape.window="picking = false">
        <div class="flex max-h-[88dvh] w-full max-w-4xl flex-col rounded-card bg-white" x-trap.noscroll="picking" x-on:click.outside="picking = false">
            <div class="flex flex-wrap items-center gap-3 border-b border-mist p-4">
                <h2 class="text-lg">Choose photos</h2>
                <input type="search" x-model="filter" placeholder="Search" class="input ml-auto max-w-56 min-h-10 py-2" aria-label="Search photos">
                <button type="button" class="btn-primary" x-on:click="picking = false">Done</button>
            </div>
            <div class="overflow-y-auto p-4">
                <p x-show="library.length === 0" class="text-sm text-ink/65">The media library has no images yet. <a href="{{ route('admin.media.index') }}" target="_blank" class="underline">Upload some first</a>, then reload this page.</p>
                <ul class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    <template x-for="item in choices" :key="item.src">
                        <li>
                            <button type="button" class="group block w-full overflow-hidden rounded-xl text-left ring-1 ring-mist hover:ring-ink" x-on:click="add(item)">
                                <img :src="item.thumb" :alt="item.alt" class="aspect-[4/3] w-full bg-mist object-cover">
                                <span class="block truncate px-2 py-1.5 text-xs" x-text="item.name"></span>
                            </button>
                        </li>
                    </template>
                </ul>
            </div>
        </div>
    </div>
</div>
