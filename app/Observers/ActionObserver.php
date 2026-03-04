<?php

namespace App\Observers;

use App\Models\Action;
use App\Models\AuditLog;

/**
 * Observer : ActionObserver
 * ══════════════════════════════════════════════════════════
 * Synchronise automatiquement le taux d'exécution de la décision
 * parente dès qu'une action est modifiée (RG06 : moyenne pondérée).
 */
class ActionObserver
{
    public function saved(Action $action): void
    {
        $this->syncDecisionTaux($action);
        $this->syncStatutRetard($action);
    }

    public function deleted(Action $action): void
    {
        $this->syncDecisionTaux($action);
    }

    /**
     * RG06 : taux décision = moyenne pondérée des taux actions
     * Pondération par budget_previsionnel (ou 1 si non défini).
     */
    private function syncDecisionTaux(Action $action): void
    {
        $decision = $action->decision;
        if (! $decision) return;

        $actions = $decision->actions()->withTrashed(false)->get();

        if ($actions->isEmpty()) {
            $decision->taux_execution = 0;
        } else {
            $budgetTotal = $actions->sum(fn ($a) => $a->budget_previsionnel ?? 1);

            if ($budgetTotal > 0) {
                $tauxPondere = $actions->sum(function (Action $a) {
                    $poids = $a->budget_previsionnel ?? 1;
                    return $a->taux_avancement * $poids;
                }) / $budgetTotal;
            } else {
                $tauxPondere = $actions->avg('taux_avancement') ?? 0;
            }

            $decision->taux_execution = round($tauxPondere, 2);
        }

        $decision->saveQuietly();
    }

    /**
     * Met à jour le statut 'en_retard' si la date_fin_prevue est dépassée.
     */
    private function syncStatutRetard(Action $action): void
    {
        if (
            $action->date_fin_prevue
            && $action->date_fin_prevue->isPast()
            && in_array($action->statut, [Action::STATUT_PLANIFIEE, Action::STATUT_EN_COURS])
        ) {
            $action->withoutEvents(function () use ($action) {
                $action->update(['statut' => Action::STATUT_EN_RETARD]);
            });
        }
    }
}
