<?php

namespace App\Models;

use App\Enums\SocialPlatform;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

#[Table('clinic_social_links')]
#[Fillable(['clinic_id', 'platform', 'url', 'is_active', 'sort_order'])]
class ClinicSocialLink extends Model
{
    use SoftDeletes;

    protected static function booted(): void
    {
        static::deleting(function (ClinicSocialLink $ClinicSocialLink): void {
            if (! $ClinicSocialLink->isForceDeleting() && Auth::check()) {
                $ClinicSocialLink->forceFill([
                    'deleted_by' => Auth::id(),
                ])->saveQuietly();
            }
        });

        static::restoring(function (ClinicSocialLink $ClinicSocialLink): void {
            $ClinicSocialLink->deleted_by = null;
        });
    }

    protected $casts = [
        'platform' => SocialPlatform::class,
        'is_active' => 'boolean',
    ];
    public function clinic(): BelongsTo
    {
        return $this->belongsTo(Clinic::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
