<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PatientVisit extends Model
{
    protected $fillable = [
        'patient_id', 'doctor_id', 'branch_id', 'patient_package_id', 'patient_insurance_id', 'created_by',
        'visit_date', 'scheduled_at', 'visit_type', 'status', 'checked_in_at',
        'started_at', 'completed_at', 'room', 'diagnosis', 'treatment',
        'evaluation_findings', 'treatment_plan', 'notes', 'paid_amount',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'scheduled_at' => 'datetime',
            'checked_in_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'paid_amount' => 'decimal:2',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function patientPackage(): BelongsTo
    {
        return $this->belongsTo(PatientPackage::class);
    }

    public function patientInsurance(): BelongsTo
    {
        return $this->belongsTo(PatientInsurance::class);
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'patient_visit_services')
            ->withPivot(['quantity', 'notes'])
            ->withTimestamps();
    }

    public function labOrders(): HasMany
    {
        return $this->hasMany(LabOrder::class);
    }
}
