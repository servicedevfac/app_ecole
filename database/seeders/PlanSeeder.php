<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'nom' => 'Starter',
                'slug' => 'starter',
                'description' => 'Idéal pour les petites écoles et groupes scolaires débutants.',
                'prix_mensuel' => 25000,
                'prix_trimestriel' => 70000,
                'prix_annuel' => 250000,
                'devise' => 'FCFA',
                'duree_essai_jours' => 14,
                'limite_etudiants' => 200,
                'limite_enseignants' => 20,
                'limite_utilisateurs' => 10,
                'modules_inclus' => ['scolarite', 'notes', 'bulletins', 'presences'],
                'is_active' => true,
                'ordre' => 1,
            ],
            [
                'nom' => 'Standard',
                'slug' => 'standard',
                'description' => 'La formule complète pour gérer élèves, finances et portail parent.',
                'prix_mensuel' => 50000,
                'prix_trimestriel' => 140000,
                'prix_annuel' => 500000,
                'devise' => 'FCFA',
                'duree_essai_jours' => 14,
                'limite_etudiants' => 500,
                'limite_enseignants' => 50,
                'limite_utilisateurs' => 25,
                'modules_inclus' => ['scolarite', 'notes', 'bulletins', 'presences', 'comptabilite', 'portail_parent'],
                'is_active' => true,
                'ordre' => 2,
            ],
            [
                'nom' => 'Premium',
                'slug' => 'premium',
                'description' => 'Capacité illimitée et tous les modules activés avec support prioritaire.',
                'prix_mensuel' => 100000,
                'prix_trimestriel' => 280000,
                'prix_annuel' => 1000000,
                'devise' => 'FCFA',
                'duree_essai_jours' => 30,
                'limite_etudiants' => null,
                'limite_enseignants' => null,
                'limite_utilisateurs' => null,
                'modules_inclus' => ['scolarite', 'notes', 'bulletins', 'presences', 'comptabilite', 'portail_parent', 'export_pdf'],
                'is_active' => true,
                'ordre' => 3,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::firstOrCreate(['slug' => $plan['slug']], $plan);
        }
    }
}
