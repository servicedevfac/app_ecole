<!doctype html>
<html class="no-js" lang=""> 
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>SGS</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ url('img/favicon.png') }}">
    <!-- Normalize CSS -->
    <link rel="stylesheet" href="{{ url('css/normalize.css') }}">
    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ url('css/main.css') }}">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ url('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="{{ url('css/all.min.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>

    <!-- Flaticon CSS -->
    <link rel="stylesheet" href="{{ url('fonts/flaticon.css') }}">
    <!-- Full Calender CSS -->
    <link rel="stylesheet" href="{{ url('css/fullcalendar.min.css') }}">
    <!-- Animate CSS -->
    <link rel="stylesheet" href="{{ url('css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ url('css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ url('css/datepicker.min.css') }}">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ url('style.css') }}">
    <!-- Modernize js -->
    <script src="{{ url('js/modernizr-3.6.0.min.js') }}"></script>
</head>

<body>
    <!-- Preloader Start Here -->
    <div id="preloader"></div>
    <!-- Preloader End Here -->
    <div id="wrapper" class="wrapper bg-ash">
        <!-- Header Menu Area Start Here -->
        <div class="navbar navbar-expand-md header-menu-one bg-white">
            <div class="nav-bar-header-one bg-white">
                <div class="header-logo">
                    <a href="{{ route('dashboard') }}" style="padding: 8px 0;">
                        <span style="background: #ffffff; padding: 5px 12px; border-radius: 8px; display: inline-flex; align-items: center; box-shadow: 0 2px 6px rgba(0,0,0,0.08);">
                            <img src="{{ asset('img/logo-leskool.png') }}" alt="LESKOOL" style="height: 32px; width: auto; display: block;">
                        </span>
                    </a>
                </div>
                <div class="toggle-button sidebar-toggle">
                    <button type="button" class="item-link">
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
                    data-target="#mobile-navbar" aria-expanded="false">
                    <i class="far fa-arrow-alt-circle-down"></i>
                </button>
                <button type="button" class="navbar-toggler sidebar-toggle-mobile">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            <div class="header-main-menu collapse navbar-collapse justify-content-end" id="mobile-navbar">

                <ul class="navbar-nav">
                    <li class="navbar-item dropdown header-admin">
                        <a class="navbar-nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown"
                            aria-expanded="false">
                            <div class="admin-title">
                                <h5 class="item-title">{{ Auth::user()?->name }}</h5>
                                <span>{{ Auth::user()?->role }}</span>
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <div class="item-header">
                                <h6 class="item-title">{{ Auth::user()?->name }}</h6>
                            </div>
                            <div class="item-content">
                                <ul class="settings-list">
                                    <li><a href="{{ auth()->user()->hasRole('parent') ? route('parent.profile') : '#' }}"><i class="flaticon-user"></i>Mon Profil</a></li>
                                    <li><a href="#"><i class="flaticon-list"></i>Tâches</a></li>
                                    <li><a href="#"><i
                                                class="flaticon-chat-comment-oval-speech-bubble-with-text-lines"></i>Message</a>
                                    </li>
                                    @if(auth()->check() && auth()->user()->hasRole('Super Admin'))
                                        <li><a href="{{ route('admin.user.edit', Auth::user()?->id) }}"><i
                                                    class="flaticon-gear-loading"></i>Paramètres du compte</a></li>
                                    @endif

                                    <form id="logout-form" method="POST" action="{{ route('logout') }}"
                                        style="display: none;">
                                        @csrf
                                    </form>
                                    <li>
                                        <a href="{{ route('logout') }}"
                                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            <i class="flaticon-turn-off"></i>Se déconnecter
                                        </a>
                                    </li>
                                </ul>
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
                        @role('Super Admin')
                        @can('utilisateurs.view')
                            <li class="nav-item text-muted px-3 mt-3 mb-1"
                                style="font-size: 10px; text-transform: uppercase; letter-spacing: 1px; font-weight: 800;">
                                Espace Superadmin
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'menu-active' : '' }}"><i
                                        class="fas fa-chart-line"></i><span>Tableau de bord</span></a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.ecole.index') }}" class="nav-link {{ request()->routeIs('admin.ecole.*') ? 'menu-active' : '' }}"><i
                                        class="fas fa-school"></i><span>Écoles</span></a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.user.index') }}" class="nav-link {{ request()->routeIs('admin.user.*') ? 'menu-active' : '' }}"><i
                                        class="fas fa-user-tie"></i><span>Comptes directeurs</span></a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.role.index') }}" class="nav-link {{ request()->routeIs('admin.role.*') ? 'menu-active' : '' }}"><i
                                        class="fas fa-user-shield"></i><span>Rôles & permissions</span></a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.subscriptions.index') }}" class="nav-link {{ request()->routeIs('admin.subscriptions.*', 'admin.plans.*', 'admin.ecole_payments.*') ? 'menu-active' : '' }}"><i
                                        class="fas fa-file-invoice-dollar"></i><span>Abonnements</span></a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.audit_logs.index') }}" class="nav-link {{ request()->routeIs('admin.audit_logs.*') ? 'menu-active' : '' }}"><i
                                        class="fas fa-clipboard-list"></i><span>Journal d'audits</span></a>
                            </li>
                        @endcan
                        @endrole

                        @role('enseignant')
                        {{-- MENU ENSEIGNANT --}}
                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}" class="nav-link"><i
                                    class="flaticon-calendar"></i><span>Tableau de bord</span></a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.emploi_du_temps.index') }}" class="nav-link"><i
                                    class="flaticon-calendar"></i><span>Mon Emploi du temps</span></a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.presences.index') }}" class="nav-link"><i
                                    class="fas fa-user-check"></i><span>Présences / Appel</span></a>
                        </li>
                        <li class="nav-item sidebar-nav-item">
                            <a href="#" class="nav-link"><i class="flaticon-shopping-list"></i><span>Mes
                                    Évaluations</span></a>
                            <ul class="nav sub-group-menu">
                                <li class="nav-item">
                                    <a href="{{ route('admin.evaluations.index') }}" class="nav-link"><i
                                            class="fas fa-angle-right"></i>Toutes les évaluations</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.evaluations.create') }}" class="nav-link"><i
                                            class="fas fa-angle-right"></i>Créer une évaluation</a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.bulletins.index') }}" class="nav-link"><i
                                    class="flaticon-script"></i><span>Bulletins & Notes</span></a>
                        </li>
                        @endrole
                        @role('parent')
                        {{-- MENU PARENT --}}
                        <li class="nav-item text-muted px-3 mt-3 mb-1"
                                style="font-size: 10px; text-transform: uppercase; letter-spacing: 1px; font-weight: 800;">
                                Mon Espace Parent
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('parent.dashboard') }}" class="nav-link"><i
                                    class="flaticon-dashboard"></i><span>Tableau de bord</span></a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('parent.notes') }}" class="nav-link"><i
                                    class="flaticon-script"></i><span>Notes de l'enfant</span></a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('parent.presences') }}" class="nav-link"><i
                                    class="fas fa-user-check"></i><span>Présences & Absences</span></a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('parent.emploi') }}" class="nav-link"><i
                                    class="flaticon-calendar"></i><span>Emploi du Temps</span></a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('parent.factures') }}" class="nav-link"><i
                                    class="flaticon-technological"></i><span>Factures & Paiements</span></a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('parent.documents') }}" class="nav-link"><i
                                    class="flaticon-copy"></i><span>Documents</span></a>
                        </li>
                        @endrole
                        @role('Comptable')
                        {{-- MENU COMPTABLE --}}
                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}" class="nav-link"><i
                                    class="flaticon-dashboard"></i><span>Tableau de bord</span></a>
                        </li>
                        <li class="nav-item sidebar-nav-item">
                            <a href="#" class="nav-link"><i
                                    class="flaticon-technological"></i><span>Comptabilité</span></a>
                            <ul class="nav sub-group-menu">
                                <li class="nav-item">
                                    <a href="{{ route('admin.factures.index') }}" class="nav-link"><i
                                            class="fas fa-angle-right"></i>Factures & Paiements</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('frais_scolaires.index') }}" class="nav-link"><i
                                            class="fas fa-angle-right"></i>Configuration Frais</a>
                                </li>
                            </ul>
                        </li>
                        @endrole

                        @if(auth()->check() && !auth()->user()->hasRole('Super Admin') && !auth()->user()->hasRole('enseignant') && !auth()->user()->hasRole('parent') && !auth()->user()->hasRole('Comptable'))
                            {{-- MENU SCOLAIRE (ADMIN ÉCOLE & STAFF) --}}
                            <li class="nav-item">
                                <a href="{{ route('dashboard') }}" class="nav-link"><i
                                        class="flaticon-calendar"></i><span>Tableau de bord</span></a>
                            </li>
                            @can('etudiants.view')
                                <li class="nav-item sidebar-nav-item">
                                    <a href="#" class="nav-link"><i class="flaticon-classmates"></i><span>Élèves</span></a>
                                    <ul class="nav sub-group-menu">
                                        <li class="nav-item">
                                            <a href="{{ route('admin.etudiant.index') }}" class="nav-link"><i
                                                    class="fas fa-angle-right"></i>Gestion / Inscriptions</a>
                                        </li>
                                        @can('etudiants.create')
                                            <li class="nav-item">
                                                <a href="{{ route('admin.etudiant.create') }}" class="nav-link"><i
                                                        class="fas fa-angle-right"></i>Ajouter un élève</a>
                                            </li>
                                        @endcan
                                    </ul>
                                </li>
                            @endcan
                            @role('staff|admin')
                            <li class="nav-item sidebar-nav-item">
                                <a href="#" class="nav-link"><i
                                        class="flaticon-multiple-users-silhouette"></i><span>Enseignants</span></a>
                                <ul class="nav sub-group-menu">
                                    <li class="nav-item">
                                        <a href="{{ route('admin.enseignant.index') }}" class="nav-link"><i
                                                class="fas fa-angle-right"></i>Tous les enseignants</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.enseignant.create') }}" class="nav-link"><i
                                                class="fas fa-angle-right"></i>Ajouter un enseignant</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.affectation.create') }}" class="nav-link"><i
                                                class="fas fa-angle-right"></i>Affecter à une classe</a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item sidebar-nav-item">
                                <a href="#" class="nav-link"><i class="flaticon-technological"></i><span>Parents</span></a>
                                <ul class="nav sub-group-menu">
                                    <li class="nav-item">
                                        <a href="{{ route('admin.parent.index') }}" class="nav-link"><i
                                                class="fas fa-angle-right"></i>Tous les parents</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.parent.create') }}" class="nav-link"><i
                                                class="fas fa-angle-right"></i>Ajouter un parent</a>
                                    </li>
                                </ul>
                            </li>
                            @endrole
                            <li class="nav-item">
                                <a href="{{ route('admin.emploi_du_temps.index') }}" class="nav-link"><i
                                        class="flaticon-calendar"></i><span>Emploi du temps</span></a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.presences.index') }}" class="nav-link"><i
                                        class="fas fa-user-check"></i><span>Présences / Appel</span></a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.evaluations.index') }}" class="nav-link"><i
                                        class="flaticon-shopping-list"></i><span>Évaluations</span></a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.bulletins.index') }}" class="nav-link"><i
                                        class="flaticon-script"></i><span>Bulletins</span></a>
                            </li>
                            @can('paiements.view')
                                <li class="nav-item sidebar-nav-item">
                                    <a href="#" class="nav-link"><i
                                            class="flaticon-technological"></i><span>Comptabilité</span></a>
                                    <ul class="nav sub-group-menu">
                                        <li class="nav-item">
                                            <a href="{{ route('admin.factures.index') }}" class="nav-link"><i
                                                    class="fas fa-angle-right"></i>Factures & Paiements</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ route('frais_scolaires.index') }}" class="nav-link"><i
                                                    class="fas fa-angle-right"></i>Configuration Frais</a>
                                        </li>
                                    </ul>
                                </li>
                            @endcan
                            <li class="nav-item">
                                <a href="{{ route('admin.user.index') }}" class="nav-link"><i
                                        class="fas fa-users"></i><span>Utilisateurs</span></a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.ecole.settings') }}" class="nav-link"><i
                                        class="fas fa-school"></i><span>Paramètres de l'école</span></a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('parametres_scolaires') }}" class="nav-link"><i
                                        class="fas fa-cogs"></i><span>Calendrier & Périodes</span></a>
                            </li>
                            @if(auth()->user()->hasRole('admin'))
                                <li class="nav-item">
                                    <a href="{{ route('school.subscription.index') }}" class="nav-link {{ request()->routeIs('school.subscription.*') ? 'menu-active' : '' }}"><i
                                            class="fas fa-file-invoice-dollar"></i><span>Mon abonnement</span></a>
                                </li>
                            @endif
                        @endif
                    </ul>
                </div>
                <!-- Sidebar Area End Here -->
            </div>
            <div class="dashboard-content-one">

                @if(auth()->check() && !auth()->user()->hasRole('Super Admin') && auth()->user()->ecole?->activeSubscription)
                    @php $activeSub = auth()->user()->ecole->activeSubscription; @endphp
                    @if($activeSub->isInGracePeriod())
                        <div class="alert alert-warning mt-3 mb-2" style="border-radius: 10px; border-left: 4px solid #d97706;">
                            <strong><i class="fas fa-exclamation-triangle mr-1"></i> Période de grâce en cours :</strong>
                            Votre abonnement a expiré le {{ $activeSub->ends_at->format('d/m/Y') }}. Il vous reste <strong>{{ $activeSub->graceDaysRemaining() }} jour(s)</strong> avant le blocage automatique de l'accès.
                            @if(auth()->user()->hasRole('admin'))
                                <a href="{{ route('school.subscription.index') }}" class="ml-2 font-weight-bold text-dark">Voir mon abonnement &rarr;</a>
                            @endif
                        </div>
                    @elseif($activeSub->isExpiringWarning(7))
                        <div class="alert alert-info mt-3 mb-2" style="border-radius: 10px; border-left: 4px solid #2563eb;">
                            <strong><i class="fas fa-clock mr-1"></i> Rappel d'abonnement :</strong>
                            Votre abonnement arrive à échéance dans <strong>{{ $activeSub->daysRemaining() }} jour(s)</strong> (le {{ $activeSub->ends_at->format('d/m/Y') }}).
                            @if(auth()->user()->hasRole('admin'))
                                <a href="{{ route('school.subscription.index') }}" class="ml-2 font-weight-bold">Voir les détails &rarr;</a>
                            @endif
                        </div>
                    @endif
                @endif

                @if($errors->any() || session('success') || session('error'))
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
                @if($errors->any() || session('success') || session('error'))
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

               <footer class="footer-wrap-layout1">
                    <div class="copyright">© Copyrights <a href="https://www.firme-informatique.com" target="_blank">Tous droits réservés à FID</a> 2026</div>
                </footer>
                <!-- Footer Area End Here -->
            </div>
        </div>
    </div>


    <!-- jquery-->
    <script src="{{ url('js/jquery-3.3.1.min.js') }}"></script>
    <!-- Plugins js -->
    <script src="{{ url('js/plugins.js') }}"></script>
    <!-- Popper js -->
    <script src="{{ url('js/popper.min.js') }}"></script>
    <!-- Bootstrap js -->
    <script src="{{ url('js/bootstrap.min.js') }}"></script>
    <!-- Counterup Js -->
    <script src="{{ url('js/jquery.counterup.min.js') }}"></script>
    <!-- Moment Js -->
    <script src="{{ url('js/moment.min.js') }}"></script>
    <!-- Waypoints Js -->
    <script src="{{ url('js/jquery.waypoints.min.js') }}"></script>
    <!-- Scroll Up Js -->
    <script src="{{ url('js/jquery.scrollUp.min.js') }}"></script>
    <!-- Full Calender Js -->
    <script src="{{ url('js/fullcalendar.min.js') }}"></script>
    <!-- Chart Js -->
    <script src="{{ url('js/Chart.min.js') }}"></script>
    <!-- Custom Js -->
    <script src="{{ url('js/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    @stack('scripts')
</body>

</html>