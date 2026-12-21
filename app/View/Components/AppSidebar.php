<?php

namespace App\View\Components;

use Closure;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;
use App\Services\Navigation\MenuBuilder;

class AppSidebar extends Component
{
    public array $items;

    public string $homeUrl;
    /**
     * Create a new component instance.
     */
    public function __construct(MenuBuilder $menu)
    {
        $this->items = $menu->tree(auth()->user());
        $this->homeUrl = route('app', ['locale' => app()->getLocale()]);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.app-sidebar');
    }
}
