<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model : MesureIndicateur (historique périodique des valeurs)
 */
class MesureIndicateur extends Model
{
    protected $table = 'mesures_indicateurs';

    protected $fillable = [
        'indicateur_id',
        'valeur',
        'date_mesure',
        'commentaire',
        'mesure_par',
    ];

    protected function casts(): array
    {
        return [
            'valeur'      => 'decimal:2',
            'date_mesure' => 'date',
        ];
    }

    public function indicateur(): BelongsTo
    {
        return $this->belongsTo(Indicateur::class);
    }

    public function mesurePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mesure_par');
    }
}
