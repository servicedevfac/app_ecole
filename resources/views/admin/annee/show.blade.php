@extends('layouts.app')

@section('title', 'Statistiques — Année ' . $annee->annee)

@section('content')
    @php
        $isActive = in_array($annee->status, ['active', 'actif'], true);
        $isArchived = $annee->status === 'archived';
        $statusLabel = $isActive ? 'Active' : ($isArchived ? 'Archivée' : 'Inactive');
        $debutStr = $annee->date_debut ? \Carbon\Carbon::parse($annee->date_debut)->format('d/m/Y') : '—';
        $finStr = $annee->date_fin ? \Carbon\Carbon::parse($annee->date_fin)->format('d/m/Y') : '—';

        $garconsPct = $totalEleves > 0 ? round(($garcons / $totalEleves) * 100, 1) : 0;
        $fillesPct = $totalEleves > 0 ? round(($filles / $totalEleves) * 100, 1) : 0;
        $recouvrementBarPct = min(100, max(0, $tauxRecouvrement));
    @endphp

    <div class="breadcrumbs-area d-print-none">
        <h3>Statistiques de l'année scolaire</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li><a href="{{ route('admin.annee.index') }}">Années scolaires</a></li>
            <li>{{ $annee->annee }}</li>
        </ul>
    </div>

    {{-- Bannière Hero (couleur unie) --}}
    <div class="ans-hero mb-4">
        <div class="ans-hero__left">
            <div class="ans-hero__icon">
                <i class="fas fa-chart-pie"></i>
            </div>
            <div>
                <h2 class="ans-hero__title">Année scolaire {{ $annee->annee }}</h2>
                <div class="ans-hero__badges">
                    <span class="ans-hero-badge">
                        <i class="fas fa-calendar-day mr-1"></i>Du {{ $debutStr }} au {{ $finStr }}
                    </span>
                    <span class="ans-hero-badge {{ $isActive ? 'ans-hero-badge--success' : ($isArchived ? 'ans-hero-badge--muted' : 'ans-hero-badge--warning') }}">
                        <i class="fas fa-circle mr-1" style="font-size: 7px;"></i>{{ $statusLabel }}
                    </span>
                    <span class="ans-hero-badge">
                        <i class="fas fa-layer-group mr-1"></i>{{ $periodes->count() }} période(s)
                    </span>
                </div>
            </div>
        </div>

        <div class="ans-hero__actions d-print-none">
            <a href="{{ route('admin.bulletins.index', ['annee_scolaire_id' => $annee->id]) }}" class="btn-ans-hero btn-ans-hero--accent">
                <i class="fas fa-file-alt mr-2"></i>Bulletins
            </a>
            <a href="{{ route('admin.annee.edit', $annee->id) }}" class="btn-ans-hero btn-ans-hero--ghost">
                <i class="fas fa-edit mr-2"></i>Modifier
            </a>

            @if($isActive)
                <form action="{{ route('admin.annee.cloturer', $annee->id) }}" method="POST"
                    onsubmit="return confirm('Êtes-vous sûr de vouloir clôturer cette année ? Cela la rendra en lecture seule.');"
                    style="margin: 0; display: inline;">
                    @csrf
                    <button type="submit" class="btn-ans-hero btn-ans-hero--warning">
                        <i class="fas fa-lock mr-2"></i>Clôturer &amp; Archiver
                    </button>
                </form>
            @elseif($isArchived)
                <a href="{{ route('admin.annee.export_zip', $annee->id) }}" class="btn-ans-hero btn-ans-hero--ghost">
                    <i class="fas fa-file-archive mr-2"></i>Exporter ZIP
                </a>
            @else
                <form action="{{ route('admin.annee.activate', $annee->id) }}" method="POST"
                    onsubmit="return confirm('Confirmer l\'activation de cette année scolaire ?');"
                    style="margin: 0; display: inline;">
                    @csrf
                    <button type="submit" class="btn-ans-hero btn-ans-hero--success">
                        <i class="fas fa-check mr-2"></i>Activer
                    </button>
                </form>
            @endif

            <button type="button" onclick="window.print()" class="btn-ans-hero btn-ans-hero--ghost">
                <i class="fas fa-print mr-2"></i>Imprimer
            </button>
            <a href="{{ route('admin.annee.index') }}" class="btn-ans-hero btn-ans-hero--ghost">
                <i class="fas fa-arrow-left mr-2"></i>Retour
            </a>
        </div>
    </div>

    {{-- 4 Cartes KPI principales (sans animation de compteur) --}}
    <div class="row mb-4">
        <div class="col-xl-3 col-sm-6 col-12 mb-3">
            <div class="ans-kpi-card">
                <div class="ans-kpi-card__icon ans-kpi-icon--blue">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <div>
                    <div class="ans-kpi-card__label">Élèves inscrits</div>
                    <div class="ans-kpi-card__value">{{ number_format($totalEleves, 0, ',', ' ') }}</div>
                    <div class="ans-kpi-card__meta">
                        {{ $inscriptionsActives }} inscription(s) active(s) &bull; {{ $classesActivesCount }} classe(s)
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 col-12 mb-3">
            <div class="ans-kpi-card">
                <div class="ans-kpi-card__icon ans-kpi-icon--green">
                    <i class="fas fa-coins"></i>
                </div>
                <div>
                    <div class="ans-kpi-card__label">Recettes encaissées</div>
                    <div class="ans-kpi-card__value">{{ number_format($montantEncaisse, 0, ',', ' ') }} <span class="ans-kpi-unit">FCFA</span></div>
                    <div class="ans-kpi-card__meta">
                        Recouvrement : <strong>{{ $tauxRecouvrement }}%</strong> ({{ $nombrePaiements }} paiement(s))
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 col-12 mb-3">
            <div class="ans-kpi-card">
                <div class="ans-kpi-card__icon ans-kpi-icon--indigo">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div>
                    <div class="ans-kpi-card__label">Moyenne générale (/20)</div>
                    <div class="ans-kpi-card__value">
                        {{ $moyenneGenerale !== null ? number_format($moyenneGenerale, 2, ',', ' ') : '—' }}
                        @if($moyenneGenerale !== null)
                            <span class="ans-kpi-unit">/ 20</span>
                        @endif
                    </div>
                    <div class="ans-kpi-card__meta">
                        @if($tauxReussite !== null)
                            Réussite : <strong>{{ $tauxReussite }}%</strong> ({{ $totalNotes }} note(s))
                        @else
                            Aucune note enregistrée
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 col-12 mb-3">
            <div class="ans-kpi-card">
                <div class="ans-kpi-card__icon ans-kpi-icon--amber">
                    <i class="fas fa-user-check"></i>
                </div>
                <div>
                    <div class="ans-kpi-card__label">Taux de présence</div>
                    <div class="ans-kpi-card__value">{{ $tauxPresence !== null ? $tauxPresence . '%' : '—' }}</div>
                    <div class="ans-kpi-card__meta">
                        @if($totalPresences > 0)
                            {{ $presents }} présent(s) sur {{ $totalPresences }} relevés
                        @else
                            Aucun relevé d'assiduité sur la période
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Ligne centrale : Bilan Financier + Effectifs/Pédagogie/Assiduité --}}
    <div class="row">
        {{-- Bilan Financier --}}
        <div class="col-xl-7 col-12 mb-4">
            <div class="card height-auto sa-table-card h-100">
                <div class="card-body">
                    <div class="sa-table-header">
                        <div>
                            <h4 class="mb-1">Bilan Financier de l'année</h4>
                            <p class="sa-subtitle mb-0">Facturation, recouvrement et répartition des encaissements.</p>
                        </div>
                        <span class="sa-badge sa-badge-primary">{{ $fraisConfiguresCount }} tarif(s) configuré(s)</span>
                    </div>

                    <div class="ans-finance-grid mb-4">
                        <div class="ans-finance-box ans-finance-box--blue">
                            <span class="ans-finance-box__label">Total facturé</span>
                            <span class="ans-finance-box__val">{{ number_format($montantFacture, 0, ',', ' ') }} FCFA</span>
                            <span class="ans-finance-box__sub">{{ $totalFactures }} facture(s)</span>
                        </div>
                        <div class="ans-finance-box ans-finance-box--green">
                            <span class="ans-finance-box__label">Total encaissé</span>
                            <span class="ans-finance-box__val">{{ number_format($montantEncaisse, 0, ',', ' ') }} FCFA</span>
                            <span class="ans-finance-box__sub">{{ $facturesSoldees }} facture(s) soldée(s)</span>
                        </div>
                        <div class="ans-finance-box ans-finance-box--red">
                            <span class="ans-finance-box__label">Reste à recouvrer</span>
                            <span class="ans-finance-box__val">{{ number_format($montantReste, 0, ',', ' ') }} FCFA</span>
                            <span class="ans-finance-box__sub">{{ $facturesNonSoldees }} facture(s) en attente</span>
                        </div>
                    </div>

                    {{-- Barre de recouvrement --}}
                    <div class="ans-progress-block mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="ans-progress-label">Progression du recouvrement</span>
                            <span class="ans-progress-pct">{{ $tauxRecouvrement }}%</span>
                        </div>
                        <div class="ans-progress-track">
                            <div class="ans-progress-fill ans-progress-fill--green" style="width: {{ $recouvrementBarPct }}%;"></div>
                        </div>
                    </div>

                    {{-- Modes de paiement --}}
                    <div>
                        <h5 class="ans-sub-heading">Encaissements par mode de paiement</h5>
                        @if($paiementsParMode->isNotEmpty())
                            <div class="ans-mode-list">
                                @foreach($paiementsParMode as $modeRow)
                                    <div class="ans-mode-item">
                                        <div>
                                            <span class="ans-mode-name">{{ $modeRow['mode'] }}</span>
                                            <span class="ans-mode-count">{{ $modeRow['count'] }} transaction(s)</span>
                                        </div>
                                        <span class="ans-mode-amount">{{ number_format($modeRow['total'], 0, ',', ' ') }} FCFA</span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="ans-empty-inline">
                                <i class="fas fa-receipt mr-2"></i>Aucun paiement enregistré pour cette année scolaire.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Effectifs, Pédagogie & Assiduité --}}
        <div class="col-xl-5 col-12 mb-4">
            <div class="card height-auto sa-table-card h-100">
                <div class="card-body">
                    <div class="sa-table-header">
                        <div>
                            <h4 class="mb-1">Effectifs, Pédagogie &amp; Assiduité</h4>
                            <p class="sa-subtitle mb-0">Démographie, activité académique et relevés de présence.</p>
                        </div>
                    </div>

                    {{-- Garçons / Filles --}}
                    <div class="mb-4">
                        <h5 class="ans-sub-heading">Répartition Garçons / Filles</h5>
                        <div class="ans-gender-row mb-2">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="ans-gender-label"><i class="fas fa-mars text-primary mr-1"></i> Garçons</span>
                                <span class="ans-gender-val">{{ $garcons }} ({{ $garconsPct }}%)</span>
                            </div>
                            <div class="ans-progress-track">
                                <div class="ans-progress-fill ans-progress-fill--blue" style="width: {{ $garconsPct }}%;"></div>
                            </div>
                        </div>

                        <div class="ans-gender-row">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="ans-gender-label"><i class="fas fa-venus text-danger mr-1"></i> Filles</span>
                                <span class="ans-gender-val">{{ $filles }} ({{ $fillesPct }}%)</span>
                            </div>
                            <div class="ans-progress-track">
                                <div class="ans-progress-fill ans-progress-fill--pink" style="width: {{ $fillesPct }}%;"></div>
                            </div>
                        </div>

                        @if($inscriptionsAutres > 0)
                            <div class="mt-2" style="font-size: 12px; color: #64748b;">
                                + {{ $inscriptionsAutres }} autre(s) dossier(s) d'inscription (hors statut actif)
                            </div>
                        @endif
                    </div>

                    {{-- Ressources pédagogiques --}}
                    <div class="mb-4">
                        <h5 class="ans-sub-heading">Ressources &amp; Activité Pédagogique</h5>
                        <div class="ans-mini-grid">
                            <div class="ans-mini-box">
                                <span class="ans-mini-box__val">{{ $enseignantsActifs }}</span>
                                <span class="ans-mini-box__label">Enseignants affectés</span>
                            </div>
                            <div class="ans-mini-box">
                                <span class="ans-mini-box__val">{{ $matieresEnseignees }}</span>
                                <span class="ans-mini-box__label">Matières enseignées</span>
                            </div>
                            <div class="ans-mini-box">
                                <span class="ans-mini-box__val">{{ $affectationsCount }}</span>
                                <span class="ans-mini-box__label">Affectations</span>
                            </div>
                            <div class="ans-mini-box">
                                <span class="ans-mini-box__val">{{ $seancesEmploiDuTemps }}</span>
                                <span class="ans-mini-box__label">Créneaux EDT</span>
                            </div>
                        </div>
                        <div class="ans-eval-summary mt-2">
                            <span><i class="fas fa-clipboard-check mr-1 text-primary"></i> <strong>{{ $totalEvaluations }}</strong> évaluation(s)</span>
                            <span>{{ $evaluationsValidees }} validée(s) &bull; {{ $evaluationsBrouillon }} brouillon(s)</span>
                        </div>
                    </div>

                    {{-- Assiduité --}}
                    <div>
                        <h5 class="ans-sub-heading">Assiduité ({{ $totalPresences }} relevé(s))</h5>
                        <div class="ans-attendance-grid">
                            <div class="ans-att-pill ans-att-pill--green">
                                <span class="ans-att-pill__val">{{ $presents }}</span>
                                <span class="ans-att-pill__lbl">Présents</span>
                            </div>
                            <div class="ans-att-pill ans-att-pill--red">
                                <span class="ans-att-pill__val">{{ $absents }}</span>
                                <span class="ans-att-pill__lbl">Absents</span>
                            </div>
                            <div class="ans-att-pill ans-att-pill--amber">
                                <span class="ans-att-pill__val">{{ $retards }}</span>
                                <span class="ans-att-pill__lbl">Retards</span>
                            </div>
                            <div class="ans-att-pill ans-att-pill--blue">
                                <span class="ans-att-pill__val">{{ $justifies }}</span>
                                <span class="ans-att-pill__lbl">Justifiés</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tableau Performance par Période --}}
    <div class="card height-auto sa-table-card mb-4">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h4 class="mb-1">Performance par Période</h4>
                    <p class="sa-subtitle mb-0">Suivi des évaluations, des notes et de la moyenne (/20) par trimestre ou semestre.</p>
                </div>
            </div>

            <div class="sa-table-wrap">
                <table class="table sa-table">
                    <thead>
                        <tr>
                            <th>Période</th>
                            <th>Type</th>
                            <th>Dates</th>
                            <th>Statut</th>
                            <th>Évaluations</th>
                            <th>Notes saisies</th>
                            <th>Moyenne (/20)</th>
                            <th>Taux de réussite</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($periodesStats as $pStat)
                            @php
                                $pStart = $pStat['date_debut'] ? \Carbon\Carbon::parse($pStat['date_debut'])->format('d/m/Y') : '—';
                                $pEnd = $pStat['date_fin'] ? \Carbon\Carbon::parse($pStat['date_fin'])->format('d/m/Y') : '—';
                                $pOpen = ($pStat['status'] ?? '') === 'ouvert';
                            @endphp
                            <tr>
                                <td style="font-weight: 700; color: #0f172a;">{{ $pStat['nom'] }}</td>
                                <td><span class="sa-badge sa-badge-primary">{{ ucfirst((string) $pStat['type']) }}</span></td>
                                <td style="font-size: 13px; color: #475569; white-space: nowrap;">{{ $pStart }} → {{ $pEnd }}</td>
                                <td>
                                    <span class="sa-badge {{ $pOpen ? 'sa-badge-success' : 'sa-badge-muted' }}">
                                        {{ ucfirst((string) $pStat['status']) }}
                                    </span>
                                </td>
                                <td style="font-weight: 600;">
                                    {{ $pStat['eval_validees'] }} <span class="text-muted">/ {{ $pStat['eval_total'] }} validée(s)</span>
                                </td>
                                <td style="font-weight: 600;">{{ $pStat['notes_count'] }}</td>
                                <td>
                                    @if($pStat['moyenne_20'] !== null)
                                        <span class="sa-badge {{ $pStat['moyenne_20'] >= 10 ? 'sa-badge-success' : 'sa-badge-danger' }}">
                                            {{ number_format($pStat['moyenne_20'], 2, ',', ' ') }} / 20
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($pStat['taux_reussite'] !== null)
                                        <span style="font-weight: 700; color: {{ $pStat['taux_reussite'] >= 50 ? '#059669' : '#dc2626' }};">
                                            {{ $pStat['taux_reussite'] }}%
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="sa-empty">
                                    <i class="fas fa-calendar-week"></i>
                                    Aucune période définie pour cette année scolaire.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Tableau Répartition des Effectifs par Classe --}}
    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h4 class="mb-1">Répartition des Effectifs par Classe</h4>
                    <p class="sa-subtitle mb-0">{{ $classesActivesCount }} classe(s) accueillant {{ $totalEleves }} élève(s) inscrit(s).</p>
                </div>
            </div>

            <div class="sa-table-wrap">
                <table class="table sa-table">
                    <thead>
                        <tr>
                            <th>Classe</th>
                            <th>Niveau</th>
                            <th>Effectif</th>
                            <th>Garçons</th>
                            <th>Filles</th>
                            <th>Part de l'effectif</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($repartitionClasses as $cStat)
                            <tr>
                                <td style="font-weight: 700; color: #0f172a;">{{ $cStat['nom'] }}</td>
                                <td><span class="sa-badge sa-badge-info">{{ $cStat['niveau'] }}</span></td>
                                <td><span class="sa-badge sa-badge-primary">{{ $cStat['total'] }}</span></td>
                                <td style="font-weight: 600; color: #1d4ed8;">{{ $cStat['garcons'] }}</td>
                                <td style="font-weight: 600; color: #be185d;">{{ $cStat['filles'] }}</td>
                                <td style="min-width: 170px;">
                                    <div class="d-flex align-items-center" style="gap: 10px;">
                                        <div class="ans-progress-track" style="flex: 1;">
                                            <div class="ans-progress-fill ans-progress-fill--blue" style="width: {{ min(100, $cStat['pct']) }}%;"></div>
                                        </div>
                                        <span style="font-size: 12.5px; font-weight: 700; color: #334155; min-width: 42px;">{{ $cStat['pct'] }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="sa-empty">
                                    <i class="fas fa-school"></i>
                                    Aucune inscription active enregistrée pour cette année scolaire.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        .ans-hero {
            background: #042954;
            border-radius: 16px;
            padding: 24px 28px;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            box-shadow: 0 10px 24px rgba(4, 41, 84, 0.14);
        }

        .ans-hero__left {
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1 1 320px;
        }

        .ans-hero__icon {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.24);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #ffffff;
            flex-shrink: 0;
        }

        .ans-hero__title {
            margin: 0 0 8px 0;
            font-size: 22px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.25;
        }

        .ans-hero__badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .ans-hero-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.24);
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 600;
        }

        .ans-hero-badge--success {
            background: rgba(16, 185, 129, 0.26);
            border-color: rgba(110, 231, 183, 0.45);
        }

        .ans-hero-badge--warning {
            background: rgba(245, 158, 11, 0.26);
            border-color: rgba(253, 230, 138, 0.45);
        }

        .ans-hero-badge--muted {
            background: rgba(148, 163, 184, 0.26);
            border-color: rgba(203, 213, 225, 0.45);
        }

        .ans-hero__actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn-ans-hero {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 40px;
            padding: 0 16px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            text-decoration: none !important;
            transition: transform 0.15s ease, background 0.2s ease;
        }

        .btn-ans-hero--accent {
            background: #ffae01;
            color: #042954 !important;
            font-weight: 700;
        }

        .btn-ans-hero--accent:hover {
            background: #f59e0b;
            transform: translateY(-1px);
        }

        .btn-ans-hero--success {
            background: #10b981;
            color: #ffffff !important;
        }

        .btn-ans-hero--success:hover {
            background: #059669;
            transform: translateY(-1px);
        }

        .btn-ans-hero--warning {
            background: #f59e0b;
            color: #ffffff !important;
        }

        .btn-ans-hero--warning:hover {
            background: #d97706;
            transform: translateY(-1px);
        }

        .btn-ans-hero--ghost {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.26);
            color: #ffffff !important;
        }

        .btn-ans-hero--ghost:hover {
            background: rgba(255, 255, 255, 0.24);
            transform: translateY(-1px);
        }

        .ans-kpi-card {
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

        .ans-kpi-card__icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .ans-kpi-icon--blue { background: #eff6ff; color: #1d4ed8; }
        .ans-kpi-icon--green { background: #ecfdf5; color: #059669; }
        .ans-kpi-icon--indigo { background: #eef2ff; color: #4338ca; }
        .ans-kpi-icon--amber { background: #fffbeb; color: #d97706; }

        .ans-kpi-card__label {
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #64748b;
            margin-bottom: 4px;
        }

        .ans-kpi-card__value {
            font-size: 21px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }

        .ans-kpi-unit {
            font-size: 13px;
            font-weight: 700;
            color: #64748b;
        }

        .ans-kpi-card__meta {
            font-size: 12px;
            color: #64748b;
            margin-top: 4px;
        }

        .ans-finance-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 12px;
        }

        .ans-finance-box {
            border-radius: 12px;
            padding: 14px 16px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
        }

        .ans-finance-box--blue { border-left: 4px solid #1d4ed8; }
        .ans-finance-box--green { border-left: 4px solid #059669; background: #f0fdf4; border-color: #bbf7d0; border-left-width: 4px; }
        .ans-finance-box--red { border-left: 4px solid #dc2626; background: #fef2f2; border-color: #fecaca; border-left-width: 4px; }

        .ans-finance-box__label {
            display: block;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            color: #64748b;
            margin-bottom: 4px;
        }

        .ans-finance-box__val {
            display: block;
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
        }

        .ans-finance-box__sub {
            display: block;
            font-size: 12px;
            color: #64748b;
            margin-top: 3px;
        }

        .ans-progress-label {
            font-size: 13px;
            font-weight: 600;
            color: #334155;
        }

        .ans-progress-pct {
            font-size: 13.5px;
            font-weight: 800;
            color: #059669;
        }

        .ans-progress-track {
            width: 100%;
            height: 8px;
            border-radius: 999px;
            background: #e2e8f0;
            overflow: hidden;
        }

        .ans-progress-fill {
            height: 100%;
            border-radius: 999px;
        }

        .ans-progress-fill--green { background: #10b981; }
        .ans-progress-fill--blue { background: #1e40af; }
        .ans-progress-fill--pink { background: #db2777; }

        .ans-sub-heading {
            font-size: 12.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #334155;
            margin-bottom: 10px;
        }

        .ans-mode-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .ans-mode-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 14px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
        }

        .ans-mode-name {
            font-size: 13.5px;
            font-weight: 700;
            color: #0f172a;
            margin-right: 8px;
        }

        .ans-mode-count {
            font-size: 12px;
            color: #64748b;
        }

        .ans-mode-amount {
            font-size: 13.5px;
            font-weight: 700;
            color: #047857;
        }

        .ans-empty-inline {
            padding: 14px 16px;
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 10px;
            font-size: 13px;
            color: #64748b;
        }

        .ans-gender-label {
            font-size: 13px;
            font-weight: 600;
            color: #334155;
        }

        .ans-gender-val {
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
        }

        .ans-mini-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .ans-mini-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 10px 12px;
        }

        .ans-mini-box__val {
            display: block;
            font-size: 17px;
            font-weight: 800;
            color: #042954;
            line-height: 1.2;
        }

        .ans-mini-box__label {
            display: block;
            font-size: 12px;
            color: #64748b;
        }

        .ans-eval-summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 6px;
            padding: 9px 12px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 9px;
            font-size: 12.5px;
            color: #1e3a8a;
        }

        .ans-attendance-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
        }

        .ans-att-pill {
            border-radius: 10px;
            padding: 10px 8px;
            text-align: center;
            border: 1px solid transparent;
        }

        .ans-att-pill--green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
        .ans-att-pill--red { background: #fef2f2; border-color: #fecaca; color: #dc2626; }
        .ans-att-pill--amber { background: #fffbeb; border-color: #fde68a; color: #b45309; }
        .ans-att-pill--blue { background: #eff6ff; border-color: #bfdbfe; color: #1d4ed8; }

        .ans-att-pill__val {
            display: block;
            font-size: 16px;
            font-weight: 800;
            line-height: 1.2;
        }

        .ans-att-pill__lbl {
            display: block;
            font-size: 11px;
            font-weight: 600;
            margin-top: 2px;
        }

        @media (max-width: 767px) {
            .ans-hero {
                padding: 20px;
            }

            .ans-hero__title {
                font-size: 18px;
            }

            .ans-attendance-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media print {
            .sidebar-main,
            .header-main-menu,
            .footer-wrap-layout1 {
                display: none !important;
            }

            .ans-hero {
                background: #042954 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                box-shadow: none;
            }

            .sa-table-card,
            .ans-kpi-card {
                box-shadow: none !important;
            }
        }
    </style>
@endsection
