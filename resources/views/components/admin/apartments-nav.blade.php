@can('apartments.view')
    <li><a href="{{ route('admin.apartments.index') }}" class="subtab-link" @if (request()->routeIs('admin.apartments.*')) aria-current="page" @endif>Apartments</a></li>
@endcan
@can('apartments.bookings')
    <li><a href="{{ route('admin.bookings.index') }}" class="subtab-link" @if (request()->routeIs('admin.bookings.*')) aria-current="page" @endif>WhatsApp booking enquiries</a></li>
@endcan
@if (Route::has('admin.settings.edit'))
    @can('whatsapp.manage')
        <li><a href="{{ route('admin.settings.edit', 'whatsapp') }}" class="subtab-link">WhatsApp settings</a></li>
    @endcan
@endif
