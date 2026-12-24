@props(['id', 'name', 'invalid' => false, 'describedBy' => null])

{{--
    Password box with a button to show or hide what was typed. Without
    JavaScript it stays an ordinary password box and the button is hidden.
    Whatever was shown is hidden again when the form is sent.
--}}
<div class="relative" x-data="{ shown: false }" x-init="$el.closest('form')?.addEventListener('submit', () => shown = false)">
    <input id="{{ $id }}" name="{{ $name }}" type="password" x-bind:type="shown ? 'text' : 'password'"
           class="input pr-12" autocapitalize="off" spellcheck="false"
           @if ($invalid) aria-invalid="true" @endif
           @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
           {{ $attributes->except('class') }}>
    <button type="button" x-cloak
            class="absolute inset-y-0 right-0 grid w-12 place-items-center rounded-r-[inherit] text-ink/55 transition-colors hover:text-ink focus-visible:text-ink"
            x-on:click="shown = ! shown" aria-controls="{{ $id }}" aria-label="Show password" aria-pressed="false" x-bind:aria-pressed="shown.toString()"
            x-bind:aria-label="shown ? 'Hide password' : 'Show password'">
        <span x-show="! shown"><x-ui.icon name="eye" :size="18" /></span>
        <span x-show="shown"><x-ui.icon name="eye-off" :size="18" /></span>
    </button>
</div>
