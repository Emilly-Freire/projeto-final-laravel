<?php

namespace App\Policies;

use App\Http\Controllers\PermissionController;
use App\Models\Entrega;
use App\Models\User;

class EntregaPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return PermissionController::isAuthorized('entrega.index');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Entrega $entrega): bool
    {
        return PermissionController::isAuthorized('entrega.show');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return PermissionController::isAuthorized('entrega.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Entrega $entrega): bool
    {
        return PermissionController::isAuthorized('entrega.edit');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Entrega $entrega): bool
    {
        return PermissionController::isAuthorized('entrega.delete');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Entrega $entrega): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Entrega $entrega): bool
    {
        return false;
    }
}
