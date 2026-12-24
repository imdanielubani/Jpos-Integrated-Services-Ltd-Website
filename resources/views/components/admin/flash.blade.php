<x-admin.toasts />
@if ($errors->any())
    <div class="mb-5 rounded-2xl border border-danger/25 bg-white px-4 py-3 text-sm text-danger" role="alert">
        <p class="font-medium">Please check the highlighted fields.</p>
    </div>
@endif
