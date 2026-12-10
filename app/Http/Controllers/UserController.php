<?php

namespace App\Http\Controllers;

use App\Models\Ecole;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        Gate::authorize('utilisateurs.view');
        $isSuperAdmin = auth()->check() && auth()->user()->hasRole('Super Admin');
        $query = User::with(['ecole', 'roles']);

        if ($isSuperAdmin) {
            // Pour le Super Admin : afficher uniquement les administrateurs / directeurs d'établissements
            $query->whereNotNull('ecole_id')
                ->whereHas('roles', function ($q) {
                    $q->whereIn('name', ['admin', 'directeur', 'Directeur']);
                });

            if ($request->filled('ecole_id')) {
                $query->where('ecole_id', $request->ecole_id);
            }
        } else {
            $query->where('ecole_id', auth()->user()->ecole_id);
        }

        $users = $query->latest()->paginate(10)->withQueryString();
        $ecoles = $isSuperAdmin ? Ecole::orderBy('nom')->get() : collect();
        return view('admin.utilisateur.index', compact('users', 'ecoles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('utilisateurs.create');
        $isSuperAdmin = auth()->check() && auth()->user()->hasRole('Super Admin');
        $canSelectEcole = $isSuperAdmin;
        $roles = $isSuperAdmin ? Role::all() : Role::where('name', '!=', 'Super Admin')->get();
        $ecoles = $canSelectEcole ? Ecole::orderBy('nom')->get() : collect();

        return view('admin.utilisateur.create', compact('roles', 'ecoles', 'canSelectEcole'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('utilisateurs.create');
        $isSuperAdmin = auth()->check() && auth()->user()->hasRole('Super Admin');

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role_id' => [
                'required',
                $isSuperAdmin
                    ? Rule::exists('roles', 'id')
                    : Rule::exists('roles', 'id')->whereNot('name', 'Super Admin'),
            ],
        ];

        if ($isSuperAdmin) {
            $rules['ecole_id'] = [
                'nullable',
                Rule::requiredIf(function () use ($request) {
                    $role = Role::find($request->role_id);
                    return $role && $role->name !== 'Super Admin';
                }),
                'exists:ecoles,id',
            ];
        }

        $request->validate($rules);

        $role = Role::findOrFail($request->role_id);

        if ($isSuperAdmin) {
            $ecoleId = $role->name === 'Super Admin' ? null : $request->ecole_id;
        } else {
            // Sécurité : un non-Super Admin ne peut jamais choisir d'établissement
            $ecoleId = auth()->user()->ecole_id;
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'ecole_id' => $ecoleId,
        ]);

        $user->assignRole($role);

        return redirect()->route('admin.user.index')->with('success', 'Utilisateur créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        Gate::authorize('utilisateurs.view');
        $query = User::with('ecole');

        if (auth()->check() && !auth()->user()->hasRole('Super Admin')) {
            $query->where('ecole_id', auth()->user()->ecole_id);
        }

        $user = $query->findOrFail($id);
        return view('admin.utilisateur.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        Gate::authorize('utilisateurs.update');
        $isSuperAdmin = auth()->check() && auth()->user()->hasRole('Super Admin');

        $query = User::with('ecole');
        if (!$isSuperAdmin) {
            $query->where('ecole_id', auth()->user()->ecole_id);
        }

        $user = $query->findOrFail($id);
        $canSelectEcole = $isSuperAdmin && (int) $user->id !== (int) auth()->id();
        $roles = $isSuperAdmin ? Role::all() : Role::where('name', '!=', 'Super Admin')->get();
        $ecoles = $canSelectEcole ? Ecole::orderBy('nom')->get() : collect();

        return view('admin.utilisateur.edit', compact('user', 'roles', 'ecoles', 'canSelectEcole'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        Gate::authorize('utilisateurs.update');
        $isSuperAdmin = auth()->check() && auth()->user()->hasRole('Super Admin');

        $query = User::query();
        if (!$isSuperAdmin) {
            $query->where('ecole_id', auth()->user()->ecole_id);
        }

        $user = $query->findOrFail($id);
        $canSelectEcole = $isSuperAdmin && (int) $user->id !== (int) auth()->id();

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role_id' => [
                'required',
                $isSuperAdmin
                    ? Rule::exists('roles', 'id')
                    : Rule::exists('roles', 'id')->whereNot('name', 'Super Admin'),
            ],
        ];

        if ($canSelectEcole) {
            $rules['ecole_id'] = [
                'nullable',
                Rule::requiredIf(function () use ($request) {
                    $role = Role::find($request->role_id);
                    return $role && $role->name !== 'Super Admin';
                }),
                'exists:ecoles,id',
            ];
        }

        $request->validate($rules);

        $role = Role::findOrFail($request->role_id);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($canSelectEcole) {
            $data['ecole_id'] = $role->name === 'Super Admin' ? null : $request->ecole_id;
        }

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        $user->syncRoles([$role]);

        return redirect()->route('admin.user.index')->with('success', 'Utilisateur modifié avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Gate::authorize('utilisateurs.delete');
        $query = User::query();
        if (auth()->check() && !auth()->user()->hasRole('Super Admin')) {
            $query->where('ecole_id', auth()->user()->ecole_id);
        }

        $user = $query->findOrFail($id);
        $user->delete();
        return redirect()->route('admin.user.index')->with('success', 'Utilisateur supprimé avec succès');
    }
}
