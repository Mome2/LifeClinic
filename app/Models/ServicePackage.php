<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

#[Table('service_packages')]
class ServicePackage extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'service_id',
        'name_ar',
        'name_en',
        'description_ar',
        'description_en',
        'unit',
        'quantity',
        'unit_price',
        'price',
        'validity_days',
        'is_active',
    ];
    protected static function booted(): void
    {
        static::deleting(function (ServicePackage $ServicePackage): void {
            if (! $ServicePackage->isForceDeleting() && Auth::check()) {
                $ServicePackage->forceFill([
                    'deleted_by' => Auth::id(),
                ])->saveQuietly();
            }
        });

        static::restoring(function (ServicePackage $ServicePackage): void {
            $ServicePackage->deleted_by = null;
        });
    }

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'price' => 'decimal:2',
            'validity_days' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function services(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'service_package_services')
            ->withPivot('sessions_included')
            ->withTimestamps();
    }
}
