<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model : SourceFinancement
 * Source de financement pour le budget multi-bailleurs.
 * Types : état, fonds propres, partenaire bilatéral/multilatéral, prêt, autre.
 */
class SourceFinancement extends Model
{
    use SoftDeletes;

    protected $table = 'sources_financement';

    protected $fillable = [
        'code',
        'libelle',
        'type',
        'pays',
        'actif',
    ];

    protected function casts(): array
    {
        return [
            'actif' => 'boolean',
        ];
    }

    // ─── Constantes ──────────────────────────────────────

    const TYPES_LABELS = [
        'etat'                    => 'État / National',
        'fonds_propres'           => 'Fonds propres',
        'partenaire_bilateral'    => 'Partenaire bilatéral',
        'partenaire_multilateral' => 'Partenaire multilatéral',
        'pret'                    => 'Prêt / Emprunt',
        'autre'                   => 'Autre',
    ];

    const TYPES_COULEURS = [
        'etat'                    => 'blue',
        'fonds_propres'           => 'green',
        'partenaire_bilateral'    => 'yellow',
        'partenaire_multilateral' => 'purple',
        'pret'                    => 'orange',
        'autre'                   => 'gray',
    ];

    // ─── Scopes ──────────────────────────────────────────

    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    // ─── Accesseurs ──────────────────────────────────────

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES_LABELS[$this->type] ?? $this->type;
    }

    public function getTypeCouleurAttribute(): string
    {
        return self::TYPES_COULEURS[$this->type] ?? 'gray';
    }
}
