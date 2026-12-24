@props(['title' => 'Nothing here yet'])

<div {{ $attributes->merge(['class' => 'rounded-card bg-white px-6 py-12 text-center']) }}>
    <p class="font-display text-lg">{{ $title }}</p>
    <div class="mx-auto mt-2 max-w-md text-sm text-ink/65">{{ $slot }}</div>
</div>
