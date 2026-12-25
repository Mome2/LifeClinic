<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PatientInsurance extends Model
{
    protected $fillable = [
        'patient_id', 'insurance_company_id', 'branch_id', 'member_number', 'policy_number',
        'authorization_number', 'authorized_visits', 'visits_used', 'coverage_amount',
        'claim_status', 'valid_from', 'valid_until', 'notes', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'authorized_visits' => 'integer',
            'visits_used' => 'integer',
            'coverage_amount' => 'decimal:2',
            'valid_from' => 'date',
            'valid_until' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function insuranceCompany(): BelongsTo
    {
        return $this->belongsTo(InsuranceCompany::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }
}
