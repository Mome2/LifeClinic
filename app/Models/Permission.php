<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

#[Table('permissions')]
class Permission extends Model
{
    use SoftDeletes;

    protected static function booted(): void
    {
        static::deleting(function (Permission $Permission) {
            if (! $Permission->isForceDeleting() && Auth::check()) {
                $Permission->deleted_by = Auth::id();
                $Permission->saveQuietly();
            }
        });

        static::restoring(function (Permission $Permission) {
            $Permission->deleted_by = null;
        });
    }

    public function deletedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_permissions')
            ->withTimestamps();
    }
}
