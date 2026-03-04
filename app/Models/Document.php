<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

/**
 * Model : Document (GED)
 * Documents justificatifs attachés aux décisions ou actions.
 * Stockage hors webroot (disk: private ou s3).
 * Accès via route protégée avec vérification d'autorisation.
 * Sera complété dans MODULE 6 — GED sécurisée.
 */
class Document extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'documents';

    protected $fillable = [
        'decision_id',
        'uploaded_by',
        'titre',
        'description',
        'fichier_path',
        'fichier_nom_original',
        'fichier_mime',
        'fichier_taille',
        'categorie',
        'version',
        'confidentiel',
    ];

    protected function casts(): array
    {
        return [
            'confidentiel'  => 'boolean',
            'fichier_taille'=> 'integer',
            'version'       => 'integer',
        ];
    }

    public function decision(): BelongsTo
    {
        return $this->belongsTo(Decision::class);
    }

    public function uploadePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function getTailleFormateeAttribute(): string
    {
        $bytes = $this->fichier_taille ?? 0;
        if ($bytes < 1024) return $bytes . ' o';
        if ($bytes < 1048576) return round($bytes / 1024, 1) . ' Ko';
        return round($bytes / 1048576, 1) . ' Mo';
    }

    public function urlTelechargement(): string
    {
        return route('app.documents.download', $this->id);
    }
}
