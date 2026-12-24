{{-- Shared page top for the booking steps. Expects $apartment, $step, $heading. --}}
<div class="container-site pt-28 lg:pt-36">
    <a href="{{ $back }}" class="inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-ink/80 hover:text-ink">
        <x-ui.icon name="arrow-left" :size="16" /> {{ $backLabel }}
    </a>
    <x-ui.steps class="mt-6" :steps="\App\Http\Controllers\ApartmentBookingController::STEPS" :current="$step" />
    <h1 class="mt-8 text-display">{{ $heading }}</h1>
</div>
