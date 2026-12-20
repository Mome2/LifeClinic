<?php

namespace App\View\Components;

use App\Services\CloudflareTurnstile;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class turnstile extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public readonly CloudflareTurnstile $turnstile,
    ) {}

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.turnstile');
    }
}
