<?php

namespace App\Livewire\Finance;

use App\Livewire\CrudPage;
use App\Models\InventoryItem;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use Livewire\Attributes\Layout;

#[Layout('app.layout')]
class PurchaseItems extends CrudPage
{
    protected ?string $model = PurchaseItem::class;

    protected string $title = 'pages.purchase_items';

    protected bool $branchScoped = true;

    protected array $without = ['update', 'delete', 'restore', 'forceDelete'];

    protected array $required = ['purchase_id', 'inventory_item_id', 'quantity', 'unit_cost'];

    protected function columns(): array
    {
        return ['purchase_id', 'inventory_item_id', 'quantity', 'unit_cost', 'line_total'];
    }

    protected function fields(): array
    {
        return [
            $this->relation('purchase_id', Purchase::class, 'supplier', false),
            $this->relation('inventory_item_id', InventoryItem::class),
            $this->number('quantity'),
            $this->number('unit_cost'),
        ];
    }

    protected function extraValidationRules(): array
    {
        return [
            'form.quantity' => ['required', 'numeric', 'gt:0'],
            'form.unit_cost' => ['required', 'numeric', 'min:0'],
        ];
    }
}
