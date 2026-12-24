<?php

namespace App\Livewire\Finance;

use App\Livewire\CrudPage;
use Livewire\Attributes\Layout;

#[Layout('app.layout')]
class Purchases extends CrudPage
{
    protected ?string $model = null;

    protected string $title = 'pages.purchases';

    protected bool $branchScoped = true;

    protected function columns(): array
    {
        return ['supplier', 'purchased_at', 'total', 'status'];
    }

    protected function fields(): array
    {
        return [
            $this->text('supplier'),
            $this->date('purchased_at'),
            $this->number('total'),
            $this->select('status', $this->options(['pending', 'received', 'cancelled'])),
            $this->textarea('notes'),
        ];
    }
}
