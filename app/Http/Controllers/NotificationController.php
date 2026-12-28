<?php

namespace App\Http\Controllers;

use App\Listeners\NotifySystemUsers;
use Illuminate\Http\RedirectResponse;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Route;

class NotificationController extends Controller
{
    public function open(string $local, string $notification): RedirectResponse
    {
        $item = $this->findNotification($notification);
        $item->markAsRead();

        $routeName = $item->data['route_name'] ?? $this->routeForResource($item);
        if (is_string($routeName) && Route::has($routeName)) {
            return redirect()->route($routeName, ['locale' => $local]);
        }

        $url = $item->data['url'] ?? null;
        if (is_string($url) && str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
            return redirect()->to($url);
        }

        return redirect()->route('notifications.index', ['locale' => $local]);
    }

    public function read(string $local, string $notification): RedirectResponse
    {
        $this->findNotification($notification)->markAsRead();

        return back();
    }

    public function unread(string $local, string $notification): RedirectResponse
    {
        $this->findNotification($notification)->markAsUnread();

        return back();
    }

    public function readAll(): RedirectResponse
    {
        auth()->user()->unreadNotifications()->update(['read_at' => now()]);

        return back();
    }

    private function findNotification(string $id): DatabaseNotification
    {
        return auth()->user()->notifications()->findOrFail($id);
    }

    private function routeForResource(DatabaseNotification $notification): ?string
    {
        $resourceKey = $notification->data['resource_key'] ?? null;
        if (! is_string($resourceKey)) {
            return null;
        }

        foreach (NotifySystemUsers::RESOURCES as $resource) {
            if ($resourceKey === 'app.notifications.resources.' . str_replace('-', '_', $resource['resource'])) {
                return Route::has($resource['route']) ? $resource['route'] : 'app';
            }
        }

        return null;
    }
}
