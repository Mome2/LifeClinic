<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Services\Localization\LocaleManager;

class LocaleSwitcher extends Component
{

    public array $languages;
    public string $currentLocale;

    /**
     * Create a new component instance.
     */
    public function __construct(LocaleManager $localeManager)
    {
        $this->languages = $localeManager->languages();
        $this->currentLocale = $localeManager->current();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.locale-switcher');
    }
}
