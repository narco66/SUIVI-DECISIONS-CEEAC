<?php

namespace App\Services;

use App\Models\Action;
use App\Models\AuditLog;
use App\Models\Budget;
use App\Models\User;

/**
 * Service : BudgetService (M05 — Contrôle budgétaire CFC)
 * ══════════════════════════════════════════════════════════
 * RG02 : modification >= 5% du montant → nouvelle validation CFC requise.
 */
class BudgetService
{
    /**
     * Crée une ligne budgétaire pour une action.
     */
    public function creer(Action $action, array $data, User $user): Budget
    {
        $data['action_id']         = $action->id;
        $data['created_by']        = $user->id;
        $data['statut_validation'] = 'en_attente';

        $budget = Budget::create($data);

        $this->syncBudgetAction($action);

        AuditLog::journal(
            action: 'create',
            entite: $budget,
            newValues: $data,
            description: "Ligne budgétaire créée pour l'action « {$action->titre} » : " .
                         number_format($data['montant_previsionnel'], 0, ',', ' ') . ' FCFA',
        );

        return $budget;
    }

    /**
     * Valide un budget (rôle CFC).
     */
    public function validerCfc(Budget $budget, User $cfc, ?string $observations = null): Budget
    {
        $budget->update([
            'statut_validation' => 'valide_cfc',
            'valide_par'        => $cfc->id,
            'date_validation'   => now(),
            'observations'      => $observations,
            'motif_rejet'       => null,
        ]);

        AuditLog::journal(
            action: 'validate_budget',
            entite: $budget,
            description: 'Budget validé par le CFC',
            tags: ['cfc', 'budget'],
        );

        return $budget->fresh();
    }

    /**
     * Rejette un budget (rôle CFC).
     */
    public function rejeterCfc(Budget $budget, User $cfc, string $motif): Budget
    {
        $budget->update([
            'statut_validation' => 'rejete',
            'valide_par'        => $cfc->id,
            'date_validation'   => now(),
            'motif_rejet'       => $motif,
        ]);

        AuditLog::journal(
            action: 'reject_budget',
            entite: $budget,
            description: "Budget rejeté par le CFC : {$motif}",
            tags: ['cfc', 'budget'],
        );

        return $budget->fresh();
    }

    /**
     * Met à jour l'exécution budgétaire.
     * RG02 : si modification montant_previsionnel >= 5%, remet en attente.
     */
    public function mettreAJour(Budget $budget, array $data, User $user): Budget
    {
        // RG02 : vérification seuil 5%
        if (
            isset($data['montant_previsionnel'])
            && $budget->necessite_revalidation_cfc((float) $data['montant_previsionnel'])
        ) {
            $data['statut_validation'] = 'en_attente';
            $data['valide_par']        = null;
            $data['date_validation']   = null;
        }

        $avant = $budget->toArray();
        $budget->update($data);

        $this->syncBudgetAction($budget->action);

        AuditLog::journal(
            action: 'update',
            entite: $budget,
            oldValues: $avant,
            newValues: $data,
            description: 'Mise à jour de la ligne budgétaire',
        );

        return $budget->fresh();
    }

    /**
     * Synchronise budget_previsionnel sur l'action (somme des lignes).
     */
    private function syncBudgetAction(Action $action): void
    {
        $total = $action->budget()->sum('montant_previsionnel');
        $action->update(['budget_previsionnel' => $total]);
    }
}
