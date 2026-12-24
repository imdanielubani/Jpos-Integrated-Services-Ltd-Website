@props(['spirits' => false])

<footer class="bg-ink text-cream" data-surface="dark">
    <div class="container-site py-12 text-sm text-cream/70">
        &copy; {{ now()->year }} {{ config('jpos.name') }}
    </div>
</footer>
