@php use App\Auth\Permissions; @endphp

<x-admin.layout title="Roles" section="settings" heading="Settings" subheading="What each role can see and change. Give people the smallest role that lets them do their work.">
    <x-slot:subnav><x-admin.settings-nav /></x-slot:subnav>

    <div class="space-y-3">
        @foreach ($roles as $role)
            @php
                $locked = $role->name === Permissions::SUPER_ADMIN;
                $held = $role->permissions->pluck('name')->all();
            @endphp
            <details class="card p-4 sm:p-5">
                <summary class="flex cursor-pointer flex-wrap items-center gap-3">
                    <span class="font-medium">{{ $role->name }}</span>
                    <span class="text-sm text-ink/60">{{ $role->users_count }} {{ \Illuminate\Support\Str::plural('person', $role->users_count) }} · {{ $locked ? 'every permission' : count($held).' '.\Illuminate\Support\Str::plural('permission', count($held)) }}</span>
                </summary>
                @if ($locked)
                    <p class="mt-3 text-sm text-ink/70">The Super Admin role always holds every permission and cannot be changed.</p>
                @else
                    <form method="POST" action="{{ route('admin.roles.update', $role) }}" class="mt-4">
                        @csrf @method('PUT')
                        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                            @foreach ($modules as $module => $permissions)
                                <fieldset class="rounded-xl border border-mist p-3">
                                    <legend class="px-1 text-sm font-medium">{{ $module }}</legend>
                                    @foreach ($permissions as $permission => $description)
                                        <label class="flex min-h-9 items-start gap-2 text-sm">
                                            <input type="checkbox" name="permissions[]" value="{{ $permission }}" class="mt-1" @checked(in_array($permission, $held, true))>
                                            <span>{{ $description }}</span>
                                        </label>
                                    @endforeach
                                </fieldset>
                            @endforeach
                        </div>
                        <div class="mt-4 flex flex-wrap gap-2">
                            <button type="submit" class="btn-primary">Save {{ $role->name }}</button>
                            @if ($role->users_count === 0)
                                <button type="submit" form="delete-role-{{ $role->id }}" class="btn-ghost text-danger">Delete role</button>
                            @endif
                        </div>
                    </form>
                    <form id="delete-role-{{ $role->id }}" method="POST" action="{{ route('admin.roles.destroy', $role) }}">@csrf @method('DELETE')</form>
                @endif
            </details>
        @endforeach
    </div>

    <details class="card mt-4 p-4 sm:p-5" @if ($errors->any()) open @endif>
        <summary class="cursor-pointer font-medium">Create a role</summary>
        <form method="POST" action="{{ route('admin.roles.store') }}" class="mt-4 space-y-4">
            @csrf
            <x-admin.field name="name" label="Role name" required class="max-w-sm" />
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($modules as $module => $permissions)
                    <fieldset class="rounded-xl border border-mist p-3">
                        <legend class="px-1 text-sm font-medium">{{ $module }}</legend>
                        @foreach ($permissions as $permission => $description)
                            <label class="flex min-h-9 items-start gap-2 text-sm">
                                <input type="checkbox" name="permissions[]" value="{{ $permission }}" class="mt-1" @checked(in_array($permission, old('permissions', []), true))>
                                <span>{{ $description }}</span>
                            </label>
                        @endforeach
                    </fieldset>
                @endforeach
            </div>
            <button type="submit" class="btn-primary">Create role</button>
        </form>
    </details>
</x-admin.layout>
