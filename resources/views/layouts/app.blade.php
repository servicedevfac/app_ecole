<!doctype html>
<html class="no-js" lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>@hasSection('title')@yield('title') — LESKOOL@else LESKOOL — Gestion Scolaire @endif</title>
    <meta name="description" content="Plateforme de gestion scolaire LESKOOL">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('img/favicon.png') }}">
    <!-- Normalize CSS -->
    <link rel="stylesheet" href="{{ asset('css/normalize.css') }}">
    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <!-- Bootstrap CSS (Akkhor base + BS5 utilities) -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" />
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <!-- Fontawesome & Flaticon CSS -->
    <link rel="stylesheet" href="{{ asset('css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('fonts/flaticon.css') }}">
    <!-- Plugins CSS -->
    <link rel="stylesheet" href="{{ asset('css/fullcalendar.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/datepicker.min.css') }}">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('style.css') }}?v={{ substr(md5_file(public_path('style.css')), 0, 12) }}">
    <link rel="stylesheet" href="{{ asset('css/leskool-theme.css') }}?v={{ substr(md5_file(public_path('css/leskool-theme.css')), 0, 12) }}">
    @stack('styles')
    <!-- Modernize js -->
    <script src="{{ asset('js/modernizr-3.6.0.min.js') }}"></script>
</head>

