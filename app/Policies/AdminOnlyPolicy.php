<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

abstract class AdminOnlyPolicy
{
    /**
     * Determine whether the user can view any records.
     */
    public function viewAny(User $user): bool
    {
        return $this->isActiveAdmin($user);
    }

    /**
     * Determine whether the user can view the record.
     */
    public function view(User $user, Model $model): bool
    {
        return $this->isActiveAdmin($user);
    }

    /**
     * Determine whether the user can create records.
     */
    public function create(User $user): bool
    {
        return $this->isActiveAdmin($user);
    }

    /**
     * Determine whether the user can update the record.
     */
    public function update(User $user, Model $model): bool
    {
        return $this->isActiveAdmin($user);
    }

    /**
     * Determine whether the user can delete the record.
     */
    public function delete(User $user, Model $model): bool
    {
        return $this->isActiveAdmin($user);
    }

    protected function isActiveAdmin(User $user): bool
    {
        return $user->is_active && $user->isAdmin();
    }
}
