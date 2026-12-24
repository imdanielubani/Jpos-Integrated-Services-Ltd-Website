@props(['surface' => 'light'])

<header class="relative z-40 bg-ink text-cream">
    <div class="container-site flex h-20 items-center justify-between">
        <a href="{{ route('home') }}" class="tap flex items-center text-brass" aria-label="{{ config('jpos.name') }} — home">
            <x-brand.logo variant="mark" class="w-24" />
        </a>
    </div>
</header>
