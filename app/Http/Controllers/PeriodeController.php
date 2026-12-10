<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Periode;
use App\Models\Annee_scolaire;
use Illuminate\Support\Facades\Gate;

class PeriodeController extends Controller
{
    public function index()
    {
        Gate::authorize('periodes.view');
        Periode::fermerPeriodesExpirees();

        $periodes = Periode::with('anneeScolaire')->paginate(10);
        return view('admin.periodes.index', compact('periodes'));
    }

    public function create()
    {
        Gate::authorize('periodes.create');
        $annees = Annee_scolaire::all();
        return view('admin.periodes.create', compact('annees'));
    }

    public function store(Request $request)
    {
        Gate::authorize('periodes.create');
        $request->validate([
            'nom' => 'required|string|max:255',
            'type' => 'required|in:trimestre,semestre',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'annee_scolaire_id' => 'required|exists:annee_scolaires,id',
            'status' => 'required|in:ouvert,fermé',
        ]);

        $periode = Periode::create($request->all());

        $message = ($request->input('status') === 'ouvert' && $periode->status === 'fermé')
            ? 'Période créée et automatiquement fermée car sa date de fin est atteinte ou dépassée.'
            : 'Période créée avec succès.';

        return redirect()->route('admin.periodes.index')->with('success', $message);
    }

    public function edit(Periode $periode)
    {
        Gate::authorize('periodes.update');
        $annees = Annee_scolaire::all();
        return view('admin.periodes.edit', compact('periode', 'annees'));
    }

    public function update(Request $request, Periode $periode)
    {
        Gate::authorize('periodes.update');
        $request->validate([
            'nom' => 'required|string|max:255',
            'type' => 'required|in:trimestre,semestre',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'annee_scolaire_id' => 'required|exists:annee_scolaires,id',
            'status' => 'required|in:ouvert,fermé',
        ]);

        $periode->update($request->all());

        $message = ($request->input('status') === 'ouvert' && $periode->status === 'fermé')
            ? 'Période mise à jour et automatiquement fermée car sa date de fin est atteinte ou dépassée.'
            : 'Période mise à jour avec succès.';

        return redirect()->route('admin.periodes.index')->with('success', $message);
    }

    public function destroy(Periode $periode)
    {
        Gate::authorize('periodes.delete');
        $periode->delete();
        return redirect()->route('admin.periodes.index')->with('success', 'Période supprimée avec succès.');
    }
}
