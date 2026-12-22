<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

#[Table('services')]
class Service extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id',
        'name_ar',
        'name_en',
        'slug',
        'description_ar',
        'description_en',
        'is_active',
        'sort_order',
    ];
    protected static function booted(): void
    {
        static::deleting(function (Service $service): void {
            if (! $service->isForceDeleting() && Auth::check()) {
                $service->forceFill([
                    'deleted_by' => Auth::id(),
                ])->saveQuietly();
            }
        });

        static::restoring(function (Service $service): void {
            $service->deleted_by = null;
        });
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    public function packages(): HasMany
    {
        return $this->hasMany(ServicePackage::class);
    }
}
