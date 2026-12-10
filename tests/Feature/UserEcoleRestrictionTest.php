<?php

namespace Tests\Feature;

use App\Models\Ecole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class UserEcoleRestrictionTest extends TestCase
{
    use RefreshDatabase;

    private Role $superAdminRole;
    private Role $adminRole;
    private Role $enseignantRole;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'utilisateurs.view',
            'utilisateurs.create',
            'utilisateurs.update',
            'utilisateurs.delete',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        $this->superAdminRole = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $this->superAdminRole->syncPermissions($permissions);

        $this->adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $this->adminRole->syncPermissions($permissions);

        $this->enseignantRole = Role::firstOrCreate(['name' => 'enseignant', 'guard_name' => 'web']);
    }

    public function test_school_admin_cannot_see_or_choose_establishment_on_create(): void
    {
        $ecoleA = Ecole::create(['nom' => 'École Alpha', 'is_active' => true]);
        $ecoleB = Ecole::create(['nom' => 'École Beta', 'is_active' => true]);

        $admin = User::factory()->create(['ecole_id' => $ecoleA->id]);
        $admin->assignRole($this->adminRole);

        $getResponse = $this->actingAs($admin)->get(route('admin.user.create'));
        $getResponse->assertOk();
        $getResponse->assertDontSee('name="ecole_id"', false);
        $getResponse->assertDontSee('École Beta');
        $getResponse->assertDontSee('data-name="Super Admin"', false);
        $getResponse->assertSee('École Alpha');

        // Soumission sans ecole_id ou avec un ecole_id falsifié -> toujours rattaché à l'école de l'admin
        $postResponse = $this->actingAs($admin)->post(route('admin.user.store'), [
            'name' => 'Prof Forged',
            'email' => 'prof.forged@alpha.edu',
            'password' => 'Secret1234!',
            'password_confirmation' => 'Secret1234!',
            'role_id' => $this->enseignantRole->id,
            'ecole_id' => $ecoleB->id,
        ]);

        $postResponse->assertRedirect(route('admin.user.index'));

        $created = User::where('email', 'prof.forged@alpha.edu')->first();
        $this->assertNotNull($created);
        $this->assertSame($ecoleA->id, $created->ecole_id);
        $this->assertTrue($created->hasRole('enseignant'));
    }

    public function test_school_admin_cannot_see_or_change_establishment_on_edit_for_self_or_colleague(): void
    {
        $ecoleA = Ecole::create(['nom' => 'École Alpha', 'is_active' => true]);
        $ecoleB = Ecole::create(['nom' => 'École Beta', 'is_active' => true]);

        $admin = User::factory()->create(['ecole_id' => $ecoleA->id]);
        $admin->assignRole($this->adminRole);

        $colleague = User::factory()->create(['ecole_id' => $ecoleA->id]);
        $colleague->assignRole($this->enseignantRole);

        foreach ([$admin, $colleague] as $targetUser) {
            $getResponse = $this->actingAs($admin)->get(route('admin.user.edit', $targetUser->id));
            $getResponse->assertOk();
            $getResponse->assertDontSee('name="ecole_id"', false);
            $getResponse->assertDontSee('École Beta');
            $getResponse->assertDontSee('data-name="Super Admin"', false);
            $getResponse->assertSee('École Alpha');

            $expectedRoleId = $targetUser->id === $admin->id
                ? $this->adminRole->id
                : $this->enseignantRole->id;

            $putResponse = $this->actingAs($admin)->put(route('admin.user.update', $targetUser->id), [
                'name' => $targetUser->name . ' Updated',
                'email' => $targetUser->email,
                'role_id' => $expectedRoleId,
                'ecole_id' => $ecoleB->id,
            ]);

            $putResponse->assertRedirect(route('admin.user.index'));

            $targetUser->refresh();
            $this->assertSame($ecoleA->id, $targetUser->ecole_id);
        }
    }

    public function test_school_admin_cannot_assign_super_admin_role(): void
    {
        $ecoleA = Ecole::create(['nom' => 'École Alpha', 'is_active' => true]);

        $admin = User::factory()->create(['ecole_id' => $ecoleA->id]);
        $admin->assignRole($this->adminRole);

        $colleague = User::factory()->create(['ecole_id' => $ecoleA->id]);
        $colleague->assignRole($this->enseignantRole);

        $storeResponse = $this->actingAs($admin)->post(route('admin.user.store'), [
            'name' => 'Fake Super',
            'email' => 'fake.super@alpha.edu',
            'password' => 'Secret1234!',
            'password_confirmation' => 'Secret1234!',
            'role_id' => $this->superAdminRole->id,
        ]);
        $storeResponse->assertSessionHasErrors('role_id');
        $this->assertNull(User::where('email', 'fake.super@alpha.edu')->first());

        $updateResponse = $this->actingAs($admin)->put(route('admin.user.update', $colleague->id), [
            'name' => $colleague->name,
            'email' => $colleague->email,
            'role_id' => $this->superAdminRole->id,
        ]);
        $updateResponse->assertSessionHasErrors('role_id');
        $colleague->refresh();
        $this->assertFalse($colleague->hasRole('Super Admin'));
        $this->assertSame($ecoleA->id, $colleague->ecole_id);
    }

    public function test_super_admin_cannot_change_own_establishment_but_can_assign_others(): void
    {
        $ecoleA = Ecole::create(['nom' => 'École Alpha', 'is_active' => true]);
        $ecoleB = Ecole::create(['nom' => 'École Beta', 'is_active' => true]);

        $superAdmin = User::factory()->create(['ecole_id' => null]);
        $superAdmin->assignRole($this->superAdminRole);

        // Super Admin modifiant son propre compte : pas de sélecteur d'établissement
        $selfEdit = $this->actingAs($superAdmin)->get(route('admin.user.edit', $superAdmin->id));
        $selfEdit->assertOk();
        $selfEdit->assertDontSee('name="ecole_id"', false);

        $selfUpdate = $this->actingAs($superAdmin)->put(route('admin.user.update', $superAdmin->id), [
            'name' => 'Super Admin Updated',
            'email' => $superAdmin->email,
            'role_id' => $this->superAdminRole->id,
            'ecole_id' => $ecoleA->id,
        ]);
        $selfUpdate->assertRedirect(route('admin.user.index'));
        $superAdmin->refresh();
        $this->assertNull($superAdmin->ecole_id);

        // Super Admin créant un utilisateur d'établissement et réaffectant un autre utilisateur
        $createResponse = $this->actingAs($superAdmin)->get(route('admin.user.create'));
        $createResponse->assertOk();
        $createResponse->assertSee('name="ecole_id"', false);

        $otherUser = User::factory()->create(['ecole_id' => $ecoleA->id]);
        $otherUser->assignRole($this->adminRole);

        $otherEdit = $this->actingAs($superAdmin)->get(route('admin.user.edit', $otherUser->id));
        $otherEdit->assertOk();
        $otherEdit->assertSee('name="ecole_id"', false);

        $otherUpdate = $this->actingAs($superAdmin)->put(route('admin.user.update', $otherUser->id), [
            'name' => $otherUser->name,
            'email' => $otherUser->email,
            'role_id' => $this->adminRole->id,
            'ecole_id' => $ecoleB->id,
        ]);
        $otherUpdate->assertRedirect(route('admin.user.index'));
        $otherUser->refresh();
        $this->assertSame($ecoleB->id, $otherUser->ecole_id);
    }

    public function test_super_admin_created_with_ecole_id_is_always_detached_from_any_school(): void
    {
        $ecole = Ecole::create(['nom' => 'École Gamma', 'is_active' => true]);

        $superAdmin = User::factory()->create(['ecole_id' => null]);
        $superAdmin->assignRole($this->superAdminRole);

        $response = $this->actingAs($superAdmin)->post(route('admin.user.store'), [
            'name' => 'Second Super Admin',
            'email' => 'second.super@platform.test',
            'password' => 'Secret1234!',
            'password_confirmation' => 'Secret1234!',
            'role_ids' => [$this->superAdminRole->id],
            'ecole_id' => $ecole->id,
        ]);

        $response->assertRedirect(route('admin.user.index'));

        $created = User::where('email', 'second.super@platform.test')->first();
        $this->assertNotNull($created);
        $this->assertTrue($created->hasRole('Super Admin'));
        $this->assertNull($created->ecole_id);
    }

    public function test_assigning_super_admin_role_or_updating_super_admin_never_links_to_a_school(): void
    {
        $ecole = Ecole::create(['nom' => 'École Delta', 'is_active' => true]);

        $user = User::factory()->create(['ecole_id' => $ecole->id]);
        $user->assignRole($this->superAdminRole);

        $user->refresh();
        $this->assertNull($user->ecole_id);

        // Une tentative de réaffectation directe via Eloquent conserve ecole_id à null
        $user->update(['ecole_id' => $ecole->id]);
        $user->refresh();
        $this->assertNull($user->ecole_id);
    }

    public function test_cannot_combine_platform_role_and_school_role_on_same_user(): void
    {
        $ecole = Ecole::create(['nom' => 'École Epsilon', 'is_active' => true]);

        $superAdmin = User::factory()->create(['ecole_id' => null]);
        $superAdmin->assignRole($this->superAdminRole);

        $storeResponse = $this->actingAs($superAdmin)->post(route('admin.user.store'), [
            'name' => 'Mixed Roles User',
            'email' => 'mixed@platform.test',
            'password' => 'Secret1234!',
            'password_confirmation' => 'Secret1234!',
            'role_ids' => [$this->superAdminRole->id, $this->adminRole->id],
            'ecole_id' => $ecole->id,
        ]);

        $storeResponse->assertSessionHasErrors('role_ids');
        $this->assertNull(User::where('email', 'mixed@platform.test')->first());

        $schoolUser = User::factory()->create(['ecole_id' => $ecole->id]);
        $schoolUser->assignRole($this->adminRole);

        $updateResponse = $this->actingAs($superAdmin)->put(route('admin.user.update', $schoolUser->id), [
            'name' => $schoolUser->name,
            'email' => $schoolUser->email,
            'role_ids' => [$this->superAdminRole->id, $this->adminRole->id],
            'ecole_id' => $ecole->id,
        ]);

        $updateResponse->assertSessionHasErrors('role_ids');
        $schoolUser->refresh();
        $this->assertFalse($schoolUser->hasRole('Super Admin'));
        $this->assertSame($ecole->id, $schoolUser->ecole_id);
    }

    public function test_user_show_renders_platform_and_school_profiles_correctly(): void
    {
        $ecole = Ecole::create(['nom' => 'École Oméga', 'is_active' => true]);

        $superAdmin = User::factory()->create(['ecole_id' => null]);
        $superAdmin->assignRole($this->superAdminRole);

        $schoolUser = User::factory()->create(['ecole_id' => $ecole->id]);
        $schoolUser->assignRole($this->adminRole);

        $superShow = $this->actingAs($superAdmin)->get(route('admin.user.show', $superAdmin->id));
        $superShow->assertOk();
        $superShow->assertSee('Plateforme globale (aucune école)');
        $superShow->assertDontSee('Établissement associé');

        $schoolShow = $this->actingAs($superAdmin)->get(route('admin.user.show', $schoolUser->id));
        $schoolShow->assertOk();
        $schoolShow->assertSee('Établissement associé');
        $schoolShow->assertSee('École Oméga');
    }
}
