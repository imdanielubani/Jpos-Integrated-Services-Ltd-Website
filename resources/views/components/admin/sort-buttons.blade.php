@props(['id', 'label'])

<template x-if="items.length > 1">
    <span class="flex">
        <button type="button" class="btn-ghost px-2" x-on:click="up(items.indexOf({{ $id }}))" title="Move up"><x-ui.icon name="arrow-up" :size="16" /><span class="sr-only">Move {{ $label }} up</span></button>
        <button type="button" class="btn-ghost px-2" x-on:click="down(items.indexOf({{ $id }}))" title="Move down"><x-ui.icon name="arrow-down" :size="16" /><span class="sr-only">Move {{ $label }} down</span></button>
    </span>
</template>
