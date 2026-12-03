<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Pagination\Paginator::useBootstrapFive();
        
        \Illuminate\Support\Facades\Gate::before(function ($user, $ability) {
            // Super Admin voit tout
            if ($user->hasRole('Super Admin')) {
                return true;
            }

            // Pour les autres, vérifier la permission via le rôle
            if ($user->roles->isNotEmpty()) {
                $role = $user->roles->first();
                if ($role->permissions()->where('name', $ability)->exists()) {
                    return true;
                }
            }

            return null; // passe au gate normal
        });

        \App\Models\Ecole::observe(\App\Observers\EcoleObserver::class);

        // Journal d'audits automatique (connexions et actions clés plateforme)
        \Illuminate\Support\Facades\Event::listen(\Illuminate\Auth\Events\Login::class, function ($event) {
            \App\Models\AuditLog::record('login', "Connexion de {$event->user->name} ({$event->user->email})", $event->user, $event->user->id);
        });
        \Illuminate\Support\Facades\Event::listen(\Illuminate\Auth\Events\Logout::class, function ($event) {
            if ($event->user) {
                \App\Models\AuditLog::record('logout', "Déconnexion de {$event->user->name} ({$event->user->email})", $event->user, $event->user->id);
            }
        });

        \App\Models\Ecole::created(fn ($m) => \App\Models\AuditLog::record('ecole.created', "Création de l'école « {$m->nom} »", $m));
        \App\Models\Ecole::updated(fn ($m) => \App\Models\AuditLog::record('ecole.updated', "Modification de l'école « {$m->nom} »", $m));
        \App\Models\Ecole::deleted(fn ($m) => \App\Models\AuditLog::record('ecole.deleted', "Suppression de l'école « {$m->nom} »", $m));

        \App\Models\EcolePayment::created(fn ($m) => \App\Models\AuditLog::record('abonnement.created', "Enregistrement d'un paiement d'abonnement de " . number_format($m->montant, 0, ',', ' ') . " FCFA", $m));
        \App\Models\EcolePayment::deleted(fn ($m) => \App\Models\AuditLog::record('abonnement.deleted', "Suppression d'un paiement d'abonnement de " . number_format($m->montant, 0, ',', ' ') . " FCFA", $m));

        \App\Models\User::created(fn ($m) => \App\Models\AuditLog::record('user.created', "Création du compte utilisateur « {$m->name} » ({$m->email})", $m));
        \App\Models\User::updated(fn ($m) => \App\Models\AuditLog::record('user.updated', "Modification du compte utilisateur « {$m->name} »", $m));
        \App\Models\User::deleted(fn ($m) => \App\Models\AuditLog::record('user.deleted', "Suppression du compte utilisateur « {$m->name} »", $m));

        \Spatie\Permission\Models\Role::created(fn ($m) => \App\Models\AuditLog::record('role.created', "Création du rôle « {$m->name} »", $m));
        \Spatie\Permission\Models\Role::updated(fn ($m) => \App\Models\AuditLog::record('role.updated', "Modification du rôle « {$m->name} »", $m));
        \Spatie\Permission\Models\Role::deleted(fn ($m) => \App\Models\AuditLog::record('role.deleted', "Suppression du rôle « {$m->name} »", $m));

        \App\Models\Plan::created(fn ($m) => \App\Models\AuditLog::record('plan.created', "Création du plan « {$m->nom} »", $m));
        \App\Models\Plan::updated(fn ($m) => \App\Models\AuditLog::record('plan.updated', "Modification du plan « {$m->nom} »", $m));
        \App\Models\Plan::deleted(fn ($m) => \App\Models\AuditLog::record('plan.deleted', "Suppression du plan « {$m->nom} »", $m));

        \App\Models\Subscription::created(fn ($m) => \App\Models\AuditLog::record('subscription.created', "Souscription créée pour l'école #{$m->ecole_id} (statut: {$m->statut})", $m));
        \App\Models\Subscription::updated(fn ($m) => \App\Models\AuditLog::record('subscription.updated', "Abonnement #{$m->id} mis à jour (statut: {$m->statut})", $m));
        \App\Models\Subscription::deleted(fn ($m) => \App\Models\AuditLog::record('subscription.deleted', "Suppression de l'abonnement #{$m->id}", $m));
    }
}
