<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id', 'action', 'entity_type', 'entity_id',
        'old_values', 'new_values', 'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
            'created_at' => 'datetime',
        ];
    }

    /** Record a sensitive action. Secrets are never stored. */
    public static function record(string $action, ?Model $model = null, ?array $old = null, ?array $new = null): void
    {
        static::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'entity_type' => $model ? class_basename($model) : null,
            'entity_id' => $model?->getKey(),
            'old_values' => static::clean($old),
            'new_values' => static::clean($new),
            'ip_address' => request()->ip(),
        ]);
    }

    private static function clean(?array $values): ?array
    {
        if ($values === null) {
            return null;
        }

        return array_diff_key($values, array_flip(['password', 'login_password', 'remember_token', 'photo']));
    }
}
