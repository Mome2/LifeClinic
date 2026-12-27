<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

#[Table('patients')]
#[Fillable([
    'name_ar',
    'name_en',
    'phone',
    'phone_2',
    'gender',
    'date_of_birth',
    'address',
    'job_title',
    'condition_id',
    'medical_condition',
    'medical_procedures',
    'current_medications',
    'referral_source',
    'referral_details',
    'origin_type',
    'referring_doctor_name',
    'referring_doctor_phone',
    'branch_id',
    'is_active',
])]
class Patient extends Model
{
    use SoftDeletes;

    protected static function booted(): void
    {
        static::creating(function (Patient $patient) {
            if (Auth::check()) {
                $patient->created_by = Auth::id();
            }
        });

        static::updating(function (Patient $patient) {
            if (Auth::check()) {
                $patient->updated_by = Auth::id();
            }
        });

        static::deleting(function (Patient $patient) {
            if (! $patient->isForceDeleting() && Auth::check()) {
                $patient->deleted_by = Auth::id();
                $patient->saveQuietly();
            }
        });

        static::restoring(function (Patient $patient) {
            $patient->deleted_by = null;
        });
    }

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'medical_procedures' => 'array',
            'is_active' => 'boolean',
            'created_at' => 'datetime:Y-m-d h:i A',
            'updated_at' => 'datetime:Y-m-d h:i A',
            'deleted_at' => 'datetime:Y-m-d h:i A',
        ];
    }

    // Relationships

    public function condition(): BelongsToMany
    {
        return $this->belongsToMany(PrebuiltCondition::class, 'patient_prebuilts')->withTimestamps();
    }

    public function deletedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function visits(): HasMany
    {
        return $this->hasMany(PatientVisit::class);
    }

    public function packages(): HasMany
    {
        return $this->hasMany(PatientPackage::class);
    }

    public function insurances(): HasMany
    {
        return $this->hasMany(PatientInsurance::class);
    }

    // Scopes

    public function scopeSearch(Builder $query, string $search): Builder
    {
        return $query->where(function (Builder $q) use ($search) {
            $q->where('name_ar', 'like', "%{$search}%")
                ->orWhere('name_en', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%");
        });
    }

    public function scopeGender(Builder $query, ?string $gender): Builder
    {
        return $gender
            ? $query->where('gender', $gender)
            : $query;
    }

    // Accessors

    public function getAgeAttribute(): int
    {
        return $this->date_of_birth?->age ?? 0;
    }

    public function getFullPhoneAttribute(): string
    {
        return $this->phone_2
            ? "{$this->phone} - {$this->phone_2}"
            : $this->phone;
    }

    public function getLocalizedNameAttribute(): string
    {
        return (string) $this->localized('name');
    }

    private function localized(string $field): ?string
    {
        $locale = app()->isLocale('ar') ? 'ar' : 'en';

        return $this->getAttribute("{$field}_{$locale}");
    }

    // Business Methods

    public function deactivate(): bool
    {
        return $this->update(['is_active' => false]);
    }

    public function activate(): bool
    {
        return $this->update(['is_active' => true]);
    }
}
