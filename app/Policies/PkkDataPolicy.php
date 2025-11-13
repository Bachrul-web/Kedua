<?php

namespace App\Policies;

use App\Models\PkkData;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PkkDataPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, PkkData $pkkData): bool
    {
        return $user->id === $pkkData->user_id;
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
    public function update(User $user, PkkData $pkkData): bool
    {
        return $user->id === $pkkData->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, PkkData $pkkData): bool
    {
        return $user->id === $pkkData->user_id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, PkkData $pkkData): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, PkkData $pkkData): bool
    {
        return false;
    }
}
