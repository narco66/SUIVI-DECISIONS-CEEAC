<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Instance extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'instances';

    protected $fillable = [
        'code',
        'libelle',
        'description',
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

    public function decisions(): HasMany
    {
        return $this->hasMany(Decision::class);
    }

    // ─── Scopes ──────────────────────────────────────────

    public function scopeActif($query)
    {
        return $query->where('actif', true)->orderBy('ordre');
    }
}
