<?php

namespace App\Policies;

use App\Models\Justification;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class JustificationPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin' || $user->role === 'coordinateur' || $user->role === 'enseignant' || $user->role === 'etudiant';
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Justification $justification): bool
    {
        return $user->role === 'admin' ||
               ($user->role === 'coordinateur' && $user->id === $justification->presence->seance->classe->coordinateur_id) ||
               ($user->role === 'enseignant' && $user->id === $justification->presence->seance->enseignant_id) ||
               ($user->role === 'etudiant' && $user->id === $justification->presence->etudiant_id);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->role === 'admin' || $user->role === 'coordinateur' || $user->role === 'etudiant';
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Justification $justification): bool
    {
        return $user->role === 'admin' ||
               ($user->role === 'coordinateur' && $user->id === $justification->presence->seance->classe->coordinateur_id);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Justification $justification): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Justification $justification): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Justification $justification): bool
    {
        return false;
    }
}
