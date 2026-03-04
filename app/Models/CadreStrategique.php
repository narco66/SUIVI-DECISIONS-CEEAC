<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model : CadreStrategique
 * ══════════════════════════════════════════════════════════
 * Cadre de planification pluriannuel (ex. Plan Stratégique CEEAC 2025-2030).
 * Contient la chaîne de résultats RBM via ObjectifStrategique.
 */
class CadreStrategique extends Model
{
    use SoftDeletes;

    protected $table = 'cadres_strategiques';

    protected $fillable = [
        'code',
        'libelle',
        'description',
        'annee_debut',
        'annee_fin',
        'actif',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'actif'       => 'boolean',
            'annee_debut' => 'integer',
            'annee_fin'   => 'integer',
        ];
    }

    // ─── Scopes ──────────────────────────────────────────

    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    // ─── Relations ───────────────────────────────────────

    public function objectifs(): HasMany
    {
        return $this->hasMany(ObjectifStrategique::class, 'cadre_id')->orderBy('ordre');
    }

    public function createur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ─── Accesseurs ──────────────────────────────────────

    public function getPeriodeAttribute(): string
    {
        return "{$this->annee_debut}–{$this->annee_fin}";
    }
}
