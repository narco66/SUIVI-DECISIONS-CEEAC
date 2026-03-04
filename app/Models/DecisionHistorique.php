<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model : DecisionHistorique
 * Enregistrement immuable de chaque transition de statut d'une décision.
 * Pas de SoftDeletes (immuable par conception).
 */
class DecisionHistorique extends Model
{
    public $timestamps = false;

    protected $table = 'decision_historique';

    protected $fillable = [
        'decision_id',
        'user_id',
        'statut_avant',
        'statut_apres',
        'commentaire',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function decision(): BelongsTo
    {
        return $this->belongsTo(Decision::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getStatutAvantLabelAttribute(): string
    {
        return Decision::STATUTS_LABELS[$this->statut_avant] ?? ($this->statut_avant ?? '—');
    }

    public function getStatutApresLabelAttribute(): string
    {
        return Decision::STATUTS_LABELS[$this->statut_apres] ?? $this->statut_apres;
    }
}
