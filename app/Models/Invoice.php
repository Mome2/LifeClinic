<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class Invoice extends Model
{
    protected $fillable = [
        'patient_id', 'patient_insurance_id', 'branch_id', 'issued_by',
        'invoice_number', 'issued_at', 'due_at', 'total', 'paid_amount',
        'currency', 'status', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'issued_at' => 'date',
            'due_at' => 'date',
            'total' => 'decimal:2',
            'paid_amount' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Invoice $invoice): void {
            $invoice->invoice_number ??= 'INV-' . Str::upper((string) Str::ulid());
            $invoice->issued_by ??= auth()->id();
            $invoice->currency ??= 'EGP';
            $invoice->status = match (true) {
                (float) $invoice->paid_amount >= (float) $invoice->total && (float) $invoice->total > 0 => 'paid',
                (float) $invoice->paid_amount > 0 => 'partial',
                default => 'unpaid',
            };
        });

        static::updating(function (Invoice $invoice): void {
            if ((float) $invoice->total < (float) $invoice->paid_amount) {
                throw ValidationException::withMessages([
                    'form.total' => __('finance.invoice_below_paid_amount'),
                ]);
            }

            if ($invoice->payments()->exists()
                && $invoice->isDirty(['branch_id', 'patient_id', 'patient_insurance_id', 'issued_at', 'total', 'currency'])) {
                throw ValidationException::withMessages([
                    'form.total' => __('finance.invoice_has_payments'),
                ]);
            }

            $invoice->status = match (true) {
                (float) $invoice->paid_amount >= (float) $invoice->total && (float) $invoice->total > 0 => 'paid',
                (float) $invoice->paid_amount > 0 => 'partial',
                default => 'unpaid',
            };
        });
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function insurance(): BelongsTo
    {
        return $this->belongsTo(PatientInsurance::class, 'patient_insurance_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(InvoicePayment::class);
    }
}
