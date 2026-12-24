@php
    /** @var \App\Support\Seo $seo */
    $organization = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        '@id' => url('/').'#organization',
        'name' => config('jpos.name'),
        'alternateName' => 'J-POS Integrated Services',
        'url' => url('/'),
        'logo' => asset('images/branding/icon-512.png'),
        'email' => config('jpos.contact.email'),
        'telephone' => config('jpos.contact.phone_primary'),
        'slogan' => config('jpos.tagline'),
        'areaServed' => collect(config('jpos.locations'))->map(fn ($city) => ['@type' => 'City', 'name' => $city])->values()->all(),
        'sameAs' => array_values(config('jpos.social')),
    ];
@endphp
<title>{{ $seo->fullTitle() }}</title>
<meta name="description" content="{{ $seo->description }}">
<link rel="canonical" href="{{ $seo->canonicalUrl() }}">
<meta name="robots" content="{{ $seo->index ? 'index, follow, max-image-preview:large' : 'noindex, follow' }}">

<meta property="og:site_name" content="{{ config('jpos.name') }}">
<meta property="og:locale" content="en_NG">
<meta property="og:type" content="{{ $seo->type }}">
<meta property="og:title" content="{{ $seo->fullTitle() }}">
<meta property="og:description" content="{{ $seo->description }}">
<meta property="og:url" content="{{ $seo->canonicalUrl() }}">
<meta property="og:image" content="{{ $seo->imageUrl() }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seo->fullTitle() }}">
<meta name="twitter:description" content="{{ $seo->description }}">
<meta name="twitter:image" content="{{ $seo->imageUrl() }}">

@foreach ([$organization, ...$seo->schema] as $schema)
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endforeach
