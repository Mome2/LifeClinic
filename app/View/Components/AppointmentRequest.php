<?php

namespace App\View\Components;

use Closure;
use App\Models\Branch;
use App\Models\Service;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;

class AppointmentRequest extends Component
{
    public $services;

    public $branches;
    /**
     * Create a new component instance.
     */
    public function __construct(public ?string $action = null)
    {
        $this->services = Service::query()
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('category_id')
                    ->orWhereHas('category', function ($category) {
                        $category->where('is_active', true);
                    });
            })
            ->with([
                'category',
                'packages' => fn($query) => $query
                    ->where('is_active', true)
                    ->orderBy('name_' . app()->getLocale()),
            ])
            ->orderBy('sort_order')
            ->orderBy('name_' . app()->getLocale())
            ->get()->groupBy(
                fn(Service $service) => $service->category?->name
                    ?? __('public.booking.uncategorized')
            );

        $this->branches = Branch::active()
            ->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.appointment-request');
    }
}
