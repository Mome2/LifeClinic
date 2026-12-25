<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PurchaseItem extends Model
{
    protected $fillable = [
        'purchase_id', 'branch_id', 'inventory_item_id', 'quantity', 'unit_cost', 'line_total', 'stock_applied',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:3',
            'unit_cost' => 'decimal:2',
            'line_total' => 'decimal:2',
            'stock_applied' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (PurchaseItem $item): void {
            $purchase = Purchase::query()->findOrFail($item->purchase_id);
            $inventoryItem = InventoryItem::query()->findOrFail($item->inventory_item_id);
            if ($purchase->status !== 'pending') {
                throw ValidationException::withMessages([
                    'form.purchase_id' => $purchase->status === 'cancelled'
                        ? __('finance.purchase_cancelled')
                        : __('finance.purchase_not_pending'),
                ]);
            }
            if ($purchase->branch_id !== $inventoryItem->branch_id) {
                throw ValidationException::withMessages([
                    'form.inventory_item_id' => __('finance.item_branch_mismatch'),
                ]);
            }

            $item->branch_id ??= $purchase->branch_id;
            $item->line_total = round((float) $item->quantity * (float) $item->unit_cost, 2);
        });

        static::created(function (PurchaseItem $item): void {
            $purchase = $item->purchase;
            $purchase->forceFill(['total' => $purchase->items()->sum('line_total')])->saveQuietly();

        });
    }

    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class);
    }

    public function inventoryItem(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class);
    }

    public function applyToStock(): void
    {
        if ($this->stock_applied) {
            return;
        }

        DB::transaction(function (): void {
            $item = InventoryItem::query()->lockForUpdate()->findOrFail($this->inventory_item_id);
            $item->quantity = (float) $item->quantity + (float) $this->quantity;
            $item->unit_cost = $this->unit_cost;
            $item->save();
            $this->forceFill(['stock_applied' => true])->saveQuietly();
        });
    }
}
