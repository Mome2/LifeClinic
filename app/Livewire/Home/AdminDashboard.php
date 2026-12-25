<?php

namespace App\Livewire\Home;

class AdminDashboard extends DashboardBase
{
    protected string $heading = 'admin';

    protected function stats(): array
    {
        return [
            $this->stat('patients_total', 'fa-solid fa-users'),
            $this->stat('employees_active', 'fa-solid fa-user-doctor'),
            $this->stat('requests_pending', 'fa-solid fa-calendar-check'),
            $this->stat('evaluations_today', 'fa-solid fa-clipboard-check'),
            $this->stat('revenue_month', 'fa-solid fa-coins'),
        ];
    }
}
