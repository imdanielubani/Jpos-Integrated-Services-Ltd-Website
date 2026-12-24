@props(['name', 'label', 'value' => null, 'required' => false, 'hint' => null, 'rows' => 4])

@php
    $id = 'f-'.$name;
    $error = $errors->first($name);
    $describedBy = trim(($hint ? "{$id}-hint " : '').($error ? "{$id}-error" : ''));
@endphp

<div {{ $attributes->only('class')->class(['flex flex-col']) }}>
    <label for="{{ $id }}" class="field-label">{{ $label }}@unless ($required) <span class="font-normal normal-case tracking-normal text-ink/60">(optional)</span>@endunless</label>
    <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}"
              @if ($required) required aria-required="true" @endif
              @if ($error) aria-invalid="true" @endif
              @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
              {{ $attributes->except('class')->class(['field min-h-28 py-3']) }}>{{ old($name, $value) }}</textarea>
    @if ($hint)<p id="{{ $id }}-hint" class="field-hint">{{ $hint }}</p>@endif
    @if ($error)<p id="{{ $id }}-error" class="field-error">{{ $error }}</p>@endif
</div>
