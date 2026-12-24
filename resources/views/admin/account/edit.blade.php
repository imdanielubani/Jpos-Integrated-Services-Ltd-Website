@php $tz = config('jpos.admin.timezone'); @endphp

<x-admin.layout title="Your account" section="account" heading="Your account" subheading="Your details, password, two step sign in and the devices you are signed in on.">
    @if (session('status'))
        <div class="mb-4 rounded-2xl bg-success/12 px-4 py-3 text-sm text-success" role="status">
            {{ match (session('status')) {
                'password-updated' => 'Password changed.',
                'two-factor-authentication-enabled' => 'Scan the code below, then enter the six digit code to finish.',
                'two-factor-authentication-confirmed' => 'Two step sign in is on.',
                'two-factor-authentication-disabled' => 'Two step sign in is off.',
                'recovery-codes-generated' => 'New recovery codes created. The old ones no longer work.',
                default => 'Saved.',
            } }}
        </div>
    @endif

    <div class="grid gap-4 lg:grid-cols-2">
        <section class="card">
            <h3 class="text-lg">Profile</h3>
            <form method="POST" action="{{ route('admin.account.update') }}" class="mt-4 space-y-4">
                @csrf @method('PUT')
                <x-admin.field name="name" label="Name" :value="$user->name" required />
                <x-admin.field name="job_title" label="Job title" :value="$user->job_title" />
                <p class="text-sm text-ink/65">Email: {{ $user->email }}. Ask a Super Admin to change it.</p>
                <button type="submit" class="btn-primary">Save profile</button>
            </form>
        </section>

        <section class="card">
            <h3 class="text-lg">Password</h3>
            <form method="POST" action="{{ route('user-password.update') }}" class="mt-4 space-y-4">
                @csrf @method('PUT')
                @foreach (['current_password' => 'Current password', 'password' => 'New password', 'password_confirmation' => 'Repeat the new password'] as $field => $label)
                    <div>
                        <label for="{{ $field }}" class="field-label">{{ $label }}</label>
                        <x-admin.password-input :id="$field" :name="$field" :invalid="$errors->updatePassword->has($field)"
                                                autocomplete="{{ $field === 'current_password' ? 'current-password' : 'new-password' }}" required />
                        @error($field, 'updatePassword')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                @endforeach
                <p class="field-help">At least 12 characters with upper and lower case letters, a number and a symbol.</p>
                <button type="submit" class="btn-primary">Change password</button>
            </form>
        </section>

        <section class="card">
            <h3 class="text-lg">Two step sign in</h3>
            @if ($user->two_factor_confirmed_at)
                <p class="mt-2 text-sm"><span class="chip bg-success/12 text-success">On</span> since {{ $user->two_factor_confirmed_at->timezone($tz)->format('j M Y') }}. Signing in asks for a code from your authenticator app.</p>
                <details class="mt-4">
                    <summary class="cursor-pointer text-sm font-medium">Recovery codes</summary>
                    <p class="mt-2 text-sm text-ink/65">Each code works once if you lose your phone. Keep them somewhere safe and private.</p>
                    <ul class="mt-3 grid grid-cols-2 gap-1 font-mono text-sm">@foreach ($recoveryCodes as $code)<li>{{ $code }}</li>@endforeach</ul>
                    <form method="POST" action="{{ route('two-factor.regenerate-recovery-codes') }}" class="mt-3">@csrf<button type="submit" class="btn-light">Create new codes</button></form>
                </details>
                <form method="POST" action="{{ route('two-factor.disable') }}" class="mt-4">@csrf @method('DELETE')
                    <button type="submit" class="btn-ghost text-danger" @disabled(config('jpos.admin.require_two_factor'))>Turn off</button>
                    @if (config('jpos.admin.require_two_factor'))<span class="text-xs text-ink/60">Required for every administrator.</span>@endif
                </form>
            @elseif ($pendingTwoFactor)
                <p class="mt-2 text-sm text-ink/70">Scan this code with an authenticator app, then enter the six digit code it shows.</p>
                <div class="mt-4 inline-block rounded-xl bg-white p-3 ring-1 ring-mist">{!! $user->twoFactorQrCodeSvg() !!}</div>
                <form method="POST" action="{{ route('two-factor.confirm') }}" class="mt-4 flex flex-wrap items-end gap-3">
                    @csrf
                    <div>
                        <label for="code" class="field-label">Six digit code</label>
                        <input id="code" name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="6" class="input w-40 font-mono" required>
                        @error('code', 'confirmTwoFactorAuthentication')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="btn-primary">Turn on</button>
                </form>
                <details class="mt-4">
                    <summary class="cursor-pointer text-sm font-medium">Recovery codes</summary>
                    <ul class="mt-3 grid grid-cols-2 gap-1 font-mono text-sm">@foreach ($recoveryCodes as $code)<li>{{ $code }}</li>@endforeach</ul>
                </details>
            @else
                <p class="mt-2 text-sm text-ink/70">Protect your account with a code from an authenticator app each time you sign in.</p>
                <form method="POST" action="{{ route('two-factor.enable') }}" class="mt-4">@csrf<button type="submit" class="btn-primary">Set up two step sign in</button></form>
            @endif
        </section>

        <section class="card">
            <h3 class="text-lg">Devices</h3>
            @if ($sessions === [])
                <p class="mt-2 text-sm text-ink/65">Device list is not available with this session setup.</p>
            @else
                <ul class="mt-3 divide-y divide-mist">
                    @foreach ($sessions as $session)
                        <li class="flex items-center gap-3 py-2.5 text-sm">
                            <x-ui.icon name="{{ str_contains($session['agent'], 'iOS') || str_contains($session['agent'], 'Android') ? 'phone' : 'globe' }}" :size="16" class="text-ink/50" />
                            <span class="min-w-0 flex-1">{{ $session['agent'] }}<span class="block text-xs text-ink/60">{{ $session['ip'] }} · active {{ $session['last_active']->diffForHumans() }}</span></span>
                            @if ($session['current'])<span class="chip bg-success/12 text-success">This device</span>@endif
                        </li>
                    @endforeach
                </ul>
                <form method="POST" action="{{ route('admin.account.sign-out-others') }}" class="mt-4">@csrf<button type="submit" class="btn-light">Sign out of other devices</button></form>
            @endif
        </section>
    </div>
</x-admin.layout>
