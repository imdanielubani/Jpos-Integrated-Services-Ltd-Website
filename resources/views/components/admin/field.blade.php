@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'help' => null,
    'required' => false,
    'options' => null,   // for selects: [value => label]
    'rows' => 4,
    'id' => null,        // needed when the same field name appears in several forms
    'useOld' => true,    // false keeps another form's submitted input out of this one
])

@php
    $id ??= 'f-'.str_replace(['.', '[', ']'], '-', $name);
    $dotted = str_replace(['[', ']'], ['.', ''], $name);
    $error = $useOld ? $errors->first($dotted) : null;
    $current = $useOld ? old($dotted, $value) : $value;
    $describedBy = trim(($help ? "{$id}-help " : '').($error ? "{$id}-error" : ''));
@endphp

<div {{ $attributes->only('class') }}>
    <label for="{{ $id }}" class="field-label">
        {{ $label }}@if ($required)<span class="text-danger" aria-hidden="true"> *</span>@endif
    </label>

    @if ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" class="input"
                  @required($required) @if ($error) aria-invalid="true" @endif
                  @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
                  {{ $attributes->except('class') }}>{{ $current }}</textarea>
    @elseif ($type === 'select')
        <select id="{{ $id }}" name="{{ $name }}" class="input"
                @required($required) @if ($error) aria-invalid="true" @endif
                @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
                {{ $attributes->except('class') }}>
            @foreach ($options ?? [] as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}" @selected((string) $current === (string) $optionValue)>{{ $optionLabel }}</option>
            @endforeach
        </select>
    @elseif ($type === 'password')
        <x-admin.password-input :id="$id" :name="$name" :invalid="(bool) $error" :described-by="$describedBy ?: null"
                                :required="$required" {{ $attributes->except('class') }} />
    @else
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" class="input"
               value="{{ $current }}"
               @required($required) @if ($error) aria-invalid="true" @endif
               @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
               {{ $attributes->except('class') }}>
    @endif

    @if ($help)
        <p id="{{ $id }}-help" class="field-help">{{ $help }}</p>
    @endif
    @if ($error)
        <p id="{{ $id }}-error" class="field-error">{{ $error }}</p>
    @endif
</div>
