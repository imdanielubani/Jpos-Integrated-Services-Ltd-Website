<x-admin.auth-layout title="Confirm your password" heading="Confirm your" accent="password" intro="This is a protected step. Enter your password to continue.">
    <form method="POST" action="{{ route('password.confirm.store') }}" class="space-y-5" novalidate>
        @csrf
        <x-admin.field name="password" label="Password" type="password" autocomplete="current-password" required autofocus />
        <button type="submit" class="btn-primary w-full">Confirm</button>
    </form>
</x-admin.auth-layout>
