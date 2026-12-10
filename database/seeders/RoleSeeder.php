<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $rolesTable = config('permission.table_names.roles', 'roles');
        $hasMeta = Schema::hasColumns($rolesTable, ['is_protected', 'scope']);
        $hasEcole = Schema::hasColumn($rolesTable, 'ecole_id');

        $roles = [
            ['name' => 'Super Admin', 'is_protected' => true, 'scope' => 'platform'],
            ['name' => 'admin', 'is_protected' => false, 'scope' => 'school'],
            ['name' => 'enseignant', 'is_protected' => false, 'scope' => 'school'],
            ['name' => 'Comptable', 'is_protected' => false, 'scope' => 'school'],
            ['name' => 'staff', 'is_protected' => false, 'scope' => 'school'],
            ['name' => 'parent', 'is_protected' => false, 'scope' => 'school'],
            ['name' => 'etudiant', 'is_protected' => false, 'scope' => 'school'],
        ];

        foreach ($roles as $roleData) {
            $attributes = [
                'name' => $roleData['name'],
                'guard_name' => 'web',
            ];
            if ($hasEcole) {
                $attributes['ecole_id'] = null;
            }

            $role = Role::firstOrCreate($attributes);

            if ($hasMeta) {
                $role->forceFill([
                    'is_protected' => $roleData['is_protected'],
                    'scope' => $roleData['scope'],
                ])->save();
            }
        }
    }
}
