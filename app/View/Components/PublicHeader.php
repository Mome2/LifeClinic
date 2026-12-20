<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class PublicHeader extends Component
{
    public string $homeUrl;

    public string $loginUrl;

    public string $logoutUrl;

    public array $navItems;

    private const NAVIGATION_ITEMS = [
        [
            'route' => 'public.home',
            'translation' => 'public.nav.home',
        ],
        [
            'route' => 'public.about',
            'translation' => 'public.nav.about',
        ],
        [
            'route' => 'public.services',
            'translation' => 'public.nav.services',
        ],
        [
            'route' => 'public.doctors',
            'translation' => 'public.nav.doctors',
        ],
        [
            'route' => 'public.gallery',
            'translation' => 'public.nav.gallery',
        ],
        [
            'route' => 'public.contact',
            'translation' => 'public.nav.contact',
        ],
    ];

    public function __construct()
    {
        $this->homeUrl = route('public.home', [
            'locale' => app()->getLocale(),
        ]);

        $this->loginUrl = route('login', [
            'locale' => app()->getLocale(),
        ]);

        $this->logoutUrl = route('logout', [
            'locale' => app()->getLocale(),
        ]);

        $this->navItems = $this->getNavigationItems();
    }

    private function getNavigationItems(): array
    {
        $items = [];

        foreach (self::NAVIGATION_ITEMS as $navigationItem) {
            $routeName = $navigationItem['route'];

            $items[] = [
                'label' => __($navigationItem['translation']),
                'url' => route($routeName, [
                    'locale' => app()->getLocale(),
                ]),
                'active' => request()->routeIs($routeName),
            ];
        }

        return $items;
    }

    public function render(): View
    {
        return view('components.public-header');
    }
}
