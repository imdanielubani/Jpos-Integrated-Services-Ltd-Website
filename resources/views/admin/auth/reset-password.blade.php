<x-admin.auth-layout title="Choose a password" heading="Choose a" accent="password" intro="Use at least 12 characters with a mix of letters, numbers and symbols.">
    <form method="POST" action="{{ route('password.update') }}" class="space-y-5" novalidate>
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <x-admin.field name="email" label="Email address" type="email" :value="$request->email" autocomplete="username" required />
        <x-admin.field name="password" label="New password" type="password" autocomplete="new-password" required />
        <x-admin.field name="password_confirmation" label="Repeat new password" type="password" autocomplete="new-password" required />
        <button type="submit" class="btn-primary w-full">Save password</button>
    </form>
</x-admin.auth-layout>
