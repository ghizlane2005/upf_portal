<?php

namespace App\Policies;

use App\Models\Note;
use App\Models\User;

class NotePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isProfesseur() || $user->isEtudiant();
    }

    public function view(User $user, Note $note): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isEtudiant()) {
            return $note->user_id === $user->id;
        }

        if ($user->isProfesseur()) {
            return $user->modulesEnseignes()->where('modules.id', $note->module_id)->exists();
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isProfesseur() || $user->isAdmin();
    }

    public function update(User $user, Note $note): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isProfesseur()
            && $user->modulesEnseignes()->where('modules.id', $note->module_id)->exists();
    }
}
