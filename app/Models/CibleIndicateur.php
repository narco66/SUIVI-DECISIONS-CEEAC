<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model : CibleIndicateur
 * Cible annuelle d'un indicateur stratégique.
 */
class CibleIndicateur extends Model
{
    protected $table = 'cibles_indicateurs';

    protected $fillable = [
        'indicateur_id',
        'annee',
        'valeur_cible',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'annee'        => 'integer',
            'valeur_cible' => 'decimal:2',
        ];
    }

    // ─── Relations ───────────────────────────────────────

    public function indicateur(): BelongsTo
    {
        return $this->belongsTo(IndicateurStrategique::class, 'indicateur_id');
    }
}
