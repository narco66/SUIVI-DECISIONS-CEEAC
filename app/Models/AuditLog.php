<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model : AuditLog
 * Journal d'audit immuable. Append-only.
 * Pas de SoftDeletes, pas de update.
 */
class AuditLog extends Model
{
    public $timestamps = false;

    protected $table = 'audit_logs';

    protected $fillable = [
        'user_id',
        'action',
        'model_type',
        'model_id',
        'old_values',
        'new_values',
        'description',
        'ip_address',
        'user_agent',
        'url',
        'method',
        'tags',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
            'tags'       => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Crée une entrée d'audit de façon concise.
     */
    public static function journal(
        string  $action,
        ?Model  $entite = null,
        ?array  $oldValues = null,
        ?array  $newValues = null,
        ?string $description = null,
        ?array  $tags = null,
    ): self {
        $console = app()->runningInConsole();

        return self::create([
            'user_id'     => auth()->id(),
            'action'      => $action,
            'model_type'  => $entite ? get_class($entite) : null,
            'model_id'    => $entite?->getKey(),
            'old_values'  => $oldValues,
            'new_values'  => $newValues,
            'description' => $description,
            'ip_address'  => $console ? null : request()->ip(),
            'user_agent'  => $console ? null : request()->userAgent(),
            'url'         => $console ? null : request()->fullUrl(),
            'method'      => $console ? null : request()->method(),
            'tags'        => $tags,
            'created_at'  => now(),
        ]);
    }
}
