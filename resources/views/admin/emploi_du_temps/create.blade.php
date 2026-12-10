@extends('layouts.app')

@section('title', "Planifier un créneau — Emploi du temps")

@section('content')
    <div class="breadcrumbs-area">
        <h3>Planifier un créneau</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li><a href="{{ route('admin.emploi_du_temps.index') }}">Emploi du temps</a></li>
            <li>Créer</li>
        </ul>
    </div>

    {{-- Bannière Hero (couleur unie) --}}
    <div class="edtf-hero mb-4">
        <div class="edtf-hero__left">
            <div class="edtf-hero__icon">
                <i class="fas fa-calendar-plus"></i>
            </div>
            <div>
                <h2 class="edtf-hero__title">Nouveau créneau horaire</h2>
                <p class="edtf-hero__subtitle">Assignez une classe, une matière, un enseignant et une plage horaire sans conflit.</p>
            </div>
        </div>
        <div>
            <a href="{{ route('admin.emploi_du_temps.index') }}" class="btn-edtf-hero-back">
                <i class="fas fa-arrow-left mr-2"></i>Retour à la liste
            </a>
        </div>
    </div>

    {{-- Formulaire --}}
    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h4 class="mb-1">Paramètres du cours</h4>
                    <p class="sa-subtitle mb-0">Les champs marqués d'un astérisque (<span class="text-danger">*</span>) sont obligatoires.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.emploi_du_temps.store') }}" class="edtf-form">
                @csrf

                {{-- Section 1 : Contexte pédagogique --}}
                <div class="edtf-form-section">
                    <div class="edtf-section-title">
                        <span class="edtf-section-badge">1</span>
                        <span>Contexte pédagogique</span>
                    </div>

                    <div class="row">
                        <div class="col-xl-3 col-md-6 col-12 form-group edtf-field">
                            <label for="annee_scolaire_id">Année scolaire <span class="text-danger">*</span></label>
                            <select name="annee_scolaire_id" id="annee_scolaire_id" class="form-control @error('annee_scolaire_id') is-invalid @enderror" required>
                                <option value="" disabled {{ old('annee_scolaire_id') ? '' : 'selected' }}>Choisissez l'année</option>
                                @isset($annees)
                                    @foreach($annees as $annee)
                                        <option value="{{ $annee->id }}" {{ (string) old('annee_scolaire_id') === (string) $annee->id ? 'selected' : '' }}>
                                            {{ $annee->annee }}
                                        </option>
                                    @endforeach
                                @endisset
                            </select>
                            @error('annee_scolaire_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-xl-3 col-md-6 col-12 form-group edtf-field">
                            <label for="classeSelect">Classe <span class="text-danger">*</span></label>
                            <select name="classe_id" id="classeSelect" class="form-control @error('classe_id') is-invalid @enderror" required>
                                <option value="" disabled {{ old('classe_id', $selectedClasseId ?? null) ? '' : 'selected' }}>Choisissez une classe</option>
                                @isset($classes)
                                    @foreach($classes as $classe)
                                        <option value="{{ $classe->id }}" {{ (string) old('classe_id', $selectedClasseId ?? null) === (string) $classe->id ? 'selected' : '' }}>
                                            {{ $classe->nom }}
                                        </option>
                                    @endforeach
                                @endisset
                            </select>
                            @error('classe_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-xl-3 col-md-6 col-12 form-group edtf-field">
                            <label for="matiereSelect">Matière <span class="text-danger">*</span></label>
                            <select name="matiere_id" id="matiereSelect" class="form-control @error('matiere_id') is-invalid @enderror" required>
                                <option value="" disabled {{ old('matiere_id') ? '' : 'selected' }}>Choisissez une matière</option>
                                @isset($matieres)
                                    @foreach($matieres as $matiere)
                                        <option value="{{ $matiere->id }}" {{ (string) old('matiere_id') === (string) $matiere->id ? 'selected' : '' }}>
                                            {{ $matiere->nom }}
                                        </option>
                                    @endforeach
                                @endisset
                            </select>
                            @error('matiere_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-xl-3 col-md-6 col-12 form-group edtf-field">
                            <label for="enseignantSelect">Enseignant <span class="text-danger">*</span></label>
                            <select name="enseignant_id" id="enseignantSelect" class="form-control @error('enseignant_id') is-invalid @enderror" required>
                                <option value="" disabled {{ old('enseignant_id') ? '' : 'selected' }}>Choisissez un enseignant</option>
                                @isset($enseignants)
                                    @foreach($enseignants as $enseignant)
                                        <option value="{{ $enseignant->id }}" {{ (string) old('enseignant_id') === (string) $enseignant->id ? 'selected' : '' }}>
                                            {{ $enseignant->nom }} {{ $enseignant->prenom }}
                                        </option>
                                    @endforeach
                                @endisset
                            </select>
                            @error('enseignant_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Section 2 : Planification horaire & Salle --}}
                <div class="edtf-form-section">
                    <div class="edtf-section-title">
                        <span class="edtf-section-badge">2</span>
                        <span>Planification horaire &amp; Salle</span>
                    </div>

                    <div class="row">
                        <div class="col-xl-4 col-md-6 col-12 form-group edtf-field">
                            <label for="jours_id">Jour <span class="text-danger">*</span></label>
                            <select name="jours_id" id="jours_id" class="form-control @error('jours_id') is-invalid @enderror" required>
                                <option value="" disabled {{ old('jours_id') ? '' : 'selected' }}>Choisissez un jour</option>
                                @isset($jours)
                                    @foreach($jours as $jour)
                                        <option value="{{ $jour->id }}" {{ (string) old('jours_id') === (string) $jour->id ? 'selected' : '' }}>
                                            {{ ucfirst($jour->jours) }}
                                        </option>
                                    @endforeach
                                @endisset
                            </select>
                            @error('jours_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-xl-4 col-md-6 col-12 form-group edtf-field">
                            <label for="horaireSelect">Plage horaire <span class="text-danger">*</span></label>
                            <select name="horaire_id" id="horaireSelect" class="form-control @error('horaire_id') is-invalid @enderror" required>
                                <option value="" disabled {{ old('horaire_id') ? '' : 'selected' }}>Choisissez un horaire</option>
                                @isset($horaires)
                                    @foreach($horaires as $horaire)
                                        <option value="{{ $horaire->id }}" {{ (string) old('horaire_id') === (string) $horaire->id ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::parse($horaire->heure_debut)->format('H:i') }} - {{ \Carbon\Carbon::parse($horaire->heure_fin)->format('H:i') }}
                                        </option>
                                    @endforeach
                                @endisset
                            </select>
                            @error('horaire_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-xl-4 col-md-12 col-12 form-group edtf-field">
                            <label for="salle">Salle (Optionnel)</label>
                            <input
                                type="text"
                                name="salle"
                                id="salle"
                                class="form-control @error('salle') is-invalid @enderror"
                                placeholder="Ex : Salle 101, Labo Info..."
                                value="{{ old('salle') }}"
                            >
                            @error('salle')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="edtf-form-actions">
                    <a href="{{ route('admin.emploi_du_temps.index') }}" class="btn-edtf btn-edtf-cancel">
                        <i class="fas fa-times mr-2"></i>Annuler
                    </a>
                    <button type="reset" class="btn-edtf btn-edtf-reset">
                        <i class="fas fa-undo mr-2"></i>Réinitialiser
                    </button>
                    <button type="submit" class="btn-edtf btn-edtf-submit">
                        <i class="fas fa-save mr-2"></i>Enregistrer le créneau
                    </button>
                </div>
            </form>
        </div>
    </div>

    <style>
        .edtf-hero {
            background: #042954;
            border-radius: 16px;
            padding: 24px 28px;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 18px;
            box-shadow: 0 10px 24px rgba(4, 41, 84, 0.14);
        }

        .edtf-hero__left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .edtf-hero__icon {
            width: 54px;
            height: 54px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.24);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: #ffffff;
            flex-shrink: 0;
        }

        .edtf-hero__title {
            margin: 0 0 4px 0;
            font-size: 21px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.25;
        }

        .edtf-hero__subtitle {
            margin: 0;
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.86);
            line-height: 1.5;
        }

        .btn-edtf-hero-back {
            display: inline-flex;
            align-items: center;
            height: 40px;
            padding: 0 16px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.26);
            color: #ffffff !important;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none !important;
            transition: background 0.2s ease, transform 0.15s ease;
        }

        .btn-edtf-hero-back:hover {
            background: rgba(255, 255, 255, 0.24);
            transform: translateY(-1px);
        }

        .edtf-form-section {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px 22px;
            margin-bottom: 20px;
        }

        .edtf-section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 18px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e2e8f0;
        }

        .edtf-section-badge {
            width: 26px;
            height: 26px;
            border-radius: 8px;
            background: #042954;
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .edtf-field {
            margin-bottom: 14px;
        }

        .edtf-field label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #334155;
            margin-bottom: 7px;
        }

        .edtf-field .invalid-feedback {
            font-size: 12.5px;
            margin-top: 5px;
        }

        .edtf-form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 12px;
            padding-top: 8px;
        }

        .btn-edtf {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 44px;
            padding: 0 20px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            text-decoration: none !important;
            transition: all 0.2s ease;
        }

        .btn-edtf-cancel {
            background: #ffffff;
            color: #475569 !important;
            border: 1px solid #cbd5e1;
        }

        .btn-edtf-cancel:hover {
            background: #f1f5f9;
            color: #0f172a !important;
        }

        .btn-edtf-reset {
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #e2e8f0;
        }

        .btn-edtf-reset:hover {
            background: #e2e8f0;
        }

        .btn-edtf-submit {
            background: #042954;
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(4, 41, 84, 0.22);
        }

        .btn-edtf-submit:hover {
            background: #0b3d7a;
            transform: translateY(-1px);
        }

        @media (max-width: 767px) {
            .edtf-hero {
                padding: 20px;
            }

            .edtf-hero__title {
                font-size: 18px;
            }

            .edtf-form-actions {
                justify-content: stretch;
            }

            .btn-edtf {
                width: 100%;
            }
        }
    </style>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var classeSelect = document.getElementById('classeSelect');
            var matiereSelect = document.getElementById('matiereSelect');
            var teacherSelect = document.getElementById('enseignantSelect');

            function refreshTeachers() {
                if (!classeSelect || !matiereSelect || !teacherSelect) return;
                var classeId = classeSelect.value;
                var matiereId = matiereSelect.value;
                if (!classeId || !matiereId) return;

                var url = "{{ route('admin.emploi_du_temps.get_teachers') }}"
                    + '?classe_id=' + encodeURIComponent(classeId)
                    + '&matiere_id=' + encodeURIComponent(matiereId);

                fetch(url, { headers: { 'Accept': 'application/json' } })
                    .then(function (r) { return r.json(); })
                    .then(function (data) {
                        teacherSelect.innerHTML = '<option value="" disabled selected>Choisissez un enseignant</option>';
                        if (Array.isArray(data) && data.length > 0) {
                            data.forEach(function (teacher) {
                                var opt = document.createElement('option');
                                opt.value = teacher.id;
                                opt.textContent = teacher.name;
                                teacherSelect.appendChild(opt);
                            });
                        } else {
                            var emptyOpt = document.createElement('option');
                            emptyOpt.value = '';
                            emptyOpt.disabled = true;
                            emptyOpt.textContent = 'Aucun enseignant assigné';
                            teacherSelect.appendChild(emptyOpt);
                        }
                    })
                    .catch(function () {});
            }

            if (classeSelect) classeSelect.addEventListener('change', refreshTeachers);
            if (matiereSelect) matiereSelect.addEventListener('change', refreshTeachers);
        });
    </script>
    @endpush
@endsection
