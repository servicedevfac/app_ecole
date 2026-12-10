<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Détache tous les comptes Super Admin / plateforme de toute école existante.
     */
    public function up(): void
    {
        if (!Schema::hasTable('users') || !Schema::hasTable('roles') || !Schema::hasTable('model_has_roles')) {
            return;
        }

        $hasScope = Schema::hasColumn('roles', 'scope');
        $hasProtected = Schema::hasColumn('roles', 'is_protected');

        $platformRoleIds = DB::table('roles')
            ->where(function ($query) use ($hasScope, $hasProtected) {
                $query->where('name', 'Super Admin');
                if ($hasScope) {
                    $query->orWhere('scope', 'platform');
                }
                if ($hasProtected) {
                    $query->orWhere('is_protected', true);
                }
            })
            ->pluck('id')
            ->all();

        if (empty($platformRoleIds)) {
            return;
        }

        $userIds = DB::table('model_has_roles')
            ->whereIn('role_id', $platformRoleIds)
            ->where('model_type', User::class)
            ->pluck('model_id')
            ->all();

        if (!empty($userIds)) {
            DB::table('users')
                ->whereIn('id', $userIds)
                ->whereNotNull('ecole_id')
                ->update(['ecole_id' => null]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Données nettoyées de façon irréversible (un Super Admin ne doit jamais être rattaché à une école).
    }
};
