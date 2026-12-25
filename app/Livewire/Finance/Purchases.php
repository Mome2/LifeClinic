<?php

namespace App\Livewire\Finance;

use App\Livewire\CrudPage;
use App\Models\Purchase;
use App\Models\Branch;
use Livewire\Attributes\Layout;

#[Layout('app.layout')]
class Purchases extends CrudPage
{
    protected ?string $model = Purchase::class;

    protected string $title = 'pages.purchases';

    protected bool $branchScoped = true;

    protected array $without = ['delete', 'restore', 'forceDelete'];

    protected array $required = ['branch_id', 'supplier', 'purchased_at'];

    protected function columns(): array
    {
        return ['supplier', 'purchased_at', 'total', 'status'];
    }

    protected function fields(): array
    {
        return [
            $this->relation('branch_id', Branch::class),
            $this->text('supplier'),
            $this->text('reference'),
            $this->date('purchased_at'),
            $this->select('status', $this->options(['pending', 'received', 'cancelled'])),
            $this->textarea('notes'),
        ];
    }
}
