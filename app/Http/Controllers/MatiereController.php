<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Cycle;
use App\Models\Matiere;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class MatiereController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Gate::authorize('matieres.view');
        $matieres = Matiere::withCount('classes')->paginate(10);
        $classes = Classe::all();
        return view('admin.matiere.index', compact('matieres', 'classes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('matieres.manage');
        $classes = Classe::all();
        return view('admin.matiere.create', compact('classes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('matieres.manage');
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:matieres,code',
        ]);

        Matiere::create($validated);
        return redirect()->route('admin.matiere.index')->with('success', 'Matière créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Matiere $matiere)
    {
        Gate::authorize('matieres.view');
        $matiere->load('classes');
        return view('admin.matiere.show', compact('matiere')); 
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Matiere $matiere)
    {
        Gate::authorize('matieres.manage');
        $classes = Classe::all();
        return view('admin.matiere.edit', compact('matiere', 'classes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Matiere $matiere)
    {
        Gate::authorize('matieres.manage');
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:matieres,code,' . $matiere->id,
        ]);

        $matiere->update($validated);

        return redirect()->route('admin.matiere.index')->with('success', 'Matière mise à jour avec succès.');    
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Matiere $matiere)
    {
        Gate::authorize('matieres.manage');
        // Vérifier si des évaluations ou des classes sont liées
        if ($matiere->classes()->count() > 0 || $matiere->evaluations()->count() > 0) {
            return redirect()->route('admin.matiere.index')
                ->with('error', 'Impossible de supprimer cette matière car elle est liée à des classes ou des évaluations.');
        }

        $matiere->delete(); 

        return redirect()->route('admin.matiere.index')->with('success', 'Matière supprimée avec succès.');
    }
    public function assignematieresClasse()
    {
        Gate::authorize('matieres.manage');
        $matieres = Matiere::all();
        $classe = Classe::all();
        return view('admin.matiere.assignematiere', compact('matieres', 'classe'));
    }
    public function assignematiere(Request $request )
    {
        Gate::authorize('matieres.manage');
        $request->validate([
            'matiere_id' => 'required|exists:matieres,id',
            'classe_id' => 'required|exists:classes,id',
            'coefficient' => 'required|integer|min:1|max:10',
        ]);

        $classe = Classe::find($request->input('classe_id'));
        $classe->matieres()->syncWithoutDetaching([$request->input('matiere_id') => ['coefficient' => $request->input('coefficient')]]);

        return redirect()->route('admin.matiere.assignematiere', $request->input('classe_id'))->with('success', 'Matière assignée avec succès.');
    }   
}
