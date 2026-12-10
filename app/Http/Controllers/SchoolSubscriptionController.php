<?php

namespace App\Http\Controllers;

use App\Models\Ecole;
use App\Models\EcolePayment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Gate;

class SchoolSubscriptionController extends Controller
{
    public function index()
    {
        Gate::authorize('mon_abonnement.view');
        $user = auth()->user();
        if (!$user->ecole_id) {
            abort(403, 'Aucun établissement associé à votre compte.');
        }

        $ecole = Ecole::with([
            'activeSubscription.plan',
            'ecolePayments' => fn ($q) => $q->latest(),
        ])->withCount('etudiants')->findOrFail($user->ecole_id);

        $subscription = $ecole->activeSubscription;

        return view('school.subscription.index', compact('ecole', 'subscription'));
    }

    public function receiptPdf(EcolePayment $ecolePayment)
    {
        Gate::authorize('mon_abonnement.view');
        $user = auth()->user();
        if (!$user->ecole_id || (int) $ecolePayment->ecole_id !== (int) $user->ecole_id) {
            abort(403);
        }

        $ecolePayment->load(['ecole', 'subscription.plan']);
        $pdf = Pdf::loadView('admin.subscriptions.receipt_pdf', ['payment' => $ecolePayment]);
        $filename = ($ecolePayment->facture_numero ?: 'recu-' . $ecolePayment->id) . '.pdf';

        return $pdf->stream($filename);
    }
}
