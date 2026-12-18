<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

#[Table('patients')]
#[Fillable(['name_ar', 'name_en', 'phone', 'phone_2', 'gender', 'date_of_birth', 'national_id', 'address', 'city', 'emergency_contact_name', 'emergency_contact_phone', 'is_active'])]
class Patient extends Model
{
    use SoftDeletes;
    protected static function booted(): void
    {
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
            'created_at' => 'datetime:Y-m-d h:i A',
            'updated_at' => 'datetime:Y-m-d h:i A',
            'deleted_at' => 'datetime:Y-m-d h:i A',
        ];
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

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name_ar', 'like', "%{$search}%")
                ->orWhere('name_en', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('national_id', 'like', "%{$search}%");
        });
    }

    public function scopeGender($query, $gender)
    {
        if ($gender) {
            return $query->where('gender', $gender);
        }
        return $query;
    }

    public function getAgeAttribute(): int
    {
        return $this->date_of_birth->age;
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

    public function deactivate(): bool
    {
        return $this->update(['is_active' => false]);
    }

    public function activate(): bool
    {
        return $this->update(['is_active' => true]);
    }
}
