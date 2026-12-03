<?php

namespace Tests\Feature;

use App\Models\Ecole;
use App\Models\EcolePayment;
use App\Models\Plan;
use App\Models\Student;
use App\Models\Subscription;
use App\Services\SubscriptionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriptionServiceTest extends TestCase
{
    use RefreshDatabase;

    private function createSchool(string $name = 'École Test'): Ecole
    {
        return Ecole::create([
            'nom' => $name,
            'slug' => \Illuminate\Support\Str::slug($name) . '-' . uniqid(),
            'is_active' => true,
        ]);
    }

    private function createPlan(array $overrides = []): Plan
    {
        return Plan::create(array_merge([
            'nom' => 'Standard',
            'slug' => 'standard-' . uniqid(),
            'prix_mensuel' => 50000,
            'prix_trimestriel' => 140000,
            'prix_annuel' => 500000,
            'duree_essai_jours' => 14,
            'limite_etudiants' => 2,
            'is_active' => true,
        ], $overrides));
    }

    public function test_subscribe_sets_grace_period_of_10_days_and_syncs_ecole(): void
    {
        $service = app(SubscriptionService::class);
        $ecole = $this->createSchool();
        $plan = $this->createPlan();
        $start = now()->startOfDay();

        $subscription = $service->subscribe($ecole, $plan, 'mensuel', [
            'montant' => 50000,
            'mode_paiement' => 'Virement',
            'reference' => 'VIR-001',
        ], null, $start);

        $this->assertEquals(Subscription::STATUS_ACTIVE, $subscription->statut);
        $this->assertTrue($subscription->ends_at->equalTo($start->copy()->addMonth()));
        $this->assertTrue($subscription->grace_ends_at->equalTo($start->copy()->addMonth()->addDays(10)));

        $ecole->refresh();
        $this->assertEquals('Standard', $ecole->plan);
        $this->assertEquals(2, $ecole->limite_etudiants);
        $this->assertEquals(1, EcolePayment::where('subscription_id', $subscription->id)->count());
    }

    public function test_grace_period_allows_access_for_10_days_then_blocks(): void
    {
        $ecole = $this->createSchool();
        $plan = $this->createPlan();

        // Dans la période de grâce (expiré depuis 5 jours, grâce encore 5 jours)
        $inGrace = Subscription::create([
            'ecole_id' => $ecole->id,
            'plan_id' => $plan->id,
            'statut' => Subscription::STATUS_ACTIVE,
            'cycle_facturation' => 'mensuel',
            'montant' => 50000,
            'starts_at' => now()->subDays(35),
            'ends_at' => now()->subDays(5),
            'grace_ends_at' => now()->addDays(5),
        ]);

        $this->assertTrue($inGrace->isInGracePeriod());
        $this->assertFalse($inGrace->isBlocked());

        // Grâce dépassée (expiré depuis 11 jours)
        $inGrace->update([
            'ends_at' => now()->subDays(11),
            'grace_ends_at' => now()->subDay(),
        ]);

        $this->assertFalse($inGrace->isInGracePeriod());
        $this->assertTrue($inGrace->isBlocked());
    }

    public function test_can_add_student_respects_plan_limit(): void
    {
        $service = app(SubscriptionService::class);
        $ecole = $this->createSchool();
        $plan = $this->createPlan(['limite_etudiants' => 1]);

        $service->subscribe($ecole, $plan, 'essai');
        $this->assertTrue($service->canAddStudent($ecole->fresh()));

        Student::create([
            'nom' => 'Koné',
            'prenom' => 'Awa',
            'sexe' => 'F',
            'date_naissance' => '2012-05-10',
            'ecole_id' => $ecole->id,
        ]);

        $this->assertFalse($service->canAddStudent($ecole->fresh()));
    }

    public function test_check_expirations_transitions_past_due_and_expired(): void
    {
        $service = app(SubscriptionService::class);
        $ecole1 = $this->createSchool('Ecole Grâce');
        $ecole2 = $this->createSchool('Ecole Expirée');
        $plan = $this->createPlan();

        $sub1 = Subscription::create([
            'ecole_id' => $ecole1->id,
            'plan_id' => $plan->id,
            'statut' => Subscription::STATUS_ACTIVE,
            'cycle_facturation' => 'mensuel',
            'montant' => 50000,
            'starts_at' => now()->subDays(35),
            'ends_at' => now()->subDays(3),
            'grace_ends_at' => now()->addDays(7),
        ]);

        $sub2 = Subscription::create([
            'ecole_id' => $ecole2->id,
            'plan_id' => $plan->id,
            'statut' => Subscription::STATUS_PAST_DUE,
            'cycle_facturation' => 'mensuel',
            'montant' => 50000,
            'starts_at' => now()->subDays(45),
            'ends_at' => now()->subDays(12),
            'grace_ends_at' => now()->subDays(2),
        ]);

        $result = $service->checkExpirations();

        $this->assertEquals(1, $result['past_due']);
        $this->assertEquals(1, $result['expired']);
        $this->assertEquals(Subscription::STATUS_PAST_DUE, $sub1->fresh()->statut);
        $this->assertEquals(Subscription::STATUS_EXPIRED, $sub2->fresh()->statut);
    }
}
