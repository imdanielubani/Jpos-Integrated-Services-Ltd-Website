@props(['name' => 'consent'])

@php($error = $errors->first($name))

<div {{ $attributes->class(['flex flex-col']) }}>
    <label class="flex cursor-pointer items-start gap-3 text-sm text-ink/80">
        <input type="checkbox" name="{{ $name }}" value="1" @checked(old($name)) required aria-required="true"
               @if ($error) aria-invalid="true" aria-describedby="f-{{ $name }}-error" @endif
               class="mt-0.5 size-5 shrink-0 accent-ink">
        <span>{{ $slot->isEmpty() ? 'I agree that Jpos Integrated Services may use these details to respond to my request, as described in the' : $slot }}
            <a href="{{ route('privacy') }}" class="link-underline inline-block py-1 font-semibold text-ink">privacy policy</a>.</span>
    </label>
    @if ($error)<p id="f-{{ $name }}-error" class="field-error">{{ $error }}</p>@endif
</div>
