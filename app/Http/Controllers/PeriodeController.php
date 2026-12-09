<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Periode;
use App\Models\Annee_scolaire;

class PeriodeController extends Controller
{
    public function index()
    {
        Periode::fermerPeriodesExpirees();

        $periodes = Periode::with('anneeScolaire')->paginate(10);
        return view('admin.periodes.index', compact('periodes'));
    }

    public function create()
    {
        $annees = Annee_scolaire::all();
        return view('admin.periodes.create', compact('annees'));
    }

    public function store(Request $request)
    {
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
        $annees = Annee_scolaire::all();
        return view('admin.periodes.edit', compact('periode', 'annees'));
    }

    public function update(Request $request, Periode $periode)
    {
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
        $periode->delete();
        return redirect()->route('admin.periodes.index')->with('success', 'Période supprimée avec succès.');
    }
}
