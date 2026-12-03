<?php

namespace App\Services;

use App\Models\Ecole;
use App\Models\EcolePayment;
use App\Models\Plan;
use App\Models\Subscription;
use App\Scopes\EcoleScope;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SubscriptionService
{
    public function calculateEndDate(Carbon $start, string $cycle, Plan $plan): Carbon
    {
        return match ($cycle) {
            'essai' => $start->copy()->addDays($plan->duree_essai_jours ?: 14),
            'mensuel' => $start->copy()->addMonth(),
            'trimestriel' => $start->copy()->addMonths(3),
            'annuel' => $start->copy()->addYear(),
            default => $start->copy()->addMonth(),
        };
    }

    public function generateInvoiceNumber(): string
    {
        $nextNumber = (int) (EcolePayment::max('id') ?? 0) + 1;

        do {
            $candidate = 'FAC-' . now()->format('Y') . '-' . str_pad((string) $nextNumber, 5, '0', STR_PAD_LEFT);
            $exists = EcolePayment::where('facture_numero', $candidate)->exists();
            $nextNumber++;
        } while ($exists);

        return $candidate;
    }

    public function subscribe(
        Ecole $ecole,
        Plan $plan,
        string $cycle,
        ?array $paymentData = null,
        ?string $notes = null,
        ?Carbon $startsAt = null
    ): Subscription {
        return DB::transaction(function () use ($ecole, $plan, $cycle, $paymentData, $notes, $startsAt) {
            Subscription::where('ecole_id', $ecole->id)
                ->whereIn('statut', [
                    Subscription::STATUS_TRIAL,
                    Subscription::STATUS_ACTIVE,
                    Subscription::STATUS_PAST_DUE,
                ])
                ->update([
                    'statut' => Subscription::STATUS_CANCELLED,
                    'cancelled_at' => now(),
                ]);

            $start = ($startsAt ?? now())->copy();
            $endsAt = $this->calculateEndDate($start, $cycle, $plan);
            $graceEndsAt = $endsAt->copy()->addDays(Subscription::GRACE_PERIOD_DAYS);
            $isTrial = ($cycle === 'essai');
            $montant = $isTrial
                ? 0
                : (float) ($paymentData['montant'] ?? $plan->priceForCycle($cycle));

            $subscription = Subscription::create([
                'ecole_id' => $ecole->id,
                'plan_id' => $plan->id,
                'statut' => $isTrial ? Subscription::STATUS_TRIAL : Subscription::STATUS_ACTIVE,
                'cycle_facturation' => $cycle,
                'montant' => $montant,
                'starts_at' => $start,
                'ends_at' => $endsAt,
                'trial_ends_at' => $isTrial ? $endsAt : null,
                'grace_ends_at' => $graceEndsAt,
                'notes' => $notes,
            ]);

            $ecole->update([
                'plan' => $plan->nom,
                'limite_etudiants' => $plan->limite_etudiants,
                'trial_ends_at' => $endsAt,
                'is_active' => true,
            ]);

            if (!$isTrial && $paymentData && (float) ($paymentData['montant'] ?? 0) > 0) {
                $this->recordPayment($subscription, $paymentData);
            }

            return $subscription;
        });
    }

    public function renew(Subscription $subscription, string $cycle, array $paymentData): Subscription
    {
        return DB::transaction(function () use ($subscription, $cycle, $paymentData) {
            $subscription->loadMissing(['plan', 'ecole']);

            $baseDate = ($subscription->ends_at && $subscription->ends_at->isFuture())
                ? $subscription->ends_at->copy()
                : now();

            $endsAt = $this->calculateEndDate($baseDate, $cycle, $subscription->plan);
            $graceEndsAt = $endsAt->copy()->addDays(Subscription::GRACE_PERIOD_DAYS);
            $montant = (float) ($paymentData['montant'] ?? $subscription->plan->priceForCycle($cycle));

            $subscription->update([
                'statut' => Subscription::STATUS_ACTIVE,
                'cycle_facturation' => $cycle,
                'montant' => $montant,
                'ends_at' => $endsAt,
                'grace_ends_at' => $graceEndsAt,
                'cancelled_at' => null,
                'notes' => $paymentData['notes'] ?? $subscription->notes,
            ]);

            $subscription->ecole->update([
                'plan' => $subscription->plan->nom,
                'limite_etudiants' => $subscription->plan->limite_etudiants,
                'trial_ends_at' => $endsAt,
                'is_active' => true,
            ]);

            if ($montant > 0) {
                $this->recordPayment($subscription, $paymentData);
            }

            return $subscription->fresh(['ecole', 'plan']);
        });
    }

    public function changePlan(
        Subscription $subscription,
        Plan $newPlan,
        string $cycle,
        ?array $paymentData = null
    ): Subscription {
        $subscription->loadMissing('ecole');
        $currentStudents = $subscription->ecole->etudiants()
            ->withoutGlobalScope(EcoleScope::class)
            ->count();

        if ($newPlan->limite_etudiants !== null && $currentStudents > $newPlan->limite_etudiants) {
            throw new \InvalidArgumentException(
                "Impossible de passer au plan {$newPlan->nom} : l'établissement compte actuellement {$currentStudents} élèves, ce qui dépasse la limite de {$newPlan->limite_etudiants} élèves."
            );
        }

        return DB::transaction(function () use ($subscription, $newPlan, $cycle, $paymentData) {
            $montant = (float) ($paymentData['montant'] ?? $newPlan->priceForCycle($cycle));
            $updates = [
                'plan_id' => $newPlan->id,
                'cycle_facturation' => $cycle,
                'montant' => $montant,
            ];

            if ($paymentData && (float) ($paymentData['montant'] ?? 0) > 0) {
                $baseDate = ($subscription->ends_at && $subscription->ends_at->isFuture())
                    ? $subscription->ends_at->copy()
                    : now();
                $endsAt = $this->calculateEndDate($baseDate, $cycle, $newPlan);
                $updates['ends_at'] = $endsAt;
                $updates['grace_ends_at'] = $endsAt->copy()->addDays(Subscription::GRACE_PERIOD_DAYS);
                $updates['statut'] = Subscription::STATUS_ACTIVE;
                $updates['cancelled_at'] = null;
            }

            $subscription->update($updates);

            $ecoleUpdates = [
                'plan' => $newPlan->nom,
                'limite_etudiants' => $newPlan->limite_etudiants,
            ];
            if (isset($updates['ends_at'])) {
                $ecoleUpdates['trial_ends_at'] = $updates['ends_at'];
                $ecoleUpdates['is_active'] = true;
            }
            $subscription->ecole->update($ecoleUpdates);

            if ($paymentData && (float) ($paymentData['montant'] ?? 0) > 0) {
                $this->recordPayment($subscription, $paymentData);
            }

            return $subscription->fresh(['ecole', 'plan']);
        });
    }

    public function extend(Subscription $subscription, int $days, ?string $notes = null): Subscription
    {
        return DB::transaction(function () use ($subscription, $days, $notes) {
            $subscription->loadMissing('ecole');
            $baseDate = ($subscription->ends_at && $subscription->ends_at->isFuture())
                ? $subscription->ends_at->copy()
                : now();

            $endsAt = $baseDate->addDays($days);
            $graceEndsAt = $endsAt->copy()->addDays(Subscription::GRACE_PERIOD_DAYS);

            $newStatut = ($subscription->cycle_facturation === 'essai')
                ? Subscription::STATUS_TRIAL
                : Subscription::STATUS_ACTIVE;

            $subscription->update([
                'statut' => $newStatut,
                'ends_at' => $endsAt,
                'grace_ends_at' => $graceEndsAt,
                'trial_ends_at' => $newStatut === Subscription::STATUS_TRIAL ? $endsAt : $subscription->trial_ends_at,
                'cancelled_at' => null,
                'notes' => $notes ?: $subscription->notes,
            ]);

            $subscription->ecole->update([
                'trial_ends_at' => $endsAt,
                'is_active' => true,
            ]);

            return $subscription->fresh(['ecole', 'plan']);
        });
    }

    public function cancel(Subscription $subscription): Subscription
    {
        $subscription->update([
            'statut' => Subscription::STATUS_CANCELLED,
            'cancelled_at' => now(),
        ]);

        return $subscription->fresh(['ecole', 'plan']);
    }

    public function checkExpirations(): array
    {
        $now = now();

        $movedToGrace = Subscription::whereIn('statut', [Subscription::STATUS_ACTIVE, Subscription::STATUS_TRIAL])
            ->where('ends_at', '<', $now)
            ->where('grace_ends_at', '>=', $now)
            ->update(['statut' => Subscription::STATUS_PAST_DUE]);

        $expired = Subscription::whereIn('statut', [
                Subscription::STATUS_ACTIVE,
                Subscription::STATUS_TRIAL,
                Subscription::STATUS_PAST_DUE,
            ])
            ->where(function ($query) use ($now) {
                $query->where('grace_ends_at', '<', $now)
                    ->orWhere(function ($sub) use ($now) {
                        $sub->whereNull('grace_ends_at')->where('ends_at', '<', $now);
                    });
            })
            ->update(['statut' => Subscription::STATUS_EXPIRED]);

        return [
            'past_due' => $movedToGrace,
            'expired' => $expired,
        ];
    }

    public function canAddStudent(Ecole $ecole): bool
    {
        $limit = $ecole->effectiveStudentLimit();
        if ($limit === null) {
            return true;
        }

        $currentCount = $ecole->etudiants()
            ->withoutGlobalScope(EcoleScope::class)
            ->count();

        return $currentCount < $limit;
    }

    protected function recordPayment(Subscription $subscription, array $paymentData): EcolePayment
    {
        return EcolePayment::create([
            'ecole_id' => $subscription->ecole_id,
            'subscription_id' => $subscription->id,
            'montant' => $paymentData['montant'],
            'date_paiement' => $paymentData['date_paiement'] ?? now()->toDateString(),
            'mode_paiement' => $paymentData['mode_paiement'] ?? 'Virement',
            'statut' => 'valide',
            'reference' => $paymentData['reference'] ?? null,
            'facture_numero' => $this->generateInvoiceNumber(),
            'notes' => $paymentData['notes'] ?? null,
        ]);
    }
}
