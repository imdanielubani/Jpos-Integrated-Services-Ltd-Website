@php $tz = config('jpos.admin.timezone'); @endphp

<x-admin.layout title="Team" section="settings" heading="Settings" subheading="People who can sign in to the dashboard. Each person gets one role and chooses their own password.">
    <x-slot:subnav><x-admin.settings-nav /></x-slot:subnav>

    <div class="grid gap-4 xl:grid-cols-3">
        <section class="card overflow-x-auto p-3 sm:p-3 xl:col-span-2">
            <table class="data-table min-w-[44rem]">
                <thead><tr><th scope="col">Person</th><th scope="col">Role</th><th scope="col">Security</th><th scope="col">Last sign in</th><th></th></tr></thead>
                <tbody>
                    @foreach ($users as $member)
                        <tr @class(['opacity-60' => ! $member->is_active]) x-data="{ editing: false }">
                            <td>
                                <span class="font-medium">{{ $member->name }}</span>
                                @if ($member->is(auth()->user()))<span class="chip ml-1 bg-mist text-ink/70">You</span>@endif
                                <span class="block text-xs text-ink/60">{{ $member->email }}@if ($member->job_title) · {{ $member->job_title }}@endif</span>
                            </td>
                            <td>{{ $member->roles->pluck('name')->implode(', ') ?: 'No role' }}</td>
                            <td class="text-xs">
                                @if (! $member->is_active)
                                    <span class="chip bg-danger/10 text-danger">Deactivated</span>
                                @elseif (! $member->last_login_at)
                                    <span class="chip bg-info/12 text-info">Invited</span>
                                @else
                                    <span @class(['chip', 'bg-success/12 text-success' => $member->two_factor_confirmed_at, 'bg-warning/15 text-[#7a5410]' => ! $member->two_factor_confirmed_at])>
                                        {{ $member->two_factor_confirmed_at ? 'Two step on' : 'Two step off' }}
                                    </span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap text-ink/70">{{ $member->last_login_at?->timezone($tz)->format('j M Y, H:i') ?? 'Never' }}</td>
                            <td class="text-right">
                                @if (\App\Auth\Escalation::canManageUser(auth()->user(), $member))
                                    <button type="button" class="btn-light" x-on:click="editing = ! editing" x-bind:aria-expanded="editing">Manage<span class="sr-only"> {{ $member->name }}</span></button>
                                @elseif ($member->is(auth()->user()))
                                    <a href="{{ route('admin.account.edit') }}" class="btn-ghost">Your account</a>
                                @endif
                            </td>
                        </tr>
                        <tr x-show="editing" x-cloak>
                            <td colspan="5" class="bg-cream">
                                <div class="flex flex-wrap items-end gap-3 p-2">
                                    <form method="POST" action="{{ route('admin.users.update', $member) }}" class="flex flex-wrap items-end gap-3">
                                        @csrf @method('PUT')
                                        <label class="text-sm">Role
                                            <select name="role" class="input mt-1 w-auto">
                                                @foreach ($roles as $role)
                                                    <option value="{{ $role }}" @selected($member->hasRole($role))>{{ $role }}</option>
                                                @endforeach
                                            </select>
                                        </label>
                                        <label class="text-sm">Job title
                                            <input name="job_title" value="{{ $member->job_title }}" class="input mt-1 w-48" maxlength="120">
                                        </label>
                                        <button type="submit" class="btn-primary">Save</button>
                                    </form>
                                    @unless ($member->is(auth()->user()))
                                        @if ($member->is_active)
                                            <form method="POST" action="{{ route('admin.users.deactivate', $member) }}">@csrf<button type="submit" class="btn-danger">Deactivate</button></form>
                                        @else
                                            <form method="POST" action="{{ route('admin.users.reactivate', $member) }}">@csrf<button type="submit" class="btn-light">Reactivate</button></form>
                                        @endif
                                    @endunless
                                    @if ($member->is_active && ! $member->last_login_at)
                                        <form method="POST" action="{{ route('admin.users.resend', $member) }}">@csrf<button type="submit" class="btn-ghost">Send a new invitation</button></form>
                                    @endif
                                </div>
                                <p class="px-2 pb-2 text-xs text-ink/60">Invited by {{ $member->inviter?->name ?? 'the website setup' }} on {{ $member->created_at->timezone($tz)->format('j M Y') }}.</p>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>

        <section class="card">
            <h3 class="text-lg">Invite someone</h3>
            <p class="mt-1 text-sm text-ink/65">They receive an email link to choose their own password. Nobody else sees it.</p>
            <form method="POST" action="{{ route('admin.users.store') }}" class="mt-4 space-y-4" novalidate>
                @csrf
                <x-admin.field name="name" label="Full name" required />
                <x-admin.field name="email" label="Work email" type="email" required />
                <x-admin.field name="job_title" label="Job title" />
                <x-admin.field name="role" label="Role" type="select" :options="$roles" required />
                <button type="submit" class="btn-primary w-full">Send invitation</button>
            </form>
        </section>
    </div>
</x-admin.layout>
