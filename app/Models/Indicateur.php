<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Model : Indicateur (M03 — RBM & Indicateurs SMART)
 * ══════════════════════════════════════════════════════════
 * Indicateur SMART associé à une action.
 * RG01 : action non clôturable si indicateur n'a pas atteint sa cible.
 */
class Indicateur extends Model
{
    use HasFactory;

    protected $table = 'indicateurs';

    protected $fillable = [
        'action_id',
        'titre',
        'description',
        'unite',
        'baseline',
        'cible',
        'valeur_actuelle',
        'type',
        'frequence_mesure',
        'actif',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'baseline'       => 'decimal:2',
            'cible'          => 'decimal:2',
            'valeur_actuelle'=> 'decimal:2',
            'actif'          => 'boolean',
        ];
    }

    const TYPES_LABELS = [
        'quantitatif' => 'Quantitatif',
        'qualitatif'  => 'Qualitatif',
    ];

    const FREQUENCES_LABELS = [
        'mensuelle'      => 'Mensuelle',
        'trimestrielle'  => 'Trimestrielle',
        'semestrielle'   => 'Semestrielle',
        'annuelle'       => 'Annuelle',
    ];

    // ─── Relations ────────────────────────────────────────

    public function action(): BelongsTo
    {
        return $this->belongsTo(Action::class);
    }

    public function mesures(): HasMany
    {
        return $this->hasMany(MesureIndicateur::class)->orderByDesc('date_mesure');
    }

    public function derniereMesure(): HasOne
    {
        return $this->hasOne(MesureIndicateur::class)->latestOfMany('date_mesure');
    }

    public function createur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ─── Accesseurs ───────────────────────────────────────

    /** Taux de progression : (valeur_actuelle - baseline) / (cible - baseline) * 100 */
    public function getTauxProgressionAttribute(): float
    {
        if (! $this->cible || $this->cible == $this->baseline) return 0;
        $progression = (($this->valeur_actuelle - $this->baseline) / ($this->cible - $this->baseline)) * 100;
        return round(min(max($progression, 0), 100), 2);
    }

    public function getCibleAtteintAttribute(): bool
    {
        return $this->cible && $this->valeur_actuelle >= $this->cible;
    }

    public function getTypeLibelleAttribute(): string
    {
        return self::TYPES_LABELS[$this->type] ?? $this->type;
    }
}
