<?php

namespace App\Http\Controllers;

use App\Models\Ecole;
use App\Models\Plan;
use App\Models\User;
use App\Services\SubscriptionService;
use App\Support\RoleResolver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EcoleController extends Controller
{
    /**
     * Show the settings for the current school.
     */
    public function settings()
    {
        Gate::authorize('parametres_ecole.view');
        $ecole = Ecole::findOrFail(auth()->user()->ecole_id);
        return view('admin.ecole.settings', compact('ecole'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Gate::authorize('ecoles.view');
        // Global aggregates for monitoring (Plateforme)
        $totalSchools = Ecole::count();
        $activeSchoolsCount = Ecole::where('is_active', true)->count();
        $totalStudentsCount = \App\Models\Student::count();
        $newSchoolsCount = Ecole::where('created_at', '>', now()->subDays(30))->count();

        // Paginated list with eager-loaded counts
        $ecoles = Ecole::withCount(['users', 'etudiants', 'enseignants'])
            ->paginate(10);

        return view('admin.ecole.index', compact(
            'ecoles', 
            'totalSchools', 
            'activeSchoolsCount', 
            'totalStudentsCount', 
            'newSchoolsCount'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('ecoles.create');
        $plans = Plan::where('is_active', true)->orderBy('ordre')->get();
        return view('admin.ecole.create', compact('plans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, SubscriptionService $subscriptionService)
    {
        Gate::authorize('ecoles.create');
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'nom_responsable' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255|unique:ecoles,email',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'limite_etudiants' => 'nullable|integer',
            'is_active' => 'boolean',
            'create_admin' => 'nullable|boolean',
            'admin_name' => 'required_if:create_admin,1,true|nullable|string|max:255',
            'admin_email' => 'required_if:create_admin,1,true|nullable|email|max:255|unique:users,email',
            'admin_password' => 'required_if:create_admin,1,true|nullable|string|min:8|confirmed',
            'admin_must_change_password' => 'nullable|boolean',
            'plan_id' => 'nullable|exists:plans,id',
            'cycle_facturation' => 'nullable|in:essai,mensuel,trimestriel,annuel',
            'mode_paiement' => 'nullable|string|max:50',
            'reference' => 'nullable|string|max:100',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logos', 'public');
            $validated['logo'] = $logoPath;
        }

        $validated['slug'] = Str::slug($request->nom);

        $ecoleData = collect($validated)->except([
            'create_admin',
            'admin_name',
            'admin_email',
            'admin_password',
            'admin_password_confirmation',
            'admin_must_change_password',
            'plan_id',
            'cycle_facturation',
            'mode_paiement',
            'reference',
        ])->toArray();

        $adminUser = null;

        try {
            $ecole = DB::transaction(function () use ($request, $validated, $ecoleData, $subscriptionService, &$adminUser) {
                $ecole = Ecole::create($ecoleData);

                if ($request->boolean('create_admin')) {
                    $adminRole = RoleResolver::schoolAdminRole($ecole->id);

                    $adminUser = User::create([
                        'name' => $validated['admin_name'],
                        'email' => $validated['admin_email'],
                        'password' => Hash::make($validated['admin_password']),
                        'ecole_id' => $ecole->id,
                        'must_change_password' => $request->boolean('admin_must_change_password'),
                    ]);

                    $adminUser->assignRole($adminRole);
                }

                if (!empty($validated['plan_id'])) {
                    $plan = Plan::findOrFail($validated['plan_id']);
                    $cycle = $validated['cycle_facturation'] ?? 'essai';
                    $paymentData = $cycle === 'essai' ? null : [
                        'montant' => $plan->priceForCycle($cycle),
                        'date_paiement' => now()->toDateString(),
                        'mode_paiement' => $validated['mode_paiement'] ?? 'Virement',
                        'reference' => $validated['reference'] ?? null,
                    ];
                    $subscriptionService->subscribe($ecole, $plan, $cycle, $paymentData);
                }

                return $ecole;
            });
        } catch (\Throwable $e) {
            if ($logoPath) {
                Storage::disk('public')->delete($logoPath);
            }
            throw $e;
        }

        $message = $adminUser
            ? "Établissement « {$ecole->nom} » et compte administrateur ({$adminUser->email}) créés avec succès."
            : "Établissement « {$ecole->nom} » créé avec succès.";

        return redirect()->route('admin.ecole.index')
            ->with('success', $message);
    }

    /**
     * Display the specified resource.
     */
    public function show(Ecole $ecole)
    {
        Gate::authorize('ecoles.view');
        // Charger les compteurs de ressources pour le monitoring détaillé
        $ecole->loadCount(['users', 'etudiants', 'classes', 'matieres', 'inscriptions', 'enseignants']);
        $ecole->load([
            'users.roles',
            'activeSubscription.plan',
            'ecolePayments' => function ($query) {
                $query->latest();
            },
        ]);

        return view('admin.ecole.show', compact('ecole'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ecole $ecole)
    {
        Gate::authorize('ecoles.update');
        return view('admin.ecole.edit', compact('ecole'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ecole $ecole)
    {
        Gate::authorize('update', $ecole);
        $canManageAllSchools = auth()->user()->can('ecoles.update');
        
        $rules = [
            'nom_responsable' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255|unique:ecoles,email,' . $ecole->id,
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];

        if ($canManageAllSchools) {
            $rules['nom'] = 'required|string|max:255';
            $rules['limite_etudiants'] = 'nullable|integer';
            $rules['is_active'] = 'boolean';
        }

        $validated = $request->validate($rules);

        if ($request->hasFile('logo')) {
            // Delete old logo
            if ($ecole->logo) {
                Storage::disk('public')->delete($ecole->logo);
            }
            $logoPath = $request->file('logo')->store('logos', 'public');
            $validated['logo'] = $logoPath;
        }

        if ($canManageAllSchools) {
            $validated['slug'] = Str::slug($request->nom);
        }

        $ecole->update($validated);

        if ($canManageAllSchools) {
            return redirect()->route('admin.ecole.index')
                ->with('success', 'Établissement mis à jour avec succès.');
        }

        return back()->with('success', 'Les informations de l\'établissement ont été mises à jour.');
    }

    /**
     * Activer ou désactiver un établissement sans supprimer ses données.
     */
    public function toggleStatus(Ecole $ecole)
    {
        Gate::authorize('ecoles.toggle_status');
        $ecole->update(['is_active' => !$ecole->is_active]);

        $message = $ecole->is_active
            ? "L'établissement « {$ecole->nom} » a été réactivé. Ses utilisateurs peuvent de nouveau se connecter."
            : "L'établissement « {$ecole->nom} » a été désactivé. L'accès est bloqué pour tous ses utilisateurs.";

        return back()->with('success', $message);
    }

    /**
     * Empêcher la suppression définitive : désactiver l'établissement à la place.
     */
    public function destroy(Ecole $ecole)
    {
        Gate::authorize('ecoles.delete');
        $ecole->update(['is_active' => false]);

        return redirect()->route('admin.ecole.index')
            ->with('success', "L'établissement « {$ecole->nom} » a été désactivé (la suppression définitive est désactivée). L'accès est bloqué pour tous ses utilisateurs.");
    }
}
