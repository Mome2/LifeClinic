<?php

namespace App\Livewire\Finance;

use App\Livewire\CrudPage;
use App\Models\Branch;
use Livewire\Attributes\Layout;

#[Layout('app.layout')]
class Consumables extends CrudPage
{
    protected ?string $model = null;

    protected string $title = 'pages.consumables';

    protected bool $branchScoped = true;

    protected function columns(): array
    {
        return ['name_ar', 'name_en', 'unit', 'quantity', 'min_quantity', 'is_active'];
    }

    protected function fields(): array
    {
        return [
            $this->text('name_ar'),
            $this->text('name_en'),
            $this->text('unit'),
            $this->number('quantity'),
            $this->number('min_quantity'),
            $this->relation('branch_id', Branch::class),
            $this->toggle('is_active'),
        ];
    }
}
