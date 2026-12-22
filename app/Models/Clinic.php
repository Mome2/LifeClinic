<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

#[Fillable(['name_ar', 'name_en', 'email', 'phones', 'hours_ar', 'hours_en'])]
#[Table('clinics')]
class Clinic extends Model
{
    use SoftDeletes;

    protected static function booted(): void
    {
        static::deleting(function (Clinic $Clinic): void {
            if (! $Clinic->isForceDeleting() && Auth::check()) {
                $Clinic->forceFill([
                    'deleted_by' => Auth::id(),
                ])->saveQuietly();
            }
        });

        static::restoring(function (Clinic $Clinic): void {
            $Clinic->deleted_by = null;
        });
    }
    protected $casts = [
        'phones' => 'array',
    ];
    public function socialLinks(): HasMany
    {
        return $this->hasMany(ClinicSocialLink::class);
    }

    public function getNameAttribute(): ?string
    {
        return $this->localized('name');
    }

    public function getHoursAttribute(): ?string
    {
        return $this->localized('hours');
    }

    private function localized(string $field): ?string
    {
        $locale = app()->isLocale('ar') ? 'ar' : 'en';

        return $this->getAttribute("{$field}_{$locale}");
    }
}
