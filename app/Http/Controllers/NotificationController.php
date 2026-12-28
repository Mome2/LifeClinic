<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Notifications\DatabaseNotification;

class NotificationController extends Controller
{
    public function open(string $notification): RedirectResponse
    {
        $item = $this->findNotification($notification);
        $item->markAsRead();

        $url = $item->data['url'] ?? null;
        if (is_string($url) && str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
            return redirect()->to($url);
        }

        return redirect()->route('notifications.index', ['locale' => app()->getLocale()]);
    }

    public function read(string $notification): RedirectResponse
    {
        $this->findNotification($notification)->markAsRead();

        return back();
    }

    public function unread(string $notification): RedirectResponse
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
}
