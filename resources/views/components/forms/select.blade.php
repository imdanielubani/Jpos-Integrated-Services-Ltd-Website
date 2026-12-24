@props(['name', 'label', 'options' => [], 'value' => null, 'required' => false, 'placeholder' => 'Choose one', 'hint' => null])

@php
    $id = 'f-'.$name;
    $error = $errors->first($name);
    $current = (string) old($name, $value);
    $describedBy = trim(($hint ? "{$id}-hint " : '').($error ? "{$id}-error" : ''));
@endphp

<div {{ $attributes->only('class')->class(['flex flex-col']) }}>
    <label for="{{ $id }}" class="field-label">{{ $label }}@unless ($required) <span class="font-normal normal-case tracking-normal text-ink/60">(optional)</span>@endunless</label>
    <select id="{{ $id }}" name="{{ $name }}"
            @if ($required) required aria-required="true" @endif
            @if ($error) aria-invalid="true" @endif
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->except('class')->class(['field']) }}>
        <option value="">{{ $placeholder }}</option>
        @foreach ($options as $key => $text)
            <option value="{{ $key }}" @selected($current === (string) $key)>{{ $text }}</option>
        @endforeach
    </select>
    @if ($hint)<p id="{{ $id }}-hint" class="field-hint">{{ $hint }}</p>@endif
    @if ($error)<p id="{{ $id }}-error" class="field-error">{{ $error }}</p>@endif
</div>
