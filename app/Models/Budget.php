<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model : Budget (M05 — Contrôle budgétaire CFC)
 * ══════════════════════════════════════════════════════════
 * RG02 : modification >= 5% du montant → nouvelle validation CFC.
 */
class Budget extends Model
{
    use HasFactory;

    protected $table = 'budgets';

    protected $fillable = [
        'action_id',
        'ligne_budgetaire',
        'exercice',
        'montant_previsionnel',
        'montant_engage',
        'montant_realise',
        'statut_validation',
        'valide_par',
        'date_validation',
        'observations',
        'motif_rejet',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'montant_previsionnel' => 'decimal:2',
            'montant_engage'       => 'decimal:2',
            'montant_realise'      => 'decimal:2',
            'date_validation'      => 'date',
        ];
    }

    const STATUTS_VALIDATION_LABELS = [
        'en_attente' => 'En attente CFC',
        'valide_cfc' => 'Validé CFC',
        'rejete'     => 'Rejeté',
    ];

    const STATUTS_COULEURS = [
        'en_attente' => 'yellow',
        'valide_cfc' => 'green',
        'rejete'     => 'red',
    ];

    // ─── Relations ────────────────────────────────────────

    public function action(): BelongsTo
    {
        return $this->belongsTo(Action::class);
    }

    public function validePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par');
    }

    public function createur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ─── Accesseurs ───────────────────────────────────────

    public function getStatutLabelAttribute(): string
    {
        return self::STATUTS_VALIDATION_LABELS[$this->statut_validation] ?? $this->statut_validation;
    }

    public function getStatutCouleurAttribute(): string
    {
        return self::STATUTS_COULEURS[$this->statut_validation] ?? 'gray';
    }

    /** Taux d'exécution budgétaire */
    public function getTauxExecutionAttribute(): float
    {
        if (! $this->montant_previsionnel) return 0;
        return round(($this->montant_realise / $this->montant_previsionnel) * 100, 2);
    }

    /** Solde disponible */
    public function getSoldeAttribute(): float
    {
        return $this->montant_previsionnel - $this->montant_engage;
    }

    /**
     * Vérifie si une modification de montant nécessite une nouvelle validation CFC.
     * RG02 : seuil = 5%.
     */
    public function necessite_revalidation_cfc(float $nouveauMontant): bool
    {
        if (! $this->montant_previsionnel) return false;
        $variation = abs(($nouveauMontant - $this->montant_previsionnel) / $this->montant_previsionnel) * 100;
        return $variation >= 5;
    }
}
