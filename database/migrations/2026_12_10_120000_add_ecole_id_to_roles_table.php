<?php

use App\Models\Ecole;
use App\Models\Role;
use App\Models\User;
use App\Support\PermissionRegistry;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $rolesTable = config('permission.table_names.roles', 'roles');
        $modelHasRolesTable = config('permission.table_names.model_has_roles', 'model_has_roles');
        $rolePivotKey = config('permission.column_names.role_pivot_key') ?: 'role_id';
        $modelMorphKey = config('permission.column_names.model_morph_key') ?: 'model_id';

        Schema::table($rolesTable, function (Blueprint $table) use ($rolesTable) {
            if (!Schema::hasColumn($rolesTable, 'ecole_id')) {
                $table->unsignedBigInteger('ecole_id')->nullable()->after('scope');
                $table->index('ecole_id', 'roles_ecole_id_index');
                $table->foreign('ecole_id', 'roles_ecole_id_foreign')
                    ->references('id')
                    ->on('ecoles')
                    ->nullOnDelete();
            }
        });

        if (Schema::hasIndex($rolesTable, ['name', 'guard_name'], 'unique')) {
            Schema::table($rolesTable, function (Blueprint $table) {
                $table->dropUnique(['name', 'guard_name']);
            });
        }

        if (!Schema::hasIndex($rolesTable, 'roles_ecole_name_guard_unique', 'unique')) {
            Schema::table($rolesTable, function (Blueprint $table) {
                $table->unique(['ecole_id', 'name', 'guard_name'], 'roles_ecole_name_guard_unique');
            });
        }

        // Cloner les rôles d'école globaux existants (scope='school', ecole_id IS NULL) par établissement
        if (Schema::hasColumn($rolesTable, 'ecole_id') && Schema::hasColumn($rolesTable, 'scope')) {
            app(PermissionRegistrar::class)->forgetCachedPermissions();

            $legacySchoolRoles = Role::with('permissions')
                ->where('scope', 'school')
                ->whereNull('ecole_id')
                ->get()
                ->keyBy('id');

            if ($legacySchoolRoles->isNotEmpty()) {
                $schoolIds = Ecole::query()->pluck('id');

                foreach ($schoolIds as $ecoleId) {
                    $schoolUserIds = User::query()->where('ecole_id', $ecoleId)->pluck('id')->all();
                    if ($schoolUserIds === []) {
                        continue;
                    }

                    $assignments = DB::table($modelHasRolesTable)
                        ->where('model_type', User::class)
                        ->whereIn($modelMorphKey, $schoolUserIds)
                        ->whereIn($rolePivotKey, $legacySchoolRoles->keys()->all())
                        ->get();

                    foreach ($assignments->groupBy($rolePivotKey) as $oldRoleId => $rows) {
                        $template = $legacySchoolRoles->get($oldRoleId);
                        if (!$template) {
                            continue;
                        }

                        $scopedRole = Role::where('ecole_id', $ecoleId)
                            ->where('name', $template->name)
                            ->where('guard_name', $template->guard_name)
                            ->first();

                        if (!$scopedRole) {
                            $scopedRole = Role::create([
                                'name' => $template->name,
                                'guard_name' => $template->guard_name,
                                'scope' => 'school',
                                'is_protected' => (bool) ($template->is_protected ?? false),
                                'ecole_id' => $ecoleId,
                            ]);
                            $scopedRole->syncPermissions($template->permissions->pluck('name')->all());
                        }

                        $targetUserIds = $rows->pluck($modelMorphKey)->unique()->values()->all();

                        foreach ($targetUserIds as $uid) {
                            DB::table($modelHasRolesTable)
                                ->where($rolePivotKey, $oldRoleId)
                                ->where('model_type', User::class)
                                ->where($modelMorphKey, $uid)
                                ->delete();

                            DB::table($modelHasRolesTable)->updateOrInsert([
                                $rolePivotKey => $scopedRole->id,
                                'model_type' => User::class,
                                $modelMorphKey => $uid,
                            ]);
                        }
                    }
                }
            }
        }

        PermissionRegistry::syncAll(true);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $rolesTable = config('permission.table_names.roles', 'roles');

        if (Schema::hasIndex($rolesTable, 'roles_ecole_name_guard_unique', 'unique')) {
            Schema::table($rolesTable, function (Blueprint $table) {
                $table->dropUnique('roles_ecole_name_guard_unique');
            });
        }

        if (Schema::hasColumn($rolesTable, 'ecole_id')) {
            Schema::table($rolesTable, function (Blueprint $table) {
                $table->dropForeign('roles_ecole_id_foreign');
                $table->dropIndex('roles_ecole_id_index');
                $table->dropColumn('ecole_id');
            });
        }
    }
};
