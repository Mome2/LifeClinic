<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('app.layout')]
class AppHomePage extends Component
{
    public function render()
    {
        $user = auth()->user();

        return view('livewire.app-home-page', [
            'name' => $user->localized_name,
            'position' => $user->localized_postion,
        ]);
    }
}