@extends('layouts.app')

@section('title', 'Détails du Parent')

@section('content')
    @php
        $initials = mb_strtoupper(
            mb_substr($parent->prenom ?? '', 0, 1) . mb_substr($parent->nom ?? '', 0, 1),
            'UTF-8'
        );
        $studentsCount = $parent->students->count();
    @endphp

    <div class="breadcrumbs-area d-print-none">
        <h3>Parents / Tuteurs</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li><a href="{{ route('admin.parent.index') }}">Parents</a></li>
            <li>{{ $parent->prenom }} {{ $parent->nom }}</li>
        </ul>
    </div>

    {{-- Bannière Hero (couleur unie) --}}
    <div class="pars-hero mb-4">
        <div class="pars-hero__left">
            <div class="pars-hero__avatar">{{ $initials }}</div>
            <div>
                <h2 class="pars-hero__title">{{ $parent->prenom }} {{ $parent->nom }}</h2>
                <div class="pars-hero__badges">
                    <span class="pars-hero-badge">
                        <i class="fas fa-envelope mr-1"></i>{{ $parent->email ?? 'Aucun email' }}
                    </span>
                    <span class="pars-hero-badge">
                        <i class="fas fa-phone-alt mr-1"></i>{{ $parent->telephone ?? '—' }}
                    </span>
                    <span class="pars-hero-badge">
                        <i class="fas fa-user-graduate mr-1"></i>{{ $studentsCount }} {{ Str::plural('enfant', $studentsCount) }}
                    </span>
                    @if($parent->user)
                        <span class="pars-hero-badge pars-hero-badge--success">
                            <i class="fas fa-user-check mr-1"></i>Compte portail actif
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="pars-hero__actions d-print-none">
            <a href="{{ route('admin.parent.edit', $parent->id) }}" class="btn-pars-hero btn-pars-hero--accent">
                <i class="fas fa-edit mr-2"></i>Modifier
            </a>
            <button type="button" onclick="window.print()" class="btn-pars-hero btn-pars-hero--ghost">
                <i class="fas fa-print mr-2"></i>Imprimer
            </button>
            <a href="{{ route('admin.parent.index') }}" class="btn-pars-hero btn-pars-hero--ghost">
                <i class="fas fa-arrow-left mr-2"></i>Retour
            </a>
        </div>
    </div>

    <div class="row">
        {{-- Colonne gauche : Coordonnées & Informations personnelles --}}
        <div class="col-xl-5 col-12 mb-4">
            <div class="card height-auto sa-table-card h-100">
                <div class="card-body">
                    <div class="sa-table-header">
                        <div>
                            <h4 class="mb-1">Informations personnelles</h4>
                            <p class="sa-subtitle mb-0">Coordonnées et accès portail du responsable.</p>
                        </div>
                    </div>

                    <div class="pars-info-list">
                        <div class="pars-info-item">
                            <span class="pars-info-label"><i class="fas fa-user mr-2 text-primary"></i>Nom complet</span>
                            <span class="pars-info-value">{{ $parent->nom }} {{ $parent->prenom }}</span>
                        </div>
                        <div class="pars-info-item">
                            <span class="pars-info-label"><i class="fas fa-briefcase mr-2 text-primary"></i>Profession</span>
                            <span class="pars-info-value">{{ $parent->profession ?: 'Non renseignée' }}</span>
                        </div>
                        <div class="pars-info-item">
                            <span class="pars-info-label"><i class="fas fa-envelope mr-2 text-primary"></i>Adresse email</span>
                            <span class="pars-info-value">{{ $parent->email ?: '—' }}</span>
                        </div>
                        <div class="pars-info-item">
                            <span class="pars-info-label"><i class="fas fa-phone-alt mr-2 text-success"></i>Téléphone principal</span>
                            <span class="pars-info-value">{{ $parent->telephone ?: '—' }}</span>
                        </div>
                        <div class="pars-info-item">
                            <span class="pars-info-label"><i class="fas fa-mobile-alt mr-2 text-info"></i>Autre téléphone</span>
                            <span class="pars-info-value">{{ $parent->autre_telephone ?: '—' }}</span>
                        </div>
                        <div class="pars-info-item">
                            <span class="pars-info-label"><i class="fas fa-map-marker-alt mr-2 text-danger"></i>Adresse</span>
                            <span class="pars-info-value">{{ $parent->adresse ?: '—' }}</span>
                        </div>
                        <div class="pars-info-item">
                            <span class="pars-info-label"><i class="fas fa-key mr-2 text-warning"></i>Compte portail</span>
                            <span class="pars-info-value">
                                @if($parent->user)
                                    <span class="sa-badge sa-badge-success">{{ $parent->user->email }}</span>
                                @else
                                    <span class="sa-badge sa-badge-muted">Aucun compte lié</span>
                                @endif
                            </span>
                        </div>
                        <div class="pars-info-item">
                            <span class="pars-info-label"><i class="fas fa-calendar-alt mr-2 text-secondary"></i>Date d'ajout</span>
                            <span class="pars-info-value">{{ $parent->created_at ? $parent->created_at->format('d/m/Y') : '—' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Colonne droite : Enfants / Élèves associés --}}
        <div class="col-xl-7 col-12 mb-4">
            <div class="card height-auto sa-table-card h-100">
                <div class="card-body">
                    <div class="sa-table-header">
                        <div>
                            <h4 class="mb-1">Enfants / Élèves associés</h4>
                            <p class="sa-subtitle mb-0">{{ $studentsCount }} élève(s) rattaché(s) à ce parent.</p>
                        </div>
                    </div>

                    @forelse($parent->students as $student)
                        @php
                            $studentInitials = mb_strtoupper(
                                mb_substr($student->prenom ?? '', 0, 1) . mb_substr($student->nom ?? '', 0, 1),
                                'UTF-8'
                            );
                            $activeInsc = $student->relationLoaded('inscriptions')
                                ? ($student->inscriptions->where('status', 'inscrite')->last() ?? $student->inscriptions->last())
                                : null;
                            $classeNom = $activeInsc?->classe?->nom ?? ($student->classe->nom ?? null);
                        @endphp
                        <div class="pars-child-card">
                            <div class="d-flex align-items-center" style="gap: 14px;">
                                @if(!empty($student->photo))
                                    <img src="{{ Storage::disk('public')->url($student->photo) }}" alt="{{ $student->nom }}" class="pars-child-img">
                                @else
                                    <div class="pars-child-avatar">{{ $studentInitials }}</div>
                                @endif

                                <div>
                                    <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                                        <a href="{{ route('admin.etudiant.show', $student->id) }}" class="pars-child-name">
                                            {{ $student->nom }} {{ $student->prenom }}
                                        </a>
                                        @if($student->pivot && !empty($student->pivot->relation))
                                            <span class="sa-badge sa-badge-primary">{{ ucfirst($student->pivot->relation) }}</span>
                                        @endif
                                    </div>

                                    <div class="pars-child-meta">
                                        <span><i class="fas fa-id-card mr-1"></i>Matricule : <strong>{{ $student->matricule ?? '—' }}</strong></span>
                                        @if($classeNom)
                                            <span><i class="fas fa-chalkboard mr-1"></i>Classe : <strong>{{ $classeNom }}</strong></span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <a href="{{ route('admin.etudiant.show', $student->id) }}" class="btn-pars-child d-print-none">
                                Voir dossier <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    @empty
                        <div class="sa-empty">
                            <i class="fas fa-user-graduate"></i>
                            Aucun enfant associé à ce parent pour le moment.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <style>
        .pars-hero {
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

        .pars-hero__left {
            display: flex;
            align-items: center;
            gap: 18px;
            flex: 1 1 320px;
        }

        .pars-hero__avatar {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.16);
            border: 2px solid rgba(255, 255, 255, 0.34);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: 800;
            color: #ffffff;
            flex-shrink: 0;
        }

        .pars-hero__title {
            margin: 0 0 8px 0;
            font-size: 22px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.25;
        }

        .pars-hero__badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .pars-hero-badge {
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

        .pars-hero-badge--success {
            background: rgba(16, 185, 129, 0.26);
            border-color: rgba(110, 231, 183, 0.45);
        }

        .pars-hero__actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn-pars-hero {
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

        .btn-pars-hero--accent {
            background: #ffae01;
            color: #042954 !important;
            font-weight: 700;
        }

        .btn-pars-hero--accent:hover {
            background: #f59e0b;
            transform: translateY(-1px);
        }

        .btn-pars-hero--ghost {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.26);
            color: #ffffff !important;
        }

        .btn-pars-hero--ghost:hover {
            background: rgba(255, 255, 255, 0.24);
            transform: translateY(-1px);
        }

        .pars-info-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .pars-info-item {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            padding: 11px 14px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
        }

        .pars-info-label {
            font-size: 12.5px;
            font-weight: 600;
            color: #64748b;
        }

        .pars-info-value {
            font-size: 13.5px;
            font-weight: 700;
            color: #0f172a;
            text-align: right;
        }

        .pars-child-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 14px 16px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #042954;
            border-radius: 12px;
            margin-bottom: 12px;
        }

        .pars-child-img {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #cbd5e1;
            flex-shrink: 0;
        }

        .pars-child-avatar {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: #042954;
            color: #ffffff;
            font-size: 15px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .pars-child-name {
            font-size: 15px;
            font-weight: 700;
            color: #0f172a !important;
            text-decoration: none !important;
        }

        .pars-child-name:hover {
            color: #1e40af !important;
        }

        .pars-child-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 4px;
            font-size: 12.5px;
            color: #64748b;
        }

        .btn-pars-child {
            display: inline-flex;
            align-items: center;
            height: 34px;
            padding: 0 14px;
            border-radius: 8px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #042954 !important;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none !important;
            transition: background 0.15s ease;
        }

        .btn-pars-child:hover {
            background: #e2e8f0;
        }

        @media (max-width: 767px) {
            .pars-hero {
                padding: 20px;
            }

            .pars-hero__title {
                font-size: 18px;
            }

            .pars-info-value {
                text-align: left;
            }
        }

        @media print {
            .sidebar-main,
            .header-main-menu,
            .footer-wrap-layout1 {
                display: none !important;
            }

            .pars-hero {
                background: #042954 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                box-shadow: none;
            }

            .sa-table-card {
                box-shadow: none !important;
            }
        }
    </style>
@endsection
