@props(['period'])

{{-- Date range presets plus a custom range, in one row above the figures. --}}
<form method="GET" class="flex flex-wrap items-end gap-2" x-data="{ custom: @js($period->key === 'custom') }">
    <label class="sr-only" for="range">Date range</label>
    <select id="range" name="range" class="input w-auto min-w-44 rounded-full" x-on:change="custom = $event.target.value === 'custom'; if (! custom) $el.form.requestSubmit()">
        @foreach (\App\Admin\Dashboard\Period::PRESETS as $key => $label)
            <option value="{{ $key }}" @selected($period->key === $key)>{{ $label }}</option>
        @endforeach
        <option value="custom" @selected($period->key === 'custom')>Custom range</option>
    </select>
    <div class="flex flex-wrap items-end gap-2" x-show="custom" x-cloak>
        <label class="text-xs text-ink/65">From
            <input type="date" name="from" value="{{ $period->from->format('Y-m-d') }}" max="{{ now()->format('Y-m-d') }}" class="input mt-1 w-auto rounded-full">
        </label>
        <label class="text-xs text-ink/65">To
            <input type="date" name="to" value="{{ $period->to->format('Y-m-d') }}" max="{{ now()->format('Y-m-d') }}" class="input mt-1 w-auto rounded-full">
        </label>
        <button type="submit" class="btn-primary">Apply</button>
    </div>
    <noscript><button type="submit" class="btn-light">Apply</button></noscript>
</form>
