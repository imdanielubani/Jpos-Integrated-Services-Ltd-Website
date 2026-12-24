@can('properties.view')
    <li><a href="{{ route('admin.properties.list') }}" class="subtab-link" @if (request()->routeIs('admin.properties.list', 'admin.properties.create', 'admin.properties.edit')) aria-current="page" @endif>Listings</a></li>
@endcan
@can('properties.submissions')
    <li><a href="{{ route('admin.submissions.index') }}" class="subtab-link" @if (request()->routeIs('admin.submissions.*')) aria-current="page" @endif>Owner submissions</a></li>
@endcan
@can('leads.view')
    <li><a href="{{ route('admin.leads.index', ['division' => 'real_estate']) }}" class="subtab-link">Property enquiries</a></li>
@endcan
