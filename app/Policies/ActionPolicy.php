<?php

namespace App\Policies;

use App\Models\Action;
use App\Models\User;

/**
 * Policy : ActionPolicy (RBAC M02)
 */
class ActionPolicy
{
    public function viewAny(User $user): bool
    {
        return true; // Tous les utilisateurs authentifiés voient la liste
    }

    public function view(User $user, Action $action): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole([
            'admin', 'commissaire', 'cabinet', 'secretaire_general',
            'direction', 'president', 'vice_president',
        ]);
    }

    public function update(User $user, Action $action): bool
    {
        if ($user->hasAnyRole(['admin', 'commissaire', 'cabinet', 'secretaire_general'])) {
            return true;
        }

        // Direction responsable peut modifier ses propres actions
        if ($user->hasRole('direction') && $action->direction_id === $user->direction_id) {
            return in_array($action->statut, [Action::STATUT_PLANIFIEE, Action::STATUT_EN_COURS]);
        }

        return false;
    }

    public function delete(User $user, Action $action): bool
    {
        return $user->hasAnyRole(['admin', 'commissaire', 'cabinet'])
            && ! in_array($action->statut, [Action::STATUT_TERMINEE]);
    }

    public function mettreAJourAvancement(User $user, Action $action): bool
    {
        if ($user->hasAnyRole(['admin', 'commissaire', 'cabinet', 'secretaire_general'])) {
            return true;
        }

        return $user->hasRole('direction') && $action->direction_id === $user->direction_id;
    }
}
