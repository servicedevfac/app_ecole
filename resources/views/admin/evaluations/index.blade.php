@extends('layouts.app')

@section('title', 'Gestion des évaluations')

@section('content')
    @php
        $totalEvaluations = method_exists($evaluations, 'total') ? $evaluations->total() : $evaluations->count();
        $valideesCount = $evaluations->where('statut', 'validee')->count();
        $brouillonsCount = $evaluations->where('statut', '!=', 'validee')->count();
        $hasActiveFilter = request('classe_id') || request('matiere_id') || request('enseignant_id') || request('periode_id') || request('type') || request('statut');
    @endphp

    <div class="breadcrumbs-area">
        <h3>Évaluations</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li>Évaluations</li>
        </ul>
    </div>

    {{-- Bannière Hero --}}
    <div class="eval-hero mb-4">
        <div class="eval-hero__left">
            <div class="eval-hero__icon">
                <i class="fas fa-clipboard-check"></i>
            </div>
            <div>
                <h2 class="eval-hero__title">Gestion des Évaluations</h2>
                <p class="eval-hero__subtitle">Planifiez vos devoirs, interrogations et examens, saisissez les notes et validez les évaluations.</p>
            </div>
        </div>
        <div class="eval-hero__stats">
            <div class="eval-stat-pill">
                <span class="eval-stat-pill__label">Total</span>
                <span class="eval-stat-pill__value">{{ $totalEvaluations }} évaluation(s)</span>
            </div>
            <div class="eval-stat-pill">
                <span class="eval-stat-pill__label">Validées (page)</span>
                <span class="eval-stat-pill__value">{{ $valideesCount }}</span>
            </div>
            <div class="eval-stat-pill">
                <span class="eval-stat-pill__label">Brouillons (page)</span>
                <span class="eval-stat-pill__value">{{ $brouillonsCount }}</span>
            </div>
        </div>
    </div>

    {{-- Formulaire d'ajout (Enseignant) --}}
    @role('enseignant')
    <div class="card height-auto sa-table-card mb-4">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h4 class="mb-1">Ajouter une évaluation</h4>
                    <p class="sa-subtitle mb-0">Créez une nouvelle évaluation pour l'une de vos classes affectées.</p>
                </div>
                <button type="button" id="toggleEvalFormBtn" class="btn-eval-collapse" aria-expanded="true">
                    <i class="fas fa-chevron-up mr-2" id="toggleEvalFormIcon"></i>
                    <span id="toggleEvalFormText">Réduire</span>
                </button>
            </div>

            <div id="evalFormContainer">
                <form method="POST" action="{{ route('admin.evaluations.store') }}" class="eval-form">
                    @csrf

                    <div class="row">
                        <div class="col-xl-4 col-md-6 col-12 form-group eval-field">
                            <label for="libelle">Libellé <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                name="libelle"
                                id="libelle"
                                class="form-control eval-input @error('libelle') is-invalid @enderror"
                                value="{{ old('libelle') }}"
                                placeholder="Ex : Devoir n°1 de Mathématiques"
                                required
                            >
                            @error('libelle')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-xl-4 col-md-6 col-12 form-group eval-field">
                            <label for="classeSelect">Classe <span class="text-danger">*</span></label>
                            <select name="classe_id" id="classeSelect" class="form-control eval-input @error('classe_id') is-invalid @enderror" required>
                                <option value="" disabled {{ old('classe_id') ? '' : 'selected' }}>Choisissez une classe</option>
                                @foreach($classes as $classe)
                                    <option value="{{ $classe->id }}" {{ (string) old('classe_id') === (string) $classe->id ? 'selected' : '' }}>
                                        {{ $classe->nom }}
                                    </option>
                                @endforeach
                            </select>
                            @error('classe_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-xl-4 col-md-6 col-12 form-group eval-field">
                            <label for="matiereSelect">Matière <span class="text-danger">*</span></label>
                            <select name="matiere_id" id="matiereSelect" class="form-control eval-input @error('matiere_id') is-invalid @enderror" required>
                                <option value="" disabled {{ old('matiere_id') ? '' : 'selected' }}>Choisissez une matière</option>
                                @foreach($matieres as $matiere)
                                    <option value="{{ $matiere->id }}" data-cycle="{{ $matiere->cycle_id }}" {{ (string) old('matiere_id') === (string) $matiere->id ? 'selected' : '' }}>
                                        {{ $matiere->nom }}
                                    </option>
                                @endforeach
                            </select>
                            @error('matiere_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-xl-4 col-md-6 col-12 form-group eval-field">
                            <label for="enseignantSelect">Enseignant <span class="text-danger">*</span></label>
                            @if(auth()->user()->enseignant)
                                <input type="hidden" name="enseignant_id" value="{{ auth()->user()->enseignant->id }}">
                                <input
                                    type="text"
                                    id="enseignantSelect"
                                    class="form-control eval-input"
                                    value="{{ auth()->user()->enseignant->nom }} {{ auth()->user()->enseignant->prenom }}"
                                    readonly
                                >
                            @else
                                <select name="enseignant_id" id="enseignantSelect" class="form-control eval-input @error('enseignant_id') is-invalid @enderror" required>
                                    <option value="" disabled {{ old('enseignant_id') ? '' : 'selected' }}>Choisissez un enseignant</option>
                                    @foreach($enseignants as $enseignant)
                                        <option value="{{ $enseignant->id }}" {{ (string) old('enseignant_id') === (string) $enseignant->id ? 'selected' : '' }}>
                                            {{ $enseignant->nom }} {{ $enseignant->prenom }}
                                        </option>
                                    @endforeach
                                </select>
                            @endif
                            @error('enseignant_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-xl-4 col-md-6 col-12 form-group eval-field">
                            <label for="periodeSelect">Période <span class="text-danger">*</span></label>
                            <select name="periode_id" id="periodeSelect" class="form-control eval-input @error('periode_id') is-invalid @enderror" required>
                                <option value="" disabled {{ old('periode_id') ? '' : 'selected' }}>Choisissez une période</option>
                                @foreach($periodes as $periode)
                                    <option value="{{ $periode->id }}" {{ (string) old('periode_id') === (string) $periode->id ? 'selected' : '' }}>
                                        {{ $periode->nom }}@if($periode->anneeScolaire) ({{ $periode->anneeScolaire->annee }})@endif
                                    </option>
                                @endforeach
                            </select>
                            @error('periode_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-xl-4 col-md-6 col-12 form-group eval-field">
                            <label for="date_evaluation">Date d'évaluation <span class="text-danger">*</span></label>
                            <input
                                type="date"
                                name="date_evaluation"
                                id="date_evaluation"
                                class="form-control eval-input @error('date_evaluation') is-invalid @enderror"
                                value="{{ old('date_evaluation', date('Y-m-d')) }}"
                                required
                            >
                            @error('date_evaluation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-xl-3 col-md-6 col-12 form-group eval-field">
                            <label for="typeSelect">Type d'évaluation <span class="text-danger">*</span></label>
                            <select name="type" id="typeSelect" class="form-control eval-input @error('type') is-invalid @enderror" required>
                                <option value="" disabled {{ old('type') ? '' : 'selected' }}>Choisissez un type</option>
                                <option value="Devoir" {{ old('type') === 'Devoir' ? 'selected' : '' }}>Devoir</option>
                                <option value="Examen" {{ old('type') === 'Examen' ? 'selected' : '' }}>Examen</option>
                                <option value="Interrogation" {{ old('type') === 'Interrogation' ? 'selected' : '' }}>Interrogation</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-xl-3 col-md-6 col-12 form-group eval-field">
                            <label for="coefficient">Coefficient <span class="text-danger">*</span></label>
                            <input
                                type="number"
                                name="coefficient"
                                id="coefficient"
                                class="form-control eval-input @error('coefficient') is-invalid @enderror"
                                value="{{ old('coefficient', 1) }}"
                                min="1"
                                max="10"
                                step="1"
                                required
                            >
                            @error('coefficient')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-xl-3 col-md-6 col-12 form-group eval-field">
                            <label for="note_max">Note max <span class="text-danger">*</span></label>
                            <input
                                type="number"
                                name="note_max"
                                id="note_max"
                                class="form-control eval-input @error('note_max') is-invalid @enderror"
                                value="{{ old('note_max', 20) }}"
                                min="1"
                                step="1"
                                required
                            >
                            @error('note_max')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-xl-3 col-md-6 col-12 form-group eval-field">
                            <label for="statutSelect">Statut <span class="text-danger">*</span></label>
                            <select name="statut" id="statutSelect" class="form-control eval-input @error('statut') is-invalid @enderror" required>
                                <option value="brouillon" {{ old('statut', 'brouillon') === 'brouillon' ? 'selected' : '' }}>Brouillon</option>
                                <option value="validee" {{ old('statut') === 'validee' ? 'selected' : '' }}>Validée</option>
                            </select>
                            @error('statut')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="eval-form-actions">
                        <button type="reset" class="btn-eval btn-eval-reset">
                            <i class="fas fa-undo mr-2"></i>Réinitialiser
                        </button>
                        <button type="submit" class="btn-eval btn-eval-submit">
                            <i class="fas fa-save mr-2"></i>Enregistrer l'évaluation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endrole

    {{-- Carte : Liste des évaluations --}}
    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h4 class="mb-1">Toutes les évaluations</h4>
                    <p class="sa-subtitle mb-0">{{ $totalEvaluations }} évaluation(s) enregistrée(s)</p>
                </div>
            </div>

            {{-- Panneau de filtres --}}
            <form method="GET" action="{{ route('admin.evaluations.index') }}" class="eval-filter-panel">
                <div class="row">
                    <div class="col-xl-2 col-md-4 col-12 form-group eval-field">
                        <label for="filter_classe">Classe</label>
                        <select name="classe_id" id="filter_classe" class="form-control eval-input">
                            <option value="">Toutes les classes</option>
                            @foreach($classes as $classe)
                                <option value="{{ $classe->id }}" {{ (string) request('classe_id') === (string) $classe->id ? 'selected' : '' }}>
                                    {{ $classe->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-xl-2 col-md-4 col-12 form-group eval-field">
                        <label for="filter_matiere">Matière</label>
                        <select name="matiere_id" id="filter_matiere" class="form-control eval-input">
                            <option value="">Toutes les matières</option>
                            @foreach($matieres as $matiere)
                                <option value="{{ $matiere->id }}" {{ (string) request('matiere_id') === (string) $matiere->id ? 'selected' : '' }}>
                                    {{ $matiere->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-xl-2 col-md-4 col-12 form-group eval-field">
                        <label for="filter_enseignant">Enseignant</label>
                        @if(auth()->user()->enseignant)
                            <select name="enseignant_id" id="filter_enseignant" class="form-control eval-input">
                                <option value="{{ auth()->user()->enseignant->id }}" selected>
                                    {{ auth()->user()->enseignant->nom }} {{ auth()->user()->enseignant->prenom }}
                                </option>
                            </select>
                        @else
                            <select name="enseignant_id" id="filter_enseignant" class="form-control eval-input">
                                <option value="">Tous les enseignants</option>
                                @foreach($enseignants as $enseignant)
                                    <option value="{{ $enseignant->id }}" {{ (string) request('enseignant_id') === (string) $enseignant->id ? 'selected' : '' }}>
                                        {{ $enseignant->nom }} {{ $enseignant->prenom }}
                                    </option>
                                @endforeach
                            </select>
                        @endif
                    </div>

                    <div class="col-xl-2 col-md-4 col-12 form-group eval-field">
                        <label for="filter_periode">Période</label>
                        <select name="periode_id" id="filter_periode" class="form-control eval-input">
                            <option value="">Toutes les périodes</option>
                            @foreach($periodes as $periode)
                                <option value="{{ $periode->id }}" {{ (string) request('periode_id') === (string) $periode->id ? 'selected' : '' }}>
                                    {{ $periode->nom }}@if($periode->anneeScolaire) ({{ $periode->anneeScolaire->annee }})@endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-xl-2 col-md-4 col-12 form-group eval-field">
                        <label for="filter_type">Type</label>
                        <select name="type" id="filter_type" class="form-control eval-input">
                            <option value="">Tous les types</option>
                            <option value="Devoir" {{ request('type') === 'Devoir' ? 'selected' : '' }}>Devoir</option>
                            <option value="Examen" {{ request('type') === 'Examen' ? 'selected' : '' }}>Examen</option>
                            <option value="Interrogation" {{ request('type') === 'Interrogation' ? 'selected' : '' }}>Interrogation</option>
                        </select>
                    </div>

                    <div class="col-xl-2 col-md-4 col-12 form-group eval-field">
                        <label for="filter_statut">Statut</label>
                        <select name="statut" id="filter_statut" class="form-control eval-input">
                            <option value="">Tous les statuts</option>
                            <option value="brouillon" {{ request('statut') === 'brouillon' ? 'selected' : '' }}>Brouillon</option>
                            <option value="validee" {{ request('statut') === 'validee' ? 'selected' : '' }}>Validée</option>
                        </select>
                    </div>
                </div>

                <div class="eval-filter-actions">
                    <button type="submit" class="btn-eval-filter">
                        <i class="fas fa-search mr-2"></i>Filtrer
                    </button>
                    @if($hasActiveFilter)
                        <a href="{{ route('admin.evaluations.index') }}" class="btn-eval-filter-reset">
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
                            <th>Évaluation / Matière</th>
                            <th>Classe &amp; Période</th>
                            <th>Enseignant</th>
                            <th>Type &amp; Barème</th>
                            <th>Date</th>
                            <th>Statut</th>
                            <th>Notes</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($evaluations as $evaluation)
                            @php
                                $isValidated = $evaluation->statut === 'validee';
                                $typeLower = strtolower((string) $evaluation->type);
                                $typeBadgeClass = $typeLower === 'examen'
                                    ? 'sa-badge-danger'
                                    : ($typeLower === 'interrogation' ? 'sa-badge-info' : 'sa-badge-primary');
                            @endphp
                            <tr>
                                <td>
                                    <div class="eval-subject-title">{{ $evaluation->matiere->nom ?? '—' }}</div>
                                    <div class="eval-subject-sub">
                                        @if(!empty($evaluation->libelle))
                                            {{ $evaluation->libelle }}
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="eval-class-name">{{ $evaluation->classe->nom ?? '—' }}</div>
                                    <div class="eval-periode-name">{{ $evaluation->periode->nom ?? 'N/A' }}</div>
                                </td>
                                <td class="eval-teacher-cell">
                                    {{ trim(($evaluation->enseignant->nom ?? '') . ' ' . ($evaluation->enseignant->prenom ?? '')) ?: '—' }}
                                </td>
                                <td>
                                    <div>
                                        <span class="sa-badge {{ $typeBadgeClass }}">{{ $evaluation->type }}</span>
                                    </div>
                                    <div class="eval-scale-meta">
                                        Coef {{ $evaluation->coefficient }} &bull; /{{ $evaluation->note_max }}
                                    </div>
                                </td>
                                <td class="eval-date-cell">
                                    {{ \Carbon\Carbon::parse($evaluation->date_evaluation)->format('d/m/Y') }}
                                </td>
                                <td>
                                    <span class="sa-badge {{ $isValidated ? 'sa-badge-success' : 'sa-badge-warning' }}">
                                        <i class="fas fa-circle" style="font-size: 7px;"></i>
                                        {{ $isValidated ? 'Validée' : 'Brouillon' }}
                                    </span>
                                </td>
                                <td>
                                    @if(!$isValidated)
                                        <a href="{{ route('admin.evaluations.notes.create', $evaluation->id) }}" class="btn-eval-notes btn-eval-notes-enter">
                                            <i class="fas fa-pen mr-1"></i> Saisir notes
                                        </a>
                                    @else
                                        <a href="{{ route('admin.evaluations.show', $evaluation->id) }}" class="btn-eval-notes btn-eval-notes-view">
                                            <i class="fas fa-eye mr-1"></i> Voir les notes
                                        </a>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <div class="sa-actions">
                                        <a href="{{ route('admin.evaluations.show', $evaluation->id) }}" class="sa-action-btn sa-action-view" title="Voir les détails">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        @if(!$isValidated)
                                            <form action="{{ route('admin.evaluations.valider', $evaluation->id) }}" method="POST"
                                                onsubmit="return confirm('Voulez-vous vraiment valider cette évaluation ? Cette action est irréversible.');"
                                                style="margin: 0; display: inline;">
                                                @csrf
                                                <button type="submit" class="sa-action-btn sa-action-validate" title="Valider l'évaluation">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        @endif

                                        <a href="{{ route('admin.evaluations.edit', $evaluation->id) }}" class="sa-action-btn sa-action-edit" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('admin.evaluations.destroy', $evaluation->id) }}" method="POST"
                                            onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette évaluation ?');"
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
                                <td colspan="8" class="sa-empty">
                                    <i class="fas fa-clipboard-list"></i>
                                    Aucune évaluation trouvée pour ces critères.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(method_exists($evaluations, 'links'))
                <div class="sa-pagination">
                    {{ $evaluations->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>

    <style>
        .eval-hero {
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

        .eval-hero__left {
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1 1 320px;
        }

        .eval-hero__icon {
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

        .eval-hero__title {
            margin: 0 0 4px 0;
            font-size: 21px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.25;
        }

        .eval-hero__subtitle {
            margin: 0;
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.88);
            line-height: 1.5;
        }

        .eval-hero__stats {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .eval-stat-pill {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 12px;
            padding: 10px 14px;
            min-width: 125px;
        }

        .eval-stat-pill__label {
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(255, 255, 255, 0.78);
            margin-bottom: 2px;
        }

        .eval-stat-pill__value {
            display: block;
            font-size: 14.5px;
            font-weight: 700;
            color: #ffffff;
        }

        .btn-eval-collapse {
            display: inline-flex;
            align-items: center;
            height: 36px;
            padding: 0 14px;
            border-radius: 9px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .btn-eval-collapse:hover {
            background: #e2e8f0;
        }

        .eval-field {
            margin-bottom: 14px;
        }

        .eval-field label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #334155;
            margin-bottom: 6px;
        }

        .eval-input {
            height: 44px;
            padding: 10px 14px;
            font-size: 14px;
            color: #0f172a;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .eval-input:focus {
            border-color: #1e40af;
            box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.14);
            outline: none;
        }

        .eval-input[readonly] {
            background-color: #f1f5f9;
            color: #475569;
        }

        .eval-field .invalid-feedback {
            font-size: 12.5px;
            margin-top: 5px;
        }

        .eval-form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            padding-top: 6px;
        }

        .btn-eval {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 42px;
            padding: 0 20px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-eval-reset {
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #e2e8f0;
        }

        .btn-eval-reset:hover {
            background: #e2e8f0;
        }

        .btn-eval-submit {
            background: linear-gradient(135deg, #042954 0%, #1e40af 100%);
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(30, 64, 175, 0.25);
        }

        .btn-eval-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(30, 64, 175, 0.34);
        }

        .eval-filter-panel {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px 18px;
            margin-bottom: 20px;
        }

        .eval-filter-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            padding-top: 4px;
        }

        .btn-eval-filter {
            height: 40px;
            padding: 0 18px;
            border: none;
            border-radius: 9px;
            background: linear-gradient(135deg, #042954 0%, #1e40af 100%);
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            cursor: pointer;
        }

        .btn-eval-filter-reset {
            height: 40px;
            padding: 0 16px;
            border-radius: 9px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #475569 !important;
            font-size: 13.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            text-decoration: none !important;
        }

        .btn-eval-filter-reset:hover {
            background: #f1f5f9;
        }

        .eval-subject-title {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
        }

        .eval-subject-sub {
            font-size: 12.5px;
            color: #64748b;
            margin-top: 2px;
        }

        .eval-class-name {
            font-size: 13.5px;
            font-weight: 700;
            color: #1e293b;
        }

        .eval-periode-name {
            font-size: 12.5px;
            color: #64748b;
        }

        .eval-teacher-cell {
            font-size: 13.5px;
            font-weight: 600;
            color: #334155;
        }

        .eval-scale-meta {
            font-size: 12px;
            color: #64748b;
            margin-top: 4px;
        }

        .eval-date-cell {
            font-size: 13.5px;
            color: #334155;
            white-space: nowrap;
        }

        .btn-eval-notes {
            display: inline-flex;
            align-items: center;
            height: 32px;
            padding: 0 12px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 600;
            white-space: nowrap;
            text-decoration: none !important;
            transition: transform 0.15s ease, box-shadow 0.2s ease;
        }

        .btn-eval-notes-enter {
            background: #1e40af;
            color: #ffffff !important;
        }

        .btn-eval-notes-enter:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .btn-eval-notes-view {
            background: #eff6ff;
            color: #1e40af !important;
            border: 1px solid #bfdbfe;
        }

        .btn-eval-notes-view:hover {
            background: #dbeafe;
        }

        .sa-action-validate {
            background: #ecfdf5 !important;
            color: #059669 !important;
        }

        .sa-action-validate:hover {
            background: #059669 !important;
            color: #ffffff !important;
        }

        @media (max-width: 767px) {
            .eval-hero {
                padding: 20px;
            }

            .eval-hero__title {
                font-size: 18px;
            }

            .eval-stat-pill {
                flex: 1 1 120px;
            }
        }
    </style>

    @push('scripts')
    <script>
        (function () {
            var toggleBtn = document.getElementById('toggleEvalFormBtn');
            var formContainer = document.getElementById('evalFormContainer');
            var toggleIcon = document.getElementById('toggleEvalFormIcon');
            var toggleText = document.getElementById('toggleEvalFormText');

            if (toggleBtn && formContainer) {
                toggleBtn.addEventListener('click', function () {
                    var isVisible = formContainer.style.display !== 'none';
                    formContainer.style.display = isVisible ? 'none' : '';
                    toggleBtn.setAttribute('aria-expanded', isVisible ? 'false' : 'true');

                    if (toggleIcon) {
                        toggleIcon.classList.toggle('fa-chevron-up', !isVisible);
                        toggleIcon.classList.toggle('fa-chevron-down', isVisible);
                    }
                    if (toggleText) {
                        toggleText.textContent = isVisible ? 'Afficher' : 'Réduire';
                    }
                });
            }
        })();
    </script>
    @endpush
@endsection
