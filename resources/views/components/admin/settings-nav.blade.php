@foreach (\App\Settings\SettingsRegistry::groups() as $key => $group)
    @can($group['permission'])
        <li><a href="{{ route('admin.settings.edit', $key) }}" class="subtab-link" @if (request()->route('group') === $key) aria-current="page" @endif>{{ $group['label'] }}</a></li>
    @endcan
@endforeach
@foreach (['admin.users.index' => ['users.manage', 'Team'], 'admin.roles.index' => ['roles.manage', 'Roles'], 'admin.audit.index' => ['audit.view', 'Audit log'], 'admin.system.index' => ['backups.manage', 'System']] as $route => [$permission, $label])
    @if (Route::has($route))
        @can($permission)
            <li><a href="{{ route($route) }}" class="subtab-link" @if (request()->routeIs(\Illuminate\Support\Str::beforeLast($route, '.').'.*')) aria-current="page" @endif>{{ $label }}</a></li>
        @endcan
    @endif
@endforeach
