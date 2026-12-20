<?php

namespace App\View\Components;

use Closure;
use App\Models\Branch;
use App\Models\Clinic;
use Illuminate\View\Component;
use App\Models\ClinicSocialLink;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Route;

class PublicFooter extends Component
{
    public ?Clinic $clinic;

    public array $socials;

    public array $quickLinks;

    public array $workingDays;

    public array $branches;

    public string $locale;

    public string $accountArrow;

    public int $year;
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->locale = app()->getLocale();

        $this->accountArrow = app()->isLocale('ar') ? '←' : '→';

        $this->year = now()->year;

        $this->clinic = Clinic::query()
            ->with([
                'socialLinks' => fn($query) => $query->active()->ordered(),
            ])
            ->first();

        $this->socials = $this->getSocials();

        $this->quickLinks = $this->getQuickLinks();

        $this->workingDays = $this->getWorkingDays();

        $this->branches = $this->getBranches();
    }

    private function getSocials(): array
    {
        return $this->clinic?->socialLinks
            ->map(fn(ClinicSocialLink $social) => [
                'label' => $social->platform->label(),
                'icon' => $social->platform->icon(),
                'url' => $social->url,
            ])
            ->values()
            ->all() ?? [];
    }

    private function getQuickLinks(): array
    {
        $routes = [
            'services',
            'about',
            'doctors',
            'gallery',
            'contact',
        ];

        return collect($routes)
            ->filter(fn($route) => Route::has("public.{$route}"))
            ->map(fn($route) => [
                'label' => __("public.nav.{$route}"),
                'url' => route("public.{$route}", [
                    'locale' => $this->locale,
                ]),
            ])
            ->values()
            ->all();
    }

    private function getWorkingDays(): array
    {
        if (! $this->clinic || ! filled($this->clinic->hours)) {
            return [];
        }

        $days = ['Sat', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu'];

        $workingDays = collect($days)
            ->map(fn($day) => [
                'day' => __($day),
                'hours' => $this->clinic->hours,
            ])
            ->all();

        $workingDays[] = [
            'day' => __('Fri'),
            'hours' => __('public.footer.closed'),
        ];

        return $workingDays;
    }

    private function getBranches(): array
    {
        return Branch::active()
            ->get()
            ->map(function (Branch $branch) {
                $phones = collect($branch->phones ?? [])
                    ->map(function ($phone) {
                        $number = trim((string) $phone);

                        return [
                            'number' => $number,
                            'tel' => preg_replace('/\D+/', '', $number),
                        ];
                    })
                    ->filter(fn($phone) => $phone['tel'] !== '')
                    ->values()
                    ->all();

                return [
                    'address' => $branch->address,
                    'phones' => $phones,
                ];
            })
            ->values()
            ->all();
    }
    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.public-footer');
    }
}
