<?php

namespace App\View\Components;

use Closure;
use App\Models\ServicePackage;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;

class package_card extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(public ServicePackage $package)
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.package-card');
    }
}
