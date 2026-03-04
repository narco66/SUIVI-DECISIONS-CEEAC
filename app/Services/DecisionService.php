<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Decision;
use App\Models\DecisionHistorique;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Service : DecisionService
 * ══════════════════════════════════════════════════════════
 * Centralise la logique métier des décisions :
 * - Création avec génération de référence
 * - Transitions de workflow
 * - Calcul du taux d'exécution
 * - Audit automatique
 * ══════════════════════════════════════════════════════════
 */
class DecisionService
{
    /**
     * Crée une nouvelle décision avec transaction et audit.
     */
    public function creer(array $data, User $auteur): Decision
    {
        return DB::transaction(function () use ($data, $auteur) {
            // Générer la référence officielle
            $instance   = \App\Models\Instance::findOrFail($data['instance_id']);
            $reference  = Decision::genererNumeroReference($instance, date('Y', strtotime($data['date_adoption'])));

            $decision = Decision::create([
                ...$data,
                'numero_reference' => $reference,
                'created_by'       => $auteur->id,
                'statut'           => Decision::STATUT_DRAFT,
                'taux_execution'   => 0,
            ]);

            // Associations Many-to-Many
            if (! empty($data['thematiques'])) {
                $decision->thematiques()->sync($data['thematiques']);
            }
            if (! empty($data['departement_ids'])) {
                $decision->departements()->sync($data['departement_ids']);
            }
            if (! empty($data['directions'])) {
                $decision->directions()->sync(
                    $this->buildDirectionsSync($data['directions'], $data['direction_dept_map'] ?? [])
                );
            }

            // Premier historique
            DecisionHistorique::create([
                'decision_id'  => $decision->id,
                'user_id'      => $auteur->id,
                'statut_avant' => null,
                'statut_apres' => Decision::STATUT_DRAFT,
                'commentaire'  => 'Création de la décision.',
                'ip_address'   => request()->ip(),
                'user_agent'   => request()->userAgent(),
                'created_at'   => now(),
            ]);

            // Audit
            AuditLog::journal(
                action: 'create',
                entite: $decision,
                newValues: $decision->only(['numero_reference', 'titre', 'statut', 'instance_id']),
                description: "Création de la décision « {$decision->titre} » ({$reference})",
                tags: ['decisions', 'creation'],
            );

            return $decision->load(['instance', 'typeActe', 'thematiques', 'directions']);
        });
    }

    /**
     * Met à jour une décision existante.
     */
    public function metAJour(Decision $decision, array $data): Decision
    {
        return DB::transaction(function () use ($decision, $data) {
            $oldValues = $decision->only([
                'titre', 'statut', 'priorite', 'date_echeance',
            ]);

            $decision->update($data);

            if (isset($data['thematiques'])) {
                $decision->thematiques()->sync($data['thematiques']);
            }
            if (array_key_exists('departement_ids', $data)) {
                $decision->departements()->sync($data['departement_ids'] ?? []);
            }
            if (isset($data['directions'])) {
                $decision->directions()->sync(
                    $this->buildDirectionsSync($data['directions'], $data['direction_dept_map'] ?? [])
                );
            }

            AuditLog::journal(
                action: 'update',
                entite: $decision,
                oldValues: $oldValues,
                newValues: $decision->only(['titre', 'statut', 'priorite', 'date_echeance']),
                description: "Modification de la décision « {$decision->titre} »",
                tags: ['decisions', 'modification'],
            );

            return $decision->refresh();
        });
    }

