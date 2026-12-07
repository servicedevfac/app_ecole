@extends('layouts.app')
@section('title', 'Profil Enseignant — ' . $enseignant->prenom . ' ' . $enseignant->nom)
@section('content')

    <div class="breadcrumbs-area">
        <h3 style="font-weight: 800; color: #2d3748;">Dossier Enseignant</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li><a href="{{ route('admin.enseignant.index') }}">Enseignants</a></li>
            <li>{{ $enseignant->prenom }} {{ $enseignant->nom }}</li>
        </ul>
    </div>

    <!-- Hero Profile Header -->
    @php
        $isActive = in_array(strtolower((string) $enseignant->statut), ['actif', 'titulaire', 'vacataire'], true);
        $classesCount = $enseignant->affectations->pluck('classe_id')->unique()->filter()->count();
        $matieresCount = $enseignant->affectations->pluck('matiere_id')->unique()->filter()->count();
    @endphp
    <div class="teacher-hero mb-4">
        <div class="teacher-hero-circle teacher-hero-circle-1"></div>
        <div class="teacher-hero-circle teacher-hero-circle-2"></div>

        <div class="d-flex flex-column flex-lg-row align-items-start align-items-lg-center justify-content-between position-relative" style="z-index: 2; gap: 20px;">
            <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center" style="gap: 20px;">
                <div style="width: 96px; height: 96px; border-radius: 18px; background: rgba(255,255,255,0.16); border: 3px solid rgba(255,255,255,0.3); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 800; font-size: 32px; flex-shrink: 0;">
                    {{ strtoupper(substr($enseignant->prenom, 0, 1)) }}{{ strtoupper(substr($enseignant->nom, 0, 1)) }}
                </div>
                <div>
                    <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                        <h2 class="text-white mb-0" style="font-size: 26px; font-weight: 800; letter-spacing: -0.3px;">
                            {{ $enseignant->prenom }} {{ $enseignant->nom }}
                        </h2>
                        <span class="teacher-status-pill {{ $isActive ? 'is-active' : 'is-inactive' }}">
                            <i class="fas fa-circle" style="font-size: 7px;"></i> {{ ucfirst((string) ($enseignant->statut ?? 'Actif')) }}
                        </span>
                    </div>

                    <div class="d-flex flex-wrap mt-3" style="gap: 10px;">
                        <span class="teacher-meta-pill">
                            <i class="fas fa-graduation-cap"></i> {{ $enseignant->specialite ?? 'Généraliste' }}
                        </span>
                        <span class="teacher-meta-pill">
                            <i class="fas fa-envelope"></i> {{ $enseignant->email ?? '—' }}
                        </span>
                        <span class="teacher-meta-pill">
                            <i class="fas fa-calendar-check"></i> Membre depuis le {{ $enseignant->created_at?->format('d/m/Y') ?? '—' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap" style="gap: 10px;">
                <a href="{{ route('admin.enseignant.edit', $enseignant->id) }}" class="teacher-hero-btn teacher-hero-btn-light">
                    <i class="far fa-edit"></i> Modifier
                </a>
                <a href="{{ route('admin.emploi_du_temps.by_teacher', $enseignant->id) }}" class="teacher-hero-btn teacher-hero-btn-glass">
                    <i class="fas fa-calendar-alt"></i> Emploi du temps
                </a>
                <a href="{{ route('admin.affectation.create') }}" class="teacher-hero-btn teacher-hero-btn-glass">
                    <i class="fas fa-plus"></i> Affecter
                </a>
                <button type="button" onclick="window.print()" class="teacher-hero-btn teacher-hero-btn-accent" style="border: none; cursor: pointer;">
                    <i class="fas fa-print"></i> Imprimer
                </button>
            </div>
        </div>
    </div>

    <!-- 3 Uniform KPI Cards -->
    <div class="row gutters-20">
        <div class="col-md-4 col-12 mg-b-20">
            <div class="teacher-kpi-card" style="border-top-color: #4f46e5;">
                <div class="teacher-kpi-icon" style="background: #eef2ff; color: #4f46e5;">
                    <i class="fas fa-door-open"></i>
                </div>
                <div class="text-right">
                    <div class="teacher-kpi-label">Classes affectées</div>
                    <div class="teacher-kpi-value">{{ $classesCount }}</div>
                    <div class="teacher-kpi-sub">{{ $enseignant->affectations->count() }} affectation(s) au total</div>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-12 mg-b-20">
            <div class="teacher-kpi-card" style="border-top-color: #10b981;">
                <div class="teacher-kpi-icon" style="background: #ecfdf5; color: #059669;">
                    <i class="fas fa-book-open"></i>
                </div>
                <div class="text-right">
                    <div class="teacher-kpi-label">Matières enseignées</div>
                    <div class="teacher-kpi-value">{{ $matieresCount }}</div>
                    <div class="teacher-kpi-sub">Spécialité : {{ $enseignant->specialite ?? '—' }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-12 mg-b-20">
            <div class="teacher-kpi-card" style="border-top-color: #f59e0b;">
                <div class="teacher-kpi-icon" style="background: #fffbeb; color: #d97706;">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <div class="text-right">
                    <div class="teacher-kpi-label">Évaluations récentes</div>
                    <div class="teacher-kpi-value">{{ $evaluations->count() }}</div>
                    <div class="teacher-kpi-sub">Dernières enregistrées</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 1: Info + Assignments -->
    <div class="row gutters-20">
        <!-- Informations professionnelles -->
        <div class="col-xl-5 col-12 mg-b-20">
            <div class="card height-auto sa-table-card h-100">
                <div class="card-body">
                    <div class="sa-table-header mb-3">
                        <div>
                            <h3><i class="fas fa-address-card text-success mr-2"></i>Informations professionnelles</h3>
                            <p class="sa-subtitle">Coordonnées et accès du compte enseignant</p>
                        </div>
                    </div>

                    <div class="row gutters-15">
                        <div class="col-sm-6 mb-3">
                            <div class="teacher-field-box">
                                <span class="teacher-field-label">Nom complet</span>
                                <span class="teacher-field-val">{{ $enseignant->prenom }} {{ $enseignant->nom }}</span>
                            </div>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <div class="teacher-field-box">
                                <span class="teacher-field-label">Spécialité</span>
                                <span class="teacher-field-val">{{ $enseignant->specialite ?? '—' }}</span>
                            </div>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <div class="teacher-field-box">
                                <span class="teacher-field-label">Téléphone</span>
                                @if($enseignant->telephone)
                                    <a href="tel:{{ $enseignant->telephone }}" class="teacher-field-val" style="color: #4f46e5;">{{ $enseignant->telephone }}</a>
                                @else
                                    <span class="teacher-field-val">—</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <div class="teacher-field-box">
                                <span class="teacher-field-label">Statut</span>
                                <span class="sa-badge {{ $isActive ? 'sa-badge-success' : 'sa-badge-danger' }} mt-1">
                                    {{ ucfirst((string) ($enseignant->statut ?? 'Actif')) }}
                                </span>
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <div class="teacher-field-box">
                                <span class="teacher-field-label">Adresse E-mail</span>
                                @if($enseignant->email)
                                    <a href="mailto:{{ $enseignant->email }}" class="teacher-field-val" style="color: #4f46e5;">{{ $enseignant->email }}</a>
                                @else
                                    <span class="teacher-field-val">—</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="teacher-field-box">
                                <span class="teacher-field-label">Compte utilisateur lié</span>
                                <span class="teacher-field-val">
                                    @if($enseignant->user)
                                        <span class="sa-badge sa-badge-info">
                                            <i class="fas fa-user-check"></i> {{ $enseignant->user->email }}
                                        </span>
                                    @else
                                        <span class="text-muted">Aucun compte lié</span>
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Classes & Matières affectées -->
        <div class="col-xl-7 col-12 mg-b-20">
            <div class="card height-auto sa-table-card h-100">
                <div class="card-body">
                    <div class="sa-table-header">
                        <div>
                            <h3><i class="fas fa-chalkboard-teacher text-warning mr-2"></i>Classes & Matières affectées</h3>
                            <p class="sa-subtitle">{{ $enseignant->affectations->count() }} affectation(s) pédagogique(s)</p>
                        </div>
                        <a href="{{ route('admin.affectation.create') }}" style="font-size: 13px; font-weight: 600; color: #4f46e5;">
                            + Nouvelle affectation
                        </a>
                    </div>

                    <div class="sa-table-wrap">
                        <table class="table sa-table">
                            <thead>
                                <tr>
                                    <th>Classe</th>
                                    <th>Matière</th>
                                    <th>Année scolaire</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($enseignant->affectations as $affectation)
                                    <tr>
                                        <td>
                                            @if($affectation->classe)
                                                <a href="{{ route('admin.classe.show', $affectation->classe->id) }}" style="text-decoration: none;">
                                                    <span class="sa-badge sa-badge-primary">{{ $affectation->classe->nom }}</span>
                                                </a>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td style="font-weight: 700; color: #1e293b;">{{ $affectation->matiere->nom ?? '—' }}</td>
                                        <td style="color: #64748b;">{{ $affectation->anneeScolaire->annee ?? '—' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="sa-empty">
                                            <i class="fas fa-chalkboard"></i>
                                            Aucune affectation enregistrée pour cet enseignant.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 2: Dernières Évaluations -->
    <div class="card height-auto sa-table-card mb-4">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h3><i class="fas fa-clipboard-list text-primary mr-2"></i>Dernières Évaluations</h3>
                    <p class="sa-subtitle">Les 10 évaluations les plus récentes de cet enseignant</p>
                </div>
            </div>

            <div class="sa-table-wrap">
                <table class="table sa-table">
                    <thead>
                        <tr>
                            <th>Libellé</th>
                            <th>Classe</th>
                            <th>Matière</th>
                            <th>Type</th>
                            <th>Date</th>
                            <th class="text-center">Note Max</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($evaluations as $evaluation)
                            <tr>
                                <td style="font-weight: 700; color: #1e293b;">{{ $evaluation->libelle }}</td>
                                <td>
                                    @if($evaluation->classe)
                                        <span class="sa-badge sa-badge-info">{{ $evaluation->classe->nom }}</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>{{ $evaluation->matiere->nom ?? '—' }}</td>
                                <td><span class="sa-badge sa-badge-muted">{{ $evaluation->type ?? '—' }}</span></td>
                                <td style="color: #64748b;">
                                    {{ $evaluation->date_evaluation ? \Carbon\Carbon::parse($evaluation->date_evaluation)->format('d/m/Y') : '—' }}
                                </td>
                                <td class="text-center"><strong>{{ $evaluation->note_max ?? 20 }}</strong></td>
                                <td>
                                    <span class="sa-badge {{ $evaluation->statut === 'validee' ? 'sa-badge-success' : 'sa-badge-warning' }}">
                                        {{ $evaluation->statut === 'validee' ? 'Validée' : ucfirst((string) ($evaluation->statut ?? 'Brouillon')) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="sa-empty">
                                    <i class="fas fa-clipboard-list"></i>
                                    Aucune évaluation enregistrée pour cet enseignant.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        .teacher-hero {
            background: linear-gradient(135deg, #042954 0%, #1e40af 58%, #4f46e5 100%);
            border-radius: 18px;
            padding: 28px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 14px 30px rgba(4, 41, 84, 0.16);
        }
        .teacher-hero-circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            pointer-events: none;
        }
        .teacher-hero-circle-1 { width: 220px; height: 220px; top: -70px; right: -40px; }
        .teacher-hero-circle-2 { width: 140px; height: 140px; bottom: -50px; right: 160px; }

        .teacher-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            color: #fff;
        }
        .teacher-status-pill.is-active { background: #10b981; }
        .teacher-status-pill.is-inactive { background: #ef4444; }

        .teacher-meta-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #fff;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 13px;
        }

        .teacher-hero-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 16px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none !important;
            transition: transform 0.15s ease, opacity 0.15s ease;
        }
        .teacher-hero-btn:hover { transform: translateY(-1px); opacity: 0.95; }
        .teacher-hero-btn-light { background: #fff; color: #1e3a8a !important; }
        .teacher-hero-btn-glass { background: rgba(255,255,255,0.16); color: #fff !important; border: 1px solid rgba(255,255,255,0.3); }
        .teacher-hero-btn-accent { background: #ffae01; color: #fff !important; }

        .teacher-kpi-card {
            background: #fff;
            border-radius: 15px;
            border-top: 4px solid #4f46e5;
            padding: 20px 22px;
            height: 112px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.05);
        }
        .teacher-kpi-icon {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            flex-shrink: 0;
        }
        .teacher-kpi-label {
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #64748b;
            margin-bottom: 4px;
        }
        .teacher-kpi-value {
            font-size: 24px;
            font-weight: 800;
            color: #1e293b;
            line-height: 1.2;
        }
        .teacher-kpi-sub {
            font-size: 12.5px;
            color: #64748b;
            margin-top: 3px;
        }

        .teacher-field-box {
            background: #f8fafc;
            border: 1px solid #edf2f7;
            border-radius: 11px;
            padding: 12px 15px;
        }
        .teacher-field-label {
            display: block;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #64748b;
            margin-bottom: 3px;
        }
        .teacher-field-val {
            display: block;
            font-size: 14.5px;
            font-weight: 600;
            color: #1e293b;
            word-break: break-word;
        }
    </style>

@endsection
