<?php

namespace App\Support;

use App\Models\Role;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionRegistry
{
    /**
     * Référentiel centralisé de toutes les permissions de l'application (format: module.action).
     */
    public static function catalog(): array
    {
        return [
            'plateforme' => [
                'label' => 'Plateforme & Administration SaaS',
                'scope' => 'platform',
                'permissions' => [
                    'plateforme.access' => 'Accéder à l\'espace d\'administration plateforme',
                    'plateforme.bypass_tenant' => 'Accéder aux données multi-établissements',
                    'dashboard.plateforme.view' => 'Voir le tableau de bord de suivi plateforme',
                ],
            ],
            'ecoles' => [
                'label' => 'Établissements (Plateforme)',
                'scope' => 'platform',
                'permissions' => [
                    'ecoles.view' => 'Consulter la liste et les fiches des établissements',
                    'ecoles.create' => 'Créer un établissement',
                    'ecoles.update' => 'Modifier un établissement',
                    'ecoles.delete' => 'Supprimer un établissement',
                    'ecoles.toggle_status' => 'Activer ou désactiver un établissement',
                ],
            ],
            'plans' => [
                'label' => 'Plans d\'abonnement',
                'scope' => 'platform',
                'permissions' => [
                    'plans.view' => 'Consulter les plans d\'abonnement',
                    'plans.create' => 'Créer un plan d\'abonnement',
                    'plans.update' => 'Modifier un plan d\'abonnement',
                    'plans.toggle_status' => 'Activer ou désactiver un plan',
                ],
            ],
            'abonnements' => [
                'label' => 'Abonnements (Plateforme)',
                'scope' => 'platform',
                'permissions' => [
                    'abonnements.view' => 'Consulter les abonnements des écoles',
                    'abonnements.create' => 'Créer un abonnement',
                    'abonnements.manage' => 'Renouveler, prolonger ou changer le plan',
                    'abonnements.cancel' => 'Annuler un abonnement',
                ],
            ],
            'ecole_payments' => [
                'label' => 'Paiements SaaS des écoles',
                'scope' => 'platform',
                'permissions' => [
                    'ecole_payments.view' => 'Consulter les paiements plateforme',
                    'ecole_payments.create' => 'Enregistrer un paiement plateforme',
                    'ecole_payments.delete' => 'Supprimer un paiement plateforme',
                ],
            ],
            'roles' => [
                'label' => 'Rôles & Permissions (Plateforme)',
                'scope' => 'platform',
                'permissions' => [
                    'roles.view' => 'Consulter les rôles plateforme',
                    'roles.create' => 'Créer un rôle plateforme',
                    'roles.update' => 'Modifier ou renommer un rôle plateforme',
                    'roles.delete' => 'Supprimer un rôle plateforme inutilisé',
                    'roles.assign_permissions' => 'Attribuer des permissions à un rôle plateforme',
                ],
            ],
            'school_roles' => [
                'label' => 'Rôles & Permissions (Établissement)',
                'scope' => 'school',
                'permissions' => [
                    'school_roles.view' => 'Consulter les rôles de son établissement',
                    'school_roles.create' => 'Créer un rôle dans son établissement',
                    'school_roles.update' => 'Modifier ou renommer un rôle de son établissement',
                    'school_roles.delete' => 'Supprimer un rôle inutilisé de son établissement',
                    'school_roles.assign_permissions' => 'Attribuer des permissions aux rôles de son établissement',
                ],
            ],
            'audit_logs' => [
                'label' => 'Journal d\'audit',
                'scope' => 'platform',
                'permissions' => [
                    'audit_logs.view' => 'Consulter le journal d\'audit',
                ],
            ],
            'dashboard' => [
                'label' => 'Tableaux de bord établissement',
                'scope' => 'school',
                'permissions' => [
                    'dashboard.ecole.view' => 'Voir le tableau de bord scolaire général',
                    'dashboard.comptabilite.view' => 'Voir le tableau de bord comptabilité',
                    'dashboard.enseignant.view' => 'Voir le tableau de bord enseignant',
                ],
            ],
            'utilisateurs' => [
                'label' => 'Utilisateurs',
                'scope' => 'school',
                'permissions' => [
                    'utilisateurs.view' => 'Consulter les comptes utilisateurs',
                    'utilisateurs.create' => 'Créer un compte utilisateur',
                    'utilisateurs.update' => 'Modifier un compte utilisateur',
                    'utilisateurs.delete' => 'Supprimer un compte utilisateur',
                    'utilisateurs.manage_permissions' => 'Gérer les permissions directes d\'un utilisateur',
                    'utilisateurs.view_all_schools' => 'Voir les administrateurs de tous les établissements (Plateforme)',
                ],
            ],
            'parametres_ecole' => [
                'label' => 'Paramètres de l\'établissement',
                'scope' => 'school',
                'permissions' => [
                    'parametres_ecole.view' => 'Consulter les paramètres scolaires et de l\'établissement',
                    'parametres_ecole.update' => 'Modifier les informations de son établissement',
                    'mon_abonnement.view' => 'Consulter l\'abonnement et les reçus de son établissement',
                ],
            ],
            'annees' => [
                'label' => 'Années scolaires',
                'scope' => 'school',
                'permissions' => [
                    'annees.view' => 'Consulter les années scolaires',
                    'annees.create' => 'Créer une année scolaire',
                    'annees.update' => 'Modifier une année scolaire',
                    'annees.delete' => 'Supprimer une année scolaire',
                    'annees.manage' => 'Activer ou clôturer une année scolaire',
                    'annees.export' => 'Exporter l\'archive ZIP d\'une année scolaire',
                ],
            ],
            'periodes' => [
                'label' => 'Périodes scolaires',
                'scope' => 'school',
                'permissions' => [
                    'periodes.view' => 'Consulter les périodes',
                    'periodes.create' => 'Créer une période',
                    'periodes.update' => 'Modifier une période',
                    'periodes.delete' => 'Supprimer une période',
                ],
            ],
            'cycles' => [
                'label' => 'Cycles & Niveaux',
                'scope' => 'school',
                'permissions' => [
                    'cycles.view' => 'Consulter les cycles',
                    'cycles.manage' => 'Créer, modifier ou supprimer des cycles',
                    'niveaux.view' => 'Consulter les niveaux',
                    'niveaux.manage' => 'Créer, modifier ou supprimer des niveaux',
                ],
            ],
            'classes' => [
                'label' => 'Classes',
                'scope' => 'school',
                'permissions' => [
                    'classes.view' => 'Consulter les classes',
                    'classes.create' => 'Créer une classe',
                    'classes.update' => 'Modifier une classe',
                    'classes.delete' => 'Supprimer une classe',
                    'classes.export' => 'Exporter la liste des élèves d\'une classe',
                ],
            ],
            'matieres' => [
                'label' => 'Matières',
                'scope' => 'school',
                'permissions' => [
                    'matieres.view' => 'Consulter les matières',
                    'matieres.manage' => 'Gérer les matières et leurs associations aux classes',
                ],
            ],
            'etudiants' => [
                'label' => 'Élèves',
                'scope' => 'school',
                'permissions' => [
                    'etudiants.view' => 'Consulter les élèves',
                    'etudiants.create' => 'Créer un élève',
                    'etudiants.update' => 'Modifier un élève',
                    'etudiants.delete' => 'Supprimer un élève',
                    'etudiants.export' => 'Exporter la fiche élève',
                    'etudiants.view_credentials' => 'Consulter les identifiants parent générés',
                ],
            ],
            'documents_eleves' => [
                'label' => 'Documents élèves',
                'scope' => 'school',
                'permissions' => [
                    'documents_eleves.view' => 'Consulter et télécharger les documents élèves',
                    'documents_eleves.create' => 'Téléverser des documents élèves',
                    'documents_eleves.delete' => 'Supprimer des documents élèves',
                ],
            ],
            'inscriptions' => [
                'label' => 'Inscriptions',
                'scope' => 'school',
                'permissions' => [
                    'inscriptions.view' => 'Consulter les inscriptions',
                    'inscriptions.create' => 'Créer ou affecter une inscription',
                    'inscriptions.update' => 'Modifier une inscription',
                    'inscriptions.delete' => 'Supprimer une inscription',
                ],
            ],
            'enseignants' => [
                'label' => 'Enseignants & Affectations',
                'scope' => 'school',
                'permissions' => [
                    'enseignants.view' => 'Consulter les enseignants',
                    'enseignants.create' => 'Créer un enseignant',
                    'enseignants.update' => 'Modifier un enseignant',
                    'enseignants.delete' => 'Supprimer un enseignant',
                    'affectations.view' => 'Consulter les affectations pédagogiques',
                    'affectations.manage' => 'Gérer les affectations pédagogiques',
                ],
            ],
            'parents' => [
                'label' => 'Parents & Portail Parent',
                'scope' => 'school',
                'permissions' => [
                    'parents.view' => 'Consulter les parents',
                    'parents.create' => 'Créer un parent',
                    'parents.update' => 'Modifier un parent',
                    'parents.delete' => 'Supprimer un parent',
                    'portail_parent.access' => 'Accéder au portail parent',
                    'portail_parent.impersonate' => 'Prévisualiser le portail parent (Plateforme)',
                ],
            ],
            'emplois_du_temps' => [
                'label' => 'Emplois du temps',
                'scope' => 'school',
                'permissions' => [
                    'emplois_du_temps.view' => 'Consulter les emplois du temps',
                    'emplois_du_temps.create' => 'Créer un créneau d\'emploi du temps',
                    'emplois_du_temps.update' => 'Modifier un créneau d\'emploi du temps',
                    'emplois_du_temps.delete' => 'Supprimer un créneau d\'emploi du temps',
                    'emplois_du_temps.export' => 'Exporter l\'emploi du temps en PDF',
                ],
            ],
            'presences' => [
                'label' => 'Présences / Appel',
                'scope' => 'school',
                'permissions' => [
                    'presences.view' => 'Consulter les présences et absences',
                    'presences.create' => 'Enregistrer l\'appel des présences',
                    'presences.update' => 'Modifier une fiche de présence',
                ],
            ],
            'evaluations' => [
                'label' => 'Évaluations',
                'scope' => 'school',
                'permissions' => [
                    'evaluations.view' => 'Consulter les évaluations',
                    'evaluations.create' => 'Créer une évaluation',
                    'evaluations.update' => 'Modifier une évaluation',
                    'evaluations.delete' => 'Supprimer une évaluation',
                ],
            ],
            'notes' => [
                'label' => 'Notes & Bulletins',
                'scope' => 'school',
                'permissions' => [
                    'notes.view' => 'Consulter les notes',
                    'notes.create' => 'Saisir des notes',
                    'notes.update' => 'Modifier des notes',
                    'notes.validate' => 'Valider une évaluation / verrouiller les notes',
                    'bulletins.view' => 'Consulter les bulletins',
                    'bulletins.generate' => 'Générer les bulletins',
                    'bulletins.export' => 'Télécharger les bulletins PDF',
                ],
            ],
            'finances' => [
                'label' => 'Finances, Factures & Frais',
                'scope' => 'school',
                'permissions' => [
                    'factures.view' => 'Consulter les factures',
                    'factures.manage' => 'Créer, modifier ou supprimer des factures',
                    'paiements.view' => 'Consulter les paiements et reçus',
                    'paiements.create' => 'Enregistrer un paiement élève',
                    'paiements.delete' => 'Supprimer un paiement élève',
                    'frais_scolaires.view' => 'Consulter la configuration des frais scolaires',
                    'frais_scolaires.create' => 'Créer un frais scolaire',
                    'frais_scolaires.update' => 'Modifier un frais scolaire',
                    'frais_scolaires.delete' => 'Supprimer un frais scolaire',
                ],
            ],
        ];
    }

    /**
     * Retourne la liste plate de tous les noms de permissions.
     */
    public static function allNames(): array
    {
        $names = [];
        foreach (self::catalog() as $module) {
            foreach (array_keys($module['permissions']) as $permission) {
                $names[] = $permission;
            }
        }

        return $names;
    }

    /**
     * Retourne les noms des permissions réservées à la plateforme globale.
     */
    public static function platformPermissionNames(): array
    {
        $platformOnly = [
            'utilisateurs.view_all_schools',
            'portail_parent.impersonate',
        ];

        $names = [];
        foreach (self::catalog() as $module) {
            foreach (array_keys($module['permissions']) as $permission) {
                if ($module['scope'] === 'platform' || in_array($permission, $platformOnly, true)) {
                    $names[] = $permission;
                }
            }
        }

        return $names;
    }

    /**
     * Retourne les noms des permissions exclusivement dédiées à la gestion de la plateforme par le Super Admin.
     */
    public static function superAdminPermissionNames(): array
    {
        return [
            'plateforme.access',
            'plateforme.bypass_tenant',
            'dashboard.plateforme.view',
            'ecoles.view',
            'ecoles.create',
            'ecoles.update',
            'ecoles.delete',
            'ecoles.toggle_status',
            'plans.view',
            'plans.create',
            'plans.update',
            'plans.toggle_status',
            'abonnements.view',
            'abonnements.create',
            'abonnements.manage',
            'abonnements.cancel',
            'ecole_payments.view',
            'ecole_payments.create',
            'ecole_payments.delete',
            'roles.view',
            'roles.create',
            'roles.update',
            'roles.delete',
            'roles.assign_permissions',
            'utilisateurs.view',
            'utilisateurs.create',
            'utilisateurs.update',
            'utilisateurs.delete',
            'utilisateurs.manage_permissions',
            'utilisateurs.view_all_schools',
            'audit_logs.view',
        ];
    }

    /**
     * Retourne les noms des permissions métier d'établissement interdites au Super Admin.
     */
    public static function schoolOnlyPermissionNames(): array
    {
        $superAdminPerms = array_flip(self::superAdminPermissionNames());

        return array_values(array_filter(
            self::allNames(),
            fn (string $name) => !isset($superAdminPerms[$name])
        ));
    }

    /**
     * Retourne les noms des permissions utilisables à l'échelle d'un établissement.
     */
    public static function schoolPermissionNames(): array
    {
        $platform = array_flip(self::platformPermissionNames());

        return array_values(array_filter(
            self::allNames(),
            fn (string $name) => !isset($platform[$name])
        ));
    }

    /**
     * Retourne le catalogue groupé par module filtré selon une liste blanche de permissions.
     */
    public static function groupedForPermissions(array $allowedPermissionNames): array
    {
        $allowedSet = array_flip($allowedPermissionNames);
        $groups = [];

        foreach (self::catalog() as $key => $module) {
            $items = [];
            foreach ($module['permissions'] as $name => $label) {
                if (!isset($allowedSet[$name])) {
                    continue;
                }
                $items[$name] = $label;
            }

            if ($items !== []) {
                $groups[$key] = [
                    'label' => $module['label'],
                    'scope' => $module['scope'],
                    'permissions' => $items,
                ];
            }
        }

        return $groups;
    }

    /**
     * Catalogue groupé des permissions exclusivement plateforme (pour Super Admin).
     */
    public static function groupedForPlatformUi(): array
    {
        return self::groupedForPermissions(self::superAdminPermissionNames());
    }

    /**
     * Catalogue groupé des permissions exclusivement établissement (pour les écoles).
     */
    public static function groupedForSchoolUi(): array
    {
        return self::groupedForPermissions(self::schoolPermissionNames());
    }

    /**
     * Retourne le catalogue groupé par module pour les interfaces d'administration.
     */
    public static function groupedForUi(bool $includePlatform = true): array
    {
        return $includePlatform ? self::groupedForPlatformUi() : self::groupedForSchoolUi();
    }

    /**
     * Permissions par défaut associées aux profils historiques lors du provisioning.
     */
    public static function defaultRolePermissions(): array
    {
        $schoolAdminPermissions = array_values(array_diff(
            self::schoolPermissionNames(),
            ['dashboard.comptabilite.view', 'dashboard.enseignant.view', 'portail_parent.access']
        ));

        return [
            'admin' => $schoolAdminPermissions,
            'directeur' => $schoolAdminPermissions,
            'Directeur' => $schoolAdminPermissions,
            'staff' => [
                'dashboard.ecole.view',
                'utilisateurs.view',
                'parametres_ecole.view',
                'annees.view',
                'periodes.view',
                'cycles.view',
                'niveaux.view',
                'classes.view', 'classes.create', 'classes.update', 'classes.export',
                'matieres.view',
                'etudiants.view', 'etudiants.create', 'etudiants.update', 'etudiants.export', 'etudiants.view_credentials',
                'documents_eleves.view', 'documents_eleves.create',
                'inscriptions.view', 'inscriptions.create', 'inscriptions.update',
                'enseignants.view',
                'affectations.view',
                'parents.view', 'parents.create', 'parents.update',
                'emplois_du_temps.view', 'emplois_du_temps.create', 'emplois_du_temps.update', 'emplois_du_temps.export',
                'presences.view', 'presences.create', 'presences.update',
                'evaluations.view',
                'notes.view',
                'bulletins.view', 'bulletins.generate', 'bulletins.export',
                'factures.view',
                'paiements.view', 'paiements.create',
                'frais_scolaires.view',
            ],
            'enseignant' => [
                'dashboard.enseignant.view',
                'etudiants.view',
                'classes.view',
                'emplois_du_temps.view', 'emplois_du_temps.export',
                'presences.view', 'presences.create', 'presences.update',
                'evaluations.view', 'evaluations.create', 'evaluations.update', 'evaluations.delete',
                'notes.view', 'notes.create', 'notes.update',
                'bulletins.view', 'bulletins.generate', 'bulletins.export',
            ],
            'Comptable' => [
                'dashboard.comptabilite.view',
                'etudiants.view',
                'inscriptions.view',
                'factures.view', 'factures.manage',
                'paiements.view', 'paiements.create', 'paiements.delete',
                'frais_scolaires.view', 'frais_scolaires.create', 'frais_scolaires.update', 'frais_scolaires.delete',
            ],
            'parent' => [
                'portail_parent.access',
                'notes.view',
                'presences.view',
                'paiements.view',
            ],
            'etudiant' => [
                'notes.view',
                'presences.view',
            ],
        ];
    }

    /**
     * Synchronise de manière non destructive toutes les permissions en base et complète les rôles historiques.
     */
    public static function syncAll(bool $syncLegacyRoles = true): void
    {
        if (!Schema::hasTable(config('permission.table_names.permissions', 'permissions'))) {
            return;
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (self::allNames() as $name) {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        }

        $rolesTable = config('permission.table_names.roles', 'roles');
        $hasMetaColumns = Schema::hasColumns($rolesTable, ['is_protected', 'scope']);

        $superAdmin = Role::where('name', 'Super Admin')
            ->where('guard_name', 'web')
            ->when(Schema::hasColumn($rolesTable, 'ecole_id'), fn ($q) => $q->whereNull('ecole_id'))
            ->first();

        if ($superAdmin) {
            if ($hasMetaColumns) {
                $superAdmin->forceFill([
                    'is_protected' => true,
                    'scope' => 'platform',
                ])->save();
            }
            $superAdmin->syncPermissions(self::superAdminPermissionNames());
        }

        if ($syncLegacyRoles) {
            foreach (self::defaultRolePermissions() as $roleName => $perms) {
                $matchingRoles = Role::where('name', $roleName)->where('guard_name', 'web')->get();
                foreach ($matchingRoles as $role) {
                    if ($hasMetaColumns && !$role->is_protected && $role->scope !== 'platform') {
                        $role->forceFill(['scope' => 'school'])->save();
                    }
                    $role->givePermissionTo($perms);
                }
            }
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
