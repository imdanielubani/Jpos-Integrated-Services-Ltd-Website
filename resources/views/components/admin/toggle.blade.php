@props(['name', 'label', 'checked' => false, 'help' => null])

<label class="flex items-start gap-3">
    <input type="hidden" name="{{ $name }}" value="0">
    <input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $checked)) class="mt-1 size-4 rounded border-border accent-ink">
    <span>
        <span class="block text-sm font-medium">{{ $label }}</span>
        @if ($help)<span class="block text-xs text-ink/65">{{ $help }}</span>@endif
    </span>
</label>
