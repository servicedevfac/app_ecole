<?php

namespace App\Http\Controllers;

use App\Models\Ecole;
use App\Models\EcolePayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class EcolePaymentController extends Controller
{
    /**
     * Display a listing of all school payments (Platform-wide).
     */
    public function index()
    {
        Gate::authorize('ecole_payments.view');
        $payments = EcolePayment::with('ecole')->latest()->paginate(20);
        $totalRevenue = EcolePayment::sum('montant');

        return view('admin.ecole_payments.index', compact('payments', 'totalRevenue'));
    }

    /**
     * Store a newly created school payment.
     */
    public function store(Request $request)
    {
        Gate::authorize('ecole_payments.create');
        $validated = $request->validate([
            'ecole_id'      => 'required|exists:ecoles,id',
            'montant'       => 'required|numeric|min:0',
            'date_paiement' => 'required|date',
            'mode_paiement' => 'required|string',
            'reference'     => 'nullable|string',
            'notes'         => 'nullable|string',
        ]);

        EcolePayment::create($validated);

        return redirect()->back()->with('success', 'Paiement enregistré avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(EcolePayment $ecolePayment)
    {
        Gate::authorize('ecole_payments.view');
        return view('admin.ecole_payments.show', compact('ecolePayment'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EcolePayment $ecolePayment)
    {
        Gate::authorize('ecole_payments.delete');
        $ecolePayment->delete();
        return redirect()->back()->with('success', 'Paiement supprimé.');
    }
}
