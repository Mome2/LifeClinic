<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

#[Table('roles')]
#[Fillable(['name', 'name_ar', 'name_en', 'slug', 'description'])]
class Role extends Model
{
    use SoftDeletes;

    protected static function booted(): void
    {
        static::saving(function (Role $role): void {
            if ($role->isDirty('name_en')) {
                $role->name = $role->name_en;
            } elseif ($role->isDirty('name')) {
                $role->name_en = $role->name;
            } elseif ($role->name === null && $role->name_en !== null) {
                $role->name = $role->name_en;
            }
        });

        static::deleting(function (Role $Role) {
            if (! $Role->isForceDeleting() && Auth::check()) {
                $Role->deleted_by = Auth::id();
                $Role->saveQuietly();
            }
        });

        static::restoring(function (Role $Role) {
            $Role->deleted_by = null;
        });
    }

    public function deletedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    protected function casts(): array
    {
        return [
            'is_system' => 'boolean',
        ];
    }
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'role_permissions')->withTimestamps();
    }
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_roles')->withTimestamps();
    }
}
