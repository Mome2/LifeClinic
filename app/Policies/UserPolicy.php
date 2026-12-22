<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class UserPolicy extends ResourcePolicy
{
    protected string $resource = 'users';

    public function view(User $user, Model $model): bool
    {
        return $user->is($model) && parent::view($user, $model);
    }

    public function update(User $user, Model $model): bool
    {
        return $user->is($model) && parent::update($user, $model);
    }

    public function delete(User $user, Model $model): bool
    {
        return $user->isNot($model) && parent::delete($user, $model);
    }

    public function forceDelete(User $user, Model $model): bool
    {
        return $user->isNot($model) && parent::forceDelete($user, $model);
    }
}
