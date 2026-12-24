<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

/** The signed in administrator's own notifications. Nobody can read another person's. */
final class NotificationController extends Controller
{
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
        if (is_string($route) && str_starts_with($route, 'admin.') && Route::has($route) && isset($notification->data['id'])) {
            return redirect()->route($route, $notification->data['id']);
        }

        return to_route('admin.notifications.index');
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

    private function mine(Request $request, string $id): DatabaseNotification
    {
        return $request->user()->notifications()->whereKey($id)->firstOrFail();
    }
}
