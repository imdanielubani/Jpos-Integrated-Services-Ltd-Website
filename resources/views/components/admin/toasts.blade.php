{{-- Short messages after an action, shown in the corner and closed after a few seconds. --}}
@php
    $toasts = collect([
        ['type' => 'success', 'text' => session('success')],
        ['type' => 'success', 'text' => session('status')],
        ['type' => 'error', 'text' => session('error')],
    ])->filter(fn (array $t): bool => filled($t['text']) && is_string($t['text']))->unique('text')->values();
@endphp

@if ($toasts->isNotEmpty())
    <div class="pointer-events-none fixed inset-x-3 top-3 z-[100] flex flex-col items-end gap-2 sm:inset-x-auto sm:right-5 sm:top-5 sm:w-96" aria-live="polite">
        @foreach ($toasts as $toast)
            @php $isError = $toast['type'] === 'error'; @endphp
            <div x-data="{ show: true }"
                 x-init="setTimeout(() => show = false, {{ $isError ? 9000 : 5000 }})"
                 x-show="show"
                 x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="translate-y-[-6px] opacity-0"
                 x-transition:leave="transition duration-150 ease-in" x-transition:leave-end="opacity-0"
                 class="pointer-events-auto flex w-full items-start gap-3 rounded-2xl bg-ink px-4 py-3 text-sm text-cream shadow-[0_18px_40px_-18px_rgb(18_23_28/0.6)]"
                 role="{{ $isError ? 'alert' : 'status' }}">
                <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full {{ $isError ? 'bg-danger text-white' : 'bg-brass text-ink' }}">
                    <x-ui.icon :name="$isError ? 'alert' : 'check'" :size="13" />
                </span>
                <p class="flex-1">{{ $toast['text'] }}</p>
                <button type="button" class="-my-1 -mr-1 grid size-7 shrink-0 place-items-center rounded-full text-cream/70 hover:bg-cream/10 hover:text-cream" x-on:click="show = false">
                    <x-ui.icon name="close" :size="14" /><span class="sr-only">Dismiss</span>
                </button>
            </div>
        @endforeach
    </div>
@endif
