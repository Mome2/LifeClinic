<?php

namespace App\View\Components;

use App\Services\Navigation\MenuBuilder;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class AppSubbar extends Component
{
    public array $crumbs;
    /**
     * Create a new component instance.
     */
    public function __construct(MenuBuilder $menu)
    {
        $this->crumbs = $menu->breadcrumbs(Auth::user());
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $user = Auth::user();
        return view('components.app-subbar', [
            'name' => $user->localized_name,
            'position' => $user->localized_postion,
            'img' => $user->preferences?->profile_photo_url,
        ]);
    }
}
