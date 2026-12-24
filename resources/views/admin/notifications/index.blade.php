@php $tz = config('jpos.admin.timezone'); @endphp

<x-admin.layout title="Notifications" section="notifications" heading="Notifications" subheading="New enquiries for the divisions you look after. Contact details stay in the enquiry itself.">
    <x-admin.page-head title="{{ $unreadCount }} unread">
        <x-slot:actions>
            <a href="{{ route('admin.notifications.index') }}" class="subtab-link bg-white" @if ($filter === 'all') aria-current="page" @endif>All</a>
            <a href="{{ route('admin.notifications.index', ['show' => 'unread']) }}" class="subtab-link bg-white" @if ($filter === 'unread') aria-current="page" @endif>Unread</a>
            @if ($unreadCount)
                <form method="POST" action="{{ route('admin.notifications.read-all') }}">@csrf<button type="submit" class="btn-light">Mark all as read</button></form>
            @endif
        </x-slot:actions>
    </x-admin.page-head>

    @if ($notifications->isEmpty())
        <x-admin.empty title="Nothing here">{{ $filter === 'unread' ? 'You are up to date.' : 'Notifications appear when a new enquiry arrives for your division.' }}</x-admin.empty>
    @else
        <ul class="card divide-y divide-mist p-2 sm:p-2">
            @foreach ($notifications as $notification)
                <li>
                    <a href="{{ route('admin.notifications.open', $notification->id) }}" class="flex items-start gap-3 rounded-xl px-3 py-3 hover:bg-cream">
                        <span @class(['mt-1.5 size-2 shrink-0 rounded-full', 'bg-brass' => ! $notification->read_at, 'bg-transparent' => $notification->read_at]) aria-hidden="true"></span>
                        <span class="min-w-0 flex-1">
                            <span @class(['block text-sm', 'font-semibold' => ! $notification->read_at])>{{ $notification->data['title'] ?? 'Notification' }}</span>
                            <span class="block text-sm text-ink/70">{{ $notification->data['body'] ?? '' }}</span>
                        </span>
                        <span class="shrink-0 text-xs text-ink/60" title="{{ $notification->created_at->timezone($tz)->format('j M Y, H:i') }}">{{ $notification->created_at->diffForHumans() }}</span>
                        @unless ($notification->read_at)<span class="sr-only">Unread</span>@endunless
                    </a>
                </li>
            @endforeach
        </ul>
        <x-admin.pagination :paginator="$notifications" />
        <form method="POST" action="{{ route('admin.notifications.clear') }}" class="mt-4 text-right">@csrf<button type="submit" class="btn-ghost text-sm">Clear read notifications older than 30 days</button></form>
    @endif
</x-admin.layout>
