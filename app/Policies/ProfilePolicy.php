<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProfilePolicy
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
    public function view(User $user, User $model): bool
    {
        return true;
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
    public function update(User $user, User $model): bool
    {
        return $user->id === $model->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, User $model): bool
    {
        return $user->id === $model->id || $user->isadmin;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, User $model): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, User $model): bool
    {
        return false;
    }

    /**
     * Determine whether the user can follow the model.
     */
    public function follow(User $user, User $model): bool
    {
        if ($user->id === $model->id) return false;
        if ($model->email == NULL) return false;

        return !$user->following()->where('followed_id', $model->id)->exists();
    }

    /**
     * Determine whether the user can unfollow the model.
     */
    public function unfollow(User $user, User $model): bool
    {
        if ($user->id === $model->id) return false;
        if ($model->isDeleted()) return false;

        return $user->following()->where('followed_id', $model->id)->exists();
    }
}
