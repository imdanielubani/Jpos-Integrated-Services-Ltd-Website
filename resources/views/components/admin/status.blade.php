@props(['status', 'label' => null])

@php
    $tone = match ($status) {
        'new', 'pending' => 'bg-brass/20 text-[#6b5120]',
        'contacted', 'in_review', 'awaiting_response', 'info_requested', 'in_progress', 'qualified', 'quoted', 'queued' => 'bg-info/12 text-info',
        'confirmed', 'approved', 'won', 'converted', 'published', 'sent' => 'bg-success/12 text-success',
        'cancelled', 'rejected', 'lost', 'failed' => 'bg-danger/10 text-danger',
        default => 'bg-ink/8 text-ink/75',
    };
@endphp

<span {{ $attributes->merge(['class' => "chip {$tone}"]) }}>
    <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>
    {{ $label ?? \Illuminate\Support\Str::of($status)->replace('_', ' ')->ucfirst() }}
</span>
