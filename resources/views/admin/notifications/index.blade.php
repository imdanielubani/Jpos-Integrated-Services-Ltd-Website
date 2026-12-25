@php $tz = config('jpos.admin.timezone'); @endphp

<x-admin.layout title="Notifications" section="notifications" heading="Notifications" subheading="New enquiries for the divisions you look after, enquiries passed to you and emails that could not be sent. Contact details stay in the record itself.">
    <x-admin.page-head title="{{ $unreadCount }} unread">
        <x-slot:actions>
            <a href="{{ route('admin.notifications.index') }}" class="subtab-link bg-white" @if ($filter === 'all') aria-current="page" @endif>All</a>
            <a href="{{ route('admin.notifications.index', ['show' => 'unread']) }}" class="subtab-link bg-white" @if ($filter === 'unread') aria-current="page" @endif>Unread</a>
            @if ($unreadCount)
                <form method="POST" action="{{ route('admin.notifications.read-all') }}">@csrf<button type="submit" class="btn-light">Mark all as read</button></form>
            @endif
        </x-slot:actions>
    </x-admin.page-head>

    @php $me = auth()->user(); @endphp
    <form method="POST" action="{{ route('admin.notifications.preferences') }}" class="card mb-5">
        @csrf
        @method('PUT')
        <h2 class="font-semibold">Alert settings</h2>
        <p class="mt-1 text-sm text-ink/70">While any dashboard page is open, new alerts pop up in the corner within about half a minute.</p>
        <div class="mt-4 space-y-3">
            <label class="flex items-start gap-3">
                <input type="hidden" name="email_alerts" value="0">
                <input type="checkbox" name="email_alerts" value="1" class="mt-1" @checked($me->email_alerts)>
                <span><span class="block text-sm font-medium">Email me new enquiries</span>
                    <span class="block text-sm text-ink/65">A copy of each new enquiry for your divisions goes to {{ $me->email }}, as well as to the division inbox.</span></span>
            </label>
            <label class="flex items-start gap-3">
                <input type="hidden" name="alert_sound" value="0">
                <input type="checkbox" name="alert_sound" value="1" class="mt-1" @checked($me->alert_sound)>
                <span><span class="block text-sm font-medium">Play a sound with new alerts</span>
                    <span class="block text-sm text-ink/65">Browsers only allow the sound after you have clicked or typed on the page once.</span></span>
            </label>
        </div>
        <button type="submit" class="btn-primary mt-4">Save alert settings</button>
    </form>

    @if ($notifications->isEmpty())
        <x-admin.empty title="Nothing here">{{ $filter === 'unread' ? 'You are up to date.' : 'Notifications appear when a new enquiry arrives for your division, when a colleague passes you an enquiry, or when an email could not be sent.' }}</x-admin.empty>
    @else
        @php
            $days = $notifications->getCollection()->groupBy(fn ($n) => $n->created_at->timezone($tz)->toDateString());
            $today = now($tz);
        @endphp
        <div class="space-y-5">
            @foreach ($days as $date => $items)
                @php
                    $day = \Carbon\Carbon::parse($date, $tz);
                    $label = match (true) {
                        $day->isSameDay($today) => 'Today',
                        $day->isSameDay($today->copy()->subDay()) => 'Yesterday',
                        default => $day->format($day->isSameYear($today) ? 'l j F' : 'l j F Y'),
                    };
                @endphp
                <section aria-labelledby="day-{{ $date }}">
                    <h2 id="day-{{ $date }}" class="mb-2 px-1 text-sm font-semibold text-ink/70">{{ $label }}</h2>
                    <ul class="card divide-y divide-mist p-2 sm:p-2">
                        @foreach ($items as $notification)
                            @php $at = $notification->created_at->timezone($tz); @endphp
                            <li>
                                <a href="{{ route('admin.notifications.open', $notification->id) }}" class="flex items-start gap-3 rounded-xl px-3 py-3 hover:bg-cream">
                                    <span @class(['mt-1.5 size-2 shrink-0 rounded-full', 'bg-brass' => ! $notification->read_at, 'bg-transparent' => $notification->read_at]) aria-hidden="true"></span>
                                    <span class="min-w-0 flex-1">
                                        <span @class(['block text-sm', 'font-semibold' => ! $notification->read_at])>{{ $notification->data['title'] ?? 'Notification' }}</span>
                                        <span class="block text-sm text-ink/70">{{ $notification->data['body'] ?? '' }}</span>
                                    </span>
                                    <span class="shrink-0 text-right text-xs text-ink/60">
                                        <time datetime="{{ $at->toIso8601String() }}" class="block font-medium text-ink/75">{{ $at->format('j M Y, H:i') }}</time>
                                        <span class="block">{{ $at->diffForHumans() }}</span>
                                    </span>
                                    @unless ($notification->read_at)<span class="sr-only">Unread</span>@endunless
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endforeach
        </div>
        <x-admin.pagination :paginator="$notifications" />
        <form method="POST" action="{{ route('admin.notifications.clear') }}" class="mt-4 text-right">@csrf<button type="submit" class="btn-ghost text-sm">Clear read notifications older than 30 days</button></form>
    @endif
</x-admin.layout>
