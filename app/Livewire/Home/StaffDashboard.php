<?php

namespace App\Livewire\Home;

class StaffDashboard extends DashboardBase
{
    protected string $heading = 'staff';

    protected function stats(): array
    {
        return [
            $this->stat('attendance_today', 'fa-solid fa-clock'),
            $this->stat('hours_month', 'fa-solid fa-hourglass'),
            $this->stat('low_stock', 'fa-solid fa-boxes-stacked'),
            $this->stat('completed_sessions', 'fa-solid fa-circle-check'),
        ];
    }
}
