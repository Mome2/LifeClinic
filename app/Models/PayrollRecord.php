<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

class PayrollRecord extends Model
{
    protected $fillable = [
        'user_id', 'branch_id', 'month', 'base_salary', 'bonuses',
        'deductions', 'net_salary', 'status', 'processed_by', 'paid_at', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'base_salary' => 'decimal:2',
            'bonuses' => 'decimal:2',
            'deductions' => 'decimal:2',
            'net_salary' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::updating(function (PayrollRecord $record): void {
            if ($record->getOriginal('status') === 'paid'
                && $record->isDirty([
                    'user_id', 'branch_id', 'month', 'base_salary', 'bonuses',
                    'deductions', 'net_salary', 'status', 'processed_by', 'paid_at',
                ])) {
                throw ValidationException::withMessages([
                    'form.status' => __('payroll.paid_locked'),
                ]);
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}
