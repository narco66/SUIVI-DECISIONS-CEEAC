<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model : IndicateurStrategique
 * ══════════════════════════════════════════════════════════
 * KPI pluriannuel lié à un objectif stratégique.
 * Supporte cibles par année + réalisations avec RAG (Rouge/Orange/Vert).
 */
class IndicateurStrategique extends Model
{
    use SoftDeletes;

    protected $table = 'indicateurs_strategiques';

    protected $fillable = [
        'objectif_id',
        'code',
        'libelle',
        'description',
        'unite',
        'baseline_valeur',
        'baseline_annee',
        'frequence',
        'source_verification',
        'methode_collecte',
        'responsable_id',
        'actif',
    ];

    protected function casts(): array
    {
        return [
            'actif'          => 'boolean',
            'baseline_valeur'=> 'decimal:2',
            'baseline_annee' => 'integer',
        ];
    }

    // ─── Constantes ──────────────────────────────────────

    const FREQUENCES_LABELS = [
        'mensuelle'     => 'Mensuelle',
        'trimestrielle' => 'Trimestrielle',
        'semestrielle'  => 'Semestrielle',
        'annuelle'      => 'Annuelle',
    ];

    // ─── Scopes ──────────────────────────────────────────

    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    // ─── Relations ───────────────────────────────────────

    public function objectif(): BelongsTo
    {
        return $this->belongsTo(ObjectifStrategique::class, 'objectif_id');
    }

    public function responsable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsable_id');
    }

    public function cibles(): HasMany
    {
        return $this->hasMany(CibleIndicateur::class, 'indicateur_id')->orderByDesc('annee');
    }

    public function realisations(): HasMany
    {
        return $this->hasMany(RealisationIndicateur::class, 'indicateur_id')->orderByDesc('annee');
    }

    public function derniereRealisation(): HasOne
    {
        return $this->hasOne(RealisationIndicateur::class, 'indicateur_id')->latestOfMany('annee');
    }

    // ─── Accesseurs ──────────────────────────────────────

    public function getRagCourantAttribute(): ?string
    {
        $realisation = $this->derniereRealisation;
        if (! $realisation) return null;

        $cible = $this->cibles()->where('annee', $realisation->annee)->first();
        if (! $cible || ! $cible->valeur_cible) return $realisation->rag_statut;

        return RealisationIndicateur::calculerRag(
            (float) $realisation->valeur_realisee,
            (float) $cible->valeur_cible
        );
    }

    public function getTauxProgressionCourantAttribute(): float
    {
        $realisation = $this->derniereRealisation;
        if (! $realisation || ! $this->baseline_valeur) return 0;

        $annee = $realisation->annee;
        $cible = $this->cibles()->where('annee', $annee)->first();
        if (! $cible || $cible->valeur_cible == $this->baseline_valeur) return 0;

        $progression = (($realisation->valeur_realisee - $this->baseline_valeur)
                        / ($cible->valeur_cible - $this->baseline_valeur)) * 100;

        return round(min(max($progression, 0), 100), 1);
    }

    public function getFrequenceLabelAttribute(): string
    {
        return self::FREQUENCES_LABELS[$this->frequence] ?? $this->frequence;
    }
}
