<?php

namespace App\Livewire\Patients;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('app.layout')]
class Index extends Component
{
    public function render()
    {
        return view('livewire.patients.index');
    }
}
