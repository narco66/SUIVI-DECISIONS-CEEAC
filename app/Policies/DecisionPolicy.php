<?php

namespace App\Policies;

use App\Models\Decision;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Policy : DecisionPolicy
 * ══════════════════════════════════════════════════════════
 * Règles d'accès aux décisions selon les rôles et statuts.
 *
 * Rôles Spatie attendus :
 *   admin, president, vice_president, commissaire,
 *   cabinet, secretaire_general, direction, auditeur, cfc
 * ══════════════════════════════════════════════════════════
 */
class DecisionPolicy
{
    use HandlesAuthorization;

    /**
     * Avant toutes les vérifications : l'admin a accès à tout.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($this->hasRole($user, 'admin')) {
            return true;
        }
        return null;
    }

    /**
     * Voir la liste des décisions publiées.
     */
    public function viewAny(User $user): bool
    {
        return $user->actif;
    }

    /**
     * Voir une décision individuelle.
     */
    public function view(User $user, Decision $decision): bool
    {
        if (! $user->actif) {
            return false;
        }

        // Les décisions confidentielles sont visibles uniquement par rôles supérieurs
        if ($decision->confidentiel) {
            return $this->hasRole($user, [
                'admin', 'president', 'vice_president', 'commissaire',
                'cabinet', 'secretaire_general', 'auditeur',
            ]);
        }

        // Tous les utilisateurs actifs voient les décisions publiées
        if ($decision->statut === Decision::STATUT_PUBLIE) {
            return true;
        }

        // Le créateur voit toujours sa décision
        if ($decision->created_by === $user->id) {
            return true;
        }

        // Rôles supérieurs voient tout
        return $this->hasRole($user, [
            'president', 'vice_president', 'commissaire',
            'cabinet', 'secretaire_general', 'auditeur', 'cfc',
        ]);
    }

    /**
     * Créer une nouvelle décision.
     */
    public function create(User $user): bool
    {
        return $user->actif && $this->hasRole($user, [
            'admin', 'direction', 'commissaire',
            'cabinet', 'secretaire_general',
        ]);
    }

    /**
     * Modifier une décision (uniquement si en statut modifiable).
     */
    public function update(User $user, Decision $decision): bool
    {
        if (! $user->actif) {
            return false;
        }

        // Seules les décisions en cours de rédaction/rejet sont modifiables
        if (! $decision->est_modifiable) {
            return false;
        }

        // Le créateur peut modifier son brouillon
        if ($decision->created_by === $user->id) {
            return true;
        }

        return $this->hasRole($user, [
            'admin', 'commissaire', 'cabinet', 'secretaire_general',
        ]);
    }

    /**
     * Supprimer (soft delete) une décision.
     */
    public function delete(User $user, Decision $decision): bool
    {
        if (! $user->actif) {
            return false;
        }

        // Impossible de supprimer une décision publiée ou clôturée
        if (in_array($decision->statut, [Decision::STATUT_PUBLIE, Decision::STATUT_CLOTURE])) {
            return false;
        }

        // Le créateur peut supprimer son brouillon
        if ($decision->created_by === $user->id && $decision->statut === Decision::STATUT_DRAFT) {
            return true;
        }

        return $this->hasRole($user, ['admin', 'commissaire']);
    }

    /**
     * Restaurer une décision supprimée.
     */
    public function restore(User $user, Decision $decision): bool
    {
        return $this->hasRole($user, ['admin']);
    }

    /**
     * Valider / faire avancer le workflow.
     */
    public function valider(User $user, Decision $decision): bool
    {
        if (! $user->actif) {
            return false;
        }

        return match ($decision->statut) {
            Decision::STATUT_SOUMIS              => $this->hasRole($user, ['commissaire', 'admin']),
            Decision::STATUT_VALIDE_COMMISSAIRE  => $this->hasRole($user, ['cabinet', 'admin']),
            Decision::STATUT_CONSOLIDE_CABINET   => $this->hasRole($user, ['vice_president', 'admin']),
            Decision::STATUT_VALIDE_VP           => $this->hasRole($user, ['president', 'admin']),
            Decision::STATUT_VALIDE_PRESIDENT    => $this->hasRole($user, ['admin', 'president']),
            default                              => false,
        };
    }

    /**
     * Soumettre (1ère soumission) ou re-soumettre (après rejet + correction).
     * Autorisé depuis draft ou rejete uniquement.
     */
    public function soumettre(User $user, Decision $decision): bool
    {
        if (! $user->actif) {
            return false;
        }

        if (! in_array($decision->statut, [Decision::STATUT_DRAFT, Decision::STATUT_REJETE])) {
            return false;
        }

        return $decision->created_by === $user->id
            || $this->hasRole($user, ['admin', 'commissaire', 'cabinet', 'secretaire_general']);
    }

    /**
     * Rejeter une décision — même droits que valider.
     */
    public function rejeter(User $user, Decision $decision): bool
    {
        return $this->valider($user, $decision);
    }

    /**
     * Clôturer une décision publiée.
     * Restreint aux rôles de décision : admin et président uniquement.
     */
    public function cloturer(User $user, Decision $decision): bool
    {
        return $decision->statut === Decision::STATUT_PUBLIE
            && $this->hasRole($user, ['admin', 'president']);
    }

    /**
     * Exporter la décision (PDF/Excel).
     */
    public function exporter(User $user, Decision $decision): bool
    {
        return $this->view($user, $decision);
    }

    /**
     * Télécharger le scan du document signé.
     */
    public function viewScan(User $user, Decision $decision): bool
    {
        return $decision->has_scan && $this->view($user, $decision);
    }

    // ─── Helpers ─────────────────────────────────────────

    private function hasRole(User $user, string|array $roles): bool
    {
        // Compatible avec ou sans Spatie Permission
        if (method_exists($user, 'hasRole')) {
            return $user->hasRole($roles);
        }
        // Fallback si Spatie pas encore installé
        return false;
    }
}
