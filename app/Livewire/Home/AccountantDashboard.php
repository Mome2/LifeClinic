<?php

namespace App\Livewire\Home;

class AccountantDashboard extends DashboardBase
{
    protected string $heading = 'accountant';

    protected function stats(): array
    {
        return [
            $this->stat('unpaid_invoices', 'fa-solid fa-file-invoice-dollar'),
            $this->stat('collected_today', 'fa-solid fa-sack-dollar'),
            $this->stat('expenses_month', 'fa-solid fa-receipt'),
            $this->stat('pending_purchases', 'fa-solid fa-cart-shopping'),
        ];
    }
}
