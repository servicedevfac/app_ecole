<?php

namespace App\Policies;

use App\Models\Evaluation;
use App\Models\User;

class EvaluationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('evaluations.view');
    }

    public function view(User $user, Evaluation $evaluation): bool
    {
        if (!$user->can('evaluations.view')) {
            return false;
        }

        if ($user->enseignant && !$user->can('dashboard.ecole.view') && !$user->can('plateforme.bypass_tenant')) {
            return (int) $evaluation->enseignant_id === (int) $user->enseignant->id;
        }

        return true;
    }

    public function create(User $user): bool
    {
        return $user->can('evaluations.create');
    }

    public function update(User $user, Evaluation $evaluation): bool
    {
        if (!$user->can('evaluations.update')) {
            return false;
        }

        if ($user->enseignant && !$user->can('dashboard.ecole.view') && !$user->can('plateforme.bypass_tenant')) {
            return (int) $evaluation->enseignant_id === (int) $user->enseignant->id;
        }

        return true;
    }

    public function delete(User $user, Evaluation $evaluation): bool
    {
        if (!$user->can('evaluations.delete')) {
            return false;
        }

        if ($user->enseignant && !$user->can('dashboard.ecole.view') && !$user->can('plateforme.bypass_tenant')) {
            return (int) $evaluation->enseignant_id === (int) $user->enseignant->id;
        }

        return true;
    }
}
