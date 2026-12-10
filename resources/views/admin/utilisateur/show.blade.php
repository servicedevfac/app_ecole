@extends('layouts.app')

@section('title', 'Profil Utilisateur — ' . $user->name)

@section('content')
    @php
        $words = preg_split('/\s+/', trim((string) ($user->name ?? 'U')));
        $initials = count($words) >= 2
            ? mb_strtoupper(mb_substr($words[0], 0, 1, 'UTF-8') . mb_substr($words[1], 0, 1, 'UTF-8'), 'UTF-8')
            : mb_strtoupper(mb_substr($words[0] ?? 'U', 0, 2, 'UTF-8'), 'UTF-8');

        $isPlatformUser = $user->hasPlatformRole();
        $effectivePermissionNames = $user->allPermissionNames();
        $effectiveSet = array_flip($effectivePermissionNames);
        $catalog = \App\Support\PermissionRegistry::catalog();

        $permissionLabels = [];
        $effectiveModules = [];

        foreach ($catalog as $moduleKey => $module) {
            $moduleItems = [];
            foreach ($module['permissions'] as $permSlug => $permLabel) {
                $permissionLabels[$permSlug] = $permLabel;
                if (isset($effectiveSet[$permSlug])) {
                    $moduleItems[$permSlug] = $permLabel;
                }
            }
            if (!empty($moduleItems)) {
                $effectiveModules[$moduleKey] = [
                    'label' => $module['label'],
                    'scope' => $module['scope'] ?? 'school',
                    'permissions' => $moduleItems,
                ];
            }
        }
    @endphp

    <div class="breadcrumbs-area">
        <h3>Profil Utilisateur</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li><a href="{{ route('admin.user.index') }}">Utilisateurs</a></li>
            <li>{{ $user->name }}</li>
        </ul>
    </div>

    {{-- Bannière Hero --}}
    <div class="usr-show-hero mb-4">
        <div class="usr-show-hero__identity">
            <div class="usr-show-hero__avatar">{{ $initials }}</div>
            <div class="usr-show-hero__details">
                <div class="usr-show-hero__top">
                    <h2 class="usr-show-hero__name">{{ $user->name }}</h2>
                    @if($user->email_verified_at)
                        <span class="usr-show-pill usr-show-pill--verified">
                            <i class="fas fa-check-circle"></i> Email vérifié
                        </span>
                    @else
                        <span class="usr-show-pill usr-show-pill--unverified">
                            <i class="fas fa-clock"></i> Email non vérifié
                        </span>
                    @endif
                </div>

                <div class="usr-show-hero__meta">
                    <span><i class="far fa-envelope mr-1"></i>{{ $user->email }}</span>
                    @if(!empty($user->username))
                        <span><i class="fas fa-at mr-1"></i>{{ $user->username }}</span>
                    @endif
                    @if($isPlatformUser)
                        <span><i class="fas fa-globe mr-1"></i>Plateforme globale</span>
                    @elseif($user->ecole)
                        <span><i class="fas fa-school mr-1"></i>{{ $user->ecole->nom }}</span>
                    @else
                        <span><i class="fas fa-building mr-1"></i>Aucun établissement</span>
                    @endif
                </div>

                <div class="usr-show-hero__roles">
                    @forelse($user->roles as $role)
                        @php
                            $roleIsPlatform = ($role->scope ?? 'school') === 'platform' || (bool) ($role->is_protected ?? false);
                        @endphp
                        <span class="usr-show-role-badge {{ $roleIsPlatform ? 'usr-show-role-badge--platform' : '' }}">
                            <i class="fas fa-shield-alt mr-1"></i>{{ $role->name }}
                        </span>
                    @empty
                        <span class="usr-show-role-badge usr-show-role-badge--empty">
                            <i class="fas fa-user-slash mr-1"></i>Aucun rôle attribué
                        </span>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="usr-show-hero__actions">
            @can('update', $user)
                <a href="{{ route('admin.user.edit', $user->id) }}" class="usr-show-btn usr-show-btn--primary">
                    <i class="fas fa-edit mr-2"></i>Modifier le compte
                </a>
            @endcan

            @can('delete', $user)
                <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST" style="margin: 0;"
                    onsubmit="return confirm('Confirmer la suppression définitive du compte {{ addslashes($user->name) }} ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="usr-show-btn usr-show-btn--danger">
                        <i class="fas fa-trash-alt mr-2"></i>Supprimer
                    </button>
                </form>
            @endcan

            <a href="{{ route('admin.user.index') }}" class="usr-show-btn usr-show-btn--ghost">
                <i class="fas fa-arrow-left mr-2"></i>Retour à la liste
            </a>
        </div>
    </div>

    {{-- Bandeau de statistiques (sans compteur animé) --}}
    <div class="row gutters-20 mb-4">
        <div class="col-xl-3 col-sm-6 col-12 mb-3 mb-xl-0">
            <div class="usr-show-stat">
                <div class="usr-show-stat__icon usr-show-stat__icon--navy">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="usr-show-stat__body">
                    <div class="usr-show-stat__label">Rôles attribués</div>
                    <div class="usr-show-stat__value">{{ $user->roles->count() }}</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 col-12 mb-3 mb-xl-0">
            <div class="usr-show-stat">
                <div class="usr-show-stat__icon usr-show-stat__icon--amber">
                    <i class="fas fa-key"></i>
                </div>
                <div class="usr-show-stat__body">
                    <div class="usr-show-stat__label">Permissions effectives</div>
                    <div class="usr-show-stat__value">{{ count($effectivePermissionNames) }}</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 col-12 mb-3 mb-sm-0">
            <div class="usr-show-stat">
                <div class="usr-show-stat__icon usr-show-stat__icon--teal">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="usr-show-stat__body">
                    <div class="usr-show-stat__label">Permissions directes</div>
                    <div class="usr-show-stat__value">{{ $user->permissions->count() }}</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 col-12">
            <div class="usr-show-stat">
                <div class="usr-show-stat__icon usr-show-stat__icon--slate">
                    <i class="fas fa-history"></i>
                </div>
                <div class="usr-show-stat__body">
                    <div class="usr-show-stat__label">Dernière modification</div>
                    <div class="usr-show-stat__value usr-show-stat__value--sm">
                        {{ $user->updated_at ? $user->updated_at->diffForHumans() : '—' }}
                    </div>
                </div>
            </div>
        </div>

         <div class="col-xl-12 col-lg-5 col-12">
            <div class="usr-show-card mb-4">
                <div class="usr-show-card__header">
                    <div class="usr-show-card__title">
                        <span class="usr-show-card__icon"><i class="fas fa-id-card"></i></span>
                        <div>
                            <h4>Informations du compte</h4>
                            <p>Données d'identification et rattachement</p>
                        </div>
                    </div>
                </div>
                <div class="usr-show-card__body">
                    <dl class="usr-show-dl">
                        <div class="usr-show-dl__row">
                            <dt><i class="fas fa-hashtag"></i> Identifiant</dt>
                            <dd>#{{ $user->id }}</dd>
                        </div>

                        <div class="usr-show-dl__row">
                            <dt><i class="far fa-envelope"></i> Adresse email</dt>
                            <dd class="text-break">{{ $user->email }}</dd>
                        </div>

                        @if(!empty($user->username))
                            <div class="usr-show-dl__row">
                                <dt><i class="fas fa-user"></i> Identifiant connexion</dt>
                                <dd>{{ $user->username }}</dd>
                            </div>
                        @endif

                        <div class="usr-show-dl__row">
                            <dt><i class="fas fa-sitemap"></i> Portée / Affectation</dt>
                            <dd>
                                @if($isPlatformUser)
                                    <span class="usr-show-scope-tag usr-show-scope-tag--platform">
                                        <i class="fas fa-shield-alt mr-1"></i>Plateforme globale (aucune école)
                                    </span>
                                @elseif($user->ecole)
                                    <span class="usr-show-scope-tag usr-show-scope-tag--school">
                                        <i class="fas fa-school mr-1"></i>{{ $user->ecole->nom }}
                                    </span>
                                @else
                                    <span class="text-muted">Non assigné</span>
                                @endif
                            </dd>
                        </div>

                        <div class="usr-show-dl__row">
                            <dt><i class="fas fa-envelope-open-text"></i> Statut email</dt>
                            <dd>
                                @if($user->email_verified_at)
                                    <span class="usr-show-status usr-show-status--ok">Vérifié</span>
                                @else
                                    <span class="usr-show-status usr-show-status--warn">Non vérifié</span>
                                @endif
                            </dd>
                        </div>

                        <div class="usr-show-dl__row">
                            <dt><i class="far fa-calendar-plus"></i> Date de création</dt>
                            <dd>{{ $user->created_at ? $user->created_at->format('d/m/Y à H:i') : '—' }}</dd>
                        </div>

                        <div class="usr-show-dl__row">
                            <dt><i class="far fa-clock"></i> Dernière mise à jour</dt>
                            <dd>{{ $user->updated_at ? $user->updated_at->format('d/m/Y à H:i') : '—' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            @if($user->ecole && !$isPlatformUser)
                <div class="usr-show-card mb-4">
                    <div class="usr-show-card__header">
                        <div class="usr-show-card__title">
                            <span class="usr-show-card__icon usr-show-card__icon--amber"><i class="fas fa-school"></i></span>
                            <div>
                                <h4>Établissement associé</h4>
                                <p>Structure scolaire de rattachement</p>
                            </div>
                        </div>
                    </div>
                    <div class="usr-show-card__body">
                        <div class="usr-show-school-box">
                            <div class="usr-show-school-box__logo">
                                @if($user->ecole->logo)
                                    <img src="{{ Storage::disk('public')->url($user->ecole->logo) }}" alt="{{ $user->ecole->nom }}">
                                @else
                                    <i class="fas fa-school"></i>
                                @endif
                            </div>
                            <div class="usr-show-school-box__info">
                                <div class="usr-show-school-box__name">{{ $user->ecole->nom }}</div>
                                <div class="mt-1">
                                    @if($user->ecole->is_active)
                                        <span class="usr-show-status usr-show-status--ok">Établissement actif</span>
                                    @else
                                        <span class="usr-show-status usr-show-status--danger">Établissement inactif</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="usr-show-school-meta">
                            <div><i class="far fa-envelope"></i><span>{{ $user->ecole->email ?? 'Aucun email renseigné' }}</span></div>
                            <div><i class="fas fa-phone-alt"></i><span>{{ $user->ecole->telephone ?? 'Aucun téléphone renseigné' }}</span></div>
                            @if(!empty($user->ecole->adresse))
                                <div><i class="fas fa-map-marker-alt"></i><span>{{ $user->ecole->adresse }}</span></div>
                            @endif
                        </div>

                        @can('ecoles.view')
                            <div class="mt-3 pt-3" style="border-top: 1px solid #e2e8f0;">
                                <a href="{{ route('admin.ecole.show', $user->ecole->slug) }}" class="usr-show-link-btn">
                                    <span>Consulter la fiche de l'école</span>
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        @endcan
                    </div>
                </div>
            @endif
        </div>
    </div>

   

    <style>
        .usr-show-hero {
            background-color: #042954;
            border-radius: 16px;
            padding: 26px 28px;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            border-bottom: 4px solid #ffae01;
            box-shadow: 0 10px 26px rgba(4, 41, 84, 0.14);
        }

        .usr-show-hero__identity {
            display: flex;
            align-items: center;
            gap: 18px;
            min-width: 0;
        }

        .usr-show-hero__avatar {
            width: 68px;
            height: 68px;
            border-radius: 16px;
            background-color: #ffae01;
            color: #042954;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 800;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18);
        }

        .usr-show-hero__details {
            min-width: 0;
        }

        .usr-show-hero__top {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 6px;
        }

        .usr-show-hero__name {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.25;
        }

        .usr-show-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }

        .usr-show-pill--verified {
            background-color: #dcfce7;
            color: #166534;
        }

        .usr-show-pill--unverified {
            background-color: #fef3c7;
            color: #92400e;
        }

        .usr-show-hero__meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.86);
            margin-bottom: 10px;
        }

        .usr-show-hero__roles {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .usr-show-role-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 12px;
            border-radius: 8px;
            background-color: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.24);
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 600;
        }

        .usr-show-role-badge--platform {
            background-color: #ffae01;
            border-color: #ffae01;
            color: #042954;
            font-weight: 700;
        }

        .usr-show-role-badge--empty {
            background-color: rgba(255, 255, 255, 0.08);
            color: rgba(255, 255, 255, 0.75);
        }

        .usr-show-hero__actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .usr-show-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 40px;
            padding: 0 16px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            text-decoration: none !important;
            transition: transform 0.15s ease, background-color 0.2s ease, opacity 0.2s ease;
        }

        .usr-show-btn:hover {
            transform: translateY(-1px);
        }

        .usr-show-btn--primary {
            background-color: #ffae01;
            color: #042954 !important;
        }

        .usr-show-btn--primary:hover {
            background-color: #f59e0b;
        }

        .usr-show-btn--danger {
            background-color: #dc2626;
            color: #ffffff !important;
        }

        .usr-show-btn--danger:hover {
            background-color: #b91c1c;
        }

        .usr-show-btn--ghost {
            background-color: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.26);
            color: #ffffff !important;
        }

        .usr-show-btn--ghost:hover {
            background-color: rgba(255, 255, 255, 0.22);
        }

        .usr-show-stat {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 14px;
            height: 100%;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        }

        .usr-show-stat__icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            flex-shrink: 0;
        }

        .usr-show-stat__icon--navy {
            background-color: #e0e7ff;
            color: #042954;
        }

        .usr-show-stat__icon--amber {
            background-color: #fef3c7;
            color: #b45309;
        }

        .usr-show-stat__icon--teal {
            background-color: #ccfbf1;
            color: #0f766e;
        }

        .usr-show-stat__icon--slate {
            background-color: #f1f5f9;
            color: #334155;
        }

        .usr-show-stat__label {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #64748b;
            margin-bottom: 3px;
        }

        .usr-show-stat__value {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }

        .usr-show-stat__value--sm {
            font-size: 15px;
            font-weight: 700;
        }

        .usr-show-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        }

        .usr-show-card__header {
            padding: 18px 22px;
            border-bottom: 1px solid #e2e8f0;
            background-color: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        .usr-show-card__header--wrap {
            flex-wrap: wrap;
        }

        .usr-show-card__title {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .usr-show-card__title h4 {
            margin: 0 0 2px 0;
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
        }

        .usr-show-card__title p {
            margin: 0;
            font-size: 12.5px;
            color: #64748b;
        }

        .usr-show-card__icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background-color: #042954;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        .usr-show-card__icon--amber {
            background-color: #ffae01;
            color: #042954;
        }

        .usr-show-card__icon--teal {
            background-color: #0f766e;
            color: #ffffff;
        }

        .usr-show-count-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 11px;
            border-radius: 999px;
            background-color: #e2e8f0;
            color: #0f172a;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .usr-show-card__body {
            padding: 20px 22px;
        }

        .usr-show-dl {
            margin: 0;
        }

        .usr-show-dl__row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding: 11px 0;
            border-bottom: 1px dashed #e2e8f0;
        }

        .usr-show-dl__row:first-child {
            padding-top: 0;
        }

        .usr-show-dl__row:last-child {
            padding-bottom: 0;
            border-bottom: none;
        }

        .usr-show-dl__row dt {
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
            flex-shrink: 0;
        }

        .usr-show-dl__row dd {
            margin: 0;
            font-size: 13.5px;
            font-weight: 600;
            color: #0f172a;
            text-align: right;
        }

        .usr-show-scope-tag {
            display: inline-flex;
            align-items: center;
            padding: 3px 9px;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 700;
        }

        .usr-show-scope-tag--platform {
            background-color: #042954;
            color: #ffffff;
        }

        .usr-show-scope-tag--school {
            background-color: #eef2ff;
            color: #3730a3;
        }

        .usr-show-scope-tag--protected {
            background-color: #fef3c7;
            color: #92400e;
        }

        .usr-show-status {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }

        .usr-show-status--ok {
            background-color: #dcfce7;
            color: #166534;
        }

        .usr-show-status--warn {
            background-color: #fef3c7;
            color: #92400e;
        }

        .usr-show-status--danger {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .usr-show-school-box {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 14px;
        }

        .usr-show-school-box__logo {
            width: 54px;
            height: 54px;
            border-radius: 12px;
            background-color: #042954;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
            overflow: hidden;
        }

        .usr-show-school-box__logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .usr-show-school-box__name {
            font-size: 15.5px;
            font-weight: 700;
            color: #0f172a;
        }

        .usr-show-school-meta {
            display: flex;
            flex-direction: column;
            gap: 8px;
            font-size: 13px;
            color: #475569;
        }

        .usr-show-school-meta > div {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .usr-show-school-meta i {
            width: 16px;
            color: #64748b;
            text-align: center;
        }

        .usr-show-link-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 14px;
            border-radius: 10px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #042954 !important;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none !important;
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }

        .usr-show-link-btn:hover {
            background-color: #eff6ff;
            border-color: #93c5fd;
        }

        .usr-show-notice {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 14px;
            border-radius: 10px;
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            border-left: 4px solid #042954;
            color: #1e3a8a;
            font-size: 13px;
            line-height: 1.5;
        }

        .usr-show-notice i {
            margin-top: 2px;
            color: #042954;
        }

        .usr-show-role-panel {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #042954;
            border-radius: 12px;
            padding: 15px 16px;
            margin-bottom: 14px;
        }

        .usr-show-role-panel:last-child {
            margin-bottom: 0;
        }

        .usr-show-role-panel__head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 10px;
        }

        .usr-show-role-panel__title {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .usr-show-role-panel__name {
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
        }

        .usr-show-role-panel__count {
            font-size: 12px;
            font-weight: 700;
            color: #475569;
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 2px 9px;
            border-radius: 999px;
        }

        .usr-show-perm-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .usr-show-perm-pill {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 7px;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            color: #1e293b;
            font-size: 12px;
            font-weight: 500;
        }

        .usr-show-perm-pill--direct {
            background-color: #fffbeb;
            border-color: #fde68a;
            color: #92400e;
        }

        .usr-show-search-wrap {
            position: relative;
            min-width: 240px;
            flex: 0 1 280px;
        }

        .usr-show-search-wrap i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 13px;
        }

        .usr-show-search-input {
            width: 100%;
            height: 38px;
            padding: 0 12px 0 34px;
            border-radius: 9px;
            border: 1px solid #cbd5e1;
            background-color: #ffffff;
            color: #0f172a;
            font-size: 13px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .usr-show-search-input:focus {
            border-color: #042954;
            box-shadow: 0 0 0 3px rgba(4, 41, 84, 0.12);
        }

        .usr-show-module-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .usr-show-module-card {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 16px;
        }

        .usr-show-module-card__head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding-bottom: 9px;
            margin-bottom: 10px;
            border-bottom: 1px solid #e2e8f0;
        }

        .usr-show-module-card__title {
            font-size: 13.5px;
            font-weight: 700;
            color: #042954;
        }

        .usr-show-module-card__count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 24px;
            height: 22px;
            padding: 0 7px;
            border-radius: 999px;
            background-color: #042954;
            color: #ffffff;
            font-size: 11.5px;
            font-weight: 700;
        }

        .usr-show-module-card__list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .usr-show-module-card__list li {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            font-size: 12.5px;
            color: #334155;
            line-height: 1.4;
        }

        .usr-show-module-card__list li i {
            color: #0f766e;
            margin-top: 2px;
            font-size: 12px;
            flex-shrink: 0;
        }

        .usr-show-empty {
            text-align: center;
            padding: 28px 16px;
            color: #64748b;
            background-color: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
        }

        .usr-show-empty i {
            font-size: 26px;
            color: #94a3b8;
            margin-bottom: 8px;
            display: block;
        }

        @media (max-width: 767px) {
            .usr-show-hero {
                padding: 20px;
            }

            .usr-show-hero__identity {
                flex-direction: column;
                align-items: flex-start;
            }

            .usr-show-hero__actions {
                width: 100%;
            }

            .usr-show-btn {
                flex: 1 1 auto;
            }

            .usr-show-module-grid {
                grid-template-columns: 1fr;
            }

            .usr-show-search-wrap {
                width: 100%;
                flex: 1 1 100%;
            }
        }
    </style>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const searchInput = document.getElementById('usr-perm-search');
                const grid = document.getElementById('usr-perm-modules-grid');
                const emptyState = document.getElementById('usr-perm-no-match');

                if (!searchInput || !grid) return;

                searchInput.addEventListener('input', function () {
                    const term = this.value.trim().toLowerCase();
                    const cards = grid.querySelectorAll('.usr-show-module-card');
                    let visibleCount = 0;

                    cards.forEach(function (card) {
                        const haystack = card.getAttribute('data-search') || '';
                        const matches = term === '' || haystack.indexOf(term) !== -1;
                        card.style.display = matches ? '' : 'none';
                        if (matches) visibleCount++;
                    });

                    if (emptyState) {
                        emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
                    }
                });
            });
        </script>
    @endpush
@endsection
