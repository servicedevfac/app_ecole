@extends('layouts.app')

@section('title', 'Paramètres Scolaires')

@section('content')
    @php
        $periodesTotal = $periodesCount ?? 0;
        $periodesOuvertes = $periodesOuvertesCount ?? 0;
        $recentAnnees = $annees->take(5);
    @endphp

    <div class="breadcrumbs-area">
        <h3>Configuration Scolaire</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li>Paramètres Scolaires</li>
        </ul>
    </div>

    {{-- Bannière Hero (couleur unie) --}}
    <div class="ps-hero mb-4">
        <div class="ps-hero__left">
            <div class="ps-hero__icon">
                <i class="fas fa-sliders-h"></i>
            </div>
            <div>
                <h2 class="ps-hero__title">Paramètres Scolaires</h2>
                <p class="ps-hero__subtitle">Pilotez les années académiques, périodes d'évaluation, classes, matières et frais de votre établissement.</p>
            </div>
        </div>
        <div class="ps-hero__actions">
            @if(auth()->check() && auth()->user()->ecole_id)
                <a href="{{ route('admin.ecole.settings') }}" class="btn-ps-hero btn-ps-hero--ghost">
                    <i class="fas fa-school mr-2"></i>Paramètres de l'école
                </a>
            @endif
            <a href="{{ route('admin.annee.create') }}" class="btn-ps-hero btn-ps-hero--accent">
                <i class="fas fa-plus mr-2"></i>Nouvelle Année
            </a>
        </div>
    </div>

    {{-- 4 Cartes KPI statiques --}}
    <div class="row mb-4">
        <div class="col-xl-3 col-sm-6 col-12 mb-3">
            <div class="ps-kpi-card">
                <div class="ps-kpi-card__icon ps-kpi-icon--blue">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div>
                    <div class="ps-kpi-card__label">Années scolaires</div>
                    <div class="ps-kpi-card__value">{{ $anneesCount }}</div>
                    <div class="ps-kpi-card__meta">Sessions enregistrées</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 col-12 mb-3">
            <div class="ps-kpi-card">
                <div class="ps-kpi-card__icon ps-kpi-icon--green">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <div class="ps-kpi-card__label">Périodes scolaires</div>
                    <div class="ps-kpi-card__value">{{ $periodesTotal }}</div>
                    <div class="ps-kpi-card__meta">dont {{ $periodesOuvertes }} ouverte(s)</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 col-12 mb-3">
            <div class="ps-kpi-card">
                <div class="ps-kpi-card__icon ps-kpi-icon--amber">
                    <i class="fas fa-chalkboard"></i>
                </div>
                <div>
                    <div class="ps-kpi-card__label">Classes</div>
                    <div class="ps-kpi-card__value">{{ $classesCount }}</div>
                    <div class="ps-kpi-card__meta">{{ $niveauxCount }} niveau(x) &bull; {{ $cyclesCount }} cycle(s)</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 col-12 mb-3">
            <div class="ps-kpi-card">
                <div class="ps-kpi-card__icon ps-kpi-icon--indigo">
                    <i class="fas fa-book-open"></i>
                </div>
                <div>
                    <div class="ps-kpi-card__label">Matières</div>
                    <div class="ps-kpi-card__value">{{ $matieresCount }}</div>
                    <div class="ps-kpi-card__meta">{{ $enseignantsCount }} enseignant(s)</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Ligne centrale : Année Active + Modules de Gestion --}}
    <div class="row">
        {{-- Année Scolaire Active --}}
        <div class="col-xl-5 col-12 mb-4">
            <div class="card height-auto sa-table-card h-100">
                <div class="card-body">
                    <div class="sa-table-header">
                        <div>
                            <h4 class="mb-1">Année Scolaire Active</h4>
                            <p class="sa-subtitle mb-0">Session de référence actuellement ouverte.</p>
                        </div>
                        @if($anneeActive)
                            <span class="sa-badge sa-badge-success">
                                <i class="fas fa-circle" style="font-size: 7px;"></i> Active
                            </span>
                        @endif
                    </div>

                    @if($anneeActive)
                        @php
                            $debutActive = $anneeActive->date_debut ? \Carbon\Carbon::parse($anneeActive->date_debut)->format('d/m/Y') : '—';
                            $finActive = $anneeActive->date_fin ? \Carbon\Carbon::parse($anneeActive->date_fin)->format('d/m/Y') : '—';
                        @endphp
                        <div class="ps-active-year-box mb-4">
                            <div class="ps-active-year-label">Session d'études actuelle</div>
                            <div class="ps-active-year-value">{{ $anneeActive->annee }}</div>
                            <div class="ps-active-year-dates">
                                <div>
                                    <span>Début</span>
                                    <strong>{{ $debutActive }}</strong>
                                </div>
                                <div class="ps-date-divider"></div>
                                <div>
                                    <span>Fin</span>
                                    <strong>{{ $finActive }}</strong>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-column" style="gap: 10px;">
                            <a href="{{ route('admin.annee.show', $anneeActive->id) }}" class="btn-ps-primary">
                                <i class="fas fa-chart-pie mr-2"></i>Statistiques complètes de l'année
                            </a>
                            <a href="{{ route('admin.annee.index') }}" class="btn-ps-secondary">
                                <i class="fas fa-history mr-2"></i>Toutes les sessions scolaires
                            </a>
                        </div>
                    @else
                        <div class="ps-empty-active">
                            <div class="ps-empty-active__icon">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <h5>Aucune année scolaire active</h5>
                            <p>Créez ou activez une année scolaire pour commencer les inscriptions et évaluations.</p>
                            <div class="d-flex justify-content-center flex-wrap" style="gap: 10px;">
                                <a href="{{ route('admin.annee.create') }}" class="btn-ps-primary" style="width: auto; padding: 0 18px;">
                                    <i class="fas fa-plus mr-2"></i>Créer une année
                                </a>
                                <a href="{{ route('admin.annee.index') }}" class="btn-ps-secondary" style="width: auto; padding: 0 18px;">
                                    Gérer les années
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Modules de Gestion --}}
        <div class="col-xl-7 col-12 mb-4">
            <div class="card height-auto sa-table-card h-100">
                <div class="card-body">
                    <div class="sa-table-header">
                        <div>
                            <h4 class="mb-1">Modules de Gestion</h4>
                            <p class="sa-subtitle mb-0">Accès rapide aux référentiels académiques et financiers.</p>
                        </div>
                    </div>

                    <div class="ps-modules-grid">
                        <a href="{{ route('admin.annee.index') }}" class="ps-module-tile">
                            <div class="ps-module-tile__icon ps-kpi-icon--blue">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div class="ps-module-tile__body">
                                <div class="ps-module-tile__title">Années</div>
                                <div class="ps-module-tile__desc">Sessions &amp; clôtures</div>
                                <div class="ps-module-tile__count">{{ $anneesCount }} session(s)</div>
                            </div>
                        </a>

                        <a href="{{ route('admin.periodes.index') }}" class="ps-module-tile">
                            <div class="ps-module-tile__icon ps-kpi-icon--green">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="ps-module-tile__body">
                                <div class="ps-module-tile__title">Périodes</div>
                                <div class="ps-module-tile__desc">Trimestres &amp; semestres</div>
                                <div class="ps-module-tile__count">{{ $periodesTotal }} période(s)</div>
                            </div>
                        </a>

                        <a href="{{ route('admin.classe.index') }}" class="ps-module-tile">
                            <div class="ps-module-tile__icon ps-kpi-icon--amber">
                                <i class="fas fa-school"></i>
                            </div>
                            <div class="ps-module-tile__body">
                                <div class="ps-module-tile__title">Classes</div>
                                <div class="ps-module-tile__desc">Niveaux &amp; salles</div>
                                <div class="ps-module-tile__count">{{ $classesCount }} classe(s)</div>
                            </div>
                        </a>

                        <a href="{{ route('admin.matiere.index') }}" class="ps-module-tile">
                            <div class="ps-module-tile__icon ps-kpi-icon--indigo">
                                <i class="fas fa-book-open"></i>
                            </div>
                            <div class="ps-module-tile__body">
                                <div class="ps-module-tile__title">Matières</div>
                                <div class="ps-module-tile__desc">Programmes &amp; codes</div>
                                <div class="ps-module-tile__count">{{ $matieresCount }} matière(s)</div>
                            </div>
                        </a>

                        <a href="{{ route('frais_scolaires.index') }}" class="ps-module-tile">
                            <div class="ps-module-tile__icon ps-kpi-icon--rose">
                                <i class="fas fa-coins"></i>
                            </div>
                            <div class="ps-module-tile__body">
                                <div class="ps-module-tile__title">Frais scolaires</div>
                                <div class="ps-module-tile__desc">Inscription &amp; scolarité</div>
                                <div class="ps-module-tile__count">Grille tarifaire</div>
                            </div>
                        </a>

                        <a href="{{ route('admin.emploi_du_temps.index') }}" class="ps-module-tile">
                            <div class="ps-module-tile__icon ps-kpi-icon--cyan">
                                <i class="fas fa-calendar-week"></i>
                            </div>
                            <div class="ps-module-tile__body">
                                <div class="ps-module-tile__title">Emploi du temps</div>
                                <div class="ps-module-tile__desc">Créneaux &amp; horaires</div>
                                <div class="ps-module-tile__count">Planning des cours</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Sessions scolaires récentes --}}
    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h4 class="mb-1">Sessions scolaires récentes</h4>
                    <p class="sa-subtitle mb-0">Aperçu des 5 dernières années scolaires enregistrées.</p>
                </div>
                <a href="{{ route('admin.annee.index') }}" class="btn-ps-secondary" style="width: auto; height: 36px; padding: 0 14px; font-size: 13px;">
                    Voir toutes les années <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>

            <div class="sa-table-wrap">
                <table class="table sa-table">
                    <thead>
                        <tr>
                            <th>Année</th>
                            <th>Date de début</th>
                            <th>Date de fin</th>
                            <th>Statut</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentAnnees as $item)
                            @php
                                $itemActive = in_array($item->status, ['active', 'actif'], true);
                                $itemArchived = $item->status === 'archived';
                                $itemStatusLabel = $itemActive ? 'Active' : ($itemArchived ? 'Archivée' : 'Inactive');
                                $itemBadge = $itemActive ? 'sa-badge-success' : ($itemArchived ? 'sa-badge-muted' : 'sa-badge-warning');
                                $itemDebut = $item->date_debut ? \Carbon\Carbon::parse($item->date_debut)->format('d/m/Y') : '—';
                                $itemFin = $item->date_fin ? \Carbon\Carbon::parse($item->date_fin)->format('d/m/Y') : '—';
                            @endphp
                            <tr>
                                <td style="font-weight: 700; color: #0f172a;">{{ $item->annee }}</td>
                                <td style="font-size: 13.5px; color: #334155;">{{ $itemDebut }}</td>
                                <td style="font-size: 13.5px; color: #334155;">{{ $itemFin }}</td>
                                <td>
                                    <span class="sa-badge {{ $itemBadge }}">
                                        <i class="fas fa-circle" style="font-size: 7px;"></i> {{ $itemStatusLabel }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <div class="sa-actions">
                                        <a href="{{ route('admin.annee.show', $item->id) }}" class="sa-action-btn sa-action-view" title="Statistiques complètes">
                                            <i class="fas fa-chart-pie"></i>
                                        </a>
                                        <a href="{{ route('admin.annee.edit', $item->id) }}" class="sa-action-btn sa-action-edit" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="sa-empty">
                                    <i class="fas fa-calendar-times"></i>
                                    Aucune année scolaire enregistrée.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        .ps-hero {
            background: #042954;
            border-radius: 16px;
            padding: 24px 28px;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 18px;
            box-shadow: 0 10px 24px rgba(4, 41, 84, 0.14);
        }

        .ps-hero__left {
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1 1 320px;
        }

        .ps-hero__icon {
            width: 54px;
            height: 54px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.24);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: #ffffff;
            flex-shrink: 0;
        }

        .ps-hero__title {
            margin: 0 0 4px 0;
            font-size: 21px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.25;
        }

        .ps-hero__subtitle {
            margin: 0;
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.86);
            line-height: 1.5;
        }

        .ps-hero__actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn-ps-hero {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 42px;
            padding: 0 18px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none !important;
            transition: background 0.15s ease, transform 0.15s ease;
        }

        .btn-ps-hero--accent {
            background: #ffae01;
            color: #042954 !important;
            font-weight: 700;
        }

        .btn-ps-hero--accent:hover {
            background: #f59e0b;
            transform: translateY(-1px);
        }

        .btn-ps-hero--ghost {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.26);
            color: #ffffff !important;
        }

        .btn-ps-hero--ghost:hover {
            background: rgba(255, 255, 255, 0.24);
            transform: translateY(-1px);
        }

        .ps-kpi-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            height: 100%;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        }

        .ps-kpi-card__icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .ps-kpi-icon--blue { background: #eff6ff; color: #1d4ed8; }
        .ps-kpi-icon--green { background: #ecfdf5; color: #059669; }
        .ps-kpi-icon--amber { background: #fffbeb; color: #d97706; }
        .ps-kpi-icon--indigo { background: #eef2ff; color: #4338ca; }
        .ps-kpi-icon--rose { background: #fff1f2; color: #e11d48; }
        .ps-kpi-icon--cyan { background: #ecfeff; color: #0891b2; }

        .ps-kpi-card__label {
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #64748b;
            margin-bottom: 4px;
        }

        .ps-kpi-card__value {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }

        .ps-kpi-card__meta {
            font-size: 12px;
            color: #64748b;
            margin-top: 3px;
        }

        .ps-active-year-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #059669;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
        }

        .ps-active-year-label {
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            margin-bottom: 6px;
        }

        .ps-active-year-value {
            font-size: 30px;
            font-weight: 800;
            color: #042954;
            line-height: 1.2;
            margin-bottom: 16px;
        }

        .ps-active-year-dates {
            display: flex;
            align-items: center;
            justify-content: space-around;
            padding-top: 14px;
            border-top: 1px solid #e2e8f0;
        }

        .ps-active-year-dates span {
            display: block;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: #64748b;
            margin-bottom: 2px;
        }

        .ps-active-year-dates strong {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
        }

        .ps-date-divider {
            width: 1px;
            height: 30px;
            background: #cbd5e1;
        }

        .btn-ps-primary {
            width: 100%;
            height: 42px;
            border-radius: 10px;
            background: #042954;
            color: #ffffff !important;
            font-size: 13.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none !important;
            transition: background 0.15s ease;
        }

        .btn-ps-primary:hover {
            background: #0b3d7a;
        }

        .btn-ps-secondary {
            width: 100%;
            height: 42px;
            border-radius: 10px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #334155 !important;
            font-size: 13.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none !important;
            transition: background 0.15s ease;
        }

        .btn-ps-secondary:hover {
            background: #f1f5f9;
        }

        .ps-empty-active {
            text-align: center;
            padding: 26px 16px;
        }

        .ps-empty-active__icon {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background: #fffbeb;
            color: #d97706;
            font-size: 22px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
        }

        .ps-empty-active h5 {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
        }

        .ps-empty-active p {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 18px;
        }

        .ps-modules-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }

        .ps-module-tile {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 16px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            text-decoration: none !important;
            transition: transform 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .ps-module-tile:hover {
            transform: translateY(-2px);
            border-color: #94a3b8;
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.06);
        }

        .ps-module-tile__icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            flex-shrink: 0;
        }

        .ps-module-tile__title {
            font-size: 14.5px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.25;
        }

        .ps-module-tile__desc {
            font-size: 12px;
            color: #64748b;
            margin-top: 2px;
        }

        .ps-module-tile__count {
            font-size: 12px;
            font-weight: 700;
            color: #042954;
            margin-top: 6px;
        }

        @media (max-width: 991px) {
            .ps-modules-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 575px) {
            .ps-hero {
                padding: 20px;
            }

            .ps-hero__title {
                font-size: 18px;
            }

            .ps-modules-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection
