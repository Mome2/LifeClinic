<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('app.layout')]
class AppHomePage extends Component
{
    public function render()
    {
        return view('livewire.app-home-page');
    }
}
