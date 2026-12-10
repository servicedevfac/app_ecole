<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Exceptions\RoleAlreadyExists;
use Spatie\Permission\Guard;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    /**
     * Crée un rôle en vérifiant l'unicité par (ecole_id, name, guard_name).
     */
    public static function create(array $attributes = [])
    {
        $attributes['guard_name'] ??= Guard::getDefaultName(static::class);

        $query = static::query()
            ->where('name', $attributes['name'])
            ->where('guard_name', $attributes['guard_name']);

        if (Schema::hasColumn((new static())->getTable(), 'ecole_id')) {
            $ecoleId = $attributes['ecole_id'] ?? null;
            if ($ecoleId === null) {
                $query->whereNull('ecole_id');
            } else {
                $query->where('ecole_id', $ecoleId);
            }
        }

        if ($query->exists()) {
            throw RoleAlreadyExists::create($attributes['name'], $attributes['guard_name']);
        }

        return static::query()->create($attributes);
    }

    public function ecole(): BelongsTo
    {
        return $this->belongsTo(Ecole::class, 'ecole_id');
    }

    public function scopePlatform(Builder $query): Builder
    {
        return $query->where('scope', 'platform')->whereNull('ecole_id');
    }

    public function scopeForEcole(Builder $query, int $ecoleId): Builder
    {
        return $query->where('scope', 'school')->where('ecole_id', $ecoleId);
    }

    public function isPlatform(): bool
    {
        return ($this->scope ?? 'school') === 'platform' && $this->ecole_id === null;
    }
}
