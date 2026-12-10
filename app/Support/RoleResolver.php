<?php

namespace App\Support;

use App\Models\Role;
use App\Tenant\TenantManager;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;

class RoleResolver
{
    /**
     * Résout un rôle d'établissement (ou plateforme) par capacité sans dépendance stricte au nom.
     */
    public static function resolveForCapability(
        string $defaultName,
        string $markerPermission,
        array $defaultPermissions,
        string $scope = 'school',
        ?int $ecoleId = null
    ): Role {
        $rolesTable = config('permission.table_names.roles', 'roles');
        $hasScope = Schema::hasColumn($rolesTable, 'scope');
        $hasEcole = Schema::hasColumn($rolesTable, 'ecole_id');

        if ($scope === 'school' && $ecoleId === null) {
            $ecoleId = TenantManager::getEcoleId() ?? auth()->user()?->ecole_id;
        }

        // 1. Si un ecole_id est connu, rechercher d'abord un rôle appartenant à cet établissement
        if ($scope === 'school' && $hasEcole && $ecoleId !== null) {
            $schoolCandidates = Role::query()
                ->where('guard_name', 'web')
                ->when($hasScope, fn ($q) => $q->where('scope', 'school'))
                ->where('ecole_id', $ecoleId)
                ->whereHas('permissions', fn ($q) => $q->where('name', $markerPermission))
                ->get();

            if ($schoolCandidates->isNotEmpty()) {
                return $schoolCandidates->firstWhere('name', $defaultName) ?? $schoolCandidates->first();
            }

            // 2. Cloner un éventuel rôle modèle global (ecole_id IS NULL) portant la capacité (y compris renommé)
            $templateCandidates = Role::query()
                ->with('permissions')
                ->where('guard_name', 'web')
                ->when($hasScope, fn ($q) => $q->where('scope', 'school'))
                ->whereNull('ecole_id')
                ->whereHas('permissions', fn ($q) => $q->where('name', $markerPermission))
                ->get();

            if ($templateCandidates->isNotEmpty()) {
                $template = $templateCandidates->firstWhere('name', $defaultName) ?? $templateCandidates->first();

                $role = Role::firstOrCreate(
                    ['name' => $template->name, 'guard_name' => 'web', 'ecole_id' => $ecoleId],
                    $hasScope ? ['scope' => 'school', 'is_protected' => false] : []
                );

                $perms = $template->permissions->pluck('name')->all();
                if ($perms === []) {
                    $perms = $defaultPermissions;
                }
                foreach ($perms as $permName) {
                    Permission::firstOrCreate(['name' => $permName, 'guard_name' => 'web']);
                }
                $role->givePermissionTo($perms);

                return $role;
            }

            // 3. Créer le rôle directement pour l'établissement
            $role = Role::firstOrCreate(
                ['name' => $defaultName, 'guard_name' => 'web', 'ecole_id' => $ecoleId],
                $hasScope ? ['scope' => 'school', 'is_protected' => false] : []
            );

            foreach ($defaultPermissions as $permName) {
                Permission::firstOrCreate(['name' => $permName, 'guard_name' => 'web']);
            }
            $role->givePermissionTo($defaultPermissions);

            return $role;
        }

        // Fallback sans ecole_id (plateforme ou seed initial)
        $candidates = Role::query()
            ->where('guard_name', 'web')
            ->when($hasScope, fn ($q) => $q->where('scope', $scope))
            ->when($hasEcole, fn ($q) => $q->whereNull('ecole_id'))
            ->whereHas('permissions', fn ($q) => $q->where('name', $markerPermission))
            ->get();

        if ($candidates->isNotEmpty()) {
            return $candidates->firstWhere('name', $defaultName) ?? $candidates->first();
        }

        $attributes = ['name' => $defaultName, 'guard_name' => 'web'];
        if ($hasEcole) {
            $attributes['ecole_id'] = null;
        }

        $role = Role::firstOrCreate(
            $attributes,
            $hasScope ? ['scope' => $scope, 'is_protected' => false] : []
        );

        foreach ($defaultPermissions as $permName) {
            Permission::firstOrCreate(['name' => $permName, 'guard_name' => 'web']);
        }
        $role->givePermissionTo($defaultPermissions);

        return $role;
    }

    /**
     * Initialise les rôles de base d'un établissement s'il n'en possède pas encore.
     */
    public static function ensureDefaultRolesForSchool(int $ecoleId): void
    {
        $rolesTable = config('permission.table_names.roles', 'roles');
        if (!Schema::hasColumn($rolesTable, 'ecole_id')) {
            return;
        }

        if (Role::where('scope', 'school')->where('ecole_id', $ecoleId)->exists()) {
            return;
        }

        $defaults = PermissionRegistry::defaultRolePermissions();
        $profiles = ['admin', 'enseignant', 'Comptable', 'staff', 'parent', 'etudiant'];

        foreach ($profiles as $roleName) {
            $perms = $defaults[$roleName] ?? [];
            $role = Role::firstOrCreate(
                ['name' => $roleName, 'guard_name' => 'web', 'ecole_id' => $ecoleId],
                ['scope' => 'school', 'is_protected' => false]
            );
            foreach ($perms as $permName) {
                Permission::firstOrCreate(['name' => $permName, 'guard_name' => 'web']);
            }
            $role->givePermissionTo($perms);
        }
    }

    public static function schoolAdminRole(?int $ecoleId = null): Role
    {
        $defaults = PermissionRegistry::defaultRolePermissions()['admin'] ?? [];

        return self::resolveForCapability(
            'admin',
            'parametres_ecole.update',
            $defaults,
            'school',
            $ecoleId
        );
    }

    public static function teacherRole(?int $ecoleId = null): Role
    {
        $defaults = PermissionRegistry::defaultRolePermissions()['enseignant'] ?? [];

        return self::resolveForCapability(
            'enseignant',
            'dashboard.enseignant.view',
            $defaults,
            'school',
            $ecoleId
        );
    }

    public static function parentRole(?int $ecoleId = null): Role
    {
        $defaults = PermissionRegistry::defaultRolePermissions()['parent'] ?? [];

        return self::resolveForCapability(
            'parent',
            'portail_parent.access',
            $defaults,
            'school',
            $ecoleId
        );
    }
}
