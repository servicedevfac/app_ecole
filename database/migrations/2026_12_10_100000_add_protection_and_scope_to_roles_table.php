<?php

use App\Support\PermissionRegistry;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $rolesTable = config('permission.table_names.roles', 'roles');

        Schema::table($rolesTable, function (Blueprint $table) use ($rolesTable) {
            if (!Schema::hasColumn($rolesTable, 'is_protected')) {
                $table->boolean('is_protected')->default(false)->after('guard_name');
            }
            if (!Schema::hasColumn($rolesTable, 'scope')) {
                $table->string('scope', 20)->default('school')->after('is_protected');
            }
        });

        PermissionRegistry::syncAll(true);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $rolesTable = config('permission.table_names.roles', 'roles');

        Schema::table($rolesTable, function (Blueprint $table) use ($rolesTable) {
            if (Schema::hasColumn($rolesTable, 'scope')) {
                $table->dropColumn('scope');
            }
            if (Schema::hasColumn($rolesTable, 'is_protected')) {
                $table->dropColumn('is_protected');
            }
        });
    }
};
