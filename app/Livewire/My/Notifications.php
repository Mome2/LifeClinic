<?php

namespace App\Livewire\My;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('app.layout')]
class Notifications extends Component
{
    use WithPagination;

    public function render()
    {
        return view('livewire.my.notifications', [
            'notifications' => auth()->user()->notifications()->latest()->paginate(15),
            'unreadCount' => auth()->user()->unreadNotifications()->count(),
        ])->title(__('app.notifications.page_title'));
    }
}
