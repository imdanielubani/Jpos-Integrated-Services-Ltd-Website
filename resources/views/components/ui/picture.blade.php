@props([
    'src',                 // image stem, e.g. "apartments/kitchen-gloss"
    'alt',
    'sizes' => '100vw',
    'loading' => 'lazy',
    'fetchpriority' => null,
])

@php
    // A media library image that has since been removed is skipped rather than breaking the page.
    try {
        $image = \App\Support\ResponsiveImage::make($src);
    } catch (\InvalidArgumentException $e) {
        if (! str_starts_with($src, 'media/')) {
            throw $e;
        }
        report($e);
        $image = null;
    }
@endphp

@if ($image)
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
@endif
