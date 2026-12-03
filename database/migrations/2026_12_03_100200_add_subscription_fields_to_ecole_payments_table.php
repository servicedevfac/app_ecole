<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ecole_payments', function (Blueprint $table) {
            $table->foreignId('subscription_id')->nullable()->after('ecole_id')->constrained('subscriptions')->nullOnDelete();
            $table->string('statut', 30)->default('valide')->after('mode_paiement');
            $table->string('facture_numero')->nullable()->unique()->after('reference');
        });
    }

    public function down(): void
    {
        Schema::table('ecole_payments', function (Blueprint $table) {
            $table->dropForeign(['subscription_id']);
            $table->dropUnique(['facture_numero']);
            $table->dropColumn(['subscription_id', 'statut', 'facture_numero']);
        });
    }
};
