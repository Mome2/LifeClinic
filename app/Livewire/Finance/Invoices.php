<?php

namespace App\Livewire\Finance;

use App\Livewire\CrudPage;
use App\Models\Patient;
use Livewire\Attributes\Layout;

#[Layout('app.layout')]
class Invoices extends CrudPage
{
    protected ?string $model = null;

    protected string $title = 'pages.invoices';

    protected bool $branchScoped = true;

    protected function columns(): array
    {
        return ['issued_at', 'total', 'paid_amount', 'status'];
    }

    protected function fields(): array
    {
        return [
            $this->relation('patient_id', Patient::class),
            $this->date('issued_at'),
            $this->number('total'),
            $this->number('paid_amount'),
            $this->select('status', $this->options(['unpaid', 'partial', 'paid'])),
            $this->textarea('notes'),
        ];
    }
}
