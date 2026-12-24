<?php

namespace App\Livewire\Finance;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('app.layout')]
class Reports extends Component
{
    public function render()
    {
        return view('livewire.finance.reports')->title(__('pages.reports'));
    }
}
