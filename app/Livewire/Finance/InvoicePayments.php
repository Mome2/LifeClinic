<?php

namespace App\Livewire\Finance;

use App\Livewire\CrudPage;
use App\Models\Invoice;
use App\Models\InvoicePayment;
use Livewire\Attributes\Layout;

#[Layout('app.layout')]
class InvoicePayments extends CrudPage
{
    protected ?string $model = InvoicePayment::class;

    protected string $title = 'pages.invoice_payments';

    protected bool $branchScoped = true;

    protected array $without = ['update', 'delete', 'restore', 'forceDelete'];

    protected array $required = ['invoice_id', 'amount', 'method'];

    protected function columns(): array
    {
        return ['invoice_id', 'amount', 'method', 'paid_at'];
    }

    protected function fields(): array
    {
        return [
            $this->relation('invoice_id', Invoice::class, 'invoice_number', false),
            $this->number('amount'),
            $this->select('method', $this->options(['cash', 'card', 'bank_transfer', 'insurance', 'other'])),
            $this->text('reference'),
            $this->text('paid_at', 'datetime-local'),
            $this->textarea('notes'),
        ];
    }
}
