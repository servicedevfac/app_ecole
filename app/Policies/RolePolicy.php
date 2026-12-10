<?php

namespace App\Policies;

use App\Models\User;
use Spatie\Permission\Models\Role;

class RolePolicy
{
    private function isPlatformRole(Role $role): bool
    {
        return ($role->scope ?? 'school') === 'platform' && ($role->ecole_id ?? null) === null;
    }

    private function sameSchoolOrPlatform(User $user, Role $role, string $platformPerm, string $schoolPerm): bool
    {
        if ($this->isPlatformRole($role)) {
            return $user->can($platformPerm);
        }

        return $user->can($schoolPerm)
            && $user->ecole_id !== null
            && (int) $role->ecole_id === (int) $user->ecole_id;
    }

    public function viewAny(User $user): bool
    {
        return $user->can('roles.view') || $user->can('school_roles.view');
    }

    public function view(User $user, Role $role): bool
    {
        return $this->sameSchoolOrPlatform($user, $role, 'roles.view', 'school_roles.view');
    }

    public function create(User $user): bool
    {
        return $user->can('roles.create') || $user->can('school_roles.create');
    }

    public function update(User $user, Role $role): bool
    {
        return !(bool) ($role->is_protected ?? false)
            && $this->sameSchoolOrPlatform($user, $role, 'roles.update', 'school_roles.update');
    }

    public function delete(User $user, Role $role): bool
    {
        return !(bool) ($role->is_protected ?? false)
            && !$role->users()->exists()
            && $this->sameSchoolOrPlatform($user, $role, 'roles.delete', 'school_roles.delete');
    }

    public function assignPermissions(User $user, Role $role): bool
    {
        return !(bool) ($role->is_protected ?? false)
            && $this->sameSchoolOrPlatform($user, $role, 'roles.assign_permissions', 'school_roles.assign_permissions');
    }
}
