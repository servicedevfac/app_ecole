<?php

namespace App\Http\Controllers;

use App\Models\AffectationsPedagogiques;
use App\Models\Annee_scolaire;
use App\Models\Classe;
use App\Models\Emploi_du_temps;
use App\Models\Evaluation;
use App\Models\Facture;
use App\Models\Frais_Scolaire;
use App\Models\Inscription;
use App\Models\Payment;
use App\Models\Periode;
use App\Models\Presence;
use App\Services\BulletinService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class AnneeScolaireController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Gate::authorize('annees.view');
        $annees = Annee_scolaire::all();
        return view('admin.annee.index', compact('annees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('annees.create');
        return view('admin.annee.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('annees.create');
    
    $request->validate([
        'annee' => 'required|unique:annee_scolaires,annee',
        'date_debut' => 'required|date',
        'date_fin' => 'required|date|after:date_debut',
    ]); 
    $anneeExistante = Annee_scolaire::where('annee', $request->input('annee'))->first();
        if ($anneeExistante) {
            return redirect()->back()->withErrors(['annee' => 'Cette année scolaire existe déjà.']);
        }
        $annee=Annee_scolaire::create([
        'annee' => $request->annee,
        'date_debut' => $request->date_debut,
        'date_fin' => $request->date_fin,
        'status' => 'inactive',
    ]);
    $annee->status = 'inactive';
    $annee->save(); 


        return redirect()->route('admin.annee.index')
            ->with('success', 'Année scolaire créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        Gate::authorize('annees.view');
        Periode::fermerPeriodesExpirees();

        $annee = Annee_scolaire::with([
            'periodes' => fn ($q) => $q->orderBy('date_debut'),
        ])->findOrFail($id);

        // 1. Effectifs & Inscriptions
        $inscriptions = Inscription::with([
            'student:id,sexe',
            'classe:id,nom,niveau_id',
            'classe.niveau:id,nom',
        ])->where('annee_scolaire_id', $annee->id)->get();

        $totalInscriptions = $inscriptions->count();
        $inscriptionsActivesCollection = $inscriptions->where('status', 'inscrite');
        $inscriptionsActives = $inscriptionsActivesCollection->count();
        $inscriptionsAutres = $totalInscriptions - $inscriptionsActives;

        $uniqueStudents = $inscriptionsActivesCollection->pluck('student')->filter()->unique('id');
        $totalEleves = $uniqueStudents->count();
        $garcons = $uniqueStudents->where('sexe', 'M')->count();
        $filles = $uniqueStudents->where('sexe', 'F')->count();

        $repartitionClasses = $inscriptionsActivesCollection
            ->filter(fn ($insc) => $insc->classe !== null)
            ->groupBy('classe_id')
            ->map(function ($group) use ($totalEleves) {
                $classe = $group->first()->classe;
                $students = $group->pluck('student')->filter()->unique('id');
                $count = $students->count();

                return [
                    'id' => $classe->id,
                    'nom' => $classe->nom,
                    'niveau' => $classe->niveau->nom ?? '—',
                    'total' => $count,
                    'garcons' => $students->where('sexe', 'M')->count(),
                    'filles' => $students->where('sexe', 'F')->count(),
                    'pct' => $totalEleves > 0 ? round(($count / $totalEleves) * 100, 1) : 0,
                ];
            })
            ->sortByDesc('total')
            ->values();

        $classesActivesCount = $repartitionClasses->count();

        // 2. Finances de l'année
        $factures = Facture::whereHas('inscription', function ($q) use ($annee) {
            $q->where('annee_scolaire_id', $annee->id);
        })->get();

        $totalFactures = $factures->count();
        $facturesSoldees = $factures->where('statut', 'soldé')->count();
        $facturesNonSoldees = $totalFactures - $facturesSoldees;
        $montantFacture = (float) $factures->sum('montant_total');
        $montantReste = max(0, (float) $factures->sum('reste'));

        $payments = Payment::whereHas('facture.inscription', function ($q) use ($annee) {
            $q->where('annee_scolaire_id', $annee->id);
        })->get();

        $montantEncaisse = (float) $payments->sum('montant');
        $nombrePaiements = $payments->count();
        $tauxRecouvrement = $montantFacture > 0 ? round(($montantEncaisse / $montantFacture) * 100, 1) : 0;

        $paiementsParMode = $payments
            ->groupBy(fn ($p) => $p->mode_paiement ?: 'Non précisé')
            ->map(fn ($group, $mode) => [
                'mode' => $mode,
                'count' => $group->count(),
                'total' => (float) $group->sum('montant'),
            ])
            ->sortByDesc('total')
            ->values();

        $fraisConfiguresCount = Frais_Scolaire::where('annee_scolaire_id', $annee->id)->count();

        // 3. Pédagogie, Évaluations & Résultats
        $periodes = $annee->periodes;
        $periodeIds = $periodes->pluck('id');

        $evaluations = $periodeIds->isNotEmpty()
            ? Evaluation::with(['notes:id,evaluation_id,note'])->whereIn('periode_id', $periodeIds)->get()
            : collect();

        $totalEvaluations = $evaluations->count();
        $evaluationsValidees = $evaluations->where('statut', 'validee')->count();
        $evaluationsBrouillon = $totalEvaluations - $evaluationsValidees;

        $computeNotesSummary = function ($evalCollection) {
            $scores20 = [];
            $passed = 0;

            foreach ($evalCollection as $eval) {
                $noteMax = (float) ($eval->note_max ?: 20);
                if ($noteMax <= 0) {
                    $noteMax = 20;
                }
                foreach ($eval->notes as $n) {
                    if ($n->note !== null && is_numeric($n->note)) {
                        $normalized = ((float) $n->note / $noteMax) * 20;
                        $scores20[] = $normalized;
                        if ($normalized >= 10) {
                            $passed++;
                        }
                    }
                }
            }

            $count = count($scores20);

            return [
                'count' => $count,
                'avg20' => $count > 0 ? round(array_sum($scores20) / $count, 2) : null,
                'pass_rate' => $count > 0 ? round(($passed / $count) * 100, 1) : null,
            ];
        };

        $globalNotesSummary = $computeNotesSummary($evaluations);
        $totalNotes = $globalNotesSummary['count'];
        $moyenneGenerale = $globalNotesSummary['avg20'];
        $tauxReussite = $globalNotesSummary['pass_rate'];

        $periodesStats = $periodes->map(function ($periode) use ($evaluations, $computeNotesSummary) {
            $evals = $evaluations->where('periode_id', $periode->id);
            $summary = $computeNotesSummary($evals);

            return [
                'id' => $periode->id,
                'nom' => $periode->nom,
                'type' => $periode->type ?? '—',
                'date_debut' => $periode->date_debut,
                'date_fin' => $periode->date_fin,
                'status' => $periode->status ?? 'ouvert',
                'eval_total' => $evals->count(),
                'eval_validees' => $evals->where('statut', 'validee')->count(),
                'notes_count' => $summary['count'],
                'moyenne_20' => $summary['avg20'],
                'taux_reussite' => $summary['pass_rate'],
            ];
        });

        $affectations = AffectationsPedagogiques::where('annee_scolaire_id', $annee->id)
            ->get(['id', 'enseignant_id', 'matiere_id']);
        $affectationsCount = $affectations->count();
        $enseignantsActifs = $affectations->pluck('enseignant_id')->filter()->unique()->count();
        $matieresEnseignees = $affectations->pluck('matiere_id')->filter()->unique()->count();
        $seancesEmploiDuTemps = Emploi_du_temps::where('annee_scolaire_id', $annee->id)->count();

        // 4. Assiduité / Présences
        $presencesQuery = Presence::query();
        if ($annee->date_debut && $annee->date_fin) {
            $presencesQuery->whereBetween('date', [$annee->date_debut, $annee->date_fin]);
        } elseif ($annee->date_debut) {
            $presencesQuery->whereDate('date', '>=', $annee->date_debut);
        } elseif ($annee->date_fin) {
            $presencesQuery->whereDate('date', '<=', $annee->date_fin);
        } else {
            $presencesQuery->whereRaw('1 = 0');
        }

        $presenceCounts = $presencesQuery
            ->selectRaw('statut, COUNT(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        $presents = (int) ($presenceCounts['present'] ?? 0);
        $absents = (int) ($presenceCounts['absent'] ?? 0);
        $retards = (int) ($presenceCounts['retard'] ?? 0);
        $justifies = (int) ($presenceCounts['justifié'] ?? 0);
        $totalPresences = (int) $presenceCounts->sum();
        $tauxPresence = $totalPresences > 0 ? round(($presents / $totalPresences) * 100, 1) : null;

        return view('admin.annee.show', compact(
            'annee',
            'totalInscriptions',
            'inscriptionsActives',
            'inscriptionsAutres',
            'totalEleves',
            'garcons',
            'filles',
            'classesActivesCount',
            'repartitionClasses',
            'totalFactures',
            'facturesSoldees',
            'facturesNonSoldees',
            'montantFacture',
            'montantEncaisse',
            'montantReste',
            'nombrePaiements',
            'tauxRecouvrement',
            'paiementsParMode',
            'fraisConfiguresCount',
            'periodes',
            'periodesStats',
            'totalEvaluations',
            'evaluationsValidees',
            'evaluationsBrouillon',
            'totalNotes',
            'moyenneGenerale',
            'tauxReussite',
            'enseignantsActifs',
            'affectationsCount',
            'matieresEnseignees',
            'seancesEmploiDuTemps',
            'totalPresences',
            'presents',
            'absents',
            'retards',
            'justifies',
            'tauxPresence'
        ));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        Gate::authorize('annees.update');
        $annee = Annee_scolaire::findOrFail($id);
        return view('admin.annee.edit', compact('annee'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        Gate::authorize('annees.update');
        $request->validate([
            'annee' => 'required|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'status' => 'required|string|max:255',
        ]);

        $annee = Annee_scolaire::findOrFail($id);
        $annee->update($request->except('status'));
        $annee->status = $request->input('status');
        $annee->save();

        return redirect()->route('admin.annee.index')
            ->with('success', 'Année scolaire mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Gate::authorize('annees.delete');
        $annee = Annee_scolaire::findOrFail($id);
        $annee->delete();

        return redirect()->route('admin.annee.index')
            ->with('success', 'Année scolaire supprimée avec succès.');
    }
    public function activate($id)
{
    Gate::authorize('annees.manage');
    DB::transaction(function () use ($id) {
        Annee_scolaire::where('status', 'active')
            ->update(['status' => 'inactive']);

        Annee_scolaire::where('id', $id)
            ->update(['status' => 'active']);
    });

    return back()->with('success', 'Année scolaire activée');
}

public function cloturer($id)
{
    Gate::authorize('annees.manage');
    $annee = Annee_scolaire::findOrFail($id);
    
    if ($annee->status === 'archived') {
        return back()->with('error', 'Cette année est déjà archivée.');
    }

    $annee->update(['status' => 'archived']);

    return back()->with('success', 'Année scolaire clôturée et archivée avec succès.');
}

public function exportZip($id, BulletinService $bulletinService)
{
    Gate::authorize('annees.export');
    $annee = Annee_scolaire::findOrFail($id);
    $classes = Classe::all();
    
    $zip = new ZipArchive;
    $fileName = 'Bulletins_' . str_replace('/', '-', $annee->annee) . '.zip';
    $tempFile = tempnam(sys_get_temp_dir(), 'zip');

    if ($zip->open($tempFile, ZipArchive::CREATE) === TRUE) {
        foreach ($classes as $classe) {
            $data = $bulletinService->getBulletinsData($classe, null, $annee);
            
            foreach ($data['bulletins'] as $bulletin) {
                $pdf = Pdf::loadView('admin.bulletins.pdf', [
                    'classe' => $classe,
                    'bulletin' => $bulletin,
                    'annee' => $annee,
                    'periode' => null,
                    'classStats' => $data['classStats']
                ]);
                
                $pdfName = $classe->nom . '/' . $bulletin['student']->nom . '_' . $bulletin['student']->prenom . '.pdf';
                $zip->addFromString($pdfName, $pdf->output());
            }
        }
        $zip->close();
    }

    return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
}

}
