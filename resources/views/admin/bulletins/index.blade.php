@extends('layouts.app')

@section('title', 'Bulletins scolaires')

@section('content')
    @php
        $selectedPeriodeObj = !empty($selected_periode_id)
            ? $periodes->firstWhere('id', $selected_periode_id)
            : null;
        $selectedPeriodeLabel = $selectedPeriodeObj ? $selectedPeriodeObj->nom : 'Année complète';
        $hasActiveFilter = request('search') || request('niveau_id') || !empty($selected_periode_id);
    @endphp

    <div class="breadcrumbs-area">
        <h3>Bulletins</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li>Bulletins</li>
        </ul>
    </div>

    {{-- Bannière Hero --}}
    <div class="bul-hero mb-4">
        <div class="bul-hero__left">
            <div class="bul-hero__icon">
                <i class="fas fa-award"></i>
            </div>
            <div>
                <h2 class="bul-hero__title">Bulletins Scolaires</h2>
                <p class="bul-hero__subtitle">Sélectionnez l'année scolaire, la période et une classe pour consulter ou imprimer les bulletins de notes.</p>
            </div>
        </div>
        <div class="bul-hero__stats">
            <div class="bul-stat-pill">
                <span class="bul-stat-pill__label">Année sélectionnée</span>
                <span class="bul-stat-pill__value">
                    {{ $annee->annee }}{{ $annee->status === 'archived' ? ' (Archivée)' : '' }}
                </span>
            </div>
            <div class="bul-stat-pill">
                <span class="bul-stat-pill__label">Période ciblée</span>
                <span class="bul-stat-pill__value" id="hero-periode-label">{{ $selectedPeriodeLabel }}</span>
            </div>
            <div class="bul-stat-pill">
                <span class="bul-stat-pill__label">Classes</span>
                <span class="bul-stat-pill__value">{{ $classes->count() }} classe(s)</span>
            </div>
        </div>
    </div>

    {{-- Carte principale --}}
    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h4 class="mb-1">Sélectionnez une classe</h4>
                    <p class="sa-subtitle mb-0">Choisissez la période souhaitée puis cliquez sur « Générer Bulletin ».</p>
                </div>
            </div>

            {{-- Panneau de filtres & période --}}
            <form action="{{ route('admin.bulletins.index') }}" method="GET" id="bulletinsFilterForm" class="bul-filter-panel">
                <div class="row">
                    <div class="col-xl-3 col-md-6 col-12 form-group bul-field">
                        <label for="anneeSelector">Année Scolaire</label>
                        <select name="annee_scolaire_id" id="anneeSelector" class="form-control bul-input">
                            @foreach($annees as $a)
                                <option value="{{ $a->id }}" {{ $annee->id == $a->id ? 'selected' : '' }}>
                                    {{ $a->annee }} {{ $a->status === 'archived' ? '(Archivée)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-xl-3 col-md-6 col-12 form-group bul-field">
                        <label for="periodeSelector">Période (Optionnel)</label>
                        <select name="periode_id" id="periodeSelector" class="form-control bul-input">
                            <option value="">Année complète</option>
                            @foreach($periodes as $periode)
                                <option value="{{ $periode->id }}" {{ (isset($selected_periode_id) && $selected_periode_id == $periode->id) ? 'selected' : '' }}>
                                    {{ $periode->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-xl-2 col-md-6 col-12 form-group bul-field">
                        <label for="niveauSelector">Niveau</label>
                        <select name="niveau_id" id="niveauSelector" class="form-control bul-input" onchange="this.form.submit()">
                            <option value="">Tous les niveaux</option>
                            @foreach($niveaux as $n)
                                <option value="{{ $n->id }}" {{ (string) request('niveau_id') === (string) $n->id ? 'selected' : '' }}>
                                    {{ $n->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-xl-4 col-md-6 col-12 form-group bul-field">
                        <label for="bulSearchInput">Rechercher une classe</label>
                        <div class="bul-search-row">
                            <div class="bul-search-wrap">
                                <i class="fas fa-search bul-search-icon"></i>
                                <input
                                    type="text"
                                    name="search"
                                    id="bulSearchInput"
                                    value="{{ request('search') }}"
                                    placeholder="Nom de la classe..."
                                    class="form-control bul-input bul-search-input"
                                >
                            </div>
                            <button type="submit" class="btn-bul-filter">
                                <i class="fas fa-filter mr-1"></i> Filtrer
                            </button>
                            @if($hasActiveFilter)
                                <a href="{{ route('admin.bulletins.index') }}" class="btn-bul-reset" title="Réinitialiser les filtres">
                                    <i class="fas fa-times"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </form>

            {{-- Tableau des classes --}}
            <div class="sa-table-wrap">
                <table class="table sa-table">
                    <thead>
                        <tr>
                            <th>Classe</th>
                            <th>Niveau</th>
                            <th>Période ciblée</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($classes as $classe)
                            @php
                                $generateParams = [
                                    'classe' => $classe->id,
                                    'annee_scolaire_id' => $annee->id,
                                ];
                                if (!empty($selected_periode_id)) {
                                    $generateParams['periode_id'] = $selected_periode_id;
                                }
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center" style="gap: 12px;">
                                        <div class="bul-class-badge">
                                            <i class="fas fa-school"></i>
                                        </div>
                                        <span class="bul-class-name">{{ $classe->nom }}</span>
                                    </div>
                                </td>
                                <td>
                                    @if($classe->niveau)
                                        <span class="sa-badge sa-badge-primary">
                                            {{ $classe->niveau->nom }}
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="sa-badge sa-badge-info bul-period-pill-text">
                                        {{ $selectedPeriodeLabel }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('admin.bulletins.generate', $generateParams) }}" class="btn-bul-generate generate-btn">
                                        <i class="fas fa-file-alt mr-2"></i>Générer Bulletin
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="sa-empty">
                                    <i class="fas fa-school"></i>
                                    Aucune classe trouvée pour ces critères.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        .bul-hero {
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

        .bul-hero__left {
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1 1 320px;
        }

        .bul-hero__icon {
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

        .bul-hero__title {
            margin: 0 0 4px 0;
            font-size: 21px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.25;
        }

        .bul-hero__subtitle {
            margin: 0;
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.88);
            line-height: 1.5;
        }

        .bul-hero__stats {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .bul-stat-pill {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 12px;
            padding: 10px 14px;
            min-width: 130px;
        }

        .bul-stat-pill__label {
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(255, 255, 255, 0.78);
            margin-bottom: 2px;
        }

        .bul-stat-pill__value {
            display: block;
            font-size: 14.5px;
            font-weight: 700;
            color: #ffffff;
        }

        .bul-filter-panel {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px 18px 4px;
            margin-bottom: 20px;
        }

        .bul-field {
            margin-bottom: 14px;
        }

        .bul-field label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #334155;
            margin-bottom: 7px;
        }

        .bul-input {
            height: 44px;
            padding: 10px 14px;
            font-size: 14px;
            color: #0f172a;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .bul-input:focus {
            border-color: #1e40af;
            box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.14);
            outline: none;
        }

        .bul-search-row {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .bul-search-wrap {
            position: relative;
            flex: 1 1 auto;
        }

        .bul-search-icon {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 13px;
            color: #94a3b8;
            pointer-events: none;
        }

        .bul-search-input {
            padding-left: 36px;
        }

        .btn-bul-filter {
            height: 44px;
            padding: 0 16px;
            border: none;
            border-radius: 9px;
            background: linear-gradient(135deg, #042954 0%, #1e40af 100%);
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
            cursor: pointer;
            transition: transform 0.15s ease, box-shadow 0.2s ease;
        }

        .btn-bul-filter:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 14px rgba(30, 64, 175, 0.24);
        }

        .btn-bul-reset {
            height: 44px;
            width: 44px;
            border-radius: 9px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #475569 !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none !important;
            flex-shrink: 0;
            transition: background 0.15s ease;
        }

        .btn-bul-reset:hover {
            background: #f1f5f9;
            color: #0f172a !important;
        }

        .bul-class-badge {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #eff6ff;
            color: #1e40af;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        .bul-class-name {
            font-size: 14.5px;
            font-weight: 700;
            color: #0f172a;
        }

        .btn-bul-generate {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 38px;
            padding: 0 18px;
            border-radius: 9px;
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #ffffff !important;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none !important;
            white-space: nowrap;
            box-shadow: 0 4px 12px rgba(217, 119, 6, 0.24);
            transition: transform 0.15s ease, box-shadow 0.2s ease;
        }

        .btn-bul-generate:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(217, 119, 6, 0.34);
            color: #ffffff !important;
        }

        @media (max-width: 767px) {
            .bul-hero {
                padding: 20px;
            }

            .bul-hero__title {
                font-size: 18px;
            }

            .bul-stat-pill {
                flex: 1 1 120px;
            }

            .bul-search-row {
                flex-wrap: wrap;
            }

            .btn-bul-filter {
                flex: 1 1 auto;
            }
        }
    </style>

    @push('scripts')
    <script>
        (function () {
            var filterForm = document.getElementById('bulletinsFilterForm');
            var anneeSelector = document.getElementById('anneeSelector');
            var periodeSelector = document.getElementById('periodeSelector');
            var heroPeriodeLabel = document.getElementById('hero-periode-label');

            function updatePeriodeState() {
                if (!periodeSelector) return;

                var periodId = periodeSelector.value;
                var anneeId = anneeSelector ? anneeSelector.value : null;
                var selectedOption = periodeSelector.options[periodeSelector.selectedIndex];
                var periodLabel = selectedOption ? selectedOption.textContent.trim() : 'Année complète';

                if (heroPeriodeLabel) {
                    heroPeriodeLabel.textContent = periodLabel;
                }

                document.querySelectorAll('.bul-period-pill-text').forEach(function (el) {
                    el.textContent = periodLabel;
                });

                document.querySelectorAll('.generate-btn').forEach(function (btn) {
                    var url = new URL(btn.href, window.location.origin);
                    if (periodId) {
                        url.searchParams.set('periode_id', periodId);
                    } else {
                        url.searchParams.delete('periode_id');
                    }
                    if (anneeId) {
                        url.searchParams.set('annee_scolaire_id', anneeId);
                    }
                    btn.href = url.toString();
                });
            }

            if (anneeSelector && filterForm) {
                anneeSelector.addEventListener('change', function () {
                    if (periodeSelector) {
                        periodeSelector.value = '';
                    }
                    filterForm.submit();
                });
            }

            if (periodeSelector) {
                periodeSelector.addEventListener('change', updatePeriodeState);
            }

            document.addEventListener('click', function (e) {
                var btn = e.target.closest('.generate-btn');
                if (!btn) return;
                updatePeriodeState();
            });

            updatePeriodeState();
        })();
    </script>
    @endpush
@endsection
