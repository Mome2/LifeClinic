<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('app.layout')]
class AppHomePage extends Component
{
    public function render()
    {
        $user = auth()->user();

        return view('livewire.app-home-page', [
            'name' => $user->localized_name,
            'position' => $user->localized_postion,
            'dashboard' => $this->dashboard(),
        ])->title(__('pages.home'));
    }

    /** Livewire component name of the dashboard for the user's position. */
    private function dashboard(): string
    {
        $user = auth()->user();

        if ($user->isSuperAdmin()) {
            return 'home.admin-dashboard';
        }

        return match (strtolower((string) $user->position_en)) {
            'admin', 'super_admin', 'clinic manager' => 'home.admin-dashboard',
            'doctor' => 'home.doctor-dashboard',
            'receptionist' => 'home.receptionist-dashboard',
            'accountant' => 'home.accountant-dashboard',
            default => 'home.staff-dashboard',
        };
    }
}
