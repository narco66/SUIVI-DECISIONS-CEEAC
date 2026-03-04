<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model : Departement
 * ══════════════════════════════════════════════════════════
 * Entité organisationnelle regroupant des directions.
 * Types : COMMISSARIAT, SG, PRESIDENCE, CABINET
 */
class Departement extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'departements';

    protected $fillable = [
        'code',
        'libelle',
        'type',
        'responsable_user_id',
        'actif',
    ];

    protected function casts(): array
    {
        return [
            'actif' => 'boolean',
        ];
    }

    const TYPES_LABELS = [
        'COMMISSARIAT' => 'Commissariat',
        'SG'           => 'Secrétariat Général',
        'PRESIDENCE'   => 'Présidence',
        'CABINET'      => 'Cabinet',
    ];

    // ─── Relations ───────────────────────────────────────

    public function directions(): HasMany
    {
        return $this->hasMany(Direction::class);
    }

    public function responsable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsable_user_id');
    }

    public function decisions(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Decision::class, 'decision_departement');
    }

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
}
