@can('emails.manage')
    <li><a href="{{ route('admin.emails.templates') }}" class="subtab-link" @if (request()->routeIs('admin.emails.templates', 'admin.emails.edit')) aria-current="page" @endif>Templates</a></li>
@endcan
@can('emails.logs')
    <li><a href="{{ route('admin.emails.logs') }}" class="subtab-link" @if (request()->routeIs('admin.emails.logs')) aria-current="page" @endif>Delivery log</a></li>
@endcan
@can('settings.manage')
    <li><a href="{{ route('admin.settings.edit', 'email') }}" class="subtab-link">Sender and inboxes</a></li>
@endcan
