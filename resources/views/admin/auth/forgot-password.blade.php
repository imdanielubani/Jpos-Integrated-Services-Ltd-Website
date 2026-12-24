<x-admin.auth-layout title="Reset your password" heading="Reset your" accent="password" intro="Enter your email address and we will send a link to choose a new password.">
    <form method="POST" action="{{ route('password.email') }}" class="space-y-5" novalidate>
        @csrf
        <x-admin.field name="email" label="Email address" type="email" autocomplete="username" required autofocus />
        <button type="submit" class="btn-primary w-full">Send reset link</button>
    </form>
    <p class="mt-6 text-center text-sm">
        <a href="{{ route('login') }}" class="font-medium text-brass-dark underline-offset-4 hover:underline">Back to sign in</a>
    </p>
</x-admin.auth-layout>
