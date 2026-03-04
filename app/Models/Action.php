<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model : Action (M02 — Planification actions)
 * ══════════════════════════════════════════════════════════
 * Déclinaison d'une décision en actions traçables (RG04).
 * Statuts : planifiee → en_cours → terminee | en_retard | annulee
 * RG03 : retard > 30j → alerte CRITIQUE
 * RG06 : taux décision = moyenne pondérée des taux actions
 */
class Action extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'actions';

    protected $fillable = [
        'decision_id',
        'titre',
        'description',
        'direction_id',
        'responsable_id',
        'date_debut',
        'date_fin_prevue',
        'date_fin_reelle',
        'statut',
        'taux_avancement',
        'budget_previsionnel',
        'priorite',
        'observations',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'date_debut'      => 'date',
            'date_fin_prevue' => 'date',
            'date_fin_reelle' => 'date',
            'taux_avancement' => 'decimal:2',
            'budget_previsionnel' => 'decimal:2',
        ];
    }

    // ─── Constantes ───────────────────────────────────────

    const STATUT_PLANIFIEE  = 'planifiee';
    const STATUT_EN_COURS   = 'en_cours';
    const STATUT_TERMINEE   = 'terminee';
    const STATUT_EN_RETARD  = 'en_retard';
    const STATUT_ANNULEE    = 'annulee';

    const STATUTS_LABELS = [
        'planifiee' => 'Planifiée',
        'en_cours'  => 'En cours',
        'terminee'  => 'Terminée',
        'en_retard' => 'En retard',
        'annulee'   => 'Annulée',
    ];

    const STATUTS_COULEURS = [
        'planifiee' => 'blue',
        'en_cours'  => 'yellow',
        'terminee'  => 'green',
        'en_retard' => 'red',
        'annulee'   => 'gray',
    ];

    const PRIORITES_LABELS = [
        'haute'   => 'Haute',
        'normale' => 'Normale',
        'basse'   => 'Basse',
    ];

    // ─── Relations ────────────────────────────────────────

    public function decision(): BelongsTo
    {
        return $this->belongsTo(Decision::class);
    }

    public function direction(): BelongsTo
    {
        return $this->belongsTo(Direction::class);
    }

    public function responsable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsable_id');
    }

    public function auteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function indicateurs(): HasMany
    {
        return $this->hasMany(Indicateur::class);
    }

    public function budget(): HasMany
    {
        return $this->hasMany(Budget::class);
    }

    // ─── Scopes ───────────────────────────────────────────

    public function scopeEnRetard($query)
    {
        return $query->whereNotIn('statut', [self::STATUT_TERMINEE, self::STATUT_ANNULEE])
                     ->where('date_fin_prevue', '<', now());
    }

    public function scopeActives($query)
    {
        return $query->whereIn('statut', [self::STATUT_EN_COURS, self::STATUT_PLANIFIEE]);
    }

    public function scopeParDecision($query, int $decisionId)
    {
        return $query->where('decision_id', $decisionId);
    }

    // ─── Accesseurs ───────────────────────────────────────

    public function getStatutLabelAttribute(): string
    {
        return self::STATUTS_LABELS[$this->statut] ?? $this->statut;
    }

    public function getStatutCouleurAttribute(): string
    {
        return self::STATUTS_COULEURS[$this->statut] ?? 'gray';
    }

    public function getPrioriteLabelAttribute(): string
    {
        return self::PRIORITES_LABELS[$this->priorite] ?? $this->priorite;
    }

    public function getEstEnRetardAttribute(): bool
    {
        return $this->date_fin_prevue
            && $this->date_fin_prevue->isPast()
            && ! in_array($this->statut, [self::STATUT_TERMINEE, self::STATUT_ANNULEE]);
    }

    /** Jours de retard (RG03 : > 30j = alerte CRITIQUE) */
    public function getJoursRetardAttribute(): int
    {
        if (! $this->est_en_retard) return 0;
        return (int) now()->diffInDays($this->date_fin_prevue, false) * -1;
    }

    public function getEstCritiqueAttribute(): bool
    {
        return $this->jours_retard > 30;
    }

    public function getBudgetTotalAttribute(): float
    {
        return (float) $this->budget()->sum('montant_previsionnel');
    }

    public function getBudgetRealiseAttribute(): float
    {
        return (float) $this->budget()->sum('montant_realise');
    }
}
