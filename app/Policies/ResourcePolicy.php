<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

abstract class ResourcePolicy
{
    /** Resource slug from RbacSeeder, for example "patients". */
    protected string $resource;

    public function viewAny(User $user): bool
    {
        return $this->allows($user, 'read');
    }

    public function view(User $user, Model $model): bool
    {
        return $this->allows($user, 'read');
    }

    public function create(User $user): bool
    {
        return $this->allows($user, 'create');
    }

    public function update(User $user, Model $model): bool
    {
        return $this->allows($user, 'update');
    }

    public function delete(User $user, Model $model): bool
    {
        return $this->allows($user, 'delete');
    }

    public function restore(User $user, Model $model): bool
    {
        return $this->allows($user, 'restore');
    }

    public function forceDelete(User $user, Model $model): bool
    {
        return $this->allows($user, 'force_delete');
    }

    protected function allows(User $user, string $action): bool
    {
        return $user->hasPermission($this->resource, $action);
    }
}
