<?php

namespace App\Livewire\Home;

use App\Models\PatientInsurance;
use Illuminate\Support\Facades\Gate;

class AccountantDashboard extends DashboardBase
{
    protected string $heading = 'accountant';

    protected function stats(): array
    {
        $stats = [
            $this->stat('unpaid_invoices', 'fa-solid fa-file-invoice-dollar'),
            $this->stat('outstanding_balance', 'fa-solid fa-scale-balanced'),
            $this->stat('collected_today', 'fa-solid fa-sack-dollar'),
            $this->stat('expenses_month', 'fa-solid fa-receipt'),
        ];

        if (Gate::allows('viewAny', PatientInsurance::class)) {
            $stats[] = $this->stat('insurance_linked_balance', 'fa-solid fa-shield-heart');
        }

        $stats[] = $this->stat('pending_purchases', 'fa-solid fa-cart-shopping');

        return $stats;
    }
}
