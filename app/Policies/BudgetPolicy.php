<?php

namespace App\Policies;

use App\Models\Budget;
use App\Models\User;

/**
 * Policy : BudgetPolicy (RBAC M05)
 */
class BudgetPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'cfc', 'auditeur', 'president', 'vice_president',
                                   'commissaire', 'cabinet', 'secretaire_general', 'direction']);
    }

    public function view(User $user, Budget $budget): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'direction', 'commissaire', 'secretaire_general', 'cabinet']);
    }

    public function update(User $user, Budget $budget): bool
    {
        // Seul admin/direction responsable peut modifier avant validation CFC
        if ($budget->statut_validation === 'valide_cfc') {
            return $user->hasRole('admin');
        }
        return $user->hasAnyRole(['admin', 'direction', 'commissaire', 'secretaire_general']);
    }

    public function validerCfc(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'cfc']);
    }

    public function rejeterCfc(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'cfc']);
    }
}
