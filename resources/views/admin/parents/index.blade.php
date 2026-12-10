@extends('layouts.app')

@section('title', 'Gestion des Parents')

@section('content')
    <div class="breadcrumbs-area">
        <h3>Gestion des Parents</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li>Parents</li>
        </ul>
    </div>

    {{-- Bannière Hero (couleur unie) --}}
    <div class="par-hero mb-4">
        <div class="par-hero__left">
            <div class="par-hero__icon">
                <i class="fas fa-user-friends"></i>
            </div>
            <div>
                <h2 class="par-hero__title">Parents &amp; Tuteurs</h2>
                <p class="par-hero__subtitle">Consultez les fiches des responsables légaux, leurs coordonnées et leurs enfants inscrits.</p>
            </div>
        </div>
        <div class="par-hero__right">
            <div class="par-stat-pill">
                <span class="par-stat-pill__label">Total enregistrés</span>
                <span class="par-stat-pill__value">{{ $parents->total() }} parent(s)</span>
            </div>
            <a href="{{ route('admin.parent.create') }}" class="btn-par-hero-add">
                <i class="fas fa-plus mr-2"></i>Nouveau Parent
            </a>
        </div>
    </div>

    {{-- Liste des parents --}}
    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h4 class="mb-1">Liste des Parents</h4>
                    <p class="sa-subtitle mb-0">{{ $parents->total() }} parent(s) enregistré(s) dans l'établissement</p>
                </div>
            </div>

            {{-- Barre de filtre --}}
            <form method="GET" action="{{ route('admin.parent.index') }}" class="sa-filter-bar">
                <div style="flex: 1 1 280px;">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        class="form-control"
                        placeholder="Rechercher par nom, prénom, email ou téléphone..."
                    >
                </div>
                <div class="d-flex align-items-center" style="gap: 8px;">
                    <button type="submit" class="btn-par-filter">
                        <i class="fas fa-search mr-2"></i>Filtrer
                    </button>
                    @if(request('search'))
                        <a href="{{ route('admin.parent.index') }}" class="btn-par-reset">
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
                            <th>Parent</th>
                            <th>Contact</th>
                            <th>Adresse</th>
                            <th>Enfants</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($parents as $parent)
                            @php
                                $initials = mb_strtoupper(
                                    mb_substr($parent->nom ?? '', 0, 1) . mb_substr($parent->prenom ?? '', 0, 1),
                                    'UTF-8'
                                );
                            @endphp
                            <tr>
                                <td>
                                    <a href="{{ route('admin.parent.show', $parent->id) }}" class="d-flex align-items-center" style="text-decoration: none; gap: 12px;">
                                        <div class="par-avatar">{{ $initials }}</div>
                                        <div>
                                            <div class="par-name">{{ $parent->nom }} {{ $parent->prenom }}</div>
                                            <div class="par-meta">
                                                @if(!empty($parent->profession))
                                                    {{ $parent->profession }} &bull;
                                                @endif
                                                #{{ $parent->id }}
                                            </div>
                                        </div>
                                    </a>
                                </td>
                                <td>
                                    <div class="par-contact-line">
                                        <i class="far fa-envelope mr-1 text-primary"></i>{{ $parent->email ?? '—' }}
                                    </div>
                                    <div class="par-contact-sub">
                                        <i class="fas fa-phone-alt mr-1 text-success"></i>{{ $parent->telephone ?? '—' }}
                                        @if(!empty($parent->autre_telephone))
                                            <span> / {{ $parent->autre_telephone }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="par-address">
                                    {{ Str::limit($parent->adresse ?? '—', 45) }}
                                </td>
                                <td>
                                    <span class="sa-badge sa-badge-info">
                                        {{ $parent->students_count }} {{ Str::plural('enfant', $parent->students_count) }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <div class="sa-actions">
                                        <a href="{{ route('admin.parent.show', $parent->id) }}" class="sa-action-btn sa-action-view" title="Voir les détails">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.parent.edit', $parent->id) }}" class="sa-action-btn sa-action-edit" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.parent.destroy', $parent->id) }}" method="POST"
                                            onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer {{ $parent->prenom }} {{ $parent->nom }} ?');"
                                            style="margin: 0; display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="sa-action-btn sa-action-delete" title="Supprimer">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="sa-empty">
                                    <i class="fas fa-user-friends"></i>
                                    Aucun parent trouvé pour ces critères.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap mt-4" style="gap: 12px;">
                <div style="font-size: 13px; color: #64748b;">
                    Affichage de <strong>{{ $parents->firstItem() ?? 0 }}</strong> à <strong>{{ $parents->lastItem() ?? 0 }}</strong> sur <strong>{{ $parents->total() }}</strong> parent(s)
                </div>
                <div class="sa-pagination mt-0">
                    {{ $parents->appends(request()->input())->links() }}
                </div>
            </div>
        </div>
    </div>

    <style>
        .par-hero {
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

        .par-hero__left {
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1 1 320px;
        }

        .par-hero__icon {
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

        .par-hero__title {
            margin: 0 0 4px 0;
            font-size: 21px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.25;
        }

        .par-hero__subtitle {
            margin: 0;
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.86);
            line-height: 1.5;
        }

        .par-hero__right {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .par-stat-pill {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 12px;
            padding: 9px 14px;
        }

        .par-stat-pill__label {
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(255, 255, 255, 0.78);
            margin-bottom: 2px;
        }

        .par-stat-pill__value {
            display: block;
            font-size: 14.5px;
            font-weight: 700;
            color: #ffffff;
        }

        .btn-par-hero-add {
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

        .btn-par-hero-add:hover {
            background: #f59e0b;
            transform: translateY(-1px);
        }

        .btn-par-filter {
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

        .btn-par-filter:hover {
            background: #0b3d7a;
        }

        .btn-par-reset {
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

        .btn-par-reset:hover {
            background: #f1f5f9;
        }

        .par-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #042954;
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .par-name {
            font-size: 14.5px;
            font-weight: 700;
            color: #0f172a;
        }

        .par-meta {
            font-size: 12px;
            color: #64748b;
        }

        .par-contact-line {
            font-size: 13.5px;
            font-weight: 600;
            color: #1e293b;
        }

        .par-contact-sub {
            font-size: 12.5px;
            color: #64748b;
            margin-top: 2px;
        }

        .par-address {
            font-size: 13px;
            color: #475569;
        }

        @media (max-width: 767px) {
            .par-hero {
                padding: 20px;
            }

            .par-hero__title {
                font-size: 18px;
            }
        }
    </style>
@endsection
