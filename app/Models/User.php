<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    // ⚠️  NE PAS ajouter BelongsToEcole ici !
    // Le trait installe EcoleScope qui appelle auth()->user(),
    // ce qui créerait une boucle infinie lors du chargement de l'utilisateur
    // depuis la session. La relation ecole() est définie manuellement ci-dessous.

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'ecole_id',
        'must_change_password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $user) {
            if ($user->exists && $user->ecole_id !== null && $user->hasPlatformRole()) {
                $user->ecole_id = null;
            }
        });
    }

    /**
     * L'école à laquelle cet utilisateur est rattaché (sans EcoleScope).
     */
    public function ecole(): BelongsTo
    {
        return $this->belongsTo(Ecole::class, 'ecole_id');
    }

    public function enseignant()
    {
        return $this->hasOne(Enseignant::class, 'user_id');
    }

    /**
     * Indique si l'utilisateur dispose du rôle système protégé de plateforme (sans récursion Gate).
     */
    public function isSuperAdmin(): bool
    {
        return $this->roles->contains(function ($role) {
            $isProtectedPlatform = (bool) ($role->is_protected ?? false) && ($role->scope ?? null) === 'platform';

            return $isProtectedPlatform || $role->name === 'Super Admin';
        });
    }

    /**
     * Indique si l'utilisateur possède un rôle de portée plateforme (non rattachable à une école).
     */
    public function hasPlatformRole(): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return $this->roles->contains(function ($role) {
            return ($role->scope ?? null) === 'platform';
        });
    }

    /**
     * Liste plate des permissions effectives de l'utilisateur (pour le frontend / JS / Vue).
     */
    public function allPermissionNames(): array
    {
        if ($this->isSuperAdmin()) {
            return \App\Support\PermissionRegistry::superAdminPermissionNames();
        }

        return $this->getAllPermissions()->pluck('name')->unique()->values()->all();
    }
}
