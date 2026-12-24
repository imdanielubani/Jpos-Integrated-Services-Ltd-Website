@props(['name', 'style' => null])

{{-- Plain bottle drawing used until a brand supplies its own photograph.
     It deliberately carries no brand artwork, only the name. --}}
@php($id = 'b'.substr(md5($name), 0, 6))

<svg viewBox="0 0 200 600" role="img" aria-label="{{ $name }} bottle illustration" {{ $attributes }}>
    <defs>
        <linearGradient id="{{ $id }}-glass" x1="0" x2="1">
            <stop offset="0" stop-color="#0c1410" />
            <stop offset="0.35" stop-color="#22342b" />
            <stop offset="0.55" stop-color="#132019" />
            <stop offset="1" stop-color="#070c09" />
        </linearGradient>
        <linearGradient id="{{ $id }}-foil" x1="0" x2="1">
            <stop offset="0" stop-color="#8A6A2B" />
            <stop offset="0.45" stop-color="#E2C27E" />
            <stop offset="0.6" stop-color="#C9A25A" />
            <stop offset="1" stop-color="#7a5c22" />
        </linearGradient>
        <linearGradient id="{{ $id }}-shine" x1="0" x2="1">
            <stop offset="0" stop-color="#fff" stop-opacity="0" />
            <stop offset="0.5" stop-color="#fff" stop-opacity="0.18" />
            <stop offset="1" stop-color="#fff" stop-opacity="0" />
        </linearGradient>
    </defs>
    {{-- Glass --}}
    <path d="M82 30 h36 v120 c0 40 52 70 52 130 v290 c0 14 -10 22 -24 22 h-92 c-14 0 -24 -8 -24 -22 v-290 c0 -60 52 -90 52 -130 z" fill="url(#{{ $id }}-glass)" />
    {{-- Foil --}}
    <path d="M80 22 h40 v150 c0 22 22 38 34 58 h-108 c12 -20 34 -36 34 -58 z" fill="url(#{{ $id }}-foil)" />
    <rect x="78" y="16" width="44" height="14" rx="3" fill="#E2C27E" />
    <rect x="80" y="150" width="40" height="5" fill="#12171C" opacity="0.25" />
    {{-- Label --}}
    <rect x="40" y="330" width="120" height="150" rx="4" fill="#F6F2EA" />
    <rect x="46" y="336" width="108" height="138" rx="2" fill="none" stroke="#C9A25A" stroke-width="1.5" />
    <text x="100" y="392" text-anchor="middle" font-family="Fraunces, Georgia, serif" font-size="17" fill="#12171C" letter-spacing="1.5">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::before($name, ' ')) }}</text>
    <text x="100" y="416" text-anchor="middle" font-family="Fraunces, Georgia, serif" font-size="17" fill="#12171C" letter-spacing="1.5">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::after($name, ' ')) }}</text>
    <line x1="74" y1="430" x2="126" y2="430" stroke="#C9A25A" stroke-width="1" />
    @if ($style)
        <text x="100" y="452" text-anchor="middle" font-family="Inter, Arial, sans-serif" font-size="9" fill="#8A6A2B" letter-spacing="2.5">{{ \Illuminate\Support\Str::upper($style) }}</text>
    @endif
    {{-- Highlight --}}
    <path d="M58 290 c4 -30 18 -46 26 -60 v330 h-26 z" fill="url(#{{ $id }}-shine)" />
</svg>
