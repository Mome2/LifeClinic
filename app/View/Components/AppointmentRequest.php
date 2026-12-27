<?php

namespace App\View\Components;

use Closure;
use App\Models\Branch;
use App\Models\Service;
use App\Models\PublicAppointmentRequest;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;

class AppointmentRequest extends Component
{
    public const MAX_PER_SLOT = 5;

    /** @var array<string, string> 24h DB value => display label */
    public array $timeSlots = [
        '16:00:00' => '4:00 PM',
        '17:00:00' => '5:00 PM',
        '18:00:00' => '6:00 PM',
        '19:00:00' => '7:00 PM',
        '20:00:00' => '8:00 PM',
        '21:00:00' => '9:00 PM',
        '22:00:00' => '10:00 PM',
    ];

    public $services;
    public $branches;

    /** @var array<string, int> Keyed by "Y-m-d|branch_id|H:i:s" */
    public array $slotCounts = [];

    public function __construct(public ?string $action = null)
    {
        $this->services = Service::query()
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('category_id')
                    ->orWhereHas('category', fn($category) => $category->where('is_active', true));
            })
            ->with([
                'category',
                'packages' => fn($query) => $query
                    ->where('is_active', true)
                    ->orderBy('name_' . app()->getLocale()),
            ])
            ->orderBy('sort_order')
            ->orderBy('name_' . app()->getLocale())
            ->get()
            ->groupBy(
                fn(Service $service) => $service->category?->name
                    ?? __('public.booking.uncategorized')
            );

        $this->branches = Branch::active()->get();

        // Preload counts from today onward for active statuses (adjust statuses if you have 'cancelled'/'rejected')
        $rows = PublicAppointmentRequest::query()
            ->selectRaw('DATE(date) as booking_date, branch_id, time, COUNT(*) as total')
            ->whereDate('date', '>=', now()->toDateString())
            ->whereNotIn('status', ['cancelled', 'pending'])
            ->whereIn('time', array_keys($this->timeSlots))
            ->groupByRaw('DATE(date), branch_id, time')
            ->get();

        foreach ($rows as $row) {
            $key = "{$row->booking_date}|{$row->branch_id}|{$row->time}";
            $this->slotCounts[$key] = (int) $row->total;
        }
    }

    public function render(): View|Closure|string
    {
        return view('components.appointment-request');
    }
}
