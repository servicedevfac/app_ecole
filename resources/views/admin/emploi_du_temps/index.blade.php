@extends('layouts.app')

@section('title', 'Emploi du temps')

@section('content')
    @php
        $totalClasses = $classes->count();
        $totalCours = $classes->sum('emplois_du_temps_count');
        $hasActiveFilter = request('search') || request('niveau_id');
    @endphp

    <div class="breadcrumbs-area">
        <h3>Emploi du temps</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li>Emploi du temps par classe</li>
        </ul>
    </div>

    {{-- Bannière Hero (couleur unie) --}}
    <div class="edti-hero mb-4">
        <div class="edti-hero__left">
            <div class="edti-hero__icon">
                <i class="fas fa-calendar-week"></i>
            </div>
            <div>
                <h2 class="edti-hero__title">Emplois du Temps par Classe</h2>
                <p class="edti-hero__subtitle">Consultez les grilles hebdomadaires, ajoutez des créneaux horaires et exportez les plannings en PDF.</p>
            </div>
        </div>
        <div class="edti-hero__right">
            <div class="edti-hero__stats">
                <div class="edti-stat-pill">
                    <span class="edti-stat-pill__label">Classes</span>
                    <span class="edti-stat-pill__value">{{ $totalClasses }}</span>
                </div>
                <div class="edti-stat-pill">
                    <span class="edti-stat-pill__label">Cours planifiés</span>
                    <span class="edti-stat-pill__value">{{ $totalCours }}</span>
                </div>
            </div>
            <a href="{{ route('admin.emploi_du_temps.create') }}" class="btn-edti-hero-add">
                <i class="fas fa-plus mr-2"></i>Nouveau créneau
            </a>
        </div>
    </div>

    {{-- Liste des classes --}}
    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h4 class="mb-1">Liste des Classes</h4>
                    <p class="sa-subtitle mb-0">{{ $totalClasses }} classe(s) trouvée(s)</p>
                </div>
            </div>

            {{-- Barre de filtres --}}
            <form action="{{ route('admin.emploi_du_temps.index') }}" method="GET" class="sa-filter-bar">
                <div style="flex: 0 1 230px;">
                    <select name="niveau_id" class="form-control" onchange="this.form.submit()">
                        <option value="">Tous les niveaux</option>
                        @foreach($niveaux as $n)
                            <option value="{{ $n->id }}" {{ (string) request('niveau_id') === (string) $n->id ? 'selected' : '' }}>
                                {{ $n->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div style="flex: 1 1 250px;">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        class="form-control"
                        placeholder="Rechercher une classe..."
                    >
                </div>
                <div class="d-flex align-items-center" style="gap: 8px;">
                    <button type="submit" class="btn-edti-filter">
                        <i class="fas fa-search mr-2"></i>Filtrer
                    </button>
                    @if($hasActiveFilter)
                        <a href="{{ route('admin.emploi_du_temps.index') }}" class="btn-edti-reset">
                            <i class="fas fa-times mr-1"></i>Réinitialiser
                        </a>
                    @endif
                </div>
            </form>

            {{-- Tableau --}}
            <div class="sa-table-wrap">
                <table class="table sa-table">
                    <thead>
                        <tr>
                            <th>Classe</th>
                            <th>Niveau</th>
                            <th>Nombre de cours</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($classes as $classe)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.emploi_du_temps.by_classe', $classe->id) }}" class="d-flex align-items-center" style="text-decoration: none; gap: 12px;">
                                        <div class="edti-class-badge">
                                            <i class="fas fa-school"></i>
                                        </div>
                                        <span class="edti-class-name">{{ $classe->nom }}</span>
                                    </a>
                                </td>
                                <td>
                                    @if($classe->niveau)
                                        <span class="sa-badge sa-badge-primary">{{ $classe->niveau->nom }}</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="sa-badge {{ $classe->emplois_du_temps_count > 0 ? 'sa-badge-info' : 'sa-badge-muted' }}">
                                        {{ $classe->emplois_du_temps_count }} cours
                                    </span>
                                </td>
                                <td class="text-right">
                                    <div class="sa-actions">
                                        <a href="{{ route('admin.emploi_du_temps.by_classe', $classe->id) }}" class="sa-action-btn sa-action-view" title="Voir l'emploi du temps">
                                            <i class="fas fa-calendar-alt"></i>
                                        </a>
                                        <a href="{{ route('admin.emploi_du_temps.create', ['classe_id' => $classe->id]) }}" class="sa-action-btn sa-action-edit" title="Ajouter un cours">
                                            <i class="fas fa-plus"></i>
                                        </a>
                                        <a href="{{ route('admin.emploi_du_temps.classe_pdf', $classe->id) }}" class="sa-action-btn sa-action-delete" title="Télécharger PDF">
                                            <i class="fas fa-file-pdf"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="sa-empty">
                                    <i class="fas fa-calendar-times"></i>
                                    Aucune classe trouvée pour cette sélection.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        .edti-hero {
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

        .edti-hero__left {
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1 1 300px;
        }

        .edti-hero__icon {
            width: 54px;
            height: 54px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.24);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            color: #ffffff;
            flex-shrink: 0;
        }

        .edti-hero__title {
            margin: 0 0 4px 0;
            font-size: 21px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.25;
        }

        .edti-hero__subtitle {
            margin: 0;
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.86);
            line-height: 1.5;
        }

        .edti-hero__right {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
        }

        .edti-hero__stats {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .edti-stat-pill {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 12px;
            padding: 9px 14px;
            min-width: 105px;
        }

        .edti-stat-pill__label {
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(255, 255, 255, 0.78);
            margin-bottom: 2px;
        }

        .edti-stat-pill__value {
            display: block;
            font-size: 14.5px;
            font-weight: 700;
            color: #ffffff;
        }

        .btn-edti-hero-add {
            display: inline-flex;
            align-items: center;
            height: 42px;
            padding: 0 18px;
            border-radius: 10px;
            background: #ffae01;
            color: #042954 !important;
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none !important;
            white-space: nowrap;
            transition: background 0.15s ease, transform 0.15s ease;
        }

        .btn-edti-hero-add:hover {
            background: #f59e0b;
            transform: translateY(-1px);
        }

        .btn-edti-filter {
            height: 44px;
            padding: 0 18px;
            border: none;
            border-radius: 9px;
            background: #042954;
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .btn-edti-filter:hover {
            background: #0b3d7a;
        }

        .btn-edti-reset {
            height: 44px;
            padding: 0 14px;
            border-radius: 9px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #475569 !important;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            text-decoration: none !important;
        }

        .btn-edti-reset:hover {
            background: #f1f5f9;
        }

        .edti-class-badge {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #eff6ff;
            color: #042954;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        .edti-class-name {
            font-size: 14.5px;
            font-weight: 700;
            color: #0f172a;
        }

        @media (max-width: 767px) {
            .edti-hero {
                padding: 20px;
            }

            .edti-hero__title {
                font-size: 18px;
            }
        }
    </style>
@endsection
