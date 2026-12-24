<x-admin.auth-layout title="Verify your email" heading="Check your" accent="inbox" intro="We sent a verification link to your email address. Open it to finish setting up your account.">
    @if (session('status') === 'verification-link-sent')
        <p class="mb-5 rounded-xl border border-success/25 bg-success/8 px-4 py-3 text-sm text-success" role="status">A new verification link is on its way.</p>
    @endif
    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="btn-primary w-full">Send the link again</button>
    </form>
    <form method="POST" action="{{ route('logout') }}" class="mt-4 text-center">
        @csrf
        <button type="submit" class="text-sm font-medium text-brass-dark underline-offset-4 hover:underline">Sign out</button>
    </form>
</x-admin.auth-layout>
