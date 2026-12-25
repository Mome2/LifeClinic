<?php

namespace App\Livewire\Finance;

use App\Livewire\CrudPage;
use App\Models\Patient;
use App\Models\Invoice;
use App\Models\Branch;
use Livewire\Attributes\Layout;

#[Layout('app.layout')]
class Invoices extends CrudPage
{
    protected ?string $model = Invoice::class;

    protected string $title = 'pages.invoices';

    protected bool $branchScoped = true;

    protected array $without = ['delete', 'restore', 'forceDelete'];

    protected array $required = ['branch_id', 'issued_at', 'total'];

    protected function columns(): array
    {
        return ['invoice_number', 'issued_at', 'total', 'paid_amount', 'status'];
    }

    protected function fields(): array
    {
        return [
            $this->relation('branch_id', Branch::class),
            $this->relation('patient_id', Patient::class),
            $this->date('issued_at'),
            $this->date('due_at'),
            $this->number('total'),
            $this->textarea('notes'),
        ];
    }
}
