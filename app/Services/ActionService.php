<?php

namespace App\Services;

use App\Models\Action;
use App\Models\AuditLog;
use App\Models\Decision;
use App\Models\User;

/**
 * Service : ActionService (M02 — Planification actions)
 * ══════════════════════════════════════════════════════════
 * Logique métier des actions : création, mise à jour, avancement.
 */
class ActionService
{
    /**
     * Crée une action pour une décision.
     */
    public function creer(Decision $decision, array $data, User $user): Action
    {
        $data['decision_id'] = $decision->id;
        $data['created_by']  = $user->id;
        $data['statut']      = Action::STATUT_PLANIFIEE;

        $action = Action::create($data);

        AuditLog::journal(
            action: 'create',
            entite: $action,
            newValues: $data,
            description: "Création de l'action « {$action->titre} » pour la décision {$decision->numero_reference}",
        );

        return $action;
    }

    /**
     * Met à jour une action.
     */
    public function metAJour(Action $action, array $data, User $user): Action
    {
        $avant = $action->toArray();
        $action->update($data);

        AuditLog::journal(
            action: 'update',
            entite: $action,
            oldValues: $avant,
            newValues: $data,
            description: "Mise à jour de l'action « {$action->titre} »",
        );

        return $action->fresh();
    }

    /**
     * Met à jour le taux d'avancement et le statut.
     */
    public function mettreAJourAvancement(Action $action, float $taux, string $statut, User $user): Action
    {
        $avant = ['taux_avancement' => $action->taux_avancement, 'statut' => $action->statut];

        // Auto-complétion à 100% si terminée
        if ($statut === Action::STATUT_TERMINEE) {
            $taux = 100;
            $action->date_fin_reelle = now();
        }

        $action->update([
            'taux_avancement' => $taux,
            'statut'          => $statut,
        ]);

        AuditLog::journal(
            action: 'avancement',
            entite: $action,
            oldValues: $avant,
            newValues: ['taux_avancement' => $taux, 'statut' => $statut],
            description: "Avancement mis à jour : {$avant['taux_avancement']}% → {$taux}% | Statut : {$statut}",
        );

        return $action->fresh();
    }

    /**
     * Suppression logique d'une action (RG05).
     */
    public function supprimer(Action $action, User $user): void
    {
        AuditLog::journal(
            action: 'delete',
            entite: $action,
            description: "Suppression logique de l'action « {$action->titre} »",
        );

        $action->delete();
    }
}
