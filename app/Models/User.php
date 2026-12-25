<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

#[Table('users')]
#[Guarded(['id'])]
#[Fillable(['name_ar', 'name_en', 'username', 'email', 'phone', 'password', 'position_ar', 'position_en', 'position', 'is_active', 'branch_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime:Y-m-d h:i A',
            'password' => 'hashed',
            'created_at' => 'datetime:Y-m-d h:i A',
            'updated_at' => 'datetime:Y-m-d h:i A',
            'deleted_at' => 'datetime:Y-m-d h:i A',
        ];
    }

    protected ?array $roleSlugs = null;

    protected ?array $permissionKeys = null;

    public function isSuperAdmin(): bool
    {
        return in_array('super-admin', $this->roleSlugs(), true);
    }

    public function hasPermission(string $resource, string $action): bool
    {
        return in_array("{$resource}:{$action}", $this->permissionKeys(), true);
    }

    private function roleSlugs(): array
    {
        return $this->roleSlugs ??= $this->roles()->pluck('roles.slug')->all();
    }

    /** All "resource:action" pairs the user holds. One query per request. */
    private function permissionKeys(): array
    {
        return $this->permissionKeys ??= DB::table('user_roles')
            ->join('roles', 'roles.id', '=', 'user_roles.role_id')
            ->join('role_permissions', 'role_permissions.role_id', '=', 'roles.id')
            ->join('permissions', 'permissions.id', '=', 'role_permissions.permission_id')
            ->join('resources', 'resources.id', '=', 'permissions.resource_id')
            ->join('actions', 'actions.id', '=', 'permissions.action_id')
            ->where('user_roles.user_id', $this->id)
            ->whereNull('roles.deleted_at')
            ->whereNull('role_permissions.deleted_at')
            ->whereNull('permissions.deleted_at')
            ->get(['resources.slug as resource', 'actions.name as action'])
            ->map(fn($row) => "{$row->resource}:{$row->action}")
            ->all();
    }

    protected static function booted(): void
    {
        static::deleting(function (User $user) {
            if (! $user->isForceDeleting() && Auth::check()) {
                $user->deleted_by = Auth::id();
                $user->saveQuietly();
            }
        });

        static::restoring(function (User $user) {
            $user->deleted_by = null;
        });
    }

    public function deletedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function preferences(): HasOne
    {
        return $this->hasOne(UserPreference::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function specializations(): BelongsToMany
    {
        return $this->belongsToMany(
            Specialization::class,
            'users_specializations',
            'user_id',
            'specialization_id'
        )->withTimestamps();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getLocalizedNameAttribute(): string
    {
        return (string) $this->localized('name');
    }

    public function getLocalizedPostionAttribute(): string
    {
        return (string) $this->localized('position');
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
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles')->withTimestamps();
    }
}
