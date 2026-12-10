<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Support\PermissionRegistry;
use App\Support\RoleResolver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;

class SchoolRoleController extends Controller
{
    private function resolveEcoleId(): int
    {
        $ecoleId = auth()->user()?->ecole_id;
        if (!$ecoleId) {
            abort(403, 'Aucun établissement associé à ce compte.');
        }

        return (int) $ecoleId;
    }

    /**
     * Liste les rôles propres à l'établissement connecté.
     */
    public function index()
    {
        Gate::authorize('school_roles.view');
        $ecoleId = $this->resolveEcoleId();

        RoleResolver::ensureDefaultRolesForSchool($ecoleId);

        $roles = Role::forEcole($ecoleId)
            ->withCount(['users', 'permissions'])
            ->orderBy('id')
            ->get();

        return view('school.role.index', compact('roles'));
    }

    /**
     * Formulaire de création d'un rôle d'établissement.
     */
    public function create()
    {
        Gate::authorize('school_roles.create');
        $this->resolveEcoleId();

        return view('school.role.create');
    }

    /**
     * Enregistre un nouveau rôle dans l'établissement connecté.
     */
    public function store(Request $request)
    {
        Gate::authorize('school_roles.create');
        $ecoleId = $this->resolveEcoleId();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('roles', 'name')
                    ->where('guard_name', 'web')
                    ->where('ecole_id', $ecoleId),
            ],
        ]);

        Role::create([
            'name' => trim($validated['name']),
            'guard_name' => 'web',
            'scope' => 'school',
            'ecole_id' => $ecoleId,
            'is_protected' => false,
        ]);

        return redirect()->route('school.role.index')->with('success', 'Rôle créé avec succès.');
    }

    /**
     * Formulaire d'édition d'un rôle de l'établissement connecté.
     */
    public function edit(string $id)
    {
        Gate::authorize('school_roles.update');
        $ecoleId = $this->resolveEcoleId();
        $role = Role::forEcole($ecoleId)->findOrFail($id);

        if ((bool) ($role->is_protected ?? false)) {
            return redirect()->route('school.role.index')->with('error', 'Ce rôle protégé ne peut pas être modifié.');
        }

        return view('school.role.edit', compact('role'));
    }

    /**
     * Met à jour un rôle de l'établissement connecté.
     */
    public function update(Request $request, string $id)
    {
        Gate::authorize('school_roles.update');
        $ecoleId = $this->resolveEcoleId();
        $role = Role::forEcole($ecoleId)->findOrFail($id);

        if ((bool) ($role->is_protected ?? false)) {
            return redirect()->route('school.role.index')->with('error', 'Ce rôle protégé ne peut pas être modifié.');
        }

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('roles', 'name')
                    ->where('guard_name', 'web')
                    ->where('ecole_id', $ecoleId)
                    ->ignore($role->id),
            ],
        ]);

        $role->update([
            'name' => trim($validated['name']),
        ]);

        return redirect()->route('school.role.index')->with('success', 'Rôle modifié avec succès.');
    }

    /**
     * Supprime un rôle inutilisé de l'établissement connecté.
     */
    public function destroy(string $id)
    {
        Gate::authorize('school_roles.delete');
        $ecoleId = $this->resolveEcoleId();
        $role = Role::forEcole($ecoleId)->withCount('users')->findOrFail($id);

        if ((bool) ($role->is_protected ?? false)) {
            return redirect()->route('school.role.index')
                ->with('error', 'Ce rôle protégé ne peut pas être supprimé.');
        }

        if ($role->users_count > 0) {
            return redirect()->route('school.role.index')
                ->with('error', "Impossible de supprimer ce rôle : {$role->users_count} utilisateur(s) y sont encore rattachés.");
        }

        $role->delete();

        return redirect()->route('school.role.index')->with('success', 'Rôle supprimé avec succès.');
    }

    /**
     * Formulaire d'attribution des permissions d'établissement à un rôle d'établissement.
     */
    public function permissions(string $id)
    {
        Gate::authorize('school_roles.assign_permissions');
        $ecoleId = $this->resolveEcoleId();
        $role = Role::forEcole($ecoleId)->findOrFail($id);

        if ((bool) ($role->is_protected ?? false)) {
            return redirect()->route('school.role.index')->with('error', 'Les permissions de ce rôle protégé ne peuvent pas être modifiées.');
        }

        $permissionsByName = Permission::where('guard_name', 'web')
            ->whereIn('name', PermissionRegistry::schoolPermissionNames())
            ->get()
            ->keyBy('name');
        $groupedCatalog = PermissionRegistry::groupedForSchoolUi();
        $rolePermissionNames = $role->permissions->pluck('name')->toArray();

        return view('school.role.permissions', compact('role', 'permissionsByName', 'groupedCatalog', 'rolePermissionNames'));
    }

    /**
     * Met à jour les permissions d'établissement d'un rôle d'établissement.
     */
    public function updatePermissions(Request $request, string $id)
    {
        Gate::authorize('school_roles.assign_permissions');
        $ecoleId = $this->resolveEcoleId();
        $role = Role::forEcole($ecoleId)->findOrFail($id);

        if ((bool) ($role->is_protected ?? false)) {
            return redirect()->route('school.role.index')->with('error', 'Les permissions de ce rôle protégé ne peuvent pas être modifiées.');
        }

        $allowedNames = PermissionRegistry::schoolPermissionNames();

        $validated = $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in($allowedNames)],
        ]);

        $role->syncPermissions($validated['permissions'] ?? []);

        return redirect()->route('school.role.index')->with('success', 'Permissions du rôle mises à jour avec succès.');
    }
}
