@props(['label' => 'Sample listing'])

{{-- Marks preview content whose details are awaiting confirmation. --}}
<span {{ $attributes->class(['inline-flex items-center gap-1.5 rounded-full bg-cream/95 px-3 py-1 text-[0.6875rem] font-semibold tracking-wider text-ink uppercase shadow-card']) }}
      title="Details shown for preview and awaiting confirmation">
    <span class="size-1.5 rounded-full bg-brass-dark" aria-hidden="true"></span>{{ $label }}
</span>
