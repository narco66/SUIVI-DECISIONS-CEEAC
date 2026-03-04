<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Action;
use Illuminate\Database\Eloquent\SoftDeletes;

class Direction extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'directions';

    protected $fillable = [
        'code',
        'sigle',
        'libelle',
        'type',
        'departement_id',
        'mission',
        'responsable_id',
        'actif',
        'ordre',
    ];

    protected function casts(): array
    {
        return [
            'actif' => 'boolean',
        ];
    }

    // ─── Relations ───────────────────────────────────────

    public function departement(): BelongsTo
    {
        return $this->belongsTo(Departement::class);
    }

    public function responsable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsable_id');
    }

    public function agents(): HasMany
    {
        return $this->hasMany(User::class, 'direction_id');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'direction_id');
    }

    public function actions(): HasMany
    {
        return $this->hasMany(Action::class);
    }

    public function decisions(): BelongsToMany
    {
        return $this->belongsToMany(Decision::class, 'decision_direction')
                    ->withPivot('role', 'note')
                    ->withTimestamps();
    }

    public function decisionsPilotees(): HasMany
    {
        return $this->hasMany(Decision::class, 'direction_pilote_id');
    }

    // ─── Scopes ──────────────────────────────────────────

    public function scopeActif($query)
    {
        return $query->where('actif', true)->orderBy('ordre');
    }

    public function scopeTechnique($query)
    {
        return $query->where('type', 'technique');
    }

    public function scopeAppuiSoutien($query)
    {
        return $query->where('type', 'appui_soutien');
    }

    // ─── Accesseurs ──────────────────────────────────────

    public function getLabelTypeAttribute(): string
    {
        return match ($this->type) {
            'technique'              => 'Direction technique',
            'appui_soutien'          => 'Direction appui & soutien',
            'departement_commissaire'=> 'Département Commissaire',
            'cabinet'                => 'Cabinet du Président',
            'presidence'             => 'Présidence',
            default                  => $this->type,
        };
    }
}
