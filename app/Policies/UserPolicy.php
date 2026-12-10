<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    private function sameTenantOrBypass(User $actor, User $target): bool
    {
        if ($actor->can('plateforme.bypass_tenant')) {
            return true;
        }

        return (int) $actor->ecole_id === (int) $target->ecole_id;
    }

    public function viewAny(User $user): bool
    {
        return $user->can('utilisateurs.view');
    }

    public function view(User $actor, User $target): bool
    {
        return $actor->can('utilisateurs.view') && $this->sameTenantOrBypass($actor, $target);
    }

    public function create(User $user): bool
    {
        return $user->can('utilisateurs.create');
    }

    public function update(User $actor, User $target): bool
    {
        if (!$actor->can('utilisateurs.update') || !$this->sameTenantOrBypass($actor, $target)) {
            return false;
        }

        if ($target->isSuperAdmin() && !$actor->isSuperAdmin()) {
            return false;
        }

        return true;
    }

    public function delete(User $actor, User $target): bool
    {
        if ((int) $actor->id === (int) $target->id) {
            return false;
        }

        if ($target->isSuperAdmin() && !$actor->isSuperAdmin()) {
            return false;
        }

        return $actor->can('utilisateurs.delete') && $this->sameTenantOrBypass($actor, $target);
    }
}