<body>
    @php
        $authUser = auth()->user();
        $roleNamesDisplay = ($authUser && method_exists($authUser, 'getRoleNames'))
            ? $authUser->getRoleNames()->implode(', ')
            : '';
        $displayRole = $roleNamesDisplay !== '' ? $roleNamesDisplay : 'Utilisateur';

        $nameWords = preg_split('/\s+/', trim((string) ($authUser?->name ?? 'U')));
        $userInitials = count($nameWords) >= 2
            ? mb_strtoupper(mb_substr($nameWords[0], 0, 1) . mb_substr($nameWords[1], 0, 1), 'UTF-8')
            : mb_strtoupper(mb_substr($nameWords[0] ?? 'U', 0, 2), 'UTF-8');

        $isSchoolMenuComptabiliteOpen = request()->routeIs('admin.factures.*', 'frais_scolaires.*');
        $isTeacherMenuEvalOpen = request()->routeIs('admin.evaluations.*');
    @endphp

    <!-- Preloader Start Here -->
    <div id="preloader"></div>
    <!-- Preloader End Here -->

    <div id="wrapper" class="wrapper bg-ash">
        <!-- Header Menu Area Start Here -->
        <div class="navbar navbar-expand-md header-menu-one bg-white leskool-topbar">
            <div class="nav-bar-header-one">
                <div class="header-logo">
                    <a href="{{ route('dashboard') }}" style="padding: 8px 0;">
                        <span class="leskool-logo-pill">
                            <img src="{{ asset('img/logo-leskool.png') }}" alt="LESKOOL" style="height: 30px; width: auto; display: block;">
                        </span>
                    </a>
                </div>
                <div class="toggle-button sidebar-toggle">
                    <button type="button" class="item-link" aria-label="Réduire ou étendre le menu">
                        <span class="btn-icon-wrap">
                            <span></span>
                            <span></span>
                            <span></span>
                        </span>
                    </button>
                </div>
            </div>

            <div class="d-md-none mobile-nav-bar">
                <button class="navbar-toggler pulse-animation" type="button" data-toggle="collapse"
                    data-target="#mobile-navbar" aria-expanded="false" aria-label="Menu utilisateur">
                    <i class="far fa-arrow-alt-circle-down"></i>
                </button>
                <button type="button" class="navbar-toggler sidebar-toggle-mobile" aria-label="Menu latéral">
                    <i class="fas fa-bars"></i>
                </button>
            </div>

            <div class="header-main-menu collapse navbar-collapse justify-content-between" id="mobile-navbar">
                {{-- Contexte Établissement / Plateforme --}}
                <div class="d-none d-md-flex align-items-center" style="gap: 10px;">
                    @can('plateforme.access')
                        <span class="leskool-context-pill leskool-context-pill--platform">
                            <i class="fas fa-shield-alt"></i>
                            <span>Administration Plateforme</span>
                        </span>
                    @elseif($authUser?->ecole)
                        <span class="leskool-context-pill">
                            <i class="fas fa-school"></i>
                            <span>{{ $authUser->ecole->nom }}</span>
                        </span>
                    @endcan
                </div>

                {{-- Menu Utilisateur --}}
                <ul class="navbar-nav ml-auto">
                    <li class="navbar-item dropdown header-admin">
                        <a class="navbar-nav-link dropdown-toggle leskool-user-trigger" href="#" role="button" data-toggle="dropdown"
                            aria-expanded="false">
                            <div class="leskool-user-avatar">{{ $userInitials }}</div>
                            <div class="admin-title">
                                <h5 class="item-title">{{ $authUser?->name ?? 'Invité' }}</h5>
                                <span>{{ $displayRole }}</span>
                            </div>
                        </a>

                        <div class="dropdown-menu dropdown-menu-right leskool-user-dropdown">
                            <div class="item-header">
                                <h6 class="item-title">{{ $authUser?->name ?? 'Invité' }}</h6>
                                <small class="leskool-dropdown-role">{{ $displayRole }}</small>
                            </div>
                            <div class="item-content">
                                <ul class="settings-list">
                                    @if($authUser && $authUser->can('portail_parent.access') && !$authUser->can('dashboard.ecole.view') && !$authUser->can('plateforme.access'))
                                        <li>
                                            <a href="{{ route('parent.profile') }}">
                                                <i class="fas fa-user"></i>Mon Profil
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('parent.password.change') }}">
                                                <i class="fas fa-key"></i>Changer le mot de passe
                                            </a>
                                        </li>
                                    @elseif($authUser && $authUser->can('utilisateurs.view'))
                                        <li>
                                            <a href="{{ route('admin.user.show', $authUser->id) }}">
                                                <i class="fas fa-user"></i>Mon Profil
                                            </a>
                                        </li>
                                    @endif

                                    @if($authUser && $authUser->can('utilisateurs.update'))
                                        <li>
                                            <a href="{{ route('admin.user.edit', $authUser->id) }}">
                                                <i class="fas fa-user-cog"></i>Paramètres du compte
                                            </a>
                                        </li>
                                    @endif

                                    @if($authUser && $authUser->can('parametres_ecole.update') && $authUser->ecole_id)
                                        <li>
                                            <a href="{{ route('admin.ecole.settings') }}">
                                                <i class="fas fa-school"></i>Paramètres de l'école
                                            </a>
                                        </li>
                                    @endif

                                    <li class="leskool-dropdown-divider"></li>

                                    <li>
                                        <a href="{{ route('logout') }}" class="leskool-logout-link"
                                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            <i class="fas fa-sign-out-alt"></i>Se déconnecter
                                        </a>
                                    </li>
                                </ul>
                                <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display: none;">
                                    @csrf
                                </form>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
        <!-- Header Menu Area End Here -->

        <!-- Page Area Start Here -->
        <div class="dashboard-page-one">
            <!-- Sidebar Area Start Here -->
            <div class="sidebar-main sidebar-menu-one sidebar-expand-md sidebar-color">
                <div class="mobile-sidebar-header d-md-none bg-white">
                    <div class="header-logo">
                        <a href="{{ route('dashboard') }}">
                            <img src="{{ asset('img/logo-leskool.png') }}" alt="LESKOOL" style="height: 32px; width: auto; background: #fff; padding: 4px 10px; border-radius: 8px;">
                        </a>
                    </div>
                </div>

                <div class="sidebar-menu-content">
                    <ul class="nav nav-sidebar-menu sidebar-toggle-view">
                        {{-- MENU PLATEFORME --}}
                        @if($authUser && $authUser->hasRole('Super Admin') )
                        @canany(['dashboard.plateforme.view', 'ecoles.view', 'utilisateurs.view_all_schools', 'roles.view', 'abonnements.view', 'plans.view', 'ecole_payments.view', 'audit_logs.view'])
                            <li class="nav-item leskool-sidebar-heading">Espace Plateforme</li>
                            @can('dashboard.plateforme.view')
                                <li class="nav-item">
                                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'menu-active' : '' }}">
                                        <i class="fas fa-chart-line"></i><span>Tableau de bord</span>
                                    </a>
                                </li>
                            @endcan
                            @can('ecoles.view')
                                <li class="nav-item">
                                    <a href="{{ route('admin.ecole.index') }}" class="nav-link {{ request()->routeIs('admin.ecole.*') ? 'menu-active' : '' }}">
                                        <i class="fas fa-school"></i><span>Écoles</span>
                                    </a>
                                </li>
                            @endcan
                            @can('utilisateurs.view_all_schools')
                                <li class="nav-item">
                                    <a href="{{ route('admin.user.index') }}" class="nav-link {{ request()->routeIs('admin.user.*') ? 'menu-active' : '' }}">
                                        <i class="fas fa-user-tie"></i><span>Comptes directeurs</span>
                                    </a>
                                </li>
                            @endcan
                            
                            @can('roles.view')
                                <li class="nav-item">
                                    <a href="{{ route('admin.role.index') }}" class="nav-link {{ request()->routeIs('admin.role.*') ? 'menu-active' : '' }}">
                                        <i class="fas fa-user-shield"></i><span>Rôles plateforme</span>
                                    </a>
                                </li>
                            @endcan
                           
                            @canany(['abonnements.view', 'plans.view', 'ecole_payments.view'])
                                <li class="nav-item">
                                    <a href="{{ route('admin.subscriptions.index') }}" class="nav-link {{ request()->routeIs('admin.subscriptions.*', 'admin.plans.*', 'admin.ecole_payments.*') ? 'menu-active' : '' }}">
                                        <i class="fas fa-file-invoice-dollar"></i><span>Abonnements</span>
                                    </a>
                                </li>
                            @endcanany
                            @can('audit_logs.view')
                                <li class="nav-item">
                                    <a href="{{ route('admin.audit_logs.index') }}" class="nav-link {{ request()->routeIs('admin.audit_logs.*') ? 'menu-active' : '' }}">
                                        <i class="fas fa-clipboard-list"></i><span>Journal d'audits</span>
                                    </a>
                                </li>
                            @endcan
                        @endcanany
                        @endif

                        {{-- MENU PORTAIL PARENT --}}
                        @can('portail_parent.access')
                            <li class="nav-item leskool-sidebar-heading">Mon Espace Parent</li>
                            <li class="nav-item">
                                <a href="{{ route('parent.dashboard') }}" class="nav-link {{ request()->routeIs('parent.dashboard') ? 'menu-active' : '' }}">
                                    <i class="fas fa-home"></i><span>Tableau de bord</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('parent.notes') }}" class="nav-link {{ request()->routeIs('parent.notes') ? 'menu-active' : '' }}">
                                    <i class="fas fa-clipboard-list"></i><span>Notes de l'enfant</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('parent.presences') }}" class="nav-link {{ request()->routeIs('parent.presences') ? 'menu-active' : '' }}">
                                    <i class="fas fa-user-check"></i><span>Présences &amp; Absences</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('parent.emploi') }}" class="nav-link {{ request()->routeIs('parent.emploi') ? 'menu-active' : '' }}">
                                    <i class="fas fa-calendar-week"></i><span>Emploi du Temps</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('parent.factures') }}" class="nav-link {{ request()->routeIs('parent.factures') ? 'menu-active' : '' }}">
                                    <i class="fas fa-file-invoice-dollar"></i><span>Factures &amp; Paiements</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('parent.documents') }}" class="nav-link {{ request()->routeIs('parent.documents*') ? 'menu-active' : '' }}">
                                    <i class="fas fa-folder-open"></i><span>Documents</span>
                                </a>
                            </li>
                        @endcan

                        {{-- MENU ÉTABLISSEMENT (PILOTÉ PAR PERMISSIONS) --}}
                        @if($authUser && !$authUser->can('dashboard.plateforme.view') && $authUser->canAny(['dashboard.ecole.view', 'dashboard.comptabilite.view', 'dashboard.enseignant.view']))
                            <li class="nav-item leskool-sidebar-heading">Général</li>
                            <li class="nav-item">
                                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'menu-active' : '' }}">
                                    <i class="fas fa-home"></i><span>Tableau de bord</span>
                                </a>
                            </li>
                        @endif

                        @canany(['etudiants.view', 'enseignants.view', 'parents.view'])
                            <li class="nav-item leskool-sidebar-heading">Vie scolaire</li>
                            @can('etudiants.view')
                                <li class="nav-item">
                                    <a href="{{ route('admin.etudiant.index') }}" class="nav-link {{ request()->routeIs('admin.etudiant.*', 'admin.inscription.*') ? 'menu-active' : '' }}">
                                        <i class="fas fa-user-graduate"></i><span>Gestion des élèves</span>
                                    </a>
                                </li>
                            @endcan
                            @can('enseignants.view')
                                <li class="nav-item">
                                    <a href="{{ route('admin.enseignant.index') }}" class="nav-link {{ request()->routeIs('admin.enseignant.*', 'admin.affectation.*') ? 'menu-active' : '' }}">
                                        <i class="fas fa-chalkboard-teacher"></i><span>Enseignants</span>
                                    </a>
                                </li>
                            @endcan
                            @can('parents.view')
                                <li class="nav-item">
                                    <a href="{{ route('admin.parent.index') }}" class="nav-link {{ request()->routeIs('admin.parent.*') ? 'menu-active' : '' }}">
                                        <i class="fas fa-user-friends"></i><span>Gestion des parents</span>
                                    </a>
                                </li>
                            @endcan
                        @endcanany

                        @canany(['emplois_du_temps.view', 'presences.view', 'evaluations.view', 'evaluations.create', 'bulletins.view'])
                            <li class="nav-item leskool-sidebar-heading">Pédagogie</li>
                            @can('emplois_du_temps.view')
                                <li class="nav-item">
                                    <a href="{{ route('admin.emploi_du_temps.index') }}" class="nav-link {{ request()->routeIs('admin.emploi_du_temps.*') ? 'menu-active' : '' }}">
                                        <i class="fas fa-calendar-week"></i><span>Emploi du temps</span>
                                    </a>
                                </li>
                            @endcan
                            @can('presences.view')
                                <li class="nav-item">
                                    <a href="{{ route('admin.presences.index') }}" class="nav-link {{ request()->routeIs('admin.presences.*') ? 'menu-active' : '' }}">
                                        <i class="fas fa-user-check"></i><span>Présences / Appel</span>
                                    </a>
                                </li>
                            @endcan
                            @canany(['evaluations.view', 'evaluations.create'])
                                @can('evaluations.create')
                                    <li class="nav-item sidebar-nav-item {{ $isTeacherMenuEvalOpen ? 'active' : '' }}">
                                        <a href="#" class="nav-link {{ $isTeacherMenuEvalOpen ? 'menu-active' : '' }}">
                                            <i class="fas fa-clipboard-check"></i><span>Évaluations</span>
                                        </a>
                                        <ul class="nav sub-group-menu {{ $isTeacherMenuEvalOpen ? 'sub-group-active' : '' }}">
                                            @can('evaluations.view')
                                                <li class="nav-item">
                                                    <a href="{{ route('admin.evaluations.index') }}" class="nav-link {{ request()->routeIs('admin.evaluations.index', 'admin.evaluations.show', 'admin.evaluations.edit', 'admin.evaluations.notes.*') ? 'menu-active' : '' }}">
                                                        <i class="fas fa-angle-right"></i>Toutes les évaluations
                                                    </a>
                                                </li>
                                            @endcan
                                            <li class="nav-item">
                                                <a href="{{ route('admin.evaluations.create') }}" class="nav-link {{ request()->routeIs('admin.evaluations.create') ? 'menu-active' : '' }}">
                                                    <i class="fas fa-angle-right"></i>Créer une évaluation
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                @else
                                    <li class="nav-item">
                                        <a href="{{ route('admin.evaluations.index') }}" class="nav-link {{ request()->routeIs('admin.evaluations.*') ? 'menu-active' : '' }}">
                                            <i class="fas fa-clipboard-check"></i><span>Évaluations</span>
                                        </a>
                                    </li>
                                @endcan
                            @endcanany
                            @can('bulletins.view')
                                <li class="nav-item">
                                    <a href="{{ route('admin.bulletins.index') }}" class="nav-link {{ request()->routeIs('admin.bulletins.*') ? 'menu-active' : '' }}">
                                        <i class="fas fa-award"></i><span>Bulletins</span>
                                    </a>
                                </li>
                            @endcan
                        @endcanany

                        @canany(['factures.view', 'frais_scolaires.view'])
                            <li class="nav-item leskool-sidebar-heading">Finances &amp; Comptabilité</li>
                            <li class="nav-item sidebar-nav-item {{ $isSchoolMenuComptabiliteOpen ? 'active' : '' }}">
                                <a href="#" class="nav-link {{ $isSchoolMenuComptabiliteOpen ? 'menu-active' : '' }}">
                                    <i class="fas fa-coins"></i><span>Comptabilité</span>
                                </a>
                                <ul class="nav sub-group-menu {{ $isSchoolMenuComptabiliteOpen ? 'sub-group-active' : '' }}">
                                    @can('factures.view')
                                        <li class="nav-item">
                                            <a href="{{ route('admin.factures.index') }}" class="nav-link {{ request()->routeIs('admin.factures.*') ? 'menu-active' : '' }}">
                                                <i class="fas fa-angle-right"></i>Factures &amp; Paiements
                                            </a>
                                        </li>
                                    @endcan
                                    @can('frais_scolaires.view')
                                        <li class="nav-item">
                                            <a href="{{ route('frais_scolaires.index') }}" class="nav-link {{ request()->routeIs('frais_scolaires.*') ? 'menu-active' : '' }}">
                                                <i class="fas fa-angle-right"></i>Configuration Frais
                                            </a>
                                        </li>
                                    @endcan
                                </ul>
                            </li>
                        @endcanany

                        @if($authUser && (($authUser->can('utilisateurs.view') && !$authUser->can('utilisateurs.view_all_schools')) || $authUser->canAny(['school_roles.view', 'parametres_ecole.view', 'mon_abonnement.view'])))
                            <li class="nav-item leskool-sidebar-heading">Administration</li>
                            @if($authUser->can('utilisateurs.view') && !$authUser->can('utilisateurs.view_all_schools'))
                                <li class="nav-item">
                                    <a href="{{ route('admin.user.index') }}" class="nav-link {{ request()->routeIs('admin.user.*') ? 'menu-active' : '' }}">
                                        <i class="fas fa-users"></i><span>Utilisateurs</span>
                                    </a>
                                </li>
                            @endif
                            @can('school_roles.view')
                                <li class="nav-item">
                                    <a href="{{ route('school.role.index') }}" class="nav-link {{ request()->routeIs('school.role.*') ? 'menu-active' : '' }}">
                                        <i class="fas fa-user-shield"></i><span>Rôles &amp; permissions</span>
                                    </a>
                                </li>
                            @endcan
                            @can('parametres_ecole.view')
                                <li class="nav-item">
                                    <a href="{{ route('parametres_scolaires') }}" class="nav-link {{ request()->routeIs('parametres_scolaires', 'admin.annee.*', 'admin.periodes.*', 'admin.classe.*', 'admin.matiere.*') ? 'menu-active' : '' }}">
                                        <i class="fas fa-cog"></i><span>Configuration scolaires</span>
                                    </a>
                                </li>
                            @endcan
                            @can('mon_abonnement.view')
                                <li class="nav-item">
                                    <a href="{{ route('school.subscription.index') }}" class="nav-link {{ request()->routeIs('school.subscription.*') ? 'menu-active' : '' }}">
                                        <i class="fas fa-file-invoice-dollar"></i><span>Mon abonnement</span>
                                    </a>
                                </li>
                            @endcan
                        @endif
                    </ul>
                </div>
            </div>
            <!-- Sidebar Area End Here -->

            <div class="dashboard-content-one">
                @if($authUser && !$authUser->can('plateforme.bypass_tenant') && $authUser->ecole?->activeSubscription)
                    @php $activeSub = $authUser->ecole->activeSubscription; @endphp
                    @if($activeSub->isInGracePeriod())
                        <div class="alert alert-warning mt-3 mb-2" style="border-radius: 10px; border-left: 4px solid #d97706;">
                            <strong><i class="fas fa-exclamation-triangle mr-1"></i> Période de grâce en cours :</strong>
                            Votre abonnement a expiré le {{ $activeSub->ends_at->format('d/m/Y') }}. Il vous reste <strong>{{ $activeSub->graceDaysRemaining() }} jour(s)</strong> avant le blocage automatique de l'accès.
                            @can('mon_abonnement.view')
                                <a href="{{ route('school.subscription.index') }}" class="ml-2 font-weight-bold text-dark">Voir mon abonnement &rarr;</a>
                            @endcan
                        </div>
                    @elseif($activeSub->isExpiringWarning(7))
                        <div class="alert alert-info mt-3 mb-2" style="border-radius: 10px; border-left: 4px solid #2563eb;">
                            <strong><i class="fas fa-clock mr-1"></i> Rappel d'abonnement :</strong>
                            Votre abonnement arrive à échéance dans <strong>{{ $activeSub->daysRemaining() }} jour(s)</strong> (le {{ $activeSub->ends_at->format('d/m/Y') }}).
                            @can('mon_abonnement.view')
                                <a href="{{ route('school.subscription.index') }}" class="ml-2 font-weight-bold">Voir les détails &rarr;</a>
                            @endcan
                        </div>
                    @endif
                @endif

                @if($errors->any() || session('success') || session('error') || session('warning'))
                    <div id="flash-alerts-container" style="margin: 12px 0 20px;">
                        @if($errors->any())
                            <div class="alert alert-danger d-flex align-items-start justify-content-between mb-2" style="border-radius: 12px; border: none; border-left: 4px solid #ef4444; background: #fef2f2; color: #991b1b; padding: 14px 18px; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.08);">
                                <div class="d-flex align-items-start" style="gap: 10px;">
                                    <i class="fas fa-exclamation-circle mt-1"></i>
                                    <ul class="mb-0 pl-3">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                                <button type="button" class="close ml-3" data-dismiss="alert" onclick="this.parentElement.remove()" aria-label="Fermer" style="color: #991b1b; opacity: 0.7; border: none; background: none; font-size: 20px; line-height: 1;">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        @if(session('success'))
                            <div class="alert alert-success d-flex align-items-center justify-content-between mb-2" style="border-radius: 12px; border: none; border-left: 4px solid #10b981; background: #ecfdf5; color: #065f46; padding: 14px 18px; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.08);">
                                <div class="d-flex align-items-center" style="gap: 10px; font-weight: 600;">
                                    <i class="fas fa-check-circle" style="font-size: 16px;"></i>
                                    <span>{{ session('success') }}</span>
                                </div>
                                <button type="button" class="close ml-3" data-dismiss="alert" onclick="this.parentElement.remove()" aria-label="Fermer" style="color: #065f46; opacity: 0.7; border: none; background: none; font-size: 20px; line-height: 1;">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        @if(session('warning'))
                            <div class="alert alert-warning d-flex align-items-center justify-content-between mb-2" style="border-radius: 12px; border: none; border-left: 4px solid #f59e0b; background: #fffbeb; color: #92400e; padding: 14px 18px; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.08);">
                                <div class="d-flex align-items-center" style="gap: 10px; font-weight: 600;">
                                    <i class="fas fa-exclamation-triangle" style="font-size: 16px;"></i>
                                    <span>{{ session('warning') }}</span>
                                </div>
                                <button type="button" class="close ml-3" data-dismiss="alert" onclick="this.parentElement.remove()" aria-label="Fermer" style="color: #92400e; opacity: 0.7; border: none; background: none; font-size: 20px; line-height: 1;">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger d-flex align-items-center justify-content-between mb-2" style="border-radius: 12px; border: none; border-left: 4px solid #ef4444; background: #fef2f2; color: #991b1b; padding: 14px 18px; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.08);">
                                <div class="d-flex align-items-center" style="gap: 10px; font-weight: 600;">
                                    <i class="fas fa-exclamation-circle" style="font-size: 16px;"></i>
                                    <span>{{ session('error') }}</span>
                                </div>
                                <button type="button" class="close ml-3" data-dismiss="alert" onclick="this.parentElement.remove()" aria-label="Fermer" style="color: #991b1b; opacity: 0.7; border: none; background: none; font-size: 20px; line-height: 1;">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif
                    </div>
                @endif

                @yield('content')

                @if($errors->any() || session('success') || session('error') || session('warning'))
                    <script>
                        (function () {
                            var alerts = document.getElementById('flash-alerts-container');
                            if (!alerts) return;
                            var tableCard = document.querySelector('.dashboard-content-one > .sa-table-card');
                            if (tableCard && tableCard.parentNode) {
                                tableCard.parentNode.insertBefore(alerts, tableCard);
                                return;
                            }
                            var breadcrumbs = document.querySelector('.dashboard-content-one > .breadcrumbs-area');
                            if (breadcrumbs) {
                                breadcrumbs.insertAdjacentElement('afterend', alerts);
                            }
                        })();
                    </script>
                @endif

                <footer class="footer-wrap-layout1 leskool-footer">
                    <div class="copyright">
                        &copy; {{ date('Y') }} <strong>LESKOOL</strong> — <a href="https://www.firme-informatique.com" target="_blank" rel="noopener">Tous droits réservés à FID</a>
                    </div>
                </footer>
            </div>
        </div>
    </div>

    <!-- jquery-->
    <script src="{{ asset('js/jquery-3.3.1.min.js') }}"></script>
    <!-- Plugins js -->
    <script src="{{ asset('js/plugins.js') }}"></script>
    <!-- Popper js -->
    <script src="{{ asset('js/popper.min.js') }}"></script>
    <!-- Bootstrap js -->
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <!-- Moment Js -->
    <script src="{{ asset('js/moment.min.js') }}"></script>
    <!-- Waypoints Js -->
    <script src="{{ asset('js/jquery.waypoints.min.js') }}"></script>
    <!-- Scroll Up Js -->
    <script src="{{ asset('js/jquery.scrollUp.min.js') }}"></script>
    <!-- Full Calender Js -->
    <script src="{{ asset('js/fullcalendar.min.js') }}"></script>
    <!-- Chart Js -->
    <script src="{{ asset('js/Chart.min.js') }}"></script>
    <!-- Custom Js -->
    <script src="{{ asset('js/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        window.__AUTH_PERMISSIONS__ = @json($authPermissions ?? []);
        window.can = function (permission) {
            return Array.isArray(window.__AUTH_PERMISSIONS__) && window.__AUTH_PERMISSIONS__.includes(permission);
        };
    </script>
    @stack('scripts')
</body>

</html>
