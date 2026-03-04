<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model : RealisationIndicateur
 * ══════════════════════════════════════════════════════════
 * Valeur réalisée d'un indicateur stratégique pour une période donnée.
 * Inclut le statut RAG (Rouge/Orange/Vert) et une preuve optionnelle.
 */
class RealisationIndicateur extends Model
{
    protected $table = 'realisations_indicateurs';

    protected $fillable = [
        'indicateur_id',
        'annee',
        'trimestre',
        'valeur_realisee',
        'rag_statut',
        'observation',
        'preuve_path',
        'preuve_original_name',
        'saisie_par',
        'saisie_le',
    ];

    protected function casts(): array
    {
        return [
            'annee'          => 'integer',
            'trimestre'      => 'integer',
            'valeur_realisee'=> 'decimal:2',
            'saisie_le'      => 'datetime',
        ];
    }

    // ─── Relations ───────────────────────────────────────

    public function indicateur(): BelongsTo
    {
        return $this->belongsTo(IndicateurStrategique::class, 'indicateur_id');
    }

    public function saisiePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'saisie_par');
    }

    // ─── Accesseurs ──────────────────────────────────────

    public function getPeriodeLibelleAttribute(): string
    {
        if ($this->trimestre) {
            return "T{$this->trimestre}-{$this->annee}";
        }
        return (string) $this->annee;
    }

    public function getRagLabelAttribute(): string
    {
        return match ($this->rag_statut) {
            'vert'   => 'Vert',
            'orange' => 'Orange',
            'rouge'  => 'Rouge',
            default  => 'N/A',
        };
    }

    public function getRagCouleurAttribute(): string
    {
        return match ($this->rag_statut) {
            'vert'   => 'green',
            'orange' => 'orange',
            'rouge'  => 'red',
            default  => 'gray',
        };
    }

    // ─── Méthodes statiques ──────────────────────────────

    /**
     * Calcule le statut RAG selon le pourcentage de réalisation.
     * ≥ 90% → vert | ≥ 70% → orange | < 70% → rouge
     */
    public static function calculerRag(float $realise, float $cible): string
    {
        if ($cible <= 0) return 'rouge';
        $pct = ($realise / $cible) * 100;

        return match (true) {
            $pct >= 90 => 'vert',
            $pct >= 70 => 'orange',
            default    => 'rouge',
        };
    }
}
