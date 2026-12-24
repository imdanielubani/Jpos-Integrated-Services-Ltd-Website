@props([
    'brand',
    'sizes' => '(min-width: 1024px) 15vw, (min-width: 640px) 28vw, 45vw',
    'detail' => false,   // show the origin under the style
])

<a href="{{ route('spirits.brand', $brand->slug) }}" {{ $attributes->class(['group block']) }}>
    <span class="bottle-plinth relative flex aspect-[4/5] items-end justify-center overflow-hidden rounded-md px-5 pt-6">
        @if ($brand->image)
            <x-ui.picture :src="$brand->image" :alt="$brand->name.' bottle'" :sizes="$sizes"
                          class="bottle-image relative z-10 h-[88%] w-auto object-contain object-bottom" />
        @else
            <x-ui.bottle-illustration :name="$brand->name" :style="$brand->category" class="bottle-image relative z-10 h-[88%] w-auto" />
        @endif
        <span class="absolute inset-x-4 bottom-0 h-px bg-linear-to-r from-transparent via-brass/50 to-transparent" aria-hidden="true"></span>
    </span>
    <span class="mt-4 flex items-start justify-between gap-3">
        <span>
            <span class="block font-display text-lg leading-snug sm:text-xl text-cream transition-colors duration-500 group-hover:text-brass">{{ $brand->name }}</span>
            <span class="mt-1 block text-sm text-cream/70">{{ $brand->style }}@if ($detail && $brand->origin) <span aria-hidden="true">·</span> {{ $brand->origin }}@endif</span>
        </span>
        <x-ui.icon name="arrow-up-right" :size="16" class="mt-1.5 shrink-0 text-brass opacity-0 transition-opacity duration-500 group-hover:opacity-100" />
    </span>
</a>
