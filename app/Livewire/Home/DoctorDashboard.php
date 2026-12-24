<?php

namespace App\Livewire\Home;

class DoctorDashboard extends DashboardBase
{
    protected string $heading = 'doctor';

    protected function stats(): array
    {
        return [
            $this->stat('visits_today', 'fa-solid fa-stethoscope'),
            $this->stat('my_patients', 'fa-solid fa-users'),
            $this->stat('next_patient', 'fa-solid fa-user-clock'),
            $this->stat('pending_notes', 'fa-solid fa-notes-medical'),
        ];
    }
}
