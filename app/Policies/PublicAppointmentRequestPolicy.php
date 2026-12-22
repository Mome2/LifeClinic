<?php

namespace App\Policies;

use App\Models\PublicAppointmentRequest;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PublicAppointmentRequestPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, PublicAppointmentRequest $publicAppointmentRequest): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, PublicAppointmentRequest $publicAppointmentRequest): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, PublicAppointmentRequest $publicAppointmentRequest): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, PublicAppointmentRequest $publicAppointmentRequest): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, PublicAppointmentRequest $publicAppointmentRequest): bool
    {
        return false;
    }
}
