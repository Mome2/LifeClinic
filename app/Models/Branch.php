<?php

namespace App\Models;

use Carbon\Traits\ToStringFormat;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

#[Table('branches')]
class Branch extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name_ar',
        'name_en',
        'address_ar',
        'address_en',
        'hours_ar',
        'hours_en',
        'phones',
        'whatsapp',
        'map_url',
        'latitude',
        'longitude',
        'attendance_radius_m',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'phones' => 'array',
        'is_active' => 'boolean',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'attendance_radius_m' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (Branch $branch): void {
            $branch->phones ??= [];
        });

        static::deleting(function (Branch $branch) {
            if (! $branch->isForceDeleting() && Auth::check()) {
                $branch->deleted_by = Auth::id();
                $branch->saveQuietly();
            }
        });

        static::restoring(function (Branch $branch) {
            $branch->deleted_by = null;
        });
    }

    public function deletedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function getNameAttribute(): ?string
    {
        return $this->localized('name');
    }

    public function getAddressAttribute(): ?string
    {
        return $this->localized('address');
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

    public function deactivate(): bool
    {
        return $this->update(['is_active' => false]);
    }

    public function activate(): bool
    {
        return $this->update(['is_active' => true]);
    }
}
