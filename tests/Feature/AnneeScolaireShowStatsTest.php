<?php

namespace Tests\Feature;

use App\Models\Annee_scolaire;
use App\Models\Classe;
use App\Models\Ecole;
use App\Models\Evaluation;
use App\Models\Facture;
use App\Models\Inscription;
use App\Models\Matiere;
use App\Models\Note;
use App\Models\Payment;
use App\Models\Periode;
use App\Models\Presence;
use App\Models\Student;
use App\Models\User;
use App\Tenant\TenantManager;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AnneeScolaireShowStatsTest extends TestCase
{
    use RefreshDatabase;

    public function test_annee_show_displays_complete_year_statistics(): void
    {
        $ecole = Ecole::create([
            'nom' => 'Collège Test Stats',
            'slug' => 'college-test-stats',
            'is_active' => true,
        ]);

        TenantManager::setEcoleId($ecole->id);

        $role = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $perm = Permission::firstOrCreate(['name' => 'annees.view', 'guard_name' => 'web']);
        $role->givePermissionTo($perm);
        $admin = User::factory()->create(['ecole_id' => $ecole->id]);
        $admin->assignRole($role);
        $this->actingAs($admin);

        $classe = Classe::where('ecole_id', $ecole->id)->where('nom', '6ème')->firstOrFail();

        $annee = Annee_scolaire::create([
            'annee' => '2025-2026',
            'date_debut' => '2025-09-01',
            'date_fin' => '2026-06-30',
            'status' => 'active',
            'ecole_id' => $ecole->id,
        ]);

        $studentM = Student::create([
            'matricule' => 'STD-001',
            'nom' => 'Kone',
            'prenom' => 'Moussa',
            'sexe' => 'M',
            'ecole_id' => $ecole->id,
        ]);

        $studentF = Student::create([
            'matricule' => 'STD-002',
            'nom' => 'Traore',
            'prenom' => 'Awa',
            'sexe' => 'F',
            'ecole_id' => $ecole->id,
        ]);

        $insc1 = Inscription::create([
            'student_id' => $studentM->id,
            'annee_scolaire_id' => $annee->id,
            'cycle_id' => $classe->niveau->cycle_id,
            'niveau_id' => $classe->niveau_id,
            'classe_id' => $classe->id,
            'status' => 'inscrite',
            'ecole_id' => $ecole->id,
        ]);

        Inscription::create([
            'student_id' => $studentF->id,
            'annee_scolaire_id' => $annee->id,
            'cycle_id' => $classe->niveau->cycle_id,
            'niveau_id' => $classe->niveau_id,
            'classe_id' => $classe->id,
            'status' => 'inscrite',
            'ecole_id' => $ecole->id,
        ]);

        $facture = Facture::create([
            'inscription_id' => $insc1->id,
            'montant_total' => 100000,
            'reste' => 25000,
            'statut' => 'non soldé',
            'ecole_id' => $ecole->id,
        ]);

        Payment::create([
            'facture_id' => $facture->id,
            'montant' => 75000,
            'date_paiement' => '2025-10-10',
            'mode_paiement' => 'espèces',
            'ecole_id' => $ecole->id,
        ]);

        $periode = Periode::create([
            'nom' => '1er Trimestre',
            'type' => 'trimestre',
            'date_debut' => '2025-09-01',
            'date_fin' => '2025-12-15',
            'annee_scolaire_id' => $annee->id,
            'status' => 'ouvert',
            'ecole_id' => $ecole->id,
        ]);

        $matiere = Matiere::create([
            'nom' => 'Mathématiques',
            'code' => 'MATH-01',
            'ecole_id' => $ecole->id,
        ]);

        $evaluation = Evaluation::create([
            'classe_id' => $classe->id,
            'matiere_id' => $matiere->id,
            'enseignant_id' => $admin->id,
            'periode_id' => $periode->id,
            'libelle' => 'Devoir 1',
            'type' => 'Devoir',
            'date_evaluation' => '2025-10-15',
            'coefficient' => 2,
            'note_max' => 20,
            'statut' => 'validee',
            'ecole_id' => $ecole->id,
        ]);

        Note::create([
            'evaluation_id' => $evaluation->id,
            'student_id' => $studentM->id,
            'note' => 16,
            'ecole_id' => $ecole->id,
        ]);

        Note::create([
            'evaluation_id' => $evaluation->id,
            'student_id' => $studentF->id,
            'note' => 12,
            'ecole_id' => $ecole->id,
        ]);

        foreach (['present', 'present', 'present', 'absent'] as $i => $statut) {
            Presence::create([
                'student_id' => $studentM->id,
                'classe_id' => $classe->id,
                'date' => '2025-10-0' . ($i + 1),
                'statut' => $statut,
                'ecole_id' => $ecole->id,
            ]);
        }

        $response = $this->get(route('admin.annee.show', $annee->id));

        $response->assertOk();
        $response->assertViewHas('totalEleves', 2);
        $response->assertViewHas('garcons', 1);
        $response->assertViewHas('filles', 1);
        $response->assertViewHas('montantFacture', 100000.0);
        $response->assertViewHas('montantEncaisse', 75000.0);
        $response->assertViewHas('montantReste', 25000.0);
        $response->assertViewHas('tauxRecouvrement', 75.0);
        $response->assertViewHas('moyenneGenerale', 14.0);
        $response->assertViewHas('tauxReussite', 100.0);
        $response->assertViewHas('totalPresences', 4);
        $response->assertViewHas('presents', 3);
        $response->assertViewHas('absents', 1);
        $response->assertViewHas('tauxPresence', 75.0);

        $response->assertSee('Année scolaire 2025-2026');
        $response->assertSee('75 000');
        $response->assertSee('14,00');
        $response->assertSee('75%');
        $response->assertSee('1er Trimestre');
        $response->assertSee('6ème');
    }
}
