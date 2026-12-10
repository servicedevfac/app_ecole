<?php

namespace App\Policies;

use App\Models\Ecole;
use App\Models\User;

class EcolePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ecoles.view');
    }

    public function view(User $user, Ecole $ecole): bool
    {
        if ($user->can('ecoles.view')) {
            return true;
        }

        return $user->can('parametres_ecole.view') && (int) $user->ecole_id === (int) $ecole->id;
    }

    public function create(User $user): bool
    {
        return $user->can('ecoles.create');
    }

    public function update(User $user, Ecole $ecole): bool
    {
        if ($user->can('ecoles.update')) {
            return true;
        }

        return $user->can('parametres_ecole.update') && (int) $user->ecole_id === (int) $ecole->id;
    }

    public function delete(User $user, Ecole $ecole): bool
    {
        return $user->can('ecoles.delete');
    }

    public function toggleStatus(User $user, Ecole $ecole): bool
    {
        return $user->can('ecoles.toggle_status');
    }
}
