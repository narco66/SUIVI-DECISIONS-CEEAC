<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'matricule',
        'titre',
        'direction_id',
        'telephone',
        'actif',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'dernier_acces_at'  => 'datetime',
            'password'          => 'hashed',
            'actif'             => 'boolean',
        ];
    }

    // ─── Relations ───────────────────────────────────────

    public function direction(): BelongsTo
    {
        return $this->belongsTo(Direction::class);
    }

    public function decisionsCreees(): HasMany
    {
        return $this->hasMany(Decision::class, 'created_by');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    // ─── Accesseurs ──────────────────────────────────────

    public function getNomCompletAttribute(): string
    {
        return trim(($this->titre ? $this->titre . ' ' : '') . $this->name);
    }

    public function getInitialesAttribute(): string
    {
        $parts = explode(' ', $this->name);
        $initiales = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initiales .= strtoupper(substr($part, 0, 1));
        }
        return $initiales ?: 'U';
    }
}
