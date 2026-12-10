<?php

namespace App\Http\Controllers;

use App\Models\Ecole;
use App\Models\EcolePayment;
use App\Models\Plan;
use App\Models\Subscription;
use App\Services\SubscriptionService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SubscriptionController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('abonnements.view');
        $query = Subscription::with(['ecole', 'plan'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('ecole', function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $statut = $request->get('statut', 'all');
        if ($statut === 'expiring') {
            $query->expiringSoon(30);
        } elseif ($statut === 'grace') {
            $query->inGracePeriod();
        } elseif ($statut && $statut !== 'all') {
            $query->where('statut', $statut);
        }

        $subscriptions = $query->paginate(15)->withQueryString();

        $activeCount = Subscription::where('statut', Subscription::STATUS_ACTIVE)->count();
        $trialCount = Subscription::where('statut', Subscription::STATUS_TRIAL)->count();
        $graceOrExpiringCount = Subscription::expiringSoon(30)->count();
        $totalRevenue = EcolePayment::sum('montant');

        return view('admin.subscriptions.index', compact(
            'subscriptions',
            'statut',
            'activeCount',
            'trialCount',
            'graceOrExpiringCount',
            'totalRevenue'
        ));
    }

    public function create(Request $request)
    {
        Gate::authorize('abonnements.create');
        $ecoles = Ecole::orderBy('nom')->get();
        $plans = Plan::where('is_active', true)->orderBy('ordre')->get();
        $selectedEcoleId = $request->get('ecole_id');

        return view('admin.subscriptions.create', compact('ecoles', 'plans', 'selectedEcoleId'));
    }

    public function store(Request $request, SubscriptionService $service)
    {
        Gate::authorize('abonnements.create');
        $validated = $request->validate([
            'ecole_id' => 'required|exists:ecoles,id',
            'plan_id' => 'required|exists:plans,id',
            'cycle_facturation' => 'required|in:essai,mensuel,trimestriel,annuel',
            'starts_at' => 'nullable|date',
            'montant' => 'nullable|numeric|min:0',
            'date_paiement' => 'nullable|date',
            'mode_paiement' => 'nullable|string|max:50',
            'reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:1000',
        ]);

        $ecole = Ecole::findOrFail($validated['ecole_id']);
        $plan = Plan::findOrFail($validated['plan_id']);
        $startsAt = !empty($validated['starts_at']) ? Carbon::parse($validated['starts_at']) : now();

        $paymentData = null;
        if ($validated['cycle_facturation'] !== 'essai') {
            $montant = isset($validated['montant']) && $validated['montant'] !== null
                ? (float) $validated['montant']
                : $plan->priceForCycle($validated['cycle_facturation']);

            $paymentData = [
                'montant' => $montant,
                'date_paiement' => $validated['date_paiement'] ?? now()->toDateString(),
                'mode_paiement' => $validated['mode_paiement'] ?? 'Virement',
                'reference' => $validated['reference'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ];
        }

        $subscription = $service->subscribe(
            $ecole,
            $plan,
            $validated['cycle_facturation'],
            $paymentData,
            $validated['notes'] ?? null,
            $startsAt
        );

        return redirect()->route('admin.subscriptions.show', $subscription)
            ->with('success', "Abonnement créé avec succès pour « {$ecole->nom} ».");
    }

    public function show(Subscription $subscription)
    {
        Gate::authorize('abonnements.view');
        $subscription->load([
            'ecole' => fn ($q) => $q->withCount('etudiants'),
            'plan',
            'payments' => fn ($q) => $q->latest(),
        ]);

        $plans = Plan::where('is_active', true)->orderBy('ordre')->get();

        return view('admin.subscriptions.show', compact('subscription', 'plans'));
    }

    public function renew(Request $request, Subscription $subscription, SubscriptionService $service)
    {
        Gate::authorize('abonnements.manage');
        $validated = $request->validate([
            'cycle_facturation' => 'required|in:mensuel,trimestriel,annuel',
            'montant' => 'required|numeric|min:0',
            'date_paiement' => 'required|date',
            'mode_paiement' => 'required|string|max:50',
            'reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:1000',
        ]);

        $service->renew($subscription, $validated['cycle_facturation'], $validated);

        return back()->with('success', 'Abonnement renouvelé et paiement enregistré avec succès.');
    }

    public function changePlan(Request $request, Subscription $subscription, SubscriptionService $service)
    {
        Gate::authorize('abonnements.manage');
        $validated = $request->validate([
            'plan_id' => 'required|exists:plans,id',
            'cycle_facturation' => 'required|in:essai,mensuel,trimestriel,annuel',
            'montant' => 'nullable|numeric|min:0',
            'date_paiement' => 'nullable|date',
            'mode_paiement' => 'nullable|string|max:50',
            'reference' => 'nullable|string|max:100',
        ]);

        $newPlan = Plan::findOrFail($validated['plan_id']);

        $paymentData = null;
        if (!empty($validated['montant']) && (float) $validated['montant'] > 0) {
            $paymentData = [
                'montant' => (float) $validated['montant'],
                'date_paiement' => $validated['date_paiement'] ?? now()->toDateString(),
                'mode_paiement' => $validated['mode_paiement'] ?? 'Virement',
                'reference' => $validated['reference'] ?? null,
            ];
        }

        try {
            $service->changePlan($subscription, $newPlan, $validated['cycle_facturation'], $paymentData);
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Le plan a été modifié vers « {$newPlan->nom} ».");
    }

    public function extend(Request $request, Subscription $subscription, SubscriptionService $service)
    {
        Gate::authorize('abonnements.manage');
        $validated = $request->validate([
            'days' => 'required|integer|min:1|max:365',
            'notes' => 'nullable|string|max:1000',
        ]);

        $service->extend($subscription, (int) $validated['days'], $validated['notes'] ?? null);

        return back()->with('success', "Abonnement prolongé de {$validated['days']} jour(s).");
    }

    public function cancel(Subscription $subscription, SubscriptionService $service)
    {
        Gate::authorize('abonnements.cancel');
        $service->cancel($subscription);

        return back()->with('success', "L'abonnement a été annulé. L'accès de l'école est bloqué.");
    }

    public function receiptPdf(EcolePayment $ecolePayment)
    {
        Gate::authorize('ecole_payments.view');
        $ecolePayment->load(['ecole', 'subscription.plan']);
        $pdf = Pdf::loadView('admin.subscriptions.receipt_pdf', ['payment' => $ecolePayment]);

        $filename = ($ecolePayment->facture_numero ?: 'recu-' . $ecolePayment->id) . '.pdf';

        return $pdf->stream($filename);
    }
}
