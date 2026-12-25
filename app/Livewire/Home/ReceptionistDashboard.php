<?php

namespace App\Livewire\Home;

class ReceptionistDashboard extends DashboardBase
{
    protected string $heading = 'receptionist';

    protected function stats(): array
    {
        return [
            $this->stat('new_requests', 'fa-solid fa-calendar-plus'),
            $this->stat('appointments_today', 'fa-solid fa-calendar-day'),
            $this->stat('evaluations_today', 'fa-solid fa-clipboard-check'),
            $this->stat('unread_messages', 'fa-solid fa-envelope'),
            $this->stat('patients_waiting', 'fa-solid fa-hourglass-half'),
        ];
    }
}
