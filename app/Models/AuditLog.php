<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'model_type',
        'model_id',
        'description',
        'ip_address',
        'user_agent',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Enregistre une entrée dans le journal d'audit.
     */
    public static function record(string $action, string $description, ?Model $model = null, ?int $userId = null): ?self
    {
        try {
            return static::create([
                'user_id'     => $userId ?? Auth::id(),
                'action'      => $action,
                'model_type'  => $model ? class_basename($model) : null,
                'model_id'    => $model?->getKey(),
                'description' => $description,
                'ip_address'  => request()?->ip(),
                'user_agent'  => request()?->userAgent(),
            ]);
        } catch (\Throwable $e) {
            // Ne jamais bloquer l'action métier si la table n'est pas encore migrée
            return null;
        }
    }
}
