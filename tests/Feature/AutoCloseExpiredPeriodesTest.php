<?php

namespace Tests\Feature;

use App\Models\Annee_scolaire;
use App\Models\Classe;
use App\Models\Ecole;
use App\Models\Enseignant;
use App\Models\Evaluation;
use App\Models\Matiere;
use App\Models\Periode;
use App\Models\Student;
use App\Models\User;
use App\Tenant\TenantManager;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AutoCloseExpiredPeriodesTest extends TestCase
{
    use RefreshDatabase;

    private function setupSchoolAdmin(): array
    {
        $ecole = Ecole::create([
            'nom' => 'École Test Périodes',
            'slug' => 'ecole-test-periodes-' . uniqid(),
            'is_active' => true,
        ]);

        TenantManager::setEcoleId($ecole->id);

        $role = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        foreach ([
            'dashboard.ecole.view',
            'periodes.view',
            'evaluations.view',
            'evaluations.create',
            'notes.view',
            'notes.create',
            'notes.update',
            'notes.validate',
        ] as $permName) {
            $perm = Permission::firstOrCreate(['name' => $permName, 'guard_name' => 'web']);
            if (!$role->hasPermissionTo($perm)) {
                $role->givePermissionTo($perm);
            }
        }

        $admin = User::factory()->create(['ecole_id' => $ecole->id]);
        $admin->assignRole($role);
        $this->actingAs($admin);

        return [$ecole, $admin];
    }

    public function test_artisan_command_closes_expired_periodes_across_all_schools(): void
    {
        $ecole1 = Ecole::create(['nom' => 'École 1', 'slug' => 'ecole-1-' . uniqid(), 'is_active' => true]);
        $ecole2 = Ecole::create(['nom' => 'École 2', 'slug' => 'ecole-2-' . uniqid(), 'is_active' => true]);

        $annee1 = Annee_scolaire::create([
            'annee' => '2025-2026',
            'date_debut' => '2025-09-01',
            'date_fin' => '2026-07-15',
            'status' => 'active',
            'ecole_id' => $ecole1->id,
        ]);

        $annee2 = Annee_scolaire::create([
            'annee' => '2025-2026',
            'date_debut' => '2025-09-01',
            'date_fin' => '2026-07-15',
            'status' => 'active',
            'ecole_id' => $ecole2->id,
        ]);

        // Contourner le hook saving via DB::table pour simuler des périodes ouvertes dont la date de fin est atteinte/dépassée
        $expiredYesterdayId = DB::table('periodes')->insertGetId([
            'nom' => 'Trimestre Expiré Hier',
            'type' => 'trimestre',
            'date_debut' => Carbon::today()->subMonths(2)->toDateString(),
            'date_fin' => Carbon::yesterday()->toDateString(),
            'annee_scolaire_id' => $annee1->id,
            'status' => 'ouvert',
            'ecole_id' => $ecole1->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $expiredTodayId = DB::table('periodes')->insertGetId([
            'nom' => 'Trimestre Fin Aujourd hui',
            'type' => 'trimestre',
            'date_debut' => Carbon::today()->subMonths(2)->toDateString(),
            'date_fin' => Carbon::today()->toDateString(),
            'annee_scolaire_id' => $annee2->id,
            'status' => 'ouvert',
            'ecole_id' => $ecole2->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $futurePeriodeId = DB::table('periodes')->insertGetId([
            'nom' => 'Trimestre Futur',
            'type' => 'trimestre',
            'date_debut' => Carbon::today()->subDays(10)->toDateString(),
            'date_fin' => Carbon::today()->addDays(20)->toDateString(),
            'annee_scolaire_id' => $annee1->id,
            'status' => 'ouvert',
            'ecole_id' => $ecole1->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->artisan('periodes:close-expired')
            ->assertExitCode(0);

        $this->assertDatabaseHas('periodes', ['id' => $expiredYesterdayId, 'status' => 'fermé']);
        $this->assertDatabaseHas('periodes', ['id' => $expiredTodayId, 'status' => 'fermé']);
        $this->assertDatabaseHas('periodes', ['id' => $futurePeriodeId, 'status' => 'ouvert']);
    }

    public function test_accessing_periodes_index_automatically_closes_expired_periodes(): void
    {
        [$ecole] = $this->setupSchoolAdmin();

        $annee = Annee_scolaire::create([
            'annee' => '2025-2026',
            'date_debut' => '2025-09-01',
            'date_fin' => '2026-07-15',
            'status' => 'active',
            'ecole_id' => $ecole->id,
        ]);

        $expiredId = DB::table('periodes')->insertGetId([
            'nom' => 'Trimestre 1',
            'type' => 'trimestre',
            'date_debut' => Carbon::today()->subMonths(3)->toDateString(),
            'date_fin' => Carbon::yesterday()->toDateString(),
            'annee_scolaire_id' => $annee->id,
            'status' => 'ouvert',
            'ecole_id' => $ecole->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->get(route('admin.periodes.index'));
        $response->assertOk();

        $this->assertDatabaseHas('periodes', [
            'id' => $expiredId,
            'status' => 'fermé',
        ]);
    }

    public function test_saving_hook_forces_closed_status_when_end_date_reached_or_past(): void
    {
        [$ecole] = $this->setupSchoolAdmin();

        $annee = Annee_scolaire::create([
            'annee' => '2025-2026',
            'date_debut' => '2025-09-01',
            'date_fin' => '2026-07-15',
            'status' => 'active',
            'ecole_id' => $ecole->id,
        ]);

        $periode = Periode::create([
            'nom' => 'Période Passée',
            'type' => 'trimestre',
            'date_debut' => Carbon::today()->subMonth()->toDateString(),
            'date_fin' => Carbon::today()->toDateString(),
            'annee_scolaire_id' => $annee->id,
            'status' => 'ouvert',
            'ecole_id' => $ecole->id,
        ]);

        $this->assertSame('fermé', $periode->status);
        $this->assertDatabaseHas('periodes', [
            'id' => $periode->id,
            'status' => 'fermé',
        ]);
    }

    public function test_evaluation_creation_and_note_operations_are_blocked_on_expired_periode(): void
    {
        [$ecole, $admin] = $this->setupSchoolAdmin();

        $classe = Classe::where('ecole_id', $ecole->id)->where('nom', '6ème')->firstOrFail();

        $matiere = Matiere::create([
            'nom' => 'Français',
            'code' => 'FR-01',
            'ecole_id' => $ecole->id,
        ]);

        $enseignant = Enseignant::create([
            'user_id' => $admin->id,
            'nom' => 'Prof',
            'prenom' => 'Test',
            'telephone' => '01020304',
            'email' => 'prof@ecole.test',
            'specialite' => 'Français',
            'statut' => 'actif',
            'ecole_id' => $ecole->id,
        ]);

        $annee = Annee_scolaire::create([
            'annee' => '2025-2026',
            'date_debut' => '2025-09-01',
            'date_fin' => '2026-07-15',
            'status' => 'active',
            'ecole_id' => $ecole->id,
        ]);

        // Période dont la date_fin est passée mais qui aurait encore status='ouvert' en base
        $expiredPeriodeId = DB::table('periodes')->insertGetId([
            'nom' => 'Trimestre Expiré',
            'type' => 'trimestre',
            'date_debut' => Carbon::today()->subMonths(2)->toDateString(),
            'date_fin' => Carbon::yesterday()->toDateString(),
            'annee_scolaire_id' => $annee->id,
            'status' => 'ouvert',
            'ecole_id' => $ecole->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 1. Tentative de création d'évaluation bloquée
        $createResponse = $this->post(route('admin.evaluations.store'), [
            'classe_id' => $classe->id,
            'matiere_id' => $matiere->id,
            'enseignant_id' => $enseignant->id,
            'periode_id' => $expiredPeriodeId,
            'libelle' => 'Devoir bloqué',
            'type' => 'Devoir',
            'date_evaluation' => Carbon::today()->toDateString(),
            'coefficient' => 1,
            'note_max' => 20,
            'statut' => 'brouillon',
        ]);

        $createResponse->assertSessionHas('error');
        $this->assertDatabaseMissing('evaluations', ['libelle' => 'Devoir bloqué']);
        $this->assertDatabaseHas('periodes', ['id' => $expiredPeriodeId, 'status' => 'fermé']);

        // 2. Tentative de saisie et validation de notes sur une évaluation liée à cette période fermée
        $evaluation = Evaluation::create([
            'classe_id' => $classe->id,
            'matiere_id' => $matiere->id,
            'enseignant_id' => $admin->id,
            'periode_id' => $expiredPeriodeId,
            'libelle' => 'Ancien Devoir',
            'type' => 'Devoir',
            'date_evaluation' => Carbon::today()->subDays(5)->toDateString(),
            'coefficient' => 1,
            'note_max' => 20,
            'statut' => 'brouillon',
            'ecole_id' => $ecole->id,
        ]);

        $student = Student::create([
            'matricule' => 'STD-PER-01',
            'nom' => 'Bamba',
            'prenom' => 'Ali',
            'sexe' => 'M',
            'ecole_id' => $ecole->id,
        ]);

        $noteStoreResponse = $this->post(route('admin.evaluations.notes.store', $evaluation->id), [
            'notes' => [$student->id => 15],
        ]);

        $noteStoreResponse->assertSessionHas('error');
        $this->assertDatabaseMissing('notes', ['evaluation_id' => $evaluation->id, 'student_id' => $student->id]);

        $validateResponse = $this->post(route('admin.evaluations.valider', $evaluation->id));
        $validateResponse->assertSessionHas('error');
        $this->assertDatabaseHas('evaluations', ['id' => $evaluation->id, 'statut' => 'brouillon']);
    }
}
