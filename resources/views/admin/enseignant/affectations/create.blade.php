@extends('layouts.app')
@section('title', 'Affectation d\'une matière à un enseignant')
@section('content')

    <div class="breadcrumbs-area">
        <h3 style="font-weight: 800; color: #2d3748;">Affectations Pédagogiques</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li><a href="{{ route('admin.enseignant.index') }}">Enseignants</a></li>
            <li>Nouvelle affectation</li>
        </ul>
    </div>

    <!-- Hero Banner -->
    <div class="aff-hero mb-4">
        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between" style="gap: 16px;">
            <div>
                <h2 class="text-white mb-1" style="font-size: 22px; font-weight: 800;">
                    <i class="fas fa-chalkboard-teacher mr-2"></i> Affecter une matière à un enseignant
                </h2>
                <p class="mb-0" style="color: rgba(255,255,255,0.82); font-size: 14px;">
                    Associez un enseignant à une classe et une matière pour l'année scolaire active.
                </p>
            </div>
            <a href="{{ route('admin.enseignant.index') }}" class="aff-back-btn">
                <i class="fas fa-arrow-left"></i> Liste des enseignants
            </a>
        </div>
    </div>

    <div class="row gutters-20">
        <!-- Left Column: Form -->
        <div class="col-xl-5 col-lg-5 col-12 mg-b-20">
            <div class="card height-auto sa-table-card">
                <div class="card-body">
                    <div class="sa-table-header mb-3">
                        <div>
                            <h3>Nouvelle affectation</h3>
                            <p class="sa-subtitle">La matière doit appartenir au même cycle que la classe choisie.</p>
                        </div>
                    </div>

                    @php
                        $defaultAnneeId = old('annee_scolaire_id') ?? ($annees->count() === 1 ? $annees->first()->id : null);
                        $defaultEnseignantId = old('enseignant_id', $selectedEnseignantId);
                    @endphp

                    <form method="POST" action="{{ route('admin.affectation.store') }}">
                        @csrf

                        <div class="form-group mb-3">
                            <label class="aff-form-label">Année scolaire <span class="text-danger">*</span></label>
                            <select name="annee_scolaire_id" class="form-control select2 aff-select" required>
                                <option value="">— Choisir une année —</option>
                                @foreach($annees as $annee)
                                    <option value="{{ $annee->id }}" {{ $defaultAnneeId == $annee->id ? 'selected' : '' }}>
                                        {{ $annee->annee }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label class="aff-form-label">Enseignant <span class="text-danger">*</span></label>
                            <select name="enseignant_id" class="form-control select2 aff-select" required>
                                <option value="">— Choisir un enseignant —</option>
                                @foreach($enseignants as $enseignant)
                                    <option value="{{ $enseignant->id }}" {{ $defaultEnseignantId == $enseignant->id ? 'selected' : '' }}>
                                        {{ $enseignant->nom }} {{ $enseignant->prenom }}@if($enseignant->specialite) ({{ $enseignant->specialite }})@endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label class="aff-form-label">Classe <span class="text-danger">*</span></label>
                            <select name="classe_id" id="classeSelect" class="form-control select2 aff-select" required>
                                <option value="">— Choisir une classe —</option>
                                @foreach($classes as $classe)
                                    <option value="{{ $classe->id }}" {{ old('classe_id') == $classe->id ? 'selected' : '' }}>
                                        {{ $classe->nom }}@if($classe->niveau) ({{ $classe->niveau->nom }})@endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-4">
                            <label class="aff-form-label">Matière <span class="text-danger">*</span></label>
                            <select name="matiere_id" class="form-control select2 aff-select" required>
                                <option value="">— Choisir une matière —</option>
                                @foreach($matieres as $matiere)
                                    <option value="{{ $matiere->id }}" {{ old('matiere_id') == $matiere->id ? 'selected' : '' }}>
                                        {{ $matiere->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="d-flex flex-wrap pt-2" style="gap: 10px;">
                            <button type="submit" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark flex-grow-1"
                                style="border-radius: 10px; font-weight: 700; padding: 11px 20px; border: none; font-size: 14px; display: inline-flex; align-items: center; justify-content: center; gap: 8px;">
                                <i class="fas fa-check"></i> Affecter l'enseignant
                            </button>
                            <button type="reset" class="btn btn-light"
                                style="border-radius: 10px; font-weight: 600; padding: 11px 18px; border: 1px solid #e2e8f0; font-size: 13.5px;">
                                Réinitialiser
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right Column: Recent Assignments -->
        <div class="col-xl-7 col-lg-7 col-12 mg-b-20">
            <div class="card height-auto sa-table-card">
                <div class="card-body">
                    <div class="sa-table-header">
                        <div>
                            <h3>Affectations récentes</h3>
                            <p class="sa-subtitle">Les 10 dernières affectations enregistrées</p>
                        </div>
                        @if($recentAffectations->isNotEmpty())
                            <div style="min-width: 210px; flex: 0 1 250px;">
                                <input type="text" id="affSearch" placeholder="Filtrer (enseignant, classe, matière)..."
                                    class="form-control aff-search-input">
                            </div>
                        @endif
                    </div>

                    <div class="sa-table-wrap">
                        <table class="table sa-table">
                            <thead>
                                <tr>
                                    <th>Enseignant</th>
                                    <th>Classe</th>
                                    <th>Matière</th>
                                    <th>Année</th>
                                </tr>
                            </thead>
                            <tbody id="affTableBody">
                                @forelse($recentAffectations as $aff)
                                    <tr>
                                        <td>
                                            @if($aff->enseignant)
                                                <a href="{{ route('admin.enseignant.show', $aff->enseignant->id) }}"
                                                    style="font-weight: 700; color: #1e293b; text-decoration: none;">
                                                    {{ $aff->enseignant->nom }} {{ $aff->enseignant->prenom }}
                                                </a>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="sa-badge sa-badge-info">
                                                {{ $aff->classe->nom ?? '—' }}
                                            </span>
                                        </td>
                                        <td style="font-weight: 600; color: #334155;">
                                            {{ $aff->matiere->nom ?? '—' }}
                                        </td>
                                        <td>
                                            <span class="sa-badge sa-badge-muted">
                                                {{ $aff->anneeScolaire->annee ?? '—' }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="sa-empty">
                                            <i class="fas fa-chalkboard-teacher"></i>
                                            Aucune affectation enregistrée pour le moment.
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

    <style>
        .aff-hero {
            background: linear-gradient(135deg, #042954 0%, #1e40af 58%, #4f46e5 100%);
            border-radius: 16px;
            padding: 22px 26px;
            box-shadow: 0 12px 26px rgba(4, 41, 84, 0.14);
        }
        .aff-back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #fff;
            color: #1e3a8a !important;
            padding: 9px 16px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none !important;
            transition: transform 0.15s ease;
        }
        .aff-back-btn:hover { transform: translateY(-1px); }

        .aff-form-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #475569;
            margin-bottom: 6px;
        }
        .aff-select,
        .aff-search-input {
            height: 42px !important;
            border-radius: 10px !important;
            border: 1px solid #e2e8f0 !important;
            background: #f8fafc !important;
            font-size: 14px !important;
            color: #1e293b !important;
        }
        .aff-search-input {
            height: 38px !important;
            font-size: 13px !important;
            padding: 6px 12px !important;
        }
        .aff-select:focus,
        .aff-search-input:focus {
            background: #fff !important;
            border-color: #667eea !important;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.14) !important;
        }
    </style>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof $ !== 'undefined' && typeof $.fn.select2 !== 'undefined') {
                $('.aff-select').select2({ width: '100%' });
            }

            var searchInput = document.getElementById('affSearch');
            var tableBody = document.getElementById('affTableBody');
            if (searchInput && tableBody) {
                searchInput.addEventListener('keyup', function () {
                    var filter = this.value.toLowerCase();
                    Array.from(tableBody.rows).forEach(function (row) {
                        row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
                    });
                });
            }
        });
    </script>
    @endpush

@endsection
