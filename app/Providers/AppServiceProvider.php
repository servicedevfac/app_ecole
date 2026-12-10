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
            if (method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin()) {
                if (in_array($ability, \App\Support\PermissionRegistry::superAdminPermissionNames(), true)) {
                    return true;
                }

                if (in_array($ability, \App\Support\PermissionRegistry::schoolOnlyPermissionNames(), true)) {
                    return false;
                }
            }

            return null;
        });

        \Illuminate\Support\Facades\Gate::policy(\App\Models\Ecole::class, \App\Policies\EcolePolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Evaluation::class, \App\Policies\EvaluationPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\User::class, \App\Policies\UserPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Role::class, \App\Policies\RolePolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\Spatie\Permission\Models\Role::class, \App\Policies\RolePolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Payment::class, \App\Policies\PaymentPolicy::class);

        \Illuminate\Support\Facades\View::composer('layouts.app', function ($view) {
            $user = auth()->user();
            $authPermissions = ($user && method_exists($user, 'allPermissionNames'))
                ? $user->allPermissionNames()
                : [];
            $view->with('authPermissions', $authPermissions);
        });

        \App\Models\Ecole::observe(\App\Observers\EcoleObserver::class);

        // Traçabilité des attributions/révocations de rôles et permissions Spatie
        $formatTarget = fn ($model) => class_basename($model) . ' #' . $model->getKey() . ($model->name ? " ({$model->name})" : '');

        \Illuminate\Support\Facades\Event::listen(\Spatie\Permission\Events\RoleAttached::class, function ($event) use ($formatTarget) {
            if ($event->model instanceof \App\Models\User && $event->model->ecole_id !== null) {
                $event->model->unsetRelation('roles');
                if ($event->model->hasPlatformRole()) {
                    $event->model->forceFill(['ecole_id' => null])->saveQuietly();
                }
            }

            $roles = $this->resolveAuditNames($event->rolesOrIds, \App\Models\Role::class);
            \App\Models\AuditLog::record(
                'role.attached',
                'Attribution des rôles [' . implode(', ', $roles) . '] à ' . $formatTarget($event->model),
                $event->model
            );
        });
        \Illuminate\Support\Facades\Event::listen(\Spatie\Permission\Events\RoleDetached::class, function ($event) use ($formatTarget) {
            $roles = $this->resolveAuditNames($event->rolesOrIds, \App\Models\Role::class);
            \App\Models\AuditLog::record(
                'role.detached',
                'Retrait des rôles [' . implode(', ', $roles) . '] de ' . $formatTarget($event->model),
                $event->model
            );
        });
        \Illuminate\Support\Facades\Event::listen(\Spatie\Permission\Events\PermissionAttached::class, function ($event) use ($formatTarget) {
            $perms = $this->resolveAuditNames($event->permissionsOrIds, \Spatie\Permission\Models\Permission::class);
            \App\Models\AuditLog::record(
                'permission.attached',
                'Attribution des permissions [' . implode(', ', $perms) . '] à ' . $formatTarget($event->model),
                $event->model
            );
        });
        \Illuminate\Support\Facades\Event::listen(\Spatie\Permission\Events\PermissionDetached::class, function ($event) use ($formatTarget) {
            $perms = $this->resolveAuditNames($event->permissionsOrIds, \Spatie\Permission\Models\Permission::class);
            \App\Models\AuditLog::record(
                'permission.detached',
                'Retrait des permissions [' . implode(', ', $perms) . '] de ' . $formatTarget($event->model),
                $event->model
            );
        });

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

        \App\Models\Role::created(fn ($m) => \App\Models\AuditLog::record('role.created', "Création du rôle « {$m->name} »", $m));
        \App\Models\Role::updated(fn ($m) => \App\Models\AuditLog::record('role.updated', "Modification du rôle « {$m->name} »", $m));
        \App\Models\Role::deleted(fn ($m) => \App\Models\AuditLog::record('role.deleted', "Suppression du rôle « {$m->name} »", $m));

        \App\Models\Plan::created(fn ($m) => \App\Models\AuditLog::record('plan.created', "Création du plan « {$m->nom} »", $m));
        \App\Models\Plan::updated(fn ($m) => \App\Models\AuditLog::record('plan.updated', "Modification du plan « {$m->nom} »", $m));
        \App\Models\Plan::deleted(fn ($m) => \App\Models\AuditLog::record('plan.deleted', "Suppression du plan « {$m->nom} »", $m));

        \App\Models\Subscription::created(fn ($m) => \App\Models\AuditLog::record('subscription.created', "Souscription créée pour l'école #{$m->ecole_id} (statut: {$m->statut})", $m));
        \App\Models\Subscription::updated(fn ($m) => \App\Models\AuditLog::record('subscription.updated', "Abonnement #{$m->id} mis à jour (statut: {$m->statut})", $m));
        \App\Models\Subscription::deleted(fn ($m) => \App\Models\AuditLog::record('subscription.deleted', "Suppression de l'abonnement #{$m->id}", $m));
    }

    /**
     * Convertit une liste mixte d'identifiants, noms ou modèles Spatie en noms lisibles pour l'audit.
     */
    private function resolveAuditNames(mixed $items, string $modelClass): array
    {
        $collection = collect(\Illuminate\Support\Arr::wrap($items));
        $idsToLoad = [];
        $names = [];

        foreach ($collection as $item) {
            if ($item instanceof \Illuminate\Database\Eloquent\Model) {
                $names[] = (string) $item->getAttribute('name');
            } elseif (is_numeric($item)) {
                $idsToLoad[] = (int) $item;
            } elseif (is_string($item) && $item !== '') {
                $names[] = $item;
            }
        }

        if ($idsToLoad !== []) {
            $loaded = $modelClass::whereIn('id', $idsToLoad)->pluck('name')->all();
            $names = array_merge($names, $loaded);
        }

        return array_values(array_unique(array_filter($names)));
    }
}
