<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('prix_mensuel', 15, 2)->default(0);
            $table->decimal('prix_trimestriel', 15, 2)->default(0);
            $table->decimal('prix_annuel', 15, 2)->default(0);
            $table->string('devise', 10)->default('FCFA');
            $table->unsignedInteger('duree_essai_jours')->default(14);
            $table->unsignedInteger('limite_etudiants')->nullable();
            $table->unsignedInteger('limite_enseignants')->nullable();
            $table->unsignedInteger('limite_utilisateurs')->nullable();
            $table->json('modules_inclus')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('ordre')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
