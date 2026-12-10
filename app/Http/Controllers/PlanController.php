<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PlanController extends Controller
{
    public function index()
    {
        Gate::authorize('plans.view');
        $plans = Plan::withCount('subscriptions')->orderBy('ordre')->orderBy('prix_mensuel')->get();
        return view('admin.plans.index', compact('plans'));
    }

    public function create()
    {
        Gate::authorize('plans.create');
        return view('admin.plans.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('plans.create');
        $validated = $request->validate([
            'nom' => 'required|string|max:100|unique:plans,nom',
            'description' => 'nullable|string|max:1000',
            'prix_mensuel' => 'required|numeric|min:0',
            'prix_trimestriel' => 'required|numeric|min:0',
            'prix_annuel' => 'required|numeric|min:0',
            'duree_essai_jours' => 'required|integer|min:0|max:365',
            'limite_etudiants' => 'nullable|integer|min:1',
            'limite_enseignants' => 'nullable|integer|min:1',
            'limite_utilisateurs' => 'nullable|integer|min:1',
            'ordre' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['ordre'] = $validated['ordre'] ?? 0;

        Plan::create($validated);

        return redirect()->route('admin.plans.index')
            ->with('success', 'Plan tarifaire créé avec succès.');
    }

    public function edit(Plan $plan)
    {
        Gate::authorize('plans.update');
        return view('admin.plans.edit', compact('plan'));
    }

    public function update(Request $request, Plan $plan)
    {
        Gate::authorize('plans.update');
        $validated = $request->validate([
            'nom' => 'required|string|max:100|unique:plans,nom,' . $plan->id,
            'description' => 'nullable|string|max:1000',
            'prix_mensuel' => 'required|numeric|min:0',
            'prix_trimestriel' => 'required|numeric|min:0',
            'prix_annuel' => 'required|numeric|min:0',
            'duree_essai_jours' => 'required|integer|min:0|max:365',
            'limite_etudiants' => 'nullable|integer|min:1',
            'limite_enseignants' => 'nullable|integer|min:1',
            'limite_utilisateurs' => 'nullable|integer|min:1',
            'ordre' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['ordre'] = $validated['ordre'] ?? 0;

        $plan->update($validated);

        return redirect()->route('admin.plans.index')
            ->with('success', 'Plan tarifaire mis à jour avec succès.');
    }

    public function toggleStatus(Plan $plan)
    {
        Gate::authorize('plans.toggle_status');
        $plan->update(['is_active' => !$plan->is_active]);

        return back()->with('success', $plan->is_active
            ? "Le plan « {$plan->nom} » est désormais actif."
            : "Le plan « {$plan->nom} » a été désactivé.");
    }
}
