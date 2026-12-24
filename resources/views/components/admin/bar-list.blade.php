@props(['rows', 'unit' => null, 'empty' => 'Nothing in this period.'])

{{-- Labelled horizontal bars. Every value is printed, so the bars are only a visual aid. --}}
@php $largest = max(1, ...array_map(fn ($r) => (float) ($r['value'] ?? 0), $rows ?: [['value' => 0]])); @endphp

@if (collect($rows)->sum(fn ($r) => (float) ($r['value'] ?? 0)) == 0)
    <p class="mt-4 text-sm text-ink/60">{{ $empty }}</p>
@else
    <ul class="mt-4 space-y-3.5">
        @foreach ($rows as $row)
            <li>
                <div class="flex justify-between gap-3 text-sm">
                    <span class="min-w-0 truncate" title="{{ $row['label'] }}">{{ $row['label'] }}</span>
                    <span class="shrink-0 font-semibold tabular-nums">{{ $row['value'] === null ? 'No data' : $row['value'].($unit ? ' '.$unit : '') }}@isset($row['note'])<span class="font-normal text-ink/60"> {{ $row['note'] }}</span>@endisset</span>
                </div>
                <div class="mt-1.5 h-2 rounded-full bg-mist" aria-hidden="true">
                    <div class="h-2 rounded-full bg-brass-dark" style="width: {{ round(100 * (float) $row['value'] / $largest, 1) }}%"></div>
                </div>
            </li>
        @endforeach
    </ul>
@endif
