<?php

namespace App\Http\Controllers;

use App\Models\AffectationsPedagogiques;
use App\Models\Annee_scolaire;
use App\Models\Enseignant;
use App\Models\Matiere;
use App\Models\Classe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AffectationsPedagogiquesController extends Controller
{
    /**
     * Liste des affectations
     */
    public function index(Request $request)
    {
        Gate::authorize('affectations.view');
        $query = AffectationsPedagogiques::with([
            'enseignant',
            'matiere',
            'classe',
            'annee_scolaire'
        ]);

        // 🔍 Filtres
        if ($request->enseignant_id) {
            $query->where('enseignant_id', $request->enseignant_id);
        }

        if ($request->classe_id) {
            $query->where('classe_id', $request->classe_id);
        }

        if ($request->matiere_id) {
            $query->where('matiere_id', $request->matiere_id);
        }
   
        $affectations = $query->latest()->paginate(20);

           return view('admin.enseignant.affectations.index', compact('affectations'));
    }
    /**
     * Formulaire de création
     */
    public function create(Request $request)
    {
        Gate::authorize('affectations.manage');
        return view('admin.enseignant.affectations.create', [
            'enseignants' => Enseignant::orderBy('nom')->orderBy('prenom')->get(),
            'matieres' => Matiere::orderBy('nom')->get(),
            'classes' => Classe::with('niveau')->orderBy('nom')->get(),
            'annees' => Annee_scolaire::where('status', 'actif')->get(),
            'recentAffectations' => AffectationsPedagogiques::with(['enseignant', 'matiere', 'classe', 'anneeScolaire'])
                ->latest()
                ->take(10)
                ->get(),
            'selectedEnseignantId' => $request->query('enseignant_id'),
        ]);
    }

    /**
     * Enregistrement
     */
    public function store(Request $request)
    {
        Gate::authorize('affectations.manage');
        $request->validate([
            'enseignant_id' => 'required|exists:enseignants,id',
            'matiere_id' => 'required|exists:matieres,id',
            'classe_id' => 'required|exists:classes,id',
            'annee_scolaire_id' => 'required|exists:annee_scolaires,id',
        ]);

        $classe = Classe::findOrFail($request->classe_id);
        $matiere = Matiere::findOrFail($request->matiere_id);

        // ✅ Vérification cycle
        if ($classe->cycle_id !== $matiere->cycle_id) {
            return back()->withErrors([
                'matiere_id' => 'Cette matière n’appartient pas au cycle de la classe.'
            ])->withInput();
        }

        $existe = AffectationsPedagogiques::where([
            'enseignant_id' => $request->enseignant_id,
            'matiere_id' => $request->matiere_id,
            'classe_id' => $request->classe_id,
            'annee_scolaire_id' => $request->annee_scolaire_id,
        ])->exists();

        if ($existe) {
            return back()->withErrors('Cette affectation existe déjà.')->withInput();
        }

        AffectationsPedagogiques::create($request->all());

        return redirect()
            ->route('admin.enseignant.index')
            ->with('success', 'Affectation pédagogique créée avec succès.');
    }

    /**
     * Formulaire d’édition
     */
    public function edit(AffectationsPedagogiques $affectationPedagogique)
    {
        Gate::authorize('affectations.manage');
        return view('admin.enseignant.affectations.edit', [
            'affectation' => $affectationPedagogique,
            'enseignants' => Enseignant::orderBy('nom')->get(),
            'matieres' => Matiere::orderBy('nom')->get(),
            'classes' => Classe::orderBy('nom')->get(),
            'annees' => Annee_scolaire::where('status', true)->get(),
        ]);
    }

    /**
     * Mise à jour
     */
    public function update(Request $request, AffectationsPedagogiques $affectationPedagogique)
    {
        Gate::authorize('affectations.manage');
        $request->validate([
            'enseignant_id' => 'required|exists:enseignants,id',
            'matiere_id' => 'required|exists:matieres,id',
            'classe_id' => 'required|exists:classes,id',
            'annee_scolaire_id' => 'required|exists:annee_scolaires,id',
        ]);

        $classe = Classe::findOrFail($request->classe_id);
        $matiere = Matiere::findOrFail($request->matiere_id);

        if ($classe->cycle_id !== $matiere->cycle_id) {
            return back()->withErrors([
                'matiere_id' => 'Incohérence cycle / matière.'
            ]);
        }

        $doublon = AffectationsPedagogiques::where([
            'enseignant_id' => $request->enseignant_id,
            'matiere_id' => $request->matiere_id,
            'classe_id' => $request->classe_id,
            'annee_scolaire_id' => $request->annee_scolaire_id,
        ])->where('id', '!=', $affectationPedagogique->id)->exists();

        if ($doublon) {
            return back()->withErrors('Une affectation identique existe déjà.')->withInput();
        }

        $affectationPedagogique->update($request->all());

        return redirect()
            ->route('admin.enseignant.index')
            ->with('success', 'Affectation mise à jour.');
    }

    /**
     * Suppression sécurisée
     */
    public function destroy(AffectationsPedagogiques $affectationPedagogique)
    {
        Gate::authorize('affectations.manage');
        // 🔐 Sécurité métier (exemple)
        if (method_exists($affectationPedagogique, 'notes')
            && $affectationPedagogique->notes()->exists()) {
            return back()->withErrors(
                'Suppression impossible : des notes sont déjà enregistrées.'
            );
        }

        $affectationPedagogique->delete();

        return redirect()
            ->route('admin.enseignant.index')
            ->with('success', 'Affectation supprimée avec succès.');
    }
}
