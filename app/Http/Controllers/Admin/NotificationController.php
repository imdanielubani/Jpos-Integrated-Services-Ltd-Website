<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Audit\Audit;
use App\Http\Controllers\Controller;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;
use Throwable;

/** The signed in administrator's own notifications. Nobody can read another person's. */
final class NotificationController extends Controller
{
    /** How many new alerts one check returns, so a busy morning never floods the screen. */
    private const FEED_LIMIT = 5;

    /** How many notifications the menu under the bell lists. */
    private const MENU_LIMIT = 8;

    public function index(Request $request): View
    {
        $filter = $request->query('show') === 'unread' ? 'unread' : 'all';

        return view('admin.notifications.index', [
            'notifications' => ($filter === 'unread' ? $request->user()->unreadNotifications() : $request->user()->notifications())
                ->paginate(30)->withQueryString(),
            'filter' => $filter,
            'unreadCount' => $request->user()->unreadNotifications()->count(),
        ]);
    }

    /** Marks the notification read and opens the record it is about. */
    public function open(Request $request, string $id): RedirectResponse
    {
        $notification = $this->mine($request, $id);
        $notification->markAsRead();
        $route = $notification->data['route'] ?? null;

        // Only dashboard routes are followed, and only when the record still makes sense.
        if (is_string($route) && str_starts_with($route, 'admin.') && Route::has($route)) {
            return isset($notification->data['id'])
                ? redirect()->route($route, $notification->data['id'])
                : redirect()->route($route);
        }

        return to_route('admin.notifications.index');
    }

    /**
     * What the open dashboard asks for every half minute: the unread count and
     * any alerts that arrived since the last check. Items from the same second
     * as the last check come again, and the page skips the ones it has shown.
     */
    public function feed(Request $request): JsonResponse
    {
        $user = $request->user();
        $now = CarbonImmutable::now();
        $since = $this->since($request->query('since'), $now);

        $items = $user->unreadNotifications()->where('created_at', '>=', $since)
            ->reorder()->latest('created_at')->limit(self::FEED_LIMIT)->get()
            ->reverse()->values()
            ->map(fn (DatabaseNotification $n): array => self::present($n));

        return response()->json([
            'now' => $now->toIso8601String(),
            'unread' => $user->unreadNotifications()->count(),
            'sound' => (bool) $user->alert_sound,
            'items' => $items,
        ]);
    }

    /** The newest notifications, read or not, for the menu under the bell. */
    public function latest(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'unread' => $user->unreadNotifications()->count(),
            'items' => $user->notifications()->limit(self::MENU_LIMIT)->get()
                ->map(fn (DatabaseNotification $n): array => self::present($n))->values(),
        ]);
    }

    /**
     * One notification as the page shows it: what happened, where it leads,
     * and when, both as a date in Lagos time and as "5 minutes ago".
     *
     * @return array{id: string, title: string, body: string, url: string, read: bool, when: string, ago: string}
     */
    public static function present(DatabaseNotification $n): array
    {
        $at = $n->created_at->timezone((string) config('jpos.admin.timezone', 'Africa/Lagos'));

        return [
            'id' => $n->id,
            'title' => (string) ($n->data['title'] ?? 'Notification'),
            'body' => (string) ($n->data['body'] ?? ''),
            'url' => route('admin.notifications.open', $n->id),
            'read' => $n->read_at !== null,
            'when' => self::when($at),
            'ago' => $at->diffForHumans(),
        ];
    }

    /** "Today, 14:05", "Yesterday, 09:30", "Mon 21 Dec, 18:00" or with the year when it is not this year. */
    public static function when(CarbonInterface $at): string
    {
        $now = now($at->getTimezone());

        return match (true) {
            $at->isSameDay($now) => 'Today, '.$at->format('H:i'),
            $at->isSameDay($now->copy()->subDay()) => 'Yesterday, '.$at->format('H:i'),
            $at->isSameYear($now) => $at->format('D j M, H:i'),
            default => $at->format('D j M Y, H:i'),
        };
    }

    /** Whether enquiries also reach this person's inbox, and whether alerts make a sound. */
    public function preferences(Request $request): RedirectResponse
    {
        $request->validate([
            'email_alerts' => ['nullable', 'boolean'],
            'alert_sound' => ['nullable', 'boolean'],
        ]);
        $user = $request->user()->forceFill([
            'email_alerts' => $request->boolean('email_alerts'),
            'alert_sound' => $request->boolean('alert_sound'),
        ]);
        Audit::save('users', $user, 'Changed their alert settings');

        return back()->with('success', 'Alert settings saved.');
    }

    public function readAll(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return back()->with('success', 'Everything is marked as read.');
    }

    public function clearRead(Request $request): RedirectResponse
    {
        $request->user()->readNotifications()->where('read_at', '<', now()->subDays(30))->delete();

        return back()->with('success', 'Read notifications older than 30 days were cleared.');
    }

    /** A check never looks back more than a day, and a bad value means "from now". */
    private function since(mixed $value, CarbonImmutable $now): CarbonImmutable
    {
        try {
            $since = is_string($value) && $value !== '' ? CarbonImmutable::parse($value) : $now;
        } catch (Throwable) {
            $since = $now;
        }

        return $since->max($now->subDay())->min($now);
    }

    private function mine(Request $request, string $id): DatabaseNotification
    {
        return $request->user()->notifications()->whereKey($id)->firstOrFail();
    }
}
