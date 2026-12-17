<?php

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

#[Table(name: 'specializations')]
#[Fillable([
    'name_ar',
    'name_en',
    'slug',
    'description_ar',
    'description_en',
    'is_active',
    'sort_order',
])]
#[Hidden(['deleted_by'])]
class Specialization extends Model
{
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::deleting(function (Specialization $specialization): void {
            if (! $specialization->isForceDeleting() && Auth::check()) {
                $specialization->forceFill([
                    'deleted_by' => Auth::id(),
                ])->saveQuietly();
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

    public function doctors(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'users_specializations',
            'specialization_id',
            'user_id'
        )->where('role', UserRole::DOCTOR->value)
            ->withTimestamps();
    }

    public function getLocalizedNameAttribute(): string
    {
        return (string) $this->localized('name');
    }

    public function getLocalizedDescriptionAttribute(): ?string
    {
        return $this->localized('description');
    }

    private function localized(string $field): ?string
    {
        $locale = app()->isLocale('ar') ? 'ar' : 'en';

        return $this->getAttribute("{$field}_{$locale}");
    }
}
