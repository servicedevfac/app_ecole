<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Support\PermissionRegistry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    /**
     * Liste des rôles de la plateforme uniquement.
     */
    public function index()
    {
        Gate::authorize('roles.view');
        $roles = Role::platform()
            ->withCount(['users', 'permissions'])
            ->orderBy('id')
            ->get();

        return view('admin.role.index', compact('roles'));
    }

    /**
     * Formulaire de création d'un rôle plateforme.
     */
    public function create()
    {
        Gate::authorize('roles.create');
        return view('admin.role.create');
    }

    /**
     * Enregistre un nouveau rôle plateforme.
     */
    public function store(Request $request)
    {
        Gate::authorize('roles.create');
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('roles', 'name')
                    ->where('guard_name', 'web')
                    ->whereNull('ecole_id'),
            ],
        ]);

        Role::create([
            'name' => trim($validated['name']),
            'guard_name' => 'web',
            'scope' => 'platform',
            'ecole_id' => null,
            'is_protected' => false,
        ]);

        return redirect()->route('admin.role.index')->with('success', 'Rôle plateforme créé avec succès.');
    }

    /**
     * Affiche un rôle plateforme.
     */
    public function show(string $id)
    {
        Gate::authorize('roles.view');
        $role = Role::platform()
            ->with(['permissions', 'users'])
            ->withCount(['users', 'permissions'])
            ->findOrFail($id);

        return view('admin.role.show', compact('role'));
    }

    /**
     * Formulaire d'édition d'un rôle plateforme.
     */
    public function edit(string $id)
    {
        Gate::authorize('roles.update');
        $role = Role::platform()->findOrFail($id);
        if ((bool) ($role->is_protected ?? false)) {
            return redirect()->route('admin.role.index')->with('error', 'Ce rôle système protégé ne peut pas être modifié.');
        }

        return view('admin.role.edit', compact('role'));
    }

    /**
     * Met à jour un rôle plateforme.
     */
    public function update(Request $request, string $id)
    {
        Gate::authorize('roles.update');
        $role = Role::platform()->findOrFail($id);
        if ((bool) ($role->is_protected ?? false)) {
            return redirect()->route('admin.role.index')->with('error', 'Ce rôle système protégé ne peut pas être modifié.');
        }

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('roles', 'name')
                    ->where('guard_name', 'web')
                    ->whereNull('ecole_id')
                    ->ignore($role->id),
            ],
        ]);

        $role->update([
            'name' => trim($validated['name']),
        ]);

        return redirect()->route('admin.role.index')->with('success', 'Rôle plateforme modifié avec succès.');
    }

    /**
     * Supprime un rôle plateforme inutilisé et non protégé.
     */
    public function destroy(string $id)
    {
        Gate::authorize('roles.delete');
        $role = Role::platform()->withCount('users')->findOrFail($id);

        if ((bool) ($role->is_protected ?? false)) {
            return redirect()->route('admin.role.index')
                ->with('error', 'Ce rôle système protégé ne peut pas être supprimé.');
        }

        if ($role->users_count > 0) {
            return redirect()->route('admin.role.index')
                ->with('error', "Impossible de supprimer ce rôle : {$role->users_count} utilisateur(s) y sont encore rattachés.");
        }

        $role->delete();

        return redirect()->route('admin.role.index')->with('success', 'Rôle plateforme supprimé avec succès.');
    }

    /**
     * Formulaire d'attribution des permissions plateforme à un rôle plateforme.
     */
    public function permissions(string $id)
    {
        Gate::authorize('roles.assign_permissions');
        $role = Role::platform()->findOrFail($id);

        if ((bool) ($role->is_protected ?? false)) {
            return redirect()->route('admin.role.index')->with('error', 'Les permissions de ce rôle système protégé ne peuvent pas être modifiées.');
        }

        $permissionsByName = Permission::where('guard_name', 'web')
            ->whereIn('name', PermissionRegistry::superAdminPermissionNames())
            ->get()
            ->keyBy('name');
        $groupedCatalog = PermissionRegistry::groupedForPlatformUi();
        $rolePermissionNames = $role->permissions->pluck('name')->toArray();

        return view('admin.role.permissions', compact('role', 'permissionsByName', 'groupedCatalog', 'rolePermissionNames'));
    }

    /**
     * Enregistre uniquement des permissions plateforme sur un rôle plateforme.
     */
    public function updatePermissions(Request $request, string $id)
    {
        Gate::authorize('roles.assign_permissions');
        $role = Role::platform()->findOrFail($id);

        if ((bool) ($role->is_protected ?? false)) {
            return redirect()->route('admin.role.index')->with('error', 'Les permissions de ce rôle système protégé ne peuvent pas être modifiées.');
        }

        $allowedNames = PermissionRegistry::superAdminPermissionNames();

        $validated = $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in($allowedNames)],
        ]);

        $role->syncPermissions($validated['permissions'] ?? []);

        return redirect()->route('admin.role.index')->with('success', 'Permissions plateforme mises à jour avec succès.');
    }
}
