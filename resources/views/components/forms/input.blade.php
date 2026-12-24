@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'required' => false,
    'hint' => null,
    'autocomplete' => null,
])

@php
    $id = $attributes->get('id', 'f-'.str_replace(['[', ']', '.'], '-', $name));
    $error = $errors->first($name);
    $describedBy = trim(($hint ? "{$id}-hint " : '').($error ? "{$id}-error" : ''));
@endphp

<div {{ $attributes->only('class')->class(['flex flex-col']) }}>
    <label for="{{ $id }}" class="field-label">{{ $label }}@unless ($required) <span class="font-normal normal-case tracking-normal text-ink/60">(optional)</span>@endunless</label>
    <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}"
           @if ($required) required aria-required="true" @endif
           @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
           @if ($error) aria-invalid="true" @endif
           @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
           {{ $attributes->except(['class', 'id'])->class(['field']) }}>
    @if ($hint)<p id="{{ $id }}-hint" class="field-hint">{{ $hint }}</p>@endif
    @if ($error)<p id="{{ $id }}-error" class="field-error">{{ $error }}</p>@endif
</div>
