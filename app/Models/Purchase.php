<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class Purchase extends Model
{
    protected $fillable = [
        'branch_id', 'created_by', 'supplier', 'reference', 'purchased_at',
        'total', 'status', 'notes',
    ];

    protected function casts(): array
    {
        return ['purchased_at' => 'date', 'total' => 'decimal:2'];
    }

    protected static function booted(): void
    {
        static::creating(function (Purchase $purchase): void {
            $purchase->created_by ??= Auth::id();
            if ($purchase->status !== null && $purchase->status !== 'pending') {
                throw ValidationException::withMessages([
                    'form.status' => __('finance.create_pending_first'),
                ]);
            }
        });

        static::updating(function (Purchase $purchase): void {
            if ($purchase->getOriginal('status') === 'received'
                && $purchase->isDirty(['supplier', 'reference', 'purchased_at', 'total', 'status'])) {
                throw ValidationException::withMessages([
                    'form.status' => __('finance.received_purchase_locked'),
                ]);
            }

            if ($purchase->isDirty('status') && $purchase->status === 'received'
                && ! $purchase->items()->exists()) {
                throw ValidationException::withMessages([
                    'form.status' => __('finance.purchase_items_required'),
                ]);
            }
        });

        static::updated(function (Purchase $purchase): void {
            if ($purchase->wasChanged('status') && $purchase->status === 'received') {
                $purchase->items()->where('stock_applied', false)->get()
                    ->each(fn (PurchaseItem $item) => $item->applyToStock());
            }
        });
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PurchaseItem::class);
    }
}
