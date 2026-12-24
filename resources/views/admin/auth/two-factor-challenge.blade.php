<x-admin.auth-layout title="Two factor code" heading="Confirm it's" accent="you" intro="Enter the six digit code from your authenticator app.">
    <div x-data="{ recovery: {{ $errors->has('recovery_code') ? 'true' : 'false' }} }">
        <form method="POST" action="{{ route('two-factor.login.store') }}" class="space-y-5" novalidate>
            @csrf
            <div x-show="! recovery">
                <x-admin.field name="code" label="Authentication code" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]*" maxlength="6" autofocus x-bind:disabled="recovery" />
            </div>
            <div x-show="recovery" x-cloak>
                <x-admin.field name="recovery_code" label="Recovery code" autocomplete="off" x-bind:disabled="! recovery" />
            </div>
            <button type="submit" class="btn-primary w-full">Continue <x-ui.icon name="arrow-right" :size="16" /></button>
        </form>
        <button type="button" class="mt-4 w-full text-center text-sm font-medium text-brass-dark underline-offset-4 hover:underline" x-on:click="recovery = ! recovery">
            <span x-show="! recovery">Use a recovery code instead</span>
            <span x-show="recovery" x-cloak>Use an authentication code instead</span>
        </button>
    </div>
</x-admin.auth-layout>
