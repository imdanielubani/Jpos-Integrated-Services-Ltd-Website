{{-- Photo mosaic with a full screen lightbox. Expects $apartment. --}}
@php($photos = collect($apartment->photos))

<div x-data="gallery({{ $photos->count() }})" x-on:keydown.escape.window="close()" class="relative">
    <div class="grid gap-2 sm:grid-cols-4 sm:grid-rows-2 lg:h-[34rem]">
        @foreach ($photos->take(5) as $i => $photo)
            <button type="button" x-on:click="show({{ $i }})"
                    @class([
                        'group relative block overflow-hidden rounded-sm bg-ink text-left',
                        'aspect-[4/3] sm:col-span-2 sm:row-span-2 sm:aspect-auto' => $i === 0,
                        'hidden aspect-[4/3] sm:block sm:aspect-auto' => $i > 0,
                    ])
                    aria-label="Open photo {{ $i + 1 }} of {{ $photos->count() }}: {{ $photo['alt'] }}">
                <x-ui.picture :src="$photo['src']" alt=""
                              :sizes="$i === 0 ? '(min-width: 640px) 50vw, 100vw' : '(min-width: 640px) 25vw, 100vw'"
                              :loading="$i === 0 ? 'eager' : 'lazy'" :fetchpriority="$i === 0 ? 'high' : null"
                              class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]" />
            </button>
        @endforeach
    </div>

    <button type="button" x-on:click="show(0)"
            class="absolute right-4 bottom-4 inline-flex min-h-11 items-center gap-2 rounded-full bg-cream px-5 text-sm font-semibold text-ink shadow-lift transition-colors hover:bg-white">
        <x-ui.icon name="expand" :size="16" /> View all {{ $photos->count() }} photos
    </button>

    {{-- Lightbox --}}
    <template x-teleport="body">
        <div x-show="open" x-cloak x-transition.opacity x-trap.noscroll.inert="open"
             class="fixed inset-0 z-[80] flex flex-col bg-ink/95 text-cream"
             role="dialog" aria-modal="true" aria-label="Photos of {{ $apartment->name }}"
             x-on:keydown.arrow-right="next()" x-on:keydown.arrow-left="prev()"
             x-on:touchstart.passive="onTouchStart($event)" x-on:touchend="onTouchEnd($event)">
            <div class="flex items-center justify-between px-5 py-4 sm:px-8">
                <p class="text-sm tabular-nums text-cream/75" aria-live="polite"><span x-text="index + 1"></span> / {{ $photos->count() }}</p>
                <button type="button" x-on:click="close()" class="tap flex items-center justify-center rounded-full hover:bg-cream/10" aria-label="Close photos">
                    <x-ui.icon name="close" :size="22" />
                </button>
            </div>

            <div class="relative flex flex-1 items-center justify-center px-4 pb-6 sm:px-20">
                @foreach ($photos as $i => $photo)
                    <figure x-show="index === {{ $i }}" class="flex h-full max-h-[78svh] w-full flex-col items-center justify-center gap-4">
                        <x-ui.picture :src="$photo['src']" :alt="$photo['alt']" sizes="90vw" class="max-h-full w-auto max-w-full rounded-sm object-contain" />
                        <figcaption class="max-w-2xl text-center text-sm text-cream/70">{{ $photo['alt'] }}</figcaption>
                    </figure>
                @endforeach

                <button type="button" x-on:click="prev()" class="absolute top-1/2 left-3 hidden size-12 -translate-y-1/2 items-center justify-center rounded-full bg-cream/10 hover:bg-cream/20 sm:flex" aria-label="Previous photo">
                    <x-ui.icon name="chevron-left" :size="22" />
                </button>
                <button type="button" x-on:click="next()" class="absolute top-1/2 right-3 hidden size-12 -translate-y-1/2 items-center justify-center rounded-full bg-cream/10 hover:bg-cream/20 sm:flex" aria-label="Next photo">
                    <x-ui.icon name="chevron-right" :size="22" />
                </button>
            </div>
        </div>
    </template>
</div>
