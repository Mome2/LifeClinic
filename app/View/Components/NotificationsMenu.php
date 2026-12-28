<?php

namespace App\View\Components;

use App\Support\SystemNotificationPresenter;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class NotificationsMenu extends Component
{
    public int $unreadCount = 0;

    public array $notifications = [];

    public function __construct(SystemNotificationPresenter $presenter)
    {
        if (! auth()->check()) {
            return;
        }

        $user = auth()->user();
        $this->unreadCount = $user->unreadNotifications()->count();
        $this->notifications = $user->notifications()
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn($item) => [
                'id' => $item->id,
                'read_at' => $item->read_at,
                'created_at' => $item->created_at,
                'url' => $item->data['url'] ?? null,
                ...$presenter->present($item->data),
            ])
            ->all();
    }

    public function render(): View|Closure|string
    {
        return view('components.notifications-menu');
    }
}
