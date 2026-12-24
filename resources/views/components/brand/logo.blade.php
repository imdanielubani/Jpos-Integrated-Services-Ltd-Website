@props([
    'variant' => 'full', // full: wordmark with strapline · mark: wordmark only
    'title' => config('jpos.name'),
])

@php
    // An official logo file uploaded in the dashboard replaces the drawn version.
    $logoFile = app(\App\Branding\Branding::class)->forRequest(request())['logo'] ?? null;
    $viewBox = $variant === 'mark' ? '62 80 660 212' : '0 80 800 290';
    $titleId = 'logo-title-'.\Illuminate\Support\Str::random(6);
@endphp

@if ($logoFile)
    <x-ui.picture :src="$logoFile" :alt="$title" sizes="160px" :class="trim('h-auto object-contain '.$attributes->get('class'))" />
@else
{{-- Vector recreation of the official Jpos Integrated Services logo. Colour follows currentColor. --}}
<svg {{ $attributes->merge(['class' => 'h-auto']) }}
     viewBox="{{ $viewBox }}" xmlns="http://www.w3.org/2000/svg"
     role="img" aria-labelledby="{{ $titleId }}" focusable="false">
    <title id="{{ $titleId }}">{{ $title }}</title>
    <g fill="none" stroke="currentColor" stroke-width="29" stroke-linecap="butt" stroke-linejoin="miter">
        {{-- J and P share the top bar; the J stem doubles as the P stem --}}
        <path d="M135 104H290A31 31 0 0 1 290 166H238"/>
        <path d="M185 104V200A60 60 0 0 1 86.4 246"/>
        {{-- O with centre dot --}}
        <circle cx="465" cy="183" r="80.5"/>
        {{-- S --}}
        <path d="M682.8 126.1A45 40 0 1 0 642 183A45 40 0 1 1 601.2 239.9"/>
    </g>
    <circle cx="465" cy="183" r="27" fill="currentColor"/>
    @if ($variant !== 'mark')
        <g fill="currentColor">
            <rect x="12" y="327" width="46" height="3"/>
            <rect x="742" y="327" width="46" height="3"/>
            <text x="400" y="341" text-anchor="middle" font-family="Inter, system-ui, sans-serif"
                  font-size="40" font-weight="500" letter-spacing="9.4">INTEGRATED SERVICES</text>
        </g>
    @endif
</svg>
@endif
