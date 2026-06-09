<?php

namespace App\Policies;

use App\Models\Demande;
use App\Models\User;

class DemandePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isEtudiant() || $user->isProfesseur();
    }

    public function view(User $user, Demande $demande): bool
    {
        return $user->isAdmin() || $demande->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isEtudiant() || $user->isProfesseur();
    }

    public function update(User $user, Demande $demande): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Demande $demande): bool
    {
        return ($user->isEtudiant() || $user->isProfesseur())
            && $demande->user_id === $user->id
            && $demande->status === 'pending';
    }
}
