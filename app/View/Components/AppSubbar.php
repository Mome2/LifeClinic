<?php

namespace App\View\Components;

use App\Services\Navigation\MenuBuilder;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AppSubbar extends Component
{
    public array $crumbs;
    /**
     * Create a new component instance.
     */
    public function __construct(MenuBuilder $menu)
    {
        $this->crumbs = $menu->breadcrumbs(auth()->user());
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.app-subbar');
    }
}
