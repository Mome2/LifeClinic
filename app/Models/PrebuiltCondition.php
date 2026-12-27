<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Table('prebuilt_conditions')]
#[Fillable([
    'name_ar',
    'name_en',
    'is_active',
])]
class PrebuiltCondition extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'created_at' => 'datetime:Y-m-d h:i A',
            'updated_at' => 'datetime:Y-m-d h:i A',
            'deleted_at' => 'datetime:Y-m-d h:i A',
        ];
    }

    // Relationships

    public function patient(): BelongsToMany
    {
        return $this->belongsToMany(Patient::class, 'patient_prebuilts')->withTimestamps();
    }

    // Scopes

    public function scopeSearch(Builder $query, string $search): Builder
    {
        return $query->where(function (Builder $q) use ($search) {
            $q->where('name_ar', 'like', "%{$search}%")
                ->orWhere('name_en', 'like', "%{$search}%");
        });
    }

    // Accessors

    public function getLocalizedNameAttribute(): string
    {
        $locale = app()->isLocale('ar') ? 'ar' : 'en';

        return (string) ($this->getAttribute("name_{$locale}")
            ?: $this->name_ar);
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
