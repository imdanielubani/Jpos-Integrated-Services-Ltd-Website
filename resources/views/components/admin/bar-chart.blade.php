@props([
    'series',          // list of ['label' => short axis label, 'title' => full label, 'value' => int]
    'label',           // what the bars count, for the table view and screen readers
    'height' => 220,
])

@php
    $count = max(count($series), 1);
    $max = max(1, ...array_column($series, 'value'));
    // Round the top of the scale up to a tidy number so grid lines land on whole values.
    $step = max(1, (int) ceil($max / 4));
    $top = $step * 4;
    $width = 720;
    $padLeft = 32;
    $padBottom = 26;
    $plotWidth = $width - $padLeft;
    $plotHeight = $height - $padBottom - 8;
    $slot = $plotWidth / $count;
    $gap = $slot > 10 ? 2 : 1;
    $barWidth = max(2, $slot - $gap);
    $labelEvery = (int) max(1, ceil($count / 8));
    $total = array_sum(array_column($series, 'value'));
@endphp

<figure {{ $attributes->merge(['class' => 'relative']) }}>
    <svg viewBox="0 0 {{ $width }} {{ $height }}" class="h-auto w-full overflow-visible" role="img" aria-label="{{ $label }}: {{ $total }} in total">
        {{-- Recessive grid --}}
        @foreach (range(0, 4) as $i)
            @php $y = 8 + $plotHeight - ($plotHeight * $i / 4); @endphp
            <line x1="{{ $padLeft }}" x2="{{ $width }}" y1="{{ $y }}" y2="{{ $y }}" stroke="#12171c" stroke-opacity="{{ $i === 0 ? 0.25 : 0.07 }}" />
            <text x="{{ $padLeft - 8 }}" y="{{ $y + 4 }}" text-anchor="end" class="fill-ink/55 text-[11px]">{{ $step * $i }}</text>
        @endforeach

        @foreach ($series as $i => $point)
            @php
                $h = $point['value'] > 0 ? max(3, $plotHeight * $point['value'] / $top) : 0;
                $x = $padLeft + $i * $slot + $gap / 2;
                $y = 8 + $plotHeight - $h;
                $r = min(4, $barWidth / 2, $h);
            @endphp
            <g class="group">
                {{-- Hit target covers the whole column, wider and taller than the bar. --}}
                <rect x="{{ $padLeft + $i * $slot }}" y="8" width="{{ $slot }}" height="{{ $plotHeight }}" fill="transparent" />
                @if ($h > 0)
                    {{-- Rounded top, square base on the axis. --}}
                    <path d="M{{ $x }},{{ $y + $h }} V{{ $y + $r }} Q{{ $x }},{{ $y }} {{ $x + $r }},{{ $y }} H{{ $x + $barWidth - $r }} Q{{ $x + $barWidth }},{{ $y }} {{ $x + $barWidth }},{{ $y + $r }} V{{ $y + $h }} Z"
                          class="fill-brass-dark transition-opacity group-hover:opacity-80" />
                @endif
                <title>{{ $point['title'] }}: {{ $point['value'] }}</title>
                <g class="pointer-events-none opacity-0 transition-opacity group-hover:opacity-100">
                    @php $tipX = min(max($x + $barWidth / 2, $padLeft + 40), $width - 40); @endphp
                    <rect x="{{ $tipX - 40 }}" y="{{ max(0, $y - 30) }}" width="80" height="22" rx="11" class="fill-ink" />
                    <text x="{{ $tipX }}" y="{{ max(0, $y - 30) + 15 }}" text-anchor="middle" class="fill-cream text-[11px] font-semibold">{{ $point['value'] }} · {{ $point['label'] }}</text>
                </g>
                @if ($i % $labelEvery === 0)
                    <text x="{{ $x + $barWidth / 2 }}" y="{{ $height - 6 }}" text-anchor="middle" class="fill-ink/60 text-[11px]">{{ $point['label'] }}</text>
                @endif
            </g>
        @endforeach
    </svg>

    <details class="mt-3 text-sm">
        <summary class="cursor-pointer text-ink/65 hover:text-ink">Show as a table</summary>
        <div class="mt-2 max-h-64 overflow-auto">
            <table class="data-table">
                <thead><tr><th scope="col">Period</th><th scope="col" class="text-right">{{ $label }}</th></tr></thead>
                <tbody>
                    @foreach ($series as $point)
                        <tr><td>{{ $point['title'] }}</td><td class="text-right tabular-nums">{{ $point['value'] }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </details>
</figure>
