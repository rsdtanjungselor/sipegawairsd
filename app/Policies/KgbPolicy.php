<?php

namespace App\Policies;

use App\Models\Kgb;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class KgbPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function create(User $user)
    {
        return $user->hasRole('Admin');
    }

    public function update(User $user, Kgb $kgb)
    {
        return $user->hasRole('Admin');
    }

    public function delete(User $user, Kgb $kgb)
    {
        return $user->hasRole('Admin');
    }

    public function viewAny(User $user)
    {
        return $user->hasRole('Admin') || $user->hasRole('Pegawai');
    }

    public function view(User $user, Kgb $kgb)
    {
        return $user->hasRole('Admin') || $user->id === $kgb->user_id;
    }


    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Kgb $kgb): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Kgb $kgb): bool
    {
        return false;
    }
}
