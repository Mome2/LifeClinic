<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PatientPackage extends Model
{
    protected $fillable = [
        'patient_id', 'service_package_id', 'branch_id', 'assigned_by',
        'sessions_purchased', 'sessions_used', 'price', 'starts_at', 'expires_at',
        'status', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'sessions_purchased' => 'integer',
            'sessions_used' => 'integer',
            'price' => 'decimal:2',
            'starts_at' => 'date',
            'expires_at' => 'date',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function servicePackage(): BelongsTo
    {
        return $this->belongsTo(ServicePackage::class)->withTrashed();
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function visits(): HasMany
    {
        return $this->hasMany(PatientVisit::class);
    }

    public function sessionsRemaining(): int
    {
        return max(0, $this->sessions_purchased - $this->sessions_used);
    }
}
