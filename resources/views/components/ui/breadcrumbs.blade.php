@props([
    'items' => [],       // list of ['label' => string, 'url' => ?string]; the last item is the current page
    'tone' => 'light',   // light surface or dark surface
])

@php
    $trail = [['label' => 'Home', 'url' => route('home')], ...$items];
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => collect($trail)->values()->map(fn ($crumb, $i) => array_filter([
            '@type' => 'ListItem',
            'position' => $i + 1,
            'name' => $crumb['label'],
            'item' => $crumb['url'] ?? url()->current(),
        ]))->all(),
    ];
@endphp

<nav aria-label="Breadcrumb" {{ $attributes->class(['text-xs font-medium tracking-wide']) }}>
    <ol class="flex flex-wrap items-center gap-x-2 gap-y-1">
        @foreach ($trail as $crumb)
            <li class="flex items-center gap-2">
                @if (! $loop->last && ! empty($crumb['url']))
                    <a href="{{ $crumb['url'] }}" @class([
                        'link-underline py-2',
                        'text-ink/70 hover:text-ink' => $tone === 'light',
                        'text-cream/70 hover:text-cream' => $tone === 'dark',
                    ])>{{ $crumb['label'] }}</a>
                    <span aria-hidden="true" @class(['text-brass-dark' => $tone === 'light', 'text-brass' => $tone === 'dark'])>/</span>
                @else
                    <span aria-current="page" @class(['py-2', 'text-ink' => $tone === 'light', 'text-cream' => $tone === 'dark'])>{{ $crumb['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>

@push('head')
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
