@if (session('notice'))
    <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.300ms
         class="fixed inset-x-0 top-24 z-40 px-4" role="status">
        <div class="mx-auto flex max-w-xl items-start gap-3 rounded-sm bg-ink px-5 py-4 text-sm text-cream shadow-lift">
            <x-ui.icon name="info" :size="18" class="mt-0.5 text-brass" />
            <p class="flex-1">{{ session('notice') }}</p>
            <button type="button" class="tap -m-3 flex items-center justify-center text-cream/70 hover:text-cream" x-on:click="show = false">
                <span class="sr-only">Dismiss</span><x-ui.icon name="close" :size="16" />
            </button>
        </div>
    </div>
@endif
