<?php

namespace Tests\Feature;

use App\Models\Ecole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class EcoleCreationWithAdminTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsSuperAdmin(): User
    {
        $role = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $superAdmin = User::factory()->create([
            'ecole_id' => null,
        ]);
        $superAdmin->assignRole($role);

        $this->actingAs($superAdmin);

        return $superAdmin;
    }

    public function test_can_create_school_and_admin_user_simultaneously(): void
    {
        $this->actingAsSuperAdmin();

        $response = $this->post(route('admin.ecole.store'), [
            'nom' => 'Collège Les Palmiers',
            'nom_responsable' => 'M. Kouassi Jean',
            'email' => 'contact@palmiers.edu',
            'telephone' => '+225 01 02 03 04',
            'limite_etudiants' => 400,
            'is_active' => '1',
            'create_admin' => '1',
            'admin_name' => 'Kouassi Jean Admin',
            'admin_email' => 'admin@palmiers.edu',
            'admin_password' => 'Secret1234!',
            'admin_password_confirmation' => 'Secret1234!',
            'admin_must_change_password' => '1',
        ]);

        $response->assertRedirect(route('admin.ecole.index'));
        $response->assertSessionHas('success');

        $ecole = Ecole::where('nom', 'Collège Les Palmiers')->first();
        $this->assertNotNull($ecole);

        $admin = User::where('email', 'admin@palmiers.edu')->first();
        $this->assertNotNull($admin);
        $this->assertSame($ecole->id, $admin->ecole_id);
        $this->assertSame('Kouassi Jean Admin', $admin->name);
        $this->assertTrue((bool) $admin->must_change_password);
        $this->assertTrue(Hash::check('Secret1234!', $admin->password));
        $this->assertTrue($admin->hasRole('admin'));
    }

    public function test_can_create_school_without_admin_when_unchecked(): void
    {
        $this->actingAsSuperAdmin();

        $response = $this->post(route('admin.ecole.store'), [
            'nom' => 'École Primaire Espoir',
            'is_active' => '1',
            'create_admin' => '0',
        ]);

        $response->assertRedirect(route('admin.ecole.index'));

        $ecole = Ecole::where('nom', 'École Primaire Espoir')->first();
        $this->assertNotNull($ecole);
        $this->assertSame(0, User::where('ecole_id', $ecole->id)->count());
    }

    public function test_validation_fails_and_rolls_back_school_if_admin_email_exists_or_password_mismatch(): void
    {
        $this->actingAsSuperAdmin();
        User::factory()->create(['email' => 'existing@palmiers.edu']);

        $responseDuplicateEmail = $this->post(route('admin.ecole.store'), [
            'nom' => 'École Doublon',
            'is_active' => '1',
            'create_admin' => '1',
            'admin_name' => 'Admin Doublon',
            'admin_email' => 'existing@palmiers.edu',
            'admin_password' => 'Secret1234!',
            'admin_password_confirmation' => 'Secret1234!',
        ]);

        $responseDuplicateEmail->assertSessionHasErrors('admin_email');
        $this->assertDatabaseMissing('ecoles', ['nom' => 'École Doublon']);

        $responseMismatch = $this->post(route('admin.ecole.store'), [
            'nom' => 'École Mismatch',
            'is_active' => '1',
            'create_admin' => '1',
            'admin_name' => 'Admin Mismatch',
            'admin_email' => 'unique@palmiers.edu',
            'admin_password' => 'Secret1234!',
            'admin_password_confirmation' => 'AutreMotDePasse!',
        ]);

        $responseMismatch->assertSessionHasErrors('admin_password');
        $this->assertDatabaseMissing('ecoles', ['nom' => 'École Mismatch']);
        $this->assertDatabaseMissing('users', ['email' => 'unique@palmiers.edu']);
    }
}
