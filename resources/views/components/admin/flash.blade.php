@if (session('success'))
    <div class="mb-5 flex items-start gap-3 rounded-2xl border border-success/25 bg-white px-4 py-3 text-sm text-success" role="status">
        <x-ui.icon name="check" :size="18" class="mt-0.5 shrink-0" /> <p>{{ session('success') }}</p>
    </div>
@endif
@if (session('error'))
    <div class="mb-5 flex items-start gap-3 rounded-2xl border border-danger/25 bg-white px-4 py-3 text-sm text-danger" role="alert">
        <x-ui.icon name="alert" :size="18" class="mt-0.5 shrink-0" /> <p>{{ session('error') }}</p>
    </div>
@endif
@if ($errors->any())
    <div class="mb-5 rounded-2xl border border-danger/25 bg-white px-4 py-3 text-sm text-danger" role="alert">
        <p class="font-medium">Please check the highlighted fields.</p>
    </div>
@endif
