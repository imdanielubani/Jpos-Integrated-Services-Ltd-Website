@props([
    'src',                 // image stem, e.g. "apartments/kitchen-gloss"
    'alt',
    'sizes' => '100vw',
    'loading' => 'lazy',
    'fetchpriority' => null,
])

@php($image = \App\Support\ResponsiveImage::make($src))

<img src="{{ $image->url() }}"
     srcset="{{ $image->srcset() }}"
     sizes="{{ $sizes }}"
     width="{{ $image->defaultWidth() }}"
     height="{{ $image->heightFor($image->defaultWidth()) }}"
     alt="{{ $alt }}"
     loading="{{ $loading }}"
     decoding="{{ $loading === 'eager' ? 'sync' : 'async' }}"
     @if ($fetchpriority) fetchpriority="{{ $fetchpriority }}" @endif
     {{ $attributes }}>
