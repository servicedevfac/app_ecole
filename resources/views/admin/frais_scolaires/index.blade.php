@extends('layouts.app')

@section('title', 'Configuration des Frais Scolaires')

@section('content')
    @php
        $totalTarifs = $frais->count();
        $totalNiveaux = $niveaux->count();
        $moyenneTarifs = $totalTarifs > 0
            ? number_format($frais->avg(fn ($i) => ($i->frais_inscription ?? 0) + ($i->frais_Scolarité ?? 0)), 0, ',', ' ') . ' FCFA'
            : '—';
        $anneeActive = $annees->first()->annee ?? 'Aucune';
        $anneesTableau = $frais
            ->map(fn ($item) => $item->anneeScolaire->annee ?? null)
            ->filter()
            ->unique()
            ->values();
    @endphp

    <div class="breadcrumbs-area">
        <h3>Configuration des Frais Scolaires</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li>Frais Scolaires</li>
        </ul>
    </div>

    {{-- Hero Banner --}}
    <div class="frais-hero mb-4">
        <div class="frais-hero__left">
            <div class="frais-hero__icon">
                <i class="fas fa-coins"></i>
            </div>
            <div>
                <h2 class="frais-hero__title">Configuration des Frais Scolaires</h2>
            </div>
        </div>
        <div class="frais-hero__stats">
            <div class="frais-stat-pill">
                <span class="frais-stat-pill__label">Tarifs configurés</span>
                <span class="frais-stat-pill__value">{{ $totalTarifs }} / {{ $totalNiveaux }} niveaux</span>
            </div>
            <div class="frais-stat-pill">
                <span class="frais-stat-pill__label">Total moyen</span>
                <span class="frais-stat-pill__value">{{ $moyenneTarifs }}</span>
            </div>
            <div class="frais-stat-pill">
                <span class="frais-stat-pill__label">Année active</span>
                <span class="frais-stat-pill__value">{{ $anneeActive }}</span>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Colonne gauche : Formulaire d'ajout --}}
        <div class="col-xl-4 col-12 mb-4">
            <div class="card height-auto sa-table-card">
                <div class="card-body">
                    <div class="sa-table-header">
                        <div>
                            <h4 class="mb-1">Nouveaux Frais</h4>
                            <p class="sa-subtitle mb-0">Ajoutez un tarif pour un niveau scolaire.</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('frais_scolaires.store') }}" class="frais-form">
                        @csrf

                        <div class="form-group frais-field">
                            <label for="niveau_id">Niveau scolaire <span class="text-danger">*</span></label>
                            <select name="niveau_id" id="niveau_id" class="form-control frais-input @error('niveau_id') is-invalid @enderror" required>
                                <option value="" disabled {{ old('niveau_id') ? '' : 'selected' }}>Choisir un niveau</option>
                                @foreach($niveaux as $niveau)
                                    <option value="{{ $niveau->id }}" {{ (string) old('niveau_id') === (string) $niveau->id ? 'selected' : '' }}>
                                        {{ $niveau->nom }}
                                    </option>
                                @endforeach
                            </select>
                            @error('niveau_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group frais-field">
                            <label for="annee_scolaire_id">Année Scolaire <span class="text-danger">*</span></label>
                            <select name="annee_scolaire_id" id="annee_scolaire_id" class="form-control frais-input @error('annee_scolaire_id') is-invalid @enderror" required>
                                <option value="" disabled {{ old('annee_scolaire_id') ? '' : ($annees->where('status', 'actif')->isNotEmpty() ? '' : 'selected') }}>Choisir une année</option>
                                @foreach($annees as $annee)
                                    @php
                                        $isSelectedAnnee = old('annee_scolaire_id')
                                            ? (string) old('annee_scolaire_id') === (string) $annee->id
                                            : ($annee->status ?? '') === 'actif';
                                    @endphp
                                    <option value="{{ $annee->id }}" {{ $isSelectedAnnee ? 'selected' : '' }}>
                                        {{ $annee->annee }}
                                    </option>
                                @endforeach
                            </select>
                            @error('annee_scolaire_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group frais-field">
                            <label for="frais_inscription">Frais d'inscription</label>
                            <div class="frais-money-wrap">
                                <input
                                    type="number"
                                    name="frais_inscription"
                                    id="frais_inscription"
                                    class="form-control frais-input frais-money-input @error('frais_inscription') is-invalid @enderror"
                                    value="{{ old('frais_inscription') }}"
                                    min="0"
                                    step="1"
                                    placeholder="Ex : 50000"
                                >
                                <span class="frais-currency">FCFA</span>
                            </div>
                            @error('frais_inscription')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group frais-field">
                            <label for="frais_scolarite">Frais de scolarité</label>
                            <div class="frais-money-wrap">
                                <input
                                    type="number"
                                    name="frais_Scolarité"
                                    id="frais_scolarite"
                                    class="form-control frais-input frais-money-input @error('frais_Scolarité') is-invalid @enderror"
                                    value="{{ old('frais_Scolarité') }}"
                                    min="0"
                                    step="1"
                                    placeholder="Ex : 350000"
                                >
                                <span class="frais-currency">FCFA</span>
                            </div>
                            @error('frais_Scolarité')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="frais-preview-box mb-4">
                            <div class="frais-preview-box__label">Total annuel calculé</div>
                            <div class="frais-preview-box__amount" id="frais-total-preview">0 FCFA</div>
                        </div>

                        <button type="submit" class="btn-frais-submit">
                            <i class="fas fa-save mr-2"></i>Enregistrer le tarif
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Colonne droite : Grille tarifaire --}}
        <div class="col-xl-8 col-12 mb-4">
            <div class="card height-auto sa-table-card">
                <div class="card-body">
                    <div class="sa-table-header">
                        <div>
                            <h4 class="mb-1">Grille Tarifaire</h4>
                            <p class="sa-subtitle mb-0">
                                <span id="frais-visible-count">{{ $totalTarifs }}</span> tarif(s) configuré(s)
                            </p>
                        </div>
                    </div>

                    {{-- Barre de filtrage instantané --}}
                    <div class="sa-filter-bar">
                        <div style="flex: 1 1 220px;">
                            <input
                                type="text"
                                id="frais-search"
                                class="form-control"
                                placeholder="Rechercher un niveau (ex : 6ème, CP1, Terminale)..."
                            >
                        </div>
                        <div style="flex: 0 1 190px;">
                            <select id="frais-year-filter" class="form-control">
                                <option value="">Toutes les années</option>
                                @foreach($anneesTableau as $anneeLabel)
                                    <option value="{{ $anneeLabel }}">{{ $anneeLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="sa-table-wrap">
                        <table class="table sa-table" id="frais-table">
                            <thead>
                                <tr>
                                    <th>Niveau</th>
                                    <th>Année Scolaire</th>
                                    <th>Inscription</th>
                                    <th>Scolarité</th>
                                    <th>Total</th>
                                    <th class="text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($frais as $item)
                                    @php
                                        $inscription = $item->frais_inscription ?? 0;
                                        $scolarite = $item->frais_Scolarité ?? 0;
                                        $total = $inscription + $scolarite;
                                        $anneeNom = $item->anneeScolaire->annee ?? '-';
                                        $isActiveYear = ($item->anneeScolaire->status ?? '') === 'actif';
                                    @endphp
                                    <tr
                                        class="frais-row"
                                        data-niveau="{{ mb_strtolower($item->niveau->nom ?? '', 'UTF-8') }}"
                                        data-annee="{{ $item->anneeScolaire->annee ?? '' }}"
                                    >
                                        <td>
                                            <div class="d-flex align-items-center" style="gap: 10px;">
                                                <div class="frais-level-badge">
                                                    <i class="fas fa-layer-group"></i>
                                                </div>
                                                <span class="frais-level-name">{{ $item->niveau->nom ?? '-' }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="sa-badge {{ $isActiveYear ? 'sa-badge-success' : 'sa-badge-secondary' }}">
                                                <i class="fas fa-circle" style="font-size: 7px;"></i> {{ $anneeNom }}
                                            </span>
                                        </td>
                                        <td class="frais-amount">
                                            {{ number_format($inscription, 0, ',', ' ') }} <span class="frais-unit">FCFA</span>
                                        </td>
                                        <td class="frais-amount">
                                            {{ number_format($scolarite, 0, ',', ' ') }} <span class="frais-unit">FCFA</span>
                                        </td>
                                        <td>
                                            <span class="frais-total-badge">
                                                {{ number_format($total, 0, ',', ' ') }} FCFA
                                            </span>
                                        </td>
                                        <td class="text-right">
                                            <div class="sa-actions">
                                                <a href="{{ route('frais_scolaires.edit', $item->id) }}" class="sa-action-btn sa-action-edit" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                @role('Super Admin|super admin|admin')
                                                <form action="{{ route('frais_scolaires.destroy', $item->id) }}" method="POST"
                                                    onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ces frais ?');"
                                                    style="margin: 0; display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="sa-action-btn sa-action-delete" title="Supprimer">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                                @endrole
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="sa-empty">
                                            <i class="fas fa-coins"></i>
                                            Aucun frais scolaire configuré pour le moment.
                                        </td>
                                    </tr>
                                @endforelse
                                <tr id="frais-filter-empty" style="display: none;">
                                    <td colspan="6" class="sa-empty">
                                        <i class="fas fa-search"></i>
                                        Aucun tarif ne correspond à votre recherche.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .frais-hero {
            background: linear-gradient(135deg, #042954 0%, #1e40af 58%, #4f46e5 100%);
            border-radius: 16px;
            padding: 24px 28px;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            box-shadow: 0 12px 28px rgba(4, 41, 84, 0.16);
        }

        .frais-hero__left {
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1 1 320px;
        }

        .frais-hero__icon {
            width: 54px;
            height: 54px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.24);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            color: #ffffff;
            flex-shrink: 0;
        }

        .frais-hero__title {
            margin: 0 0 4px 0;
            font-size: 21px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.25;
        }

        .frais-hero__subtitle {
            margin: 0;
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.88);
            line-height: 1.5;
        }

        .frais-hero__stats {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .frais-stat-pill {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 12px;
            padding: 10px 14px;
            min-width: 135px;
        }

        .frais-stat-pill__label {
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(255, 255, 255, 0.78);
            margin-bottom: 2px;
        }

        .frais-stat-pill__value {
            display: block;
            font-size: 14.5px;
            font-weight: 700;
            color: #ffffff;
        }

        .frais-field {
            margin-bottom: 16px;
        }

        .frais-field label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #334155;
            margin-bottom: 7px;
        }

        .frais-input {
            height: 44px;
            padding: 10px 14px;
            font-size: 14px;
            color: #0f172a;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .frais-input:focus {
            border-color: #1e40af;
            box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.14);
            outline: none;
        }

        .frais-money-wrap {
            position: relative;
        }

        .frais-money-input {
            padding-right: 68px;
        }

        .frais-currency {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 11.5px;
            font-weight: 700;
            color: #64748b;
            background: #f1f5f9;
            padding: 3px 8px;
            border-radius: 6px;
            pointer-events: none;
        }

        .frais-field .invalid-feedback {
            font-size: 12.5px;
            margin-top: 5px;
        }

        .frais-preview-box {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-left: 4px solid #059669;
            border-radius: 10px;
            padding: 12px 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .frais-preview-box__label {
            font-size: 12.5px;
            font-weight: 600;
            color: #065f46;
        }

        .frais-preview-box__amount {
            font-size: 16px;
            font-weight: 800;
            color: #047857;
        }

        .btn-frais-submit {
            width: 100%;
            height: 44px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #042954 0%, #1e40af 100%);
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(30, 64, 175, 0.25);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-frais-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(30, 64, 175, 0.34);
        }

        .frais-level-badge {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: #eff6ff;
            color: #1e40af;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            flex-shrink: 0;
        }

        .frais-level-name {
            font-weight: 700;
            color: #0f172a;
            font-size: 14px;
        }

        .frais-amount {
            font-size: 13.5px;
            font-weight: 600;
            color: #334155;
            white-space: nowrap;
        }

        .frais-unit {
            font-size: 11px;
            font-weight: 600;
            color: #94a3b8;
        }

        .frais-total-badge {
            display: inline-flex;
            align-items: center;
            padding: 5px 10px;
            border-radius: 8px;
            background: #ecfdf5;
            color: #047857;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        @media (max-width: 767px) {
            .frais-hero {
                padding: 20px;
            }

            .frais-hero__title {
                font-size: 18px;
            }

            .frais-stat-pill {
                flex: 1 1 120px;
            }
        }
    </style>

    @push('scripts')
    <script>
        (function () {
            var inscriptionInput = document.getElementById('frais_inscription');
            var scolariteInput = document.getElementById('frais_scolarite');
            var previewEl = document.getElementById('frais-total-preview');

            function updateTotalPreview() {
                if (!inscriptionInput || !scolariteInput || !previewEl) return;
                var val1 = parseFloat(inscriptionInput.value) || 0;
                var val2 = parseFloat(scolariteInput.value) || 0;
                var total = Math.max(0, Math.round(val1 + val2));
                previewEl.textContent = total.toLocaleString('fr-FR') + ' FCFA';
            }

            if (inscriptionInput && scolariteInput) {
                inscriptionInput.addEventListener('input', updateTotalPreview);
                scolariteInput.addEventListener('input', updateTotalPreview);
                updateTotalPreview();
            }

            var searchInput = document.getElementById('frais-search');
            var yearFilter = document.getElementById('frais-year-filter');
            var rows = document.querySelectorAll('#frais-table tbody tr.frais-row');
            var emptyFilterRow = document.getElementById('frais-filter-empty');
            var visibleCountEl = document.getElementById('frais-visible-count');

            function filterFraisTable() {
                var query = searchInput ? searchInput.value.trim().toLowerCase() : '';
                var selectedYear = yearFilter ? yearFilter.value : '';
                var visibleCount = 0;

                rows.forEach(function (row) {
                    var niveau = row.getAttribute('data-niveau') || '';
                    var annee = row.getAttribute('data-annee') || '';
                    var matchesQuery = !query || niveau.indexOf(query) !== -1;
                    var matchesYear = !selectedYear || annee === selectedYear;
                    var visible = matchesQuery && matchesYear;

                    row.style.display = visible ? '' : 'none';
                    if (visible) visibleCount++;
                });

                if (visibleCountEl) {
                    visibleCountEl.textContent = visibleCount;
                }
                if (emptyFilterRow) {
                    emptyFilterRow.style.display = (rows.length > 0 && visibleCount === 0) ? '' : 'none';
                }
            }

            if (searchInput) {
                searchInput.addEventListener('input', filterFraisTable);
            }
            if (yearFilter) {
                yearFilter.addEventListener('change', filterFraisTable);
            }
        })();
    </script>
    @endpush
@endsection
