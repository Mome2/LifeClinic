<?php

namespace App\Livewire\Home;

use Livewire\Component;

abstract class DashboardBase extends Component
{
    /** Key of home.heading.* */
    protected string $heading = '';

    /** @return list<array{label: string, value: string, icon: string}> */
    abstract protected function stats(): array;

    protected function stat(string $key, string $icon): array
    {
        // TODO (next step): real numbers instead of the placeholder.
        return ['label' => __("home.stat.{$key}"), 'value' => '—', 'icon' => $icon];
    }

    public function render()
    {
        return view('livewire.home.dashboard', [
            'heading' => __("home.heading.{$this->heading}"),
            'stats' => $this->stats(),
        ]);
    }
}
