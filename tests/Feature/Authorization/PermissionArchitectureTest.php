<?php

namespace Tests\Feature\Authorization;

use App\Models\Annee_scolaire;
use App\Models\Classe;
use App\Models\Ecole;
use App\Models\Enseignant;
use App\Models\Evaluation;
use App\Models\Facture;
use App\Models\Frais_Scolaire;
use App\Models\Inscription;
use App\Models\Matiere;
use App\Models\Parents;
use App\Models\Periode;
use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use App\Support\PermissionRegistry;
use App\Tenant\TenantManager;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class PermissionArchitectureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        Role::firstOrCreate(
            ['name' => 'Super Admin', 'guard_name' => 'web'],
            ['is_protected' => true, 'scope' => 'platform']
        );
        PermissionRegistry::syncAll(true);
    }

    private function createSchool(string $name = 'École Test'): Ecole
    {
        return Ecole::create([
            'nom' => $name,
            'slug' => str($name)->slug() . '-' . uniqid(),
            'is_active' => true,
        ]);
    }

    public function test_user_without_any_permission_is_denied_across_routes_and_ajax(): void
    {
        $ecole = $this->createSchool('École Zéro Droit');
        $user = User::factory()->create(['ecole_id' => $ecole->id]);

        $this->actingAs($user);

        $this->get(route('dashboard'))->assertForbidden();
        $this->get(route('admin.classe.index'))->assertForbidden();
        $this->get(route('admin.etudiant.index'))->assertForbidden();
        $this->get(route('admin.evaluations.index'))->assertForbidden();
        $this->get(route('admin.factures.index'))->assertForbidden();
        $this->get(route('parametres_scolaires'))->assertForbidden();
        $this->get(route('admin.annee.index'))->assertForbidden();
        $this->get(route('admin.emploi_du_temps.get_teachers'))->assertForbidden();
        $this->get(route('admin.presences.get_lessons', ['classe_id' => 1]))->assertForbidden();
        $this->get(route('admin.role.index'))->assertForbidden();
    }

    public function test_multi_role_user_gets_union_of_permissions_menus_and_preserves_roles_on_update(): void
    {
        $ecole = $this->createSchool('École Multi-Rôles');

        $rolePedago = Role::create(['name' => 'Coordinateur Péda', 'guard_name' => 'web', 'scope' => 'school']);
        $rolePedago->syncPermissions(['dashboard.ecole.view', 'etudiants.view', 'evaluations.view']);

        $roleFinance = Role::create(['name' => 'Gestionnaire Caisse', 'guard_name' => 'web', 'scope' => 'school']);
        $roleFinance->syncPermissions(['factures.view', 'paiements.create']);

        $multiUser = User::factory()->create(['ecole_id' => $ecole->id]);
        $multiUser->syncRoles([$rolePedago, $roleFinance]);

        // Union des menus dans la sidebar
        $dashboardResponse = $this->actingAs($multiUser)->get(route('dashboard'));
        $dashboardResponse->assertOk();
        $dashboardResponse->assertSee('Gestion des élèves');
        $dashboardResponse->assertSee('Évaluations');
        $dashboardResponse->assertSee('Factures &amp; Paiements', false);

        // Accès aux modules des deux rôles
        $this->actingAs($multiUser)->get(route('admin.etudiant.index'))->assertOk();
        $this->actingAs($multiUser)->get(route('admin.factures.index'))->assertOk();

        // Mise à jour via UserController avec role_ids[] préserve les deux rôles
        $adminRole = Role::create(['name' => 'Chef Équipe', 'guard_name' => 'web', 'scope' => 'school']);
        $adminRole->syncPermissions([
            'dashboard.ecole.view',
            'utilisateurs.view', 'utilisateurs.create', 'utilisateurs.update',
            'etudiants.view', 'evaluations.view', 'factures.view', 'paiements.create',
        ]);
        $actor = User::factory()->create(['ecole_id' => $ecole->id]);
        $actor->assignRole($adminRole);

        $updateResponse = $this->actingAs($actor)->put(route('admin.user.update', $multiUser->id), [
            'name' => 'Multi Updated',
            'email' => $multiUser->email,
            'role_ids' => [$rolePedago->id, $roleFinance->id],
        ]);
        $updateResponse->assertRedirect(route('admin.user.index'));

        $multiUser->refresh();
        $this->assertCount(2, $multiUser->roles);
        $this->assertTrue($multiUser->hasPermissionTo('etudiants.view'));
        $this->assertTrue($multiUser->hasPermissionTo('paiements.create'));
    }

    public function test_user_with_direct_permissions_works_without_any_role(): void
    {
        $ecole = $this->createSchool('École Direct Perm');
        $user = User::factory()->create(['ecole_id' => $ecole->id]);
        $user->givePermissionTo('classes.view');

        $this->actingAs($user)->get(route('admin.classe.index'))->assertOk();
        $this->actingAs($user)->post(route('admin.classe.store'), [
            'nom' => 'Interdite',
            'niveau_id' => 1,
        ])->assertForbidden();
    }

    public function test_role_permission_revocation_takes_effect_immediately_in_session(): void
    {
        $ecole = $this->createSchool('École Live Cache');
        $role = Role::create(['name' => 'Rôle Dynamique', 'guard_name' => 'web', 'scope' => 'school']);
        $role->syncPermissions(['classes.view']);

        $user = User::factory()->create(['ecole_id' => $ecole->id]);
        $user->assignRole($role);

        $this->actingAs($user)->get(route('admin.classe.index'))->assertOk();

        // Retrait de la permission pendant la session active
        $role->syncPermissions([]);

        $this->actingAs($user)->get(route('admin.classe.index'))->assertForbidden();
    }

    public function test_renaming_roles_preserves_login_middleware_dashboards_and_workflows(): void
    {
        $superAdminRole = Role::where('name', 'Super Admin')->firstOrFail();
        $superAdmin = User::factory()->create(['ecole_id' => null]);
        $superAdmin->assignRole($superAdminRole);

        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $adminRole->givePermissionTo(PermissionRegistry::defaultRolePermissions()['admin']);
        $adminRole->update(['name' => 'Directeur Général']);

        $teacherRole = Role::firstOrCreate(['name' => 'enseignant', 'guard_name' => 'web']);
        $teacherRole->givePermissionTo(PermissionRegistry::defaultRolePermissions()['enseignant']);
        $teacherRole->update(['name' => 'Professeur Principal']);

        $parentRole = Role::firstOrCreate(['name' => 'parent', 'guard_name' => 'web']);
        $parentRole->givePermissionTo(PermissionRegistry::defaultRolePermissions()['parent']);
        $parentRole->update(['name' => 'Tuteur Légal']);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $ecole = $this->createSchool('École Renommée');
        $director = User::factory()->create([
            'ecole_id' => $ecole->id,
            'password' => bcrypt('Secret1234!'),
        ]);
        $director->assignRole($adminRole);

        // Login + Dashboard fonctionnels malgré le renommage du rôle admin
        $login = $this->post(route('login'), [
            'identity' => $director->email,
            'password' => 'Secret1234!',
        ]);
        $login->assertRedirect(route('dashboard'));
        $this->actingAs($director)->get(route('dashboard'))->assertOk()->assertSee('Gestion des élèves');

        // Workflow création école + admin via RoleResolver
        $createSchoolResp = $this->actingAs($superAdmin)->post(route('admin.ecole.store'), [
            'nom' => 'Lycée Avenir',
            'is_active' => '1',
            'create_admin' => '1',
            'admin_name' => 'Nouveau Directeur',
            'admin_email' => 'dir@avenir.edu',
            'admin_password' => 'Secret1234!',
            'admin_password_confirmation' => 'Secret1234!',
        ]);
        $createSchoolResp->assertRedirect(route('admin.ecole.index'));
        $newDir = User::where('email', 'dir@avenir.edu')->firstOrFail();
        $this->assertTrue($newDir->hasRole('Directeur Général'));

        // Workflow création enseignant via RoleResolver
        TenantManager::setEcoleId($ecole->id);
        $teacherResp = $this->actingAs($director)->post(route('admin.enseignant.store'), [
            'nom' => 'Kouame',
            'prenom' => 'Paul',
            'telephone' => '0102030405',
            'email' => 'paul.kouame@ecole.edu',
            'specialite' => 'Maths',
        ]);
        $teacherResp->assertRedirect(route('admin.enseignant.index'));
        $teacherUser = User::where('email', 'paul.kouame@ecole.edu')->firstOrFail();
        $this->assertTrue($teacherUser->hasRole('Professeur Principal'));

        // Parent avec rôle renommé redirigé vers portail parent
        $parentModel = Parents::create([
            'nom' => 'Diallo',
            'prenom' => 'Fatou',
            'email' => 'fatou@parent.edu',
            'telephone' => '0707070707',
            'adresse' => 'Abidjan',
            'ecole_id' => $ecole->id,
        ]);
        $parentUser = User::factory()->create([
            'ecole_id' => $ecole->id,
            'password' => bcrypt('Secret1234!'),
        ]);
        $parentUser->assignRole($parentRole);
        $parentModel->update(['user_id' => $parentUser->id]);

        $this->actingAs($parentUser)->get(route('dashboard'))->assertRedirect(route('parent.dashboard'));
    }

    public function test_role_deletion_respects_protection_and_usage_constraints(): void
    {
        $superAdminRole = Role::where('name', 'Super Admin')->firstOrFail();
        $superAdmin = User::factory()->create(['ecole_id' => null]);
        $superAdmin->assignRole($superAdminRole);

        // Protégé : suppression bloquée
        $this->actingAs($superAdmin)
            ->delete(route('admin.role.destroy', $superAdminRole->id))
            ->assertRedirect(route('admin.role.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('roles', ['id' => $superAdminRole->id]);

        // Rôle utilisé : suppression bloquée
        $usedRole = Role::create(['name' => 'Rôle Plateforme Utilisé', 'guard_name' => 'web', 'scope' => 'platform', 'ecole_id' => null]);
        $user = User::factory()->create();
        $user->assignRole($usedRole);

        $this->actingAs($superAdmin)
            ->delete(route('admin.role.destroy', $usedRole->id))
            ->assertRedirect(route('admin.role.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('roles', ['id' => $usedRole->id]);

        // Rôle inutilisé non protégé : suppression autorisée
        $emptyRole = Role::create(['name' => 'Rôle Plateforme Jetable', 'guard_name' => 'web', 'scope' => 'platform', 'ecole_id' => null]);
        $this->actingAs($superAdmin)
            ->delete(route('admin.role.destroy', $emptyRole->id))
            ->assertRedirect(route('admin.role.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('roles', ['id' => $emptyRole->id]);
    }

    public function test_ajax_endpoints_require_dedicated_permissions(): void
    {
        $ecole = $this->createSchool('École AJAX');
        $user = User::factory()->create(['ecole_id' => $ecole->id]);

        $this->actingAs($user)->get(route('admin.emploi_du_temps.get_teachers'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.presences.get_lessons', ['classe_id' => 1]))->assertForbidden();

        $user->givePermissionTo(['emplois_du_temps.view', 'presences.view']);

        $this->actingAs($user)->get(route('admin.emploi_du_temps.get_teachers'))->assertOk();
        $this->actingAs($user)->get(route('admin.presences.get_lessons', ['classe_id' => 1]))->assertOk();
    }

    public function test_cross_tenant_ecole_settings_idor_is_blocked(): void
    {
        $ecoleA = $this->createSchool('École A');
        $ecoleB = $this->createSchool('École B');

        $adminA = User::factory()->create(['ecole_id' => $ecoleA->id]);
        $adminA->givePermissionTo('parametres_ecole.update');

        // Tentative IDOR sur École B -> 403
        $this->actingAs($adminA)
            ->put(route('admin.ecole.update_settings', $ecoleB), [
                'email' => 'hacked@ecoleb.com',
            ])
            ->assertForbidden();

        $ecoleB->refresh();
        $this->assertNotSame('hacked@ecoleb.com', $ecoleB->email);

        // Mise à jour légitime de sa propre école -> autorisée
        $this->actingAs($adminA)
            ->put(route('admin.ecole.update_settings', $ecoleA), [
                'telephone' => '+225 07 00 00 00',
            ])
            ->assertRedirect();

        $ecoleA->refresh();
        $this->assertSame('+225 07 00 00 00', $ecoleA->telephone);
    }

    public function test_read_permissions_do_not_grant_write_delete_or_credentials_access(): void
    {
        $ecole = $this->createSchool('École Lecture Seule');
        TenantManager::setEcoleId($ecole->id);

        $reader = User::factory()->create(['ecole_id' => $ecole->id]);
        $reader->givePermissionTo(['classes.view', 'etudiants.view', 'evaluations.view', 'factures.view']);

        $annee = Annee_scolaire::create([
            'annee' => '2025-2026',
            'date_debut' => '2025-09-01',
            'date_fin' => '2026-06-30',
            'status' => 'actif',
            'ecole_id' => $ecole->id,
        ]);
        $classe = Classe::where('ecole_id', $ecole->id)->firstOrFail();
        $frais = Frais_Scolaire::create([
            'niveau_id' => $classe->niveau_id,
            'annee_scolaire_id' => $annee->id,
            'frais_inscription' => 10000,
            'frais_Scolarité' => 50000,
            'ecole_id' => $ecole->id,
        ]);

        // Lecture autorisée
        $this->actingAs($reader)->get(route('admin.classe.index'))->assertOk();
        $this->actingAs($reader)->get(route('admin.etudiant.index'))->assertOk();
        $this->actingAs($reader)->get(route('admin.evaluations.index'))->assertOk();
        $this->actingAs($reader)->get(route('admin.factures.index'))->assertOk();

        // Écriture / suppression / données sensibles interdites
        $this->actingAs($reader)->post(route('admin.classe.store'), [
            'nom' => 'Classe Non Autorisée',
            'niveau_id' => $classe->niveau_id,
        ])->assertForbidden();

        $this->actingAs($reader)->get(route('admin.etudiant.credentials', ['id' => 1]))->assertForbidden();
        $this->actingAs($reader)->post(route('admin.evaluations.store'), [])->assertForbidden();
        $this->actingAs($reader)->post(route('admin.payments.store'), [])->assertForbidden();
        $this->actingAs($reader)->delete(route('frais_scolaires.destroy', $frais->id))->assertForbidden();
    }

    public function test_school_admin_cannot_escalate_privileges_by_assigning_higher_role(): void
    {
        $ecole = $this->createSchool('École Anti-Escalade');

        $subAdminRole = Role::create(['name' => 'Sous-Admin', 'guard_name' => 'web', 'scope' => 'school']);
        $subAdminRole->syncPermissions(['utilisateurs.view', 'utilisateurs.create', 'utilisateurs.update']);

        $higherRole = Role::create(['name' => 'Directeur Financier', 'guard_name' => 'web', 'scope' => 'school']);
        $higherRole->syncPermissions(['utilisateurs.view', 'paiements.delete', 'factures.manage']);

        $actor = User::factory()->create(['ecole_id' => $ecole->id]);
        $actor->assignRole($subAdminRole);

        // Ne peut assigner ni un rôle plateforme ni un rôle ayant des permissions que l'acteur n'a pas
        $this->actingAs($actor)->post(route('admin.user.store'), [
            'name' => 'Escalated User',
            'email' => 'escalated@ecole.edu',
            'password' => 'Secret1234!',
            'password_confirmation' => 'Secret1234!',
            'role_ids' => [$higherRole->id],
        ])->assertSessionHasErrors('role_ids.0');

        $this->assertNull(User::where('email', 'escalated@ecole.edu')->first());
    }

    public function test_spatie_role_and_permission_changes_are_recorded_in_audit_logs(): void
    {
        $ecole = $this->createSchool('École Audit');
        $actor = User::factory()->create(['ecole_id' => null]);
        $actor->givePermissionTo(['plateforme.access', 'roles.assign_permissions']);

        $targetRole = Role::create(['name' => 'Support Plateforme', 'guard_name' => 'web', 'scope' => 'platform', 'ecole_id' => null]);
        $targetUser = User::factory()->create(['ecole_id' => null]);

        $this->actingAs($actor)->post(route('admin.role.update_permissions', $targetRole->id), [
            'permissions' => ['ecoles.view', 'audit_logs.view'],
        ])->assertRedirect(route('admin.role.index'));

        $targetUser->assignRole($targetRole);

        $this->assertDatabaseHas('audit_logs', ['action' => 'permission.attached']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'role.attached']);
    }

    public function test_super_admin_can_only_manage_platform_and_cannot_access_school_operations(): void
    {
        $ecole = $this->createSchool('École Isolée');
        $superAdminRole = Role::where('name', 'Super Admin')->firstOrFail();
        $superAdmin = User::factory()->create(['ecole_id' => null]);
        $superAdmin->assignRole($superAdminRole);

        $this->actingAs($superAdmin);

        // 1. Accès autorisé uniquement aux écrans plateforme + menu strictement plateforme
        $dashboard = $this->get(route('dashboard'));
        $dashboard->assertOk();
        $dashboard->assertSee('Espace Plateforme');
        $dashboard->assertSee('Comptes directeurs');
        $dashboard->assertSee('Rôles plateforme');
        $dashboard->assertDontSee(route('school.role.index'));
        $dashboard->assertDontSee('Gestion des élèves');
        $dashboard->assertDontSee('Mon Espace Parent');
        $dashboard->assertDontSee('Pédagogie');
        $dashboard->assertDontSee('Paramètres scolaires');
        $dashboard->assertDontSee('Mon abonnement');

        $this->get(route('admin.ecole.index'))->assertOk();
        $this->get(route('admin.user.index'))->assertOk();
        $this->get(route('admin.role.index'))->assertOk();
        $this->get(route('admin.subscriptions.index'))->assertOk();
        $this->get(route('admin.plans.index'))->assertOk();
        $this->get(route('admin.ecole_payments.index'))->assertOk();
        $this->get(route('admin.audit_logs.index'))->assertOk();

        // 2. Accès refusé (403) aux modules métier d'établissement, gestion des rôles d'école et portail parent
        $this->get(route('school.role.index'))->assertForbidden();
        $this->get(route('admin.etudiant.index'))->assertForbidden();
        $this->get(route('admin.classe.index'))->assertForbidden();
        $this->get(route('admin.enseignant.index'))->assertForbidden();
        $this->get(route('admin.parent.index'))->assertForbidden();
        $this->get(route('admin.emploi_du_temps.index'))->assertForbidden();
        $this->get(route('admin.presences.index'))->assertForbidden();
        $this->get(route('admin.evaluations.index'))->assertForbidden();
        $this->get(route('admin.bulletins.index'))->assertForbidden();
        $this->get(route('admin.factures.index'))->assertForbidden();
        $this->get(route('frais_scolaires.index'))->assertForbidden();
        $this->get(route('admin.annee.index'))->assertForbidden();
        $this->get(route('parametres_scolaires'))->assertForbidden();
        $this->get(route('school.subscription.index'))->assertForbidden();
        $this->get(route('parent.dashboard'))->assertForbidden();
    }

    public function test_platform_and_school_role_management_are_strictly_separated_and_tenant_isolated(): void
    {
        $ecoleA = $this->createSchool('École Alpha');
        $ecoleB = $this->createSchool('École Beta');

        $superAdminRole = Role::where('name', 'Super Admin')->firstOrFail();
        $superAdmin = User::factory()->create(['ecole_id' => null]);
        $superAdmin->assignRole($superAdminRole);

        // Rôles d'école propres à Alpha et Beta
        $roleAdminA = Role::create(['name' => 'admin', 'guard_name' => 'web', 'scope' => 'school', 'ecole_id' => $ecoleA->id]);
        $roleAdminA->syncPermissions(PermissionRegistry::defaultRolePermissions()['admin']);
        $adminA = User::factory()->create(['ecole_id' => $ecoleA->id]);
        $adminA->assignRole($roleAdminA);

        $roleAdminB = Role::create(['name' => 'admin', 'guard_name' => 'web', 'scope' => 'school', 'ecole_id' => $ecoleB->id]);
        $roleAdminB->syncPermissions(PermissionRegistry::defaultRolePermissions()['admin']);
        $adminB = User::factory()->create(['ecole_id' => $ecoleB->id]);
        $adminB->assignRole($roleAdminB);

        // 1. Admin École A gère uniquement ses propres rôles et uniquement les permissions d'établissement
        $this->actingAs($adminA)->get(route('admin.role.index'))->assertForbidden();

        $schoolRoleList = $this->actingAs($adminA)->get(route('school.role.index'));
        $schoolRoleList->assertOk();
        $schoolRoleList->assertSee('École Alpha');
        $schoolRoleList->assertDontSee('Super Admin');

        // Création d'un rôle "Surveillant" dans École A
        $this->actingAs($adminA)->post(route('school.role.store'), [
            'name' => 'Surveillant',
        ])->assertRedirect(route('school.role.index'));

        $surveillantA = Role::where('ecole_id', $ecoleA->id)->where('name', 'Surveillant')->firstOrFail();

        // Impossible d'attribuer des permissions plateforme depuis l'interface école
        $this->actingAs($adminA)->post(route('school.role.update_permissions', $surveillantA->id), [
            'permissions' => ['ecoles.view', 'plateforme.access'],
        ])->assertSessionHasErrors('permissions.0');

        // Attribution valide de permissions d'établissement
        $this->actingAs($adminA)->post(route('school.role.update_permissions', $surveillantA->id), [
            'permissions' => ['presences.view', 'presences.create'],
        ])->assertRedirect(route('school.role.index'));
        $this->assertTrue($surveillantA->fresh()->hasPermissionTo('presences.create'));

        // L'écran permissions école n'affiche pas les permissions plateforme
        $permPageA = $this->actingAs($adminA)->get(route('school.role.permissions', $surveillantA->id));
        $permPageA->assertOk();
        $permPageA->assertDontSee('plateforme.access');
        $permPageA->assertSee('presences.view');

        // 2. École B peut créer son propre rôle "Surveillant" indépendamment mais est isolée de celui d'École A (404)
        $this->actingAs($adminB)->post(route('school.role.store'), [
            'name' => 'Surveillant',
        ])->assertRedirect(route('school.role.index'));

        $this->actingAs($adminB)->get(route('school.role.edit', $surveillantA->id))->assertNotFound();
        $this->actingAs($adminB)->put(route('school.role.update', $surveillantA->id), ['name' => 'Piraté'])->assertNotFound();
        $this->actingAs($adminB)->post(route('school.role.update_permissions', $surveillantA->id), ['permissions' => ['presences.view']])->assertNotFound();
        $this->actingAs($adminB)->delete(route('school.role.destroy', $surveillantA->id))->assertNotFound();

        // 3. Super Admin voit uniquement les rôles plateforme et ne peut attribuer que des permissions plateforme
        $platformList = $this->actingAs($superAdmin)->get(route('admin.role.index'));
        $platformList->assertOk();
        $platformList->assertSee('Super Admin');
        $platformList->assertDontSee('Surveillant');

        $this->actingAs($superAdmin)->get(route('admin.role.edit', $surveillantA->id))->assertNotFound();

        $this->actingAs($superAdmin)->post(route('admin.role.store'), [
            'name' => 'Support Plateforme',
        ])->assertRedirect(route('admin.role.index'));

        $supportRole = Role::where('scope', 'platform')->whereNull('ecole_id')->where('name', 'Support Plateforme')->firstOrFail();

        $this->actingAs($superAdmin)->post(route('admin.role.update_permissions', $supportRole->id), [
            'permissions' => ['etudiants.view'],
        ])->assertSessionHasErrors('permissions.0');

        $this->actingAs($superAdmin)->post(route('admin.role.update_permissions', $supportRole->id), [
            'permissions' => ['ecoles.view', 'audit_logs.view'],
        ])->assertRedirect(route('admin.role.index'));
        $this->assertTrue($supportRole->fresh()->hasPermissionTo('ecoles.view'));
    }
}
