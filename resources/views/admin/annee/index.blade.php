@extends('layouts.app')

@section('title', 'Années scolaires')

@section('content')
    @php
        $totalAnnees = $annees->count();
        $activeAnnee = $annees->first(fn ($a) => in_array($a->status, ['active', 'actif'], true));
        $archivedCount = $annees->where('status', 'archived')->count();
    @endphp

    <div class="breadcrumbs-area">
        <h3>Années scolaires</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li>Années scolaires</li>
        </ul>
    </div>

    {{-- Bannière Hero (couleur unie) --}}
    <div class="an-hero mb-4">
        <div class="an-hero__left">
            <div class="an-hero__icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div>
                <h2 class="an-hero__title">Années Scolaires</h2>
                <p class="an-hero__subtitle">Gérez les exercices académiques, activez l'année en cours, clôturez et exportez les archives.</p>
            </div>
        </div>

        <div class="an-hero__right">
            <div class="an-hero__stats">
                <div class="an-stat-pill">
                    <span class="an-stat-pill__label">Total</span>
                    <span class="an-stat-pill__value">{{ $totalAnnees }}</span>
                </div>
                <div class="an-stat-pill">
                    <span class="an-stat-pill__label">Année active</span>
                    <span class="an-stat-pill__value">{{ $activeAnnee->annee ?? 'Aucune' }}</span>
                </div>
                <div class="an-stat-pill">
                    <span class="an-stat-pill__label">Archivées</span>
                    <span class="an-stat-pill__value">{{ $archivedCount }}</span>
                </div>
            </div>
            <a href="{{ route('admin.annee.create') }}" class="btn-an-hero-add">
                <i class="fas fa-plus mr-2"></i>Nouvelle année
            </a>
        </div>
    </div>

    {{-- Carte principale --}}
    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h4 class="mb-1">Toutes les années scolaires</h4>
                    <p class="sa-subtitle mb-0">
                        <span id="an-visible-count">{{ $totalAnnees }}</span> année(s) enregistrée(s)
                    </p>
                </div>
            </div>

            {{-- Barre de filtrage instantané --}}
            <div class="sa-filter-bar">
                <div style="flex: 1 1 240px;">
                    <input
                        type="text"
                        id="anSearchInput"
                        class="form-control"
                        placeholder="Rechercher par libellé (ex : 2025-2026), ID ou date..."
                    >
                </div>
                <div style="flex: 0 1 200px;">
                    <select id="anStatusFilter" class="form-control">
                        <option value="">Tous les statuts</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="archived">Archivée</option>
                    </select>
                </div>
            </div>

            {{-- Tableau --}}
            <div class="sa-table-wrap">
                <table class="table sa-table" id="anTable">
                    <thead>
                        <tr>
                            <th>Année scolaire</th>
                            <th>Date de début</th>
                            <th>Date de fin</th>
                            <th>Statut</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($annees as $annee)
                            @php
                                $isActive = in_array($annee->status, ['active', 'actif'], true);
                                $isArchived = $annee->status === 'archived';
                                $normalizedStatus = $isActive ? 'active' : ($isArchived ? 'archived' : 'inactive');
                                $statusLabel = $isActive ? 'Active' : ($isArchived ? 'Archivée' : 'Inactive');
                                $statusBadge = $isActive ? 'sa-badge-success' : ($isArchived ? 'sa-badge-muted' : 'sa-badge-warning');
                                $debut = $annee->date_debut ? \Carbon\Carbon::parse($annee->date_debut)->format('d/m/Y') : '—';
                                $fin = $annee->date_fin ? \Carbon\Carbon::parse($annee->date_fin)->format('d/m/Y') : '—';
                            @endphp
                            <tr
                                class="an-row"
                                data-search="{{ mb_strtolower(trim($annee->id . ' ' . $annee->annee . ' ' . $debut . ' ' . $fin), 'UTF-8') }}"
                                data-status="{{ $normalizedStatus }}"
                            >
                                <td>
                                    <div class="d-flex align-items-center" style="gap: 12px;">
                                        <div class="an-badge-icon {{ $isActive ? 'is-active' : '' }}">
                                            <i class="fas fa-calendar-check"></i>
                                        </div>
                                        <div>
                                            <div class="an-title">{{ $annee->annee }}</div>
                                            <div class="an-id">#{{ $annee->id }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="an-date-cell">{{ $debut }}</td>
                                <td class="an-date-cell">{{ $fin }}</td>
                                <td>
                                    <span class="sa-badge {{ $statusBadge }}">
                                        <i class="fas fa-circle" style="font-size: 7px;"></i> {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <div class="sa-actions">
                                        <a href="{{ route('admin.annee.show', $annee->id) }}" class="sa-action-btn sa-action-view" title="Voir">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.annee.edit', $annee->id) }}" class="sa-action-btn sa-action-edit" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        @if($isActive)
                                            <form action="{{ route('admin.annee.cloturer', $annee->id) }}" method="POST"
                                                onsubmit="return confirm('Êtes-vous sûr de vouloir clôturer cette année ? Cela la rendra en lecture seule.');"
                                                style="margin: 0; display: inline;">
                                                @csrf
                                                <button type="submit" class="sa-action-btn sa-action-lock" title="Clôturer &amp; Archiver">
                                                    <i class="fas fa-lock"></i>
                                                </button>
                                            </form>
                                        @elseif($isArchived)
                                            <a href="{{ route('admin.annee.export_zip', $annee->id) }}" class="sa-action-btn sa-action-zip" title="Exporter Bulletins (ZIP)">
                                                <i class="fas fa-file-archive"></i>
                                            </a>
                                        @else
                                            <form action="{{ route('admin.annee.activate', $annee->id) }}" method="POST"
                                                onsubmit="return confirm('Confirmer l\'activation de cette année scolaire ?');"
                                                style="margin: 0; display: inline;">
                                                @csrf
                                                <button type="submit" class="sa-action-btn sa-action-activate" title="Activer">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        @endif

                                        <form action="{{ route('admin.annee.destroy', $annee->id) }}" method="POST"
                                            onsubmit="return confirm('Confirmer la suppression de cette année scolaire ?');"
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
                                    <i class="fas fa-calendar-times"></i>
                                    Aucune année scolaire enregistrée pour le moment.
                                </td>
                            </tr>
                        @endforelse
                        <tr id="anFilterEmptyRow" style="display: none;">
                            <td colspan="5" class="sa-empty">
                                <i class="fas fa-search"></i>
                                Aucune année scolaire ne correspond à votre recherche.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        .an-hero {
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

        .an-hero__left {
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1 1 300px;
        }

        .an-hero__icon {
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

        .an-hero__title {
            margin: 0 0 4px 0;
            font-size: 21px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.25;
        }

        .an-hero__subtitle {
            margin: 0;
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.86);
            line-height: 1.5;
        }

        .an-hero__right {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
        }

        .an-hero__stats {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .an-stat-pill {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 12px;
            padding: 9px 14px;
            min-width: 105px;
        }

        .an-stat-pill__label {
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(255, 255, 255, 0.78);
            margin-bottom: 2px;
        }

        .an-stat-pill__value {
            display: block;
            font-size: 14.5px;
            font-weight: 700;
            color: #ffffff;
        }

        .btn-an-hero-add {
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

        .btn-an-hero-add:hover {
            background: #f59e0b;
            transform: translateY(-1px);
        }

        .an-badge-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #f1f5f9;
            color: #475569;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        .an-badge-icon.is-active {
            background: #ecfdf5;
            color: #059669;
        }

        .an-title {
            font-size: 14.5px;
            font-weight: 700;
            color: #0f172a;
        }

        .an-id {
            font-size: 12px;
            color: #64748b;
        }

        .an-date-cell {
            font-size: 13.5px;
            font-weight: 600;
            color: #334155;
            white-space: nowrap;
        }

        .sa-action-activate {
            background: #ecfdf5 !important;
            color: #059669 !important;
        }

        .sa-action-lock {
            background: #fffbeb !important;
            color: #d97706 !important;
        }

        .sa-action-zip {
            background: #eff6ff !important;
            color: #1d4ed8 !important;
        }

        @media (max-width: 767px) {
            .an-hero {
                padding: 20px;
            }

            .an-hero__title {
                font-size: 18px;
            }

            .an-stat-pill {
                flex: 1 1 95px;
            }
        }
    </style>

    @push('scripts')
    <script>
        (function () {
            var searchInput = document.getElementById('anSearchInput');
            var statusFilter = document.getElementById('anStatusFilter');
            var rows = document.querySelectorAll('#anTable tbody tr.an-row');
            var visibleCountEl = document.getElementById('an-visible-count');
            var emptyRow = document.getElementById('anFilterEmptyRow');

            function filterAnnees() {
                var query = searchInput ? searchInput.value.trim().toLowerCase() : '';
                var selectedStatus = statusFilter ? statusFilter.value : '';
                var visibleCount = 0;

                rows.forEach(function (row) {
                    var text = row.getAttribute('data-search') || '';
                    var status = row.getAttribute('data-status') || '';
                    var matchesSearch = !query || text.indexOf(query) !== -1;
                    var matchesStatus = !selectedStatus || status === selectedStatus;
                    var visible = matchesSearch && matchesStatus;

                    row.style.display = visible ? '' : 'none';
                    if (visible) visibleCount++;
                });

                if (visibleCountEl) {
                    visibleCountEl.textContent = visibleCount;
                }
                if (emptyRow) {
                    emptyRow.style.display = (rows.length > 0 && visibleCount === 0) ? '' : 'none';
                }
            }

            if (searchInput) {
                searchInput.addEventListener('input', filterAnnees);
            }
            if (statusFilter) {
                statusFilter.addEventListener('change', filterAnnees);
            }
        })();
    </script>
    @endpush
@endsection
