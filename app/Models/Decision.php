<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model : Decision
 * ══════════════════════════════════════════════════════════
 * Entité centrale du système SUIVI-DEC 2.0.
 *
 * Workflow statuts :
 *   draft → soumis → valide_commissaire → consolide_cabinet
 *   → valide_vp → valide_president → publie → cloture
 *   (à tout moment, sauf publie/cloture : rejete)
 *
 * @property int    $id
 * @property string $numero_reference
 * @property string $titre
 * @property string $statut
 * @property string $priorite
 * ══════════════════════════════════════════════════════════
 */
class Decision extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'decisions';

    protected $fillable = [
        'numero_reference',
        'titre',
        'objet',
        'contenu',
        'instance_id',
        'type_acte_id',
        'date_adoption',
        'date_publication',
        'date_echeance',
        'session_reference',
        'lieu_adoption',
        'statut',
        'motif_rejet',
        'priorite',
        'taux_execution',
        'created_by',
        'direction_pilote_id',
        'commissaire_id',
        'valide_par_id',
        'valide_a',
        'confidentiel',
        'langue',
        'scan_path',
        'scan_original_name',
        'scan_mime',
        'scan_size',
        'scan_uploaded_by',
        'scan_uploaded_at',
    ];

    protected function casts(): array
    {
        return [
            'date_adoption'    => 'date',
            'date_publication' => 'date',
            'date_echeance'    => 'date',
            'valide_a'         => 'datetime',
            'confidentiel'     => 'boolean',
            'taux_execution'   => 'integer',
            'scan_uploaded_at' => 'datetime',
        ];
    }

    // ─── Constantes de statut ────────────────────────────

    const STATUT_DRAFT                = 'draft';
    const STATUT_SOUMIS               = 'soumis';
    const STATUT_VALIDE_COMMISSAIRE   = 'valide_commissaire';
    const STATUT_CONSOLIDE_CABINET    = 'consolide_cabinet';
    const STATUT_VALIDE_VP            = 'valide_vp';
    const STATUT_VALIDE_PRESIDENT     = 'valide_president';
    const STATUT_PUBLIE               = 'publie';
    const STATUT_REJETE               = 'rejete';
    const STATUT_CLOTURE              = 'cloture';

    const STATUTS_LABELS = [
        'draft'               => 'Brouillon',
        'soumis'              => 'Soumis',
        'valide_commissaire'  => 'Validé (Commissaire)',
        'consolide_cabinet'   => 'Consolidé (Cabinet)',
        'valide_vp'           => 'Validé (Vice-Président)',
        'valide_president'    => 'Validé (Président)',
        'publie'              => 'Publié',
        'rejete'              => 'Rejeté',
        'cloture'             => 'Clôturé',
    ];

    const STATUTS_COULEURS = [
        'draft'               => 'gray',
        'soumis'              => 'blue',
        'valide_commissaire'  => 'blue',
        'consolide_cabinet'   => 'yellow',
        'valide_vp'           => 'yellow',
        'valide_president'    => 'green',
        'publie'              => 'green',
        'rejete'              => 'red',
        'cloture'             => 'gray',
    ];

    const PRIORITES_LABELS = [
        'basse'   => 'Basse',
        'normale' => 'Normale',
        'haute'   => 'Haute',
        'urgente' => 'Urgente',
    ];

    // ─── Relations ───────────────────────────────────────

    public function instance(): BelongsTo
    {
        return $this->belongsTo(Instance::class);
    }

    public function typeActe(): BelongsTo
    {
        return $this->belongsTo(TypeActe::class, 'type_acte_id');
    }

    public function auteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function directionPilote(): BelongsTo
    {
        return $this->belongsTo(Direction::class, 'direction_pilote_id');
    }

    public function commissaire(): BelongsTo
    {
        return $this->belongsTo(User::class, 'commissaire_id');
    }

    public function validePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par_id');
    }

    public function scanUploadePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'scan_uploaded_by');
    }

    public function thematiques(): BelongsToMany
    {
        return $this->belongsToMany(Thematique::class, 'decision_thematique');
    }

    public function departements(): BelongsToMany
    {
        return $this->belongsToMany(Departement::class, 'decision_departement')
                    ->withTimestamps();
    }

    public function directions(): BelongsToMany
    {
        return $this->belongsToMany(Direction::class, 'decision_direction')
                    ->withPivot('role', 'note', 'departement_id')
                    ->withTimestamps();
    }

    public function objectifsStrategiques(): BelongsToMany
    {
        return $this->belongsToMany(ObjectifStrategique::class, 'decision_objectif', 'decision_id', 'objectif_id')->withTimestamps();
    }

    public function actions(): HasMany
    {
        return $this->hasMany(Action::class)->orderBy('date_fin_prevue');
    }

    public function historique(): HasMany
    {
        return $this->hasMany(DecisionHistorique::class)->orderByDesc('created_at');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    // ─── Scopes ──────────────────────────────────────────

    public function scopePubliees($query)
    {
        return $query->where('statut', self::STATUT_PUBLIE);
    }

    public function scopeEnRetard($query)
    {
        return $query->whereNotIn('statut', [self::STATUT_PUBLIE, self::STATUT_CLOTURE, self::STATUT_REJETE])
                     ->whereNotNull('date_echeance')
                     ->where('date_echeance', '<', now());
    }

    public function scopeParStatut($query, string $statut)
    {
        return $query->where('statut', $statut);
    }

    public function scopeUrgentes($query)
    {
        return $query->where('priorite', 'urgente');
    }

    // ─── Accesseurs ──────────────────────────────────────

    public function getStatutLabelAttribute(): string
    {
        return self::STATUTS_LABELS[$this->statut] ?? $this->statut;
    }

    public function getStatutCouleurAttribute(): string
    {
        return self::STATUTS_COULEURS[$this->statut] ?? 'gray';
    }

    public function getPrioriteLabelAttribute(): string
    {
        return self::PRIORITES_LABELS[$this->priorite] ?? $this->priorite;
    }

    public function getEstEnRetardAttribute(): bool
    {
        return $this->date_echeance
            && $this->date_echeance->isPast()
            && ! in_array($this->statut, [self::STATUT_CLOTURE, self::STATUT_REJETE]);
    }

    public function getEstModifiableAttribute(): bool
    {
        // Soumis = en attente de validation, ne peut plus être modifié
        return in_array($this->statut, [
            self::STATUT_DRAFT,
            self::STATUT_REJETE,
        ]);
    }

    public function getHasScanAttribute(): bool
    {
        return ! empty($this->scan_path);
    }

    // ─── Méthodes métier ─────────────────────────────────

    /**
     * Retourne la prochaine étape de workflow selon le statut courant.
     */
    public function prochainStatut(): ?string
    {
        $transitions = [
            self::STATUT_DRAFT               => self::STATUT_SOUMIS,
            self::STATUT_REJETE              => self::STATUT_SOUMIS,  // re-soumission après correction
            self::STATUT_SOUMIS              => self::STATUT_VALIDE_COMMISSAIRE,
            self::STATUT_VALIDE_COMMISSAIRE  => self::STATUT_CONSOLIDE_CABINET,
            self::STATUT_CONSOLIDE_CABINET   => self::STATUT_VALIDE_VP,
            self::STATUT_VALIDE_VP           => self::STATUT_VALIDE_PRESIDENT,
            self::STATUT_VALIDE_PRESIDENT    => self::STATUT_PUBLIE,
            self::STATUT_PUBLIE              => self::STATUT_CLOTURE,
        ];

        return $transitions[$this->statut] ?? null;
    }

    /**
     * Retourne le rôle attendu pour la prochaine validation.
     */
    public function prochainValideurRole(): ?string
    {
        return match ($this->statut) {
            self::STATUT_SOUMIS             => 'Commissaire',
            self::STATUT_VALIDE_COMMISSAIRE => 'Cabinet du SG',
            self::STATUT_CONSOLIDE_CABINET  => 'Vice-Président',
            self::STATUT_VALIDE_VP          => 'Président',
            self::STATUT_VALIDE_PRESIDENT   => 'Président (publication)',
            default                         => null,
        };
    }

    /**
     * Génère automatiquement un numéro de référence.
     */
    public static function genererNumeroReference(Instance $instance, int $annee = null): string
    {
        $annee = $annee ?? date('Y');
        $count = self::whereYear('date_adoption', $annee)
                     ->where('instance_id', $instance->id)
                     ->withTrashed()
                     ->count() + 1;

        return sprintf('DEC-%s-%d-%03d', strtoupper($instance->code), $annee, $count);
    }
}
