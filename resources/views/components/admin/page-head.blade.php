@props(['title', 'description' => null])

<div class="mb-5 flex flex-wrap items-end justify-between gap-3">
    <div>
        <h2 class="text-heading">{{ $title }}</h2>
        @if ($description)
            <p class="mt-1 max-w-2xl text-sm text-ink/65">{{ $description }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
    @endisset
</div>
