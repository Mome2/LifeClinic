<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

#[Table('gallery_items')]
#[Fillable([
    'image_path',
    'alt_ar',
    'alt_en',
    'sort_order',
    'is_active',
])]
#[Hidden(['deleted_by'])]
class GalleryItem extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'created_at' => 'datetime:Y-m-d h:i A',
            'updated_at' => 'datetime:Y-m-d h:i A',
            'deleted_at' => 'datetime:Y-m-d h:i A',
        ];
    }

    protected static function booted(): void
    {
        static::deleting(function (GalleryItem $item): void {
            if (! $item->isForceDeleting() && Auth::check()) {
                $item->forceFill([
                    'deleted_by' => Auth::id(),
                ])->saveQuietly();
            }
        });

        static::restoring(function (GalleryItem $item): void {
            $item->deleted_by = null;
        });

        static::forceDeleted(function (GalleryItem $item): void {
            Storage::disk('public')->delete($item->image_path);
        });
    }

    public function deletedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function getImageUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->image_path);
    }

    public function getLocalizedAltAttribute(): string
    {
        $locale = app()->getLocale();

        return $this->getAttribute("alt_{$locale}")
            ?: $this->alt_en
            ?: $this->alt_ar
            ?: __('public.gallery.image_alt');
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
