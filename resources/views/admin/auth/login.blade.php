<x-admin.auth-layout title="Sign in" heading="Welcome" accent="back" intro="Sign in to manage apartments, spirits, property and enquiries.">
    <form method="POST" action="{{ route('login.store') }}" class="space-y-5" novalidate>
        @csrf
        <x-admin.field name="email" label="Email address" type="email" autocomplete="username" required autofocus inputmode="email" />
        <div>
            <x-admin.field name="password" label="Password" type="password" autocomplete="current-password" required />
            <p class="mt-2 text-right text-sm">
                <a href="{{ route('password.request') }}" class="font-medium text-brass-dark underline-offset-4 hover:underline">Forgot your password?</a>
            </p>
        </div>
        <label class="flex items-center gap-2.5 text-sm text-ink/80">
            <input type="checkbox" name="remember" value="1" class="size-4 rounded border-border accent-ink">
            Keep me signed in on this device
        </label>
        <button type="submit" class="btn-primary w-full">
            Sign in <x-ui.icon name="arrow-right" :size="16" />
        </button>
    </form>
</x-admin.auth-layout>
