<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('app.layout')]
class AppHomePage extends Component
{
    public function mount(): void {}

    public function render()
    {
        return view();
    }
}
