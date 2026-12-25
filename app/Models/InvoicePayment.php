<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class InvoicePayment extends Model
{
    protected $fillable = [
        'invoice_id', 'received_by', 'amount', 'method', 'reference', 'paid_at', 'notes',
    ];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'paid_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::creating(function (InvoicePayment $payment): void {
            $invoice = Invoice::query()->lockForUpdate()->findOrFail($payment->invoice_id);
            $amount = (float) $payment->amount;
            $balance = max(0, (float) $invoice->total - (float) $invoice->paid_amount);

            if ($amount > $balance) {
                throw ValidationException::withMessages([
                    'form.amount' => __('finance.payment_exceeds_balance'),
                ]);
            }

            $payment->branch_id ??= $invoice->branch_id;
            $payment->received_by ??= Auth::id();
            $payment->paid_at ??= now();
        });

        static::created(function (InvoicePayment $payment): void {
            $invoice = $payment->invoice;
            $invoice->paid_amount = (float) $invoice->paid_amount + (float) $payment->amount;
            $invoice->save();
        });
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }
}
