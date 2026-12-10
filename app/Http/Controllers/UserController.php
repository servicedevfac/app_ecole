<?php

namespace App\Http\Controllers;

use App\Models\Ecole;
use App\Models\Role;
use App\Models\User;
use App\Support\PermissionRegistry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        Gate::authorize('utilisateurs.view');
        $canViewAllSchools = auth()->user()->can('utilisateurs.view_all_schools');
        $query = User::with(['ecole', 'roles']);

        if ($canViewAllSchools) {
            // Vue plateforme : afficher uniquement les comptes rattachés à un établissement ayant des droits d'administration locale
            $query->whereNotNull('ecole_id')
                ->where(function ($q) {
                    $q->whereHas('roles.permissions', function ($pq) {
                        $pq->whereIn('name', ['parametres_ecole.update', 'utilisateurs.create']);
                    })->orWhereHas('permissions', function ($pq) {
                        $pq->whereIn('name', ['parametres_ecole.update', 'utilisateurs.create']);
                    });
                });

            if ($request->filled('ecole_id')) {
                $query->where('ecole_id', $request->ecole_id);
            }
        } else {
            $query->where('ecole_id', auth()->user()->ecole_id);
        }

        $users = $query->latest()->paginate(10)->withQueryString();
        $ecoles = $canViewAllSchools ? Ecole::orderBy('nom')->get() : collect();
        return view('admin.utilisateur.index', compact('users', 'ecoles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('utilisateurs.create');
        $actor = auth()->user();
        $canSelectEcole = $actor->can('plateforme.access');
        $roles = $this->assignableRolesFor($actor);
        $ecoles = $canSelectEcole ? Ecole::orderBy('nom')->get() : collect();
        $canManageDirectPermissions = $actor->can('utilisateurs.manage_permissions');
        $groupedPermissions = $canManageDirectPermissions
            ? PermissionRegistry::groupedForUi($actor->can('plateforme.access'))
            : [];

        return view('admin.utilisateur.create', compact(
            'roles',
            'ecoles',
            'canSelectEcole',
            'canManageDirectPermissions',
            'groupedPermissions'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('utilisateurs.create');
        $actor = auth()->user();
        $canSelectEcole = $actor->can('plateforme.access');
        $assignableRoleIds = $this->assignableRolesFor($actor)->pluck('id')->all();

        $roleIdsInput = $this->extractRequestedRoleIds($request);
        $request->merge(['role_ids' => $roleIdsInput]);

        $selectedRoles = Role::whereIn('id', $roleIdsInput)->get();
        $isPlatformTarget = $selectedRoles->contains(fn ($r) => $this->isPlatformRole($r));
        $hasSchoolTarget = $selectedRoles->contains(fn ($r) => !$this->isPlatformRole($r));

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role_ids' => [
                'required',
                'array',
                'min:1',
                function (string $attribute, mixed $value, \Closure $fail) use ($isPlatformTarget, $hasSchoolTarget) {
                    if ($isPlatformTarget && $hasSchoolTarget) {
                        $fail("Un compte plateforme (Super Admin) ne peut pas être combiné avec un rôle d'établissement.");
                    }
                },
            ],
            'role_ids.*' => ['integer', Rule::in($assignableRoleIds)],
            'direct_permissions' => ['nullable', 'array'],
            'direct_permissions.*' => ['string', Rule::exists('permissions', 'name')->where('guard_name', 'web')],
        ];

        if ($canSelectEcole && !$isPlatformTarget) {
            $rules['ecole_id'] = [
                'required',
                'exists:ecoles,id',
            ];
        }

        // Préserver le message d'erreur sur role_id lorsqu'un appelant envoie un role_id scalaire invalide
        if ($request->filled('role_id') && empty(array_intersect($roleIdsInput, $assignableRoleIds))) {
            $request->validate([
                'role_id' => [Rule::in($assignableRoleIds)],
            ]);
        }

        $validated = $request->validate($rules);

        if ($isPlatformTarget) {
            $ecoleId = null;
        } elseif ($canSelectEcole) {
            $ecoleId = $request->ecole_id;
        } else {
            // Sécurité : un utilisateur sans privilège plateforme ne peut jamais choisir d'établissement
            $ecoleId = $actor->ecole_id;
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'ecole_id' => $ecoleId,
        ]);

        $user->syncRoles($selectedRoles);

        if ($actor->can('utilisateurs.manage_permissions')) {
            $directPermissions = $this->filterAssignableDirectPermissions(
                $actor,
                $validated['direct_permissions'] ?? []
            );
            $user->syncPermissions($directPermissions);
        }

        return redirect()->route('admin.user.index')->with('success', 'Utilisateur créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $query = User::with(['ecole', 'roles.permissions', 'permissions']);
        if (!auth()->user()->can('plateforme.bypass_tenant')) {
            $query->where('ecole_id', auth()->user()->ecole_id);
        }

        $user = $query->findOrFail($id);
        Gate::authorize('view', $user);

        return view('admin.utilisateur.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $actor = auth()->user();
        $query = User::with(['ecole', 'roles', 'permissions']);
        if (!$actor->can('plateforme.bypass_tenant')) {
            $query->where('ecole_id', $actor->ecole_id);
        }

        $user = $query->findOrFail($id);
        Gate::authorize('update', $user);

        $canSelectEcole = $actor->can('plateforme.access') && (int) $user->id !== (int) $actor->id;
        $roles = $this->assignableRolesFor($actor, $user);
        $ecoles = $canSelectEcole ? Ecole::orderBy('nom')->get() : collect();
        $canManageDirectPermissions = $actor->can('utilisateurs.manage_permissions');
        $groupedPermissions = $canManageDirectPermissions
            ? PermissionRegistry::groupedForUi($actor->can('plateforme.access'))
            : [];
        $userDirectPermissionNames = $user->permissions->pluck('name')->toArray();

        return view('admin.utilisateur.edit', compact(
            'user',
            'roles',
            'ecoles',
            'canSelectEcole',
            'canManageDirectPermissions',
            'groupedPermissions',
            'userDirectPermissionNames'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $actor = auth()->user();
        $query = User::query();
        if (!$actor->can('plateforme.bypass_tenant')) {
            $query->where('ecole_id', $actor->ecole_id);
        }

        $user = $query->findOrFail($id);
        Gate::authorize('update', $user);

        $canSelectEcole = $actor->can('plateforme.access') && (int) $user->id !== (int) $actor->id;
        $assignableRoleIds = $this->assignableRolesFor($actor, $user)->pluck('id')->all();

        $roleIdsInput = $this->extractRequestedRoleIds($request);
        $request->merge(['role_ids' => $roleIdsInput]);

        $selectedRoles = Role::whereIn('id', $roleIdsInput)->get();
        $isPlatformTarget = $selectedRoles->contains(fn ($r) => $this->isPlatformRole($r));
        $hasSchoolTarget = $selectedRoles->contains(fn ($r) => !$this->isPlatformRole($r));

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role_ids' => [
                'required',
                'array',
                'min:1',
                function (string $attribute, mixed $value, \Closure $fail) use ($isPlatformTarget, $hasSchoolTarget) {
                    if ($isPlatformTarget && $hasSchoolTarget) {
                        $fail("Un compte plateforme (Super Admin) ne peut pas être combiné avec un rôle d'établissement.");
                    }
                },
            ],
            'role_ids.*' => ['integer', Rule::in($assignableRoleIds)],
            'direct_permissions' => ['nullable', 'array'],
            'direct_permissions.*' => ['string', Rule::exists('permissions', 'name')->where('guard_name', 'web')],
        ];

        if ($canSelectEcole && !$isPlatformTarget) {
            $rules['ecole_id'] = [
                'required',
                'exists:ecoles,id',
            ];
        }

        if ($request->filled('role_id') && empty(array_intersect($roleIdsInput, $assignableRoleIds))) {
            $request->validate([
                'role_id' => [Rule::in($assignableRoleIds)],
            ]);
        }

        $validated = $request->validate($rules);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if ($isPlatformTarget) {
            $data['ecole_id'] = null;
        } elseif ($canSelectEcole) {
            $data['ecole_id'] = $request->ecole_id;
        }

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        $user->syncRoles($selectedRoles);

        if ($actor->can('utilisateurs.manage_permissions')) {
            $directPermissions = $this->filterAssignableDirectPermissions(
                $actor,
                $validated['direct_permissions'] ?? []
            );
            $user->syncPermissions($directPermissions);
        }

        return redirect()->route('admin.user.index')->with('success', 'Utilisateur modifié avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $query = User::query();
        if (!auth()->user()->can('plateforme.bypass_tenant')) {
            $query->where('ecole_id', auth()->user()->ecole_id);
        }

        $user = $query->findOrFail($id);
        Gate::authorize('delete', $user);

        $user->delete();
        return redirect()->route('admin.user.index')->with('success', 'Utilisateur supprimé avec succès');
    }

    /**
     * Extrait la liste d'IDs de rôles depuis role_ids[] (multi-rôles) ou role_id (rétrocompatibilité).
     */
    private function extractRequestedRoleIds(Request $request): array
    {
        $ids = $request->input('role_ids');
        if (is_array($ids) && count($ids) > 0) {
            return array_values(array_unique(array_map('intval', array_filter($ids))));
        }

        if ($request->filled('role_id')) {
            return [(int) $request->input('role_id')];
        }

        return [];
    }

    /**
     * Retourne les rôles qu'un acteur est autorisé à attribuer sans élévation de privilèges.
     */
    private function assignableRolesFor(User $actor, ?User $target = null)
    {
        $hasEcoleColumn = Schema::hasColumn((new Role())->getTable(), 'ecole_id');

        if ($actor->isSuperAdmin()) {
            return Role::with('permissions')
                ->where('guard_name', 'web')
                ->when($hasEcoleColumn && $target && $target->ecole_id, function ($q) use ($target) {
                    $q->where(function ($inner) use ($target) {
                        $inner->where('scope', 'platform')
                            ->orWhere('ecole_id', $target->ecole_id)
                            ->orWhere(function ($tpl) {
                                $tpl->where('scope', 'school')->whereNull('ecole_id');
                            });
                    });
                })
                ->orderBy('id')
                ->get();
        }

        $query = Role::with('permissions')
            ->where('guard_name', 'web')
            ->where('scope', 'school');

        if ($hasEcoleColumn && $actor->ecole_id) {
            $hasScopedRoles = Role::where('scope', 'school')
                ->where('ecole_id', $actor->ecole_id)
                ->exists();

            if ($hasScopedRoles) {
                $query->where('ecole_id', $actor->ecole_id);
            } else {
                $query->whereNull('ecole_id');
            }
        }

        $schoolRoles = $query->orderBy('id')->get();
        $targetExistingRoleIds = $target ? $target->roles->pluck('id')->all() : [];

        return $schoolRoles->filter(function (Role $role) use ($actor, $targetExistingRoleIds) {
            if (in_array($role->id, $targetExistingRoleIds, true)) {
                return true;
            }

            if ($this->isPlatformRole($role)) {
                return false;
            }

            if (!$actor->can('plateforme.access')) {
                foreach ($role->permissions as $permission) {
                    if (!$actor->can($permission->name)) {
                        return false;
                    }
                }
            }

            return true;
        })->values();
    }

    /**
     * Filtre les permissions directes assignables par l'acteur.
     */
    private function filterAssignableDirectPermissions(User $actor, array $requested): array
    {
        if ($actor->isSuperAdmin()) {
            return $requested;
        }

        $schoolSet = array_flip(PermissionRegistry::schoolPermissionNames());

        return array_values(array_filter($requested, function (string $permName) use ($actor, $schoolSet) {
            return isset($schoolSet[$permName]) && $actor->can($permName);
        }));
    }

    private function isPlatformRole(Role $role): bool
    {
        return (bool) ($role->is_protected ?? false)
            || ($role->scope ?? 'school') === 'platform'
            || $role->name === 'Super Admin';
    }
}
