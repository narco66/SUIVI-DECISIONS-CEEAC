<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Thematique extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'thematiques';

    protected $fillable = [
        'code',
        'libelle',
        'couleur',
        'description',
        'actif',
    ];

    protected function casts(): array
    {
        return [
            'actif' => 'boolean',
        ];
    }

    public function decisions(): BelongsToMany
    {
        return $this->belongsToMany(Decision::class, 'decision_thematique');
    }

    public function scopeActif($query)
    {
        return $query->where('actif', true)->orderBy('libelle');
    }
}
