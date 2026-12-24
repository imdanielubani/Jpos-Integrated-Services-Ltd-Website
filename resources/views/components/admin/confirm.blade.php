@props(['title' => 'Are you sure?', 'action' => 'Delete'])

{{-- On page confirmation used inside an x-data="confirmAction" wrapper. --}}
<div x-show="open" x-cloak class="fixed inset-0 z-50 grid place-items-center bg-ink/50 p-4" x-on:keydown.escape.window="cancel()" role="dialog" aria-modal="true" aria-labelledby="confirm-title">
    <div class="w-full max-w-md rounded-card bg-white p-6" x-trap.noscroll="open" x-on:click.outside="cancel()">
        <h2 id="confirm-title" class="text-lg">{{ $title }}</h2>
        <div class="mt-2 text-sm text-ink/75">{{ $slot }}</div>
        <div class="mt-6 flex justify-end gap-2">
            <button type="button" class="btn-light" x-on:click="cancel()">Cancel</button>
            <button type="button" class="btn-danger" x-on:click="proceed()">{{ $action }}</button>
        </div>
    </div>
</div>
