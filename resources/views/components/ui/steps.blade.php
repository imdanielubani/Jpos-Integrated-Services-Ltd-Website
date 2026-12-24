@props(['steps' => [], 'current' => 1, 'tone' => 'light'])

@php($dark = $tone === 'dark')

<nav aria-label="Booking progress" {{ $attributes }}>
    <ol class="flex flex-wrap items-center gap-x-3 gap-y-2 text-sm">
        @foreach ($steps as $i => $label)
            @php($n = $i + 1)
            <li class="flex items-center gap-3" @if ($n === $current) aria-current="step" @endif>
                <span @class([
                    'flex size-7 items-center justify-center rounded-full text-xs font-semibold tabular-nums',
                    'bg-ink text-cream' => $n === $current && ! $dark,
                    'bg-cream text-ink' => $n === $current && $dark,
                    'bg-brass text-ink' => $n < $current,
                    'bg-white text-ink/60 ring-1 ring-border' => $n > $current && ! $dark,
                    'bg-white/10 text-cream/70 ring-1 ring-white/20' => $n > $current && $dark,
                ])>@if ($n < $current)<x-ui.icon name="check" :size="14" />@else{{ $n }}@endif</span>
                <span @class(['font-medium', 'text-ink' => $n <= $current && ! $dark, 'text-ink/60' => $n > $current && ! $dark, 'text-cream' => $n <= $current && $dark, 'text-cream/70' => $n > $current && $dark])>{{ $label }}</span>
                @unless ($loop->last)<span @class(["h-px w-6 sm:w-10", "bg-border" => ! $dark, "bg-white/25" => $dark]) aria-hidden="true"></span>@endunless
            </li>
        @endforeach
    </ol>
</nav>