    /**
     * Fait avancer le workflow (valide ou soumet).
     */
    public function avancerStatut(
        Decision $decision,
        User     $user,
        string   $commentaire = '',
    ): Decision {
        return DB::transaction(function () use ($decision, $user, $commentaire) {
            $statut_avant = $decision->statut;
            $statut_apres = $decision->prochainStatut();

            if (! $statut_apres) {
                throw new \RuntimeException("Aucune transition disponible depuis le statut '{$statut_avant}'.");
            }

            $updateData = [
                'statut'        => $statut_apres,
                'valide_par_id' => $user->id,
                'valide_a'      => now(),
            ];

            // Fixer date_publication lors de la mise en ligne
            if ($statut_apres === Decision::STATUT_PUBLIE) {
                $updateData['date_publication'] = now()->toDateString();
            }

            // Effacer le motif de rejet lors d'une re-soumission
            if ($statut_avant === Decision::STATUT_REJETE && $statut_apres === Decision::STATUT_SOUMIS) {
                $updateData['motif_rejet'] = null;
            }

            $decision->update($updateData);

            DecisionHistorique::create([
                'decision_id'  => $decision->id,
                'user_id'      => $user->id,
                'statut_avant' => $statut_avant,
                'statut_apres' => $statut_apres,
                'commentaire'  => $commentaire ?: 'Validation.',
                'ip_address'   => request()->ip(),
                'user_agent'   => request()->userAgent(),
                'created_at'   => now(),
            ]);

            AuditLog::journal(
                action: 'validate',
                entite: $decision,
                oldValues: ['statut' => $statut_avant],
                newValues: ['statut' => $statut_apres],
                description: "Validation de « {$decision->titre} » : {$statut_avant} → {$statut_apres}",
                tags: ['decisions', 'workflow', 'validation'],
            );

            return $decision->refresh();
        });
    }

    /**
     * Rejette une décision et retourne au statut précédent (draft).
     */
    public function rejeter(Decision $decision, User $user, string $motif): Decision
    {
        return DB::transaction(function () use ($decision, $user, $motif) {
            $statut_avant = $decision->statut;

            $decision->update([
                'statut'        => Decision::STATUT_REJETE,
                'motif_rejet'   => $motif,
                'valide_par_id' => $user->id,
                'valide_a'      => now(),
            ]);

            DecisionHistorique::create([
                'decision_id'  => $decision->id,
                'user_id'      => $user->id,
                'statut_avant' => $statut_avant,
                'statut_apres' => Decision::STATUT_REJETE,
                'commentaire'  => 'Rejet : ' . $motif,
                'ip_address'   => request()->ip(),
                'user_agent'   => request()->userAgent(),
                'created_at'   => now(),
            ]);

            AuditLog::journal(
                action: 'reject',
                entite: $decision,
                oldValues: ['statut' => $statut_avant],
                newValues: ['statut' => Decision::STATUT_REJETE, 'motif' => $motif],
                description: "Rejet de « {$decision->titre} » : {$motif}",
                tags: ['decisions', 'workflow', 'rejet'],
            );

            return $decision->refresh();
        });
    }

    /**
     * Retourne le nombre d'actions actives (non terminées/annulées) de la décision.
     * Utile pour avertir avant clôture.
     */
    public function actionsNonTerminees(Decision $decision): int
    {
        return $decision->actions()
            ->whereNotIn('statut', [\App\Models\Action::STATUT_TERMINEE, \App\Models\Action::STATUT_ANNULEE])
            ->count();
    }

    /**
     * Clôture une décision publiée.
     */
    public function cloturer(Decision $decision, User $user, string $commentaire = ''): Decision
    {
        return DB::transaction(function () use ($decision, $user, $commentaire) {
            $decision->update([
                'statut'        => Decision::STATUT_CLOTURE,
                'valide_par_id' => $user->id,
                'valide_a'      => now(),
            ]);

            DecisionHistorique::create([
                'decision_id'  => $decision->id,
                'user_id'      => $user->id,
                'statut_avant' => Decision::STATUT_PUBLIE,
                'statut_apres' => Decision::STATUT_CLOTURE,
                'commentaire'  => $commentaire ?: 'Clôture de la décision.',
                'ip_address'   => request()->ip(),
                'user_agent'   => request()->userAgent(),
                'created_at'   => now(),
            ]);

            AuditLog::journal(
                action: 'close',
                entite: $decision,
                description: "Clôture de « {$decision->titre} »",
                tags: ['decisions', 'cloture'],
            );

            return $decision->refresh();
        });
    }

    /**
     * Construit le tableau de sync pour directions() avec le pivot departement_id.
     * $map = ['direction_id' => 'departement_id', ...]
     */
    private function buildDirectionsSync(array $directionIds, array $map = []): array
    {
        $sync = [];
        foreach ($directionIds as $dirId) {
            $sync[$dirId] = ['departement_id' => $map[$dirId] ?? null];
        }
        return $sync;
    }
}
