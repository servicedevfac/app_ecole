@extends('layouts.app')

@section('title', 'Détail du créneau')

@section('content')
    @php
        $heureDebut = $emploi_du_temps->horaire?->heure_debut
            ? \Carbon\Carbon::parse($emploi_du_temps->horaire->heure_debut)->format('H:i')
            : '—';
        $heureFin = $emploi_du_temps->horaire?->heure_fin
            ? \Carbon\Carbon::parse($emploi_du_temps->horaire->heure_fin)->format('H:i')
            : '—';
    @endphp

    <div class="breadcrumbs-area d-print-none">
        <h3>Détail du créneau</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li><a href="{{ route('admin.emploi_du_temps.index') }}">Emploi du temps</a></li>
            <li>Détail</li>
        </ul>
    </div>

    {{-- Bannière Hero (couleur unie) --}}
    <div class="edts-hero mb-4">
        <div class="edts-hero__left">
            <div class="edts-hero__icon">
                <i class="fas fa-clock"></i>
            </div>
            <div>
                <h2 class="edts-hero__title">
                    {{ $emploi_du_temps->matiere->nom ?? 'Cours' }} — {{ $emploi_du_temps->classe->nom ?? 'Classe' }}
                </h2>
                <div class="edts-hero__badges">
                    <span class="edts-hero-badge">
                        <i class="fas fa-calendar-day mr-1"></i>{{ ucfirst($emploi_du_temps->jour->jours ?? '—') }}
                    </span>
                    <span class="edts-hero-badge">
                        <i class="fas fa-clock mr-1"></i>{{ $heureDebut }} - {{ $heureFin }}
                    </span>
                    @if($emploi_du_temps->salle)
                        <span class="edts-hero-badge">
                            <i class="fas fa-door-open mr-1"></i>{{ $emploi_du_temps->salle }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="edts-hero__actions d-print-none">
            @if($emploi_du_temps->classe)
                <a href="{{ route('admin.emploi_du_temps.by_classe', $emploi_du_temps->classe->id) }}" class="btn-edts-hero btn-edts-hero--ghost">
                    <i class="fas fa-calendar-alt mr-2"></i>Grille de la classe
                </a>
            @endif
            <a href="{{ route('admin.emploi_du_temps.edit', $emploi_du_temps->id) }}" class="btn-edts-hero btn-edts-hero--accent">
                <i class="fas fa-edit mr-2"></i>Modifier
            </a>
            <form action="{{ route('admin.emploi_du_temps.destroy', $emploi_du_temps->id) }}" method="POST"
                onsubmit="return confirm('Supprimer ce créneau de l\'emploi du temps ?');"
                style="margin: 0; display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-edts-hero btn-edts-hero--danger">
                    <i class="fas fa-trash-alt mr-2"></i>Supprimer
                </button>
            </form>
            <a href="{{ route('admin.emploi_du_temps.index') }}" class="btn-edts-hero btn-edts-hero--ghost">
                <i class="fas fa-arrow-left mr-2"></i>Retour
            </a>
        </div>
    </div>

    {{-- Carte détails --}}
    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h4 class="mb-1">Informations du créneau</h4>
                    <p class="sa-subtitle mb-0">Fiche complète de la séance planifiée.</p>
                </div>
            </div>

            <div class="edts-meta-grid">
                <div class="edts-meta-item">
                    <span class="edts-meta-label">Classe</span>
                    <span class="edts-meta-value">
                        @if($emploi_du_temps->classe)
                            <a href="{{ route('admin.emploi_du_temps.by_classe', $emploi_du_temps->classe->id) }}">
                                {{ $emploi_du_temps->classe->nom }}
                            </a>
                        @else
                            —
                        @endif
                    </span>
                </div>

                <div class="edts-meta-item">
                    <span class="edts-meta-label">Matière</span>
                    <span class="edts-meta-value">{{ $emploi_du_temps->matiere->nom ?? '—' }}</span>
                </div>

                <div class="edts-meta-item">
                    <span class="edts-meta-label">Enseignant</span>
                    <span class="edts-meta-value">
                        @if($emploi_du_temps->enseignant)
                            <a href="{{ route('admin.emploi_du_temps.by_teacher', $emploi_du_temps->enseignant->id) }}">
                                {{ $emploi_du_temps->enseignant->nom }} {{ $emploi_du_temps->enseignant->prenom }}
                            </a>
                        @else
                            —
                        @endif
                    </span>
                </div>

                <div class="edts-meta-item">
                    <span class="edts-meta-label">Jour</span>
                    <span class="edts-meta-value">{{ ucfirst($emploi_du_temps->jour->jours ?? '—') }}</span>
                </div>

                <div class="edts-meta-item">
                    <span class="edts-meta-label">Plage horaire</span>
                    <span class="edts-meta-value">{{ $heureDebut }} - {{ $heureFin }}</span>
                </div>

                <div class="edts-meta-item">
                    <span class="edts-meta-label">Type d'horaire</span>
                    <span class="edts-meta-value">{{ ucfirst($emploi_du_temps->horaire->type ?? 'Cours') }}</span>
                </div>

                <div class="edts-meta-item">
                    <span class="edts-meta-label">Salle</span>
                    <span class="edts-meta-value">
                        {{ $emploi_du_temps->salle ?: 'Non précisée' }}
                    </span>
                </div>

                <div class="edts-meta-item">
                    <span class="edts-meta-label">Année scolaire</span>
                    <span class="edts-meta-value">{{ $emploi_du_temps->anneeScolaire->annee ?? '—' }}</span>
                </div>
            </div>
        </div>
    </div>

    <style>
        .edts-hero {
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

        .edts-hero__left {
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1 1 320px;
        }

        .edts-hero__icon {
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

        .edts-hero__title {
            margin: 0 0 8px 0;
            font-size: 22px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.25;
        }

        .edts-hero__badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .edts-hero-badge {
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

        .edts-hero__actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn-edts-hero {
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
            transition: background 0.15s ease, transform 0.15s ease;
        }

        .btn-edts-hero--accent {
            background: #ffae01;
            color: #042954 !important;
            font-weight: 700;
        }

        .btn-edts-hero--accent:hover {
            background: #f59e0b;
            transform: translateY(-1px);
        }

        .btn-edts-hero--danger {
            background: #dc2626;
            color: #ffffff !important;
        }

        .btn-edts-hero--danger:hover {
            background: #b91c1c;
            transform: translateY(-1px);
        }

        .btn-edts-hero--ghost {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.26);
            color: #ffffff !important;
        }

        .btn-edts-hero--ghost:hover {
            background: rgba(255, 255, 255, 0.24);
            transform: translateY(-1px);
        }

        .edts-meta-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 14px;
        }

        .edts-meta-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 16px;
        }

        .edts-meta-label {
            display: block;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #64748b;
            margin-bottom: 5px;
        }

        .edts-meta-value {
            display: block;
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
        }

        .edts-meta-value a {
            color: #1e40af;
            text-decoration: none;
        }

        .edts-meta-value a:hover {
            text-decoration: underline;
        }

        @media (max-width: 767px) {
            .edts-hero {
                padding: 20px;
            }

            .edts-hero__title {
                font-size: 18px;
            }
        }
    </style>
@endsection
