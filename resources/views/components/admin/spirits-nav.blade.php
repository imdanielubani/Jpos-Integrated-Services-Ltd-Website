@can('spirits.view')
    <li><a href="{{ route('admin.brands.index') }}" class="subtab-link" @if (request()->routeIs('admin.brands.*')) aria-current="page" @endif>Brands</a></li>
@endcan
@can('spirits.trade')
    <li><a href="{{ route('admin.trade.index') }}" class="subtab-link" @if (request()->routeIs('admin.trade.*')) aria-current="page" @endif>Trade accounts</a></li>
@endcan
@can('spirits.quotes')
    <li><a href="{{ route('admin.quotes.index') }}" class="subtab-link" @if (request()->routeIs('admin.quotes.*')) aria-current="page" @endif>Quote requests</a></li>
@endcan
@if (Route::has('admin.settings.edit'))
    @can('spirits.regulatory')
        <li><a href="{{ route('admin.settings.edit', 'spirits') }}" class="subtab-link">Notices</a></li>
    @endcan
@endif
