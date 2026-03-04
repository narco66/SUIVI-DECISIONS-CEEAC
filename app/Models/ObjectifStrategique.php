<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model : ObjectifStrategique
 * ══════════════════════════════════════════════════════════
 * Nœud de la chaîne de résultats RBM :
 *   impact → effet → produit → activite → sous_activite
 * Arbre auto-référentiel via parent_id.
 */
class ObjectifStrategique extends Model
{
    use SoftDeletes;

    protected $table = 'objectifs_strategiques';

    protected $fillable = [
        'cadre_id',
        'parent_id',
        'code',
        'libelle',
        'description',
        'niveau',
        'ordre',
        'actif',
    ];

    protected function casts(): array
    {
        return [
            'actif' => 'boolean',
            'ordre' => 'integer',
        ];
    }

    // ─── Constantes ──────────────────────────────────────

    const NIVEAUX_LABELS = [
        'impact'       => 'Impact',
        'effet'        => 'Effet',
        'produit'      => 'Produit',
        'activite'     => 'Activité',
        'sous_activite'=> 'Sous-activité',
    ];

    const NIVEAUX_COULEURS = [
        'impact'       => 'purple',
        'effet'        => 'blue',
        'produit'      => 'green',
        'activite'     => 'yellow',
        'sous_activite'=> 'gray',
    ];

    // ─── Scopes ──────────────────────────────────────────

    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    public function scopeRacines($query)
    {
        return $query->whereNull('parent_id');
    }

    // ─── Relations ───────────────────────────────────────

    public function cadre(): BelongsTo
    {
        return $this->belongsTo(CadreStrategique::class, 'cadre_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(ObjectifStrategique::class, 'parent_id');
    }

    public function enfants(): HasMany
    {
        return $this->hasMany(ObjectifStrategique::class, 'parent_id')->orderBy('ordre');
    }

    public function indicateurs(): HasMany
    {
        return $this->hasMany(IndicateurStrategique::class, 'objectif_id')->orderBy('code');
    }

    public function decisions(): BelongsToMany
    {
        return $this->belongsToMany(Decision::class, 'decision_objectif', 'objectif_id', 'decision_id')->withTimestamps();
    }

    // ─── Accesseurs ──────────────────────────────────────

    public function getNiveauLabelAttribute(): string
    {
        return self::NIVEAUX_LABELS[$this->niveau] ?? $this->niveau;
    }

    public function getNiveauCouleurAttribute(): string
    {
        return self::NIVEAUX_COULEURS[$this->niveau] ?? 'gray';
    }
}
