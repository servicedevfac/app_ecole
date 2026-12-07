@extends('layouts.app')

@section('title', 'Ajouter un enseignant')

@section('content')
    <div class="breadcrumbs-area">
        <h3>Nouvel Enseignant</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li><a href="{{ route('admin.enseignant.index') }}">Enseignants</a></li>
            <li>Ajouter</li>
        </ul>
    </div>

    {{-- Hero Banner --}}
    <div class="ens-hero mb-4">
        <div class="ens-hero__content">
            <div class="ens-hero__icon">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <div>
                <h2 class="ens-hero__title">Créer un profil enseignant</h2>
                <p class="ens-hero__subtitle">Enregistrez un nouveau professeur et générez automatiquement son compte d'accès à l'établissement.</p>
            </div>
        </div>
        <div class="ens-hero__actions">
            <a href="{{ route('admin.enseignant.index') }}" class="btn-ens-hero-back">
                <i class="fas fa-arrow-left mr-2"></i>Retour à la liste
            </a>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h4 class="mb-1">Informations de l'enseignant</h4>
                    <p class="sa-subtitle mb-0">Les champs marqués d'un astérisque (<span class="text-danger">*</span>) sont obligatoires.</p>
                </div>
            </div>

            <form action="{{ route('admin.enseignant.store') }}" method="POST" class="ens-form">
                @csrf

                {{-- Section 1 : Identité & Spécialité --}}
                <div class="ens-form-section">
                    <div class="ens-section-title">
                        <span class="ens-section-badge">1</span>
                        <span>Identité &amp; Spécialité</span>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group ens-field">
                            <label for="nom">Nom <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                name="nom"
                                id="nom"
                                class="form-control ens-input @error('nom') is-invalid @enderror"
                                value="{{ old('nom') }}"
                                placeholder="Ex : KOUASSI"
                                required
                            >
                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 form-group ens-field">
                            <label for="prenom">Prénoms <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                name="prenom"
                                id="prenom"
                                class="form-control ens-input @error('prenom') is-invalid @enderror"
                                value="{{ old('prenom') }}"
                                placeholder="Ex : Jean-Marc"
                                required
                            >
                            @error('prenom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 form-group ens-field mb-0">
                            <label for="specialite">Spécialité <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                name="specialite"
                                id="specialite"
                                list="specialites-list"
                                class="form-control ens-input @error('specialite') is-invalid @enderror"
                                value="{{ old('specialite') }}"
                                placeholder="Ex : Mathématiques, Français, Informatique..."
                                required
                            >
                            <datalist id="specialites-list">
                                <option value="Mathématiques"></option>
                                <option value="Français"></option>
                                <option value="Anglais"></option>
                                <option value="Physique-Chimie"></option>
                                <option value="SVT"></option>
                                <option value="Histoire-Géographie"></option>
                                <option value="Informatique"></option>
                                <option value="Philosophie"></option>
                                <option value="EPS"></option>
                                <option value="Généraliste"></option>
                            </datalist>
                            @error('specialite')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Section 2 : Coordonnées & Accès --}}
                <div class="ens-form-section">
                    <div class="ens-section-title">
                        <span class="ens-section-badge">2</span>
                        <span>Coordonnées &amp; Accès</span>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group ens-field">
                            <label for="telephone">Téléphone <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                name="telephone"
                                id="telephone"
                                class="form-control ens-input @error('telephone') is-invalid @enderror"
                                value="{{ old('telephone') }}"
                                placeholder="Ex : +225 07 00 00 00 00"
                                required
                            >
                            @error('telephone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 form-group ens-field">
                            <label for="email">Adresse Email <span class="text-danger">*</span></label>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="form-control ens-input @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="Ex : enseignant@ecole.com"
                                required
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="ens-info-banner">
                        <div class="ens-info-banner__icon">
                            <i class="fas fa-key"></i>
                        </div>
                        <div class="ens-info-banner__text">
                            <strong>Création automatique du compte utilisateur :</strong> un compte avec le rôle <em>Enseignant</em> et un mot de passe temporaire aléatoire sera automatiquement généré pour cette adresse email. L'enseignant devra modifier son mot de passe lors de sa première connexion.
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="ens-form-actions">
                    <a href="{{ route('admin.enseignant.index') }}" class="btn-ens btn-ens-cancel">
                        <i class="fas fa-times mr-2"></i>Annuler
                    </a>
                    <button type="reset" class="btn-ens btn-ens-reset">
                        <i class="fas fa-undo mr-2"></i>Réinitialiser
                    </button>
                    <button type="submit" class="btn-ens btn-ens-submit">
                        <i class="fas fa-save mr-2"></i>Enregistrer l'enseignant
                    </button>
                </div>
            </form>
        </div>
    </div>

    <style>
        .ens-hero {
            background: linear-gradient(135deg, #042954 0%, #1e40af 58%, #4f46e5 100%);
            border-radius: 16px;
            padding: 26px 28px;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 18px;
            box-shadow: 0 12px 28px rgba(4, 41, 84, 0.16);
        }

        .ens-hero__content {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .ens-hero__icon {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.24);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #ffffff;
            flex-shrink: 0;
        }

        .ens-hero__title {
            margin: 0 0 4px 0;
            font-size: 22px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.25;
        }

        .ens-hero__subtitle {
            margin: 0;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.88);
            line-height: 1.5;
        }

        .btn-ens-hero-back {
            display: inline-flex;
            align-items: center;
            padding: 10px 18px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #ffffff !important;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none !important;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .btn-ens-hero-back:hover {
            background: rgba(255, 255, 255, 0.26);
            transform: translateY(-1px);
        }

        .ens-form-section {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px 22px;
            margin-bottom: 20px;
        }

        .ens-section-title {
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

        .ens-section-badge {
            width: 26px;
            height: 26px;
            border-radius: 8px;
            background: #1e40af;
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .ens-field label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #334155;
            margin-bottom: 7px;
        }

        .ens-input {
            height: 44px;
            padding: 10px 14px;
            font-size: 14px;
            color: #0f172a;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .ens-input:focus {
            border-color: #1e40af;
            box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.14);
            outline: none;
        }

        .ens-input.is-invalid {
            border-color: #dc2626;
        }

        .ens-field .invalid-feedback {
            font-size: 12.5px;
            margin-top: 5px;
        }

        .ens-info-banner {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-top: 6px;
            padding: 14px 16px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-left: 4px solid #2563eb;
            border-radius: 10px;
        }

        .ens-info-banner__icon {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: #dbeafe;
            color: #1d4ed8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        .ens-info-banner__text {
            font-size: 13px;
            color: #1e3a8a;
            line-height: 1.55;
        }

        .ens-form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 12px;
            padding-top: 8px;
        }

        .btn-ens {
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
            text-decoration: none !important;
            transition: all 0.2s ease;
        }

        .btn-ens-cancel {
            background: #ffffff;
            color: #475569 !important;
            border: 1px solid #cbd5e1;
        }

        .btn-ens-cancel:hover {
            background: #f1f5f9;
            color: #0f172a !important;
        }

        .btn-ens-reset {
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #e2e8f0;
        }

        .btn-ens-reset:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        .btn-ens-submit {
            background: linear-gradient(135deg, #042954 0%, #1e40af 100%);
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(30, 64, 175, 0.25);
        }

        .btn-ens-submit:hover {
            background: linear-gradient(135deg, #031e3d 0%, #1d4ed8 100%);
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(30, 64, 175, 0.32);
        }

        @media (max-width: 767px) {
            .ens-hero {
                padding: 20px;
            }

            .ens-hero__title {
                font-size: 19px;
            }

            .ens-form-actions {
                justify-content: stretch;
            }

            .btn-ens {
                width: 100%;
            }
        }
    </style>
@endsection
