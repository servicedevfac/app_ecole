@extends('layouts.app')

@section('title', 'Modifier le Parent')

@section('content')
    @php
        $initials = mb_strtoupper(
            mb_substr($parent->prenom ?? '', 0, 1) . mb_substr($parent->nom ?? '', 0, 1),
            'UTF-8'
        );
    @endphp

    <div class="breadcrumbs-area">
        <h3>Modifier le Parent</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li><a href="{{ route('admin.parent.index') }}">Parents</a></li>
            <li>Modifier</li>
        </ul>
    </div>

    {{-- Bannière Hero (couleur unie) --}}
    <div class="parf-hero mb-4">
        <div class="parf-hero__left">
            <div class="parf-hero__avatar">{{ $initials }}</div>
            <div>
                <h2 class="parf-hero__title">{{ $parent->prenom }} {{ $parent->nom }}</h2>
                <p class="parf-hero__subtitle">
                    {{ $parent->email ?: 'Aucun email' }} &bull; {{ $parent->telephone ?: 'Aucun téléphone' }}
                </p>
            </div>
        </div>
        <div class="parf-hero__actions">
            <a href="{{ route('admin.parent.show', $parent->id) }}" class="btn-parf-hero-back">
                <i class="fas fa-eye mr-2"></i>Voir le profil
            </a>
            <a href="{{ route('admin.parent.index') }}" class="btn-parf-hero-back">
                <i class="fas fa-arrow-left mr-2"></i>Retour à la liste
            </a>
        </div>
    </div>

    {{-- Formulaire --}}
    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h4 class="mb-1">Modifier les informations</h4>
                    <p class="sa-subtitle mb-0">Mettez à jour l'identité et les coordonnées du parent.</p>
                </div>
            </div>

            <form action="{{ route('admin.parent.update', $parent->id) }}" method="POST" class="parf-form">
                @csrf
                @method('PUT')

                {{-- Section 1 : Identité --}}
                <div class="parf-form-section">
                    <div class="parf-section-title">
                        <span class="parf-section-badge">1</span>
                        <span>Identité</span>
                    </div>

                    <div class="row">
                        <div class="col-md-4 form-group parf-field">
                            <label for="nom">Nom <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                name="nom"
                                id="nom"
                                value="{{ old('nom', $parent->nom) }}"
                                class="form-control @error('nom') is-invalid @enderror"
                                required
                            >
                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 form-group parf-field">
                            <label for="prenom">Prénom <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                name="prenom"
                                id="prenom"
                                value="{{ old('prenom', $parent->prenom) }}"
                                class="form-control @error('prenom') is-invalid @enderror"
                                required
                            >
                            @error('prenom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 form-group parf-field">
                            <label for="profession">Profession</label>
                            <input
                                type="text"
                                name="profession"
                                id="profession"
                                value="{{ old('profession', $parent->profession) }}"
                                class="form-control @error('profession') is-invalid @enderror"
                                placeholder="Ex : Comptable, Commerçant..."
                            >
                            @error('profession')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Section 2 : Coordonnées --}}
                <div class="parf-form-section">
                    <div class="parf-section-title">
                        <span class="parf-section-badge">2</span>
                        <span>Coordonnées</span>
                    </div>

                    <div class="row">
                        <div class="col-md-4 form-group parf-field">
                            <label for="email">Adresse Email <span class="text-danger">*</span></label>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                value="{{ old('email', $parent->email) }}"
                                class="form-control @error('email') is-invalid @enderror"
                                required
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 form-group parf-field">
                            <label for="telephone">Téléphone principal <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                name="telephone"
                                id="telephone"
                                value="{{ old('telephone', $parent->telephone) }}"
                                class="form-control @error('telephone') is-invalid @enderror"
                                required
                            >
                            @error('telephone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 form-group parf-field">
                            <label for="autre_telephone">Autre téléphone</label>
                            <input
                                type="text"
                                name="autre_telephone"
                                id="autre_telephone"
                                value="{{ old('autre_telephone', $parent->autre_telephone) }}"
                                class="form-control @error('autre_telephone') is-invalid @enderror"
                                placeholder="Numéro secondaire (optionnel)"
                            >
                            @error('autre_telephone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 form-group parf-field mb-0">
                            <label for="adresse">Adresse complète <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                name="adresse"
                                id="adresse"
                                value="{{ old('adresse', $parent->adresse) }}"
                                class="form-control @error('adresse') is-invalid @enderror"
                                required
                            >
                            @error('adresse')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="parf-form-actions">
                    <a href="{{ route('admin.parent.index') }}" class="btn-parf btn-parf-cancel">
                        <i class="fas fa-times mr-2"></i>Annuler
                    </a>
                    <button type="submit" class="btn-parf btn-parf-submit">
                        <i class="fas fa-save mr-2"></i>Mettre à jour
                    </button>
                </div>
            </form>
        </div>
    </div>

    <style>
        .parf-hero {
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

        .parf-hero__left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .parf-hero__avatar {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.16);
            border: 2px solid rgba(255, 255, 255, 0.34);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 800;
            color: #ffffff;
            flex-shrink: 0;
        }

        .parf-hero__title {
            margin: 0 0 4px 0;
            font-size: 21px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.25;
        }

        .parf-hero__subtitle {
            margin: 0;
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.86);
            line-height: 1.5;
        }

        .parf-hero__actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn-parf-hero-back {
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

        .btn-parf-hero-back:hover {
            background: rgba(255, 255, 255, 0.24);
            transform: translateY(-1px);
        }

        .parf-form-section {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px 22px;
            margin-bottom: 20px;
        }

        .parf-section-title {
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

        .parf-section-badge {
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

        .parf-field {
            margin-bottom: 14px;
        }

        .parf-field label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #334155;
            margin-bottom: 7px;
        }

        .parf-field .invalid-feedback {
            font-size: 12.5px;
            margin-top: 5px;
        }

        .parf-form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 12px;
            padding-top: 8px;
        }

        .btn-parf {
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

        .btn-parf-cancel {
            background: #ffffff;
            color: #475569 !important;
            border: 1px solid #cbd5e1;
        }

        .btn-parf-cancel:hover {
            background: #f1f5f9;
            color: #0f172a !important;
        }

        .btn-parf-submit {
            background: #042954;
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(4, 41, 84, 0.22);
        }

        .btn-parf-submit:hover {
            background: #0b3d7a;
            transform: translateY(-1px);
        }

        @media (max-width: 767px) {
            .parf-hero {
                padding: 20px;
            }

            .parf-hero__title {
                font-size: 18px;
            }

            .parf-form-actions {
                justify-content: stretch;
            }

            .btn-parf {
                width: 100%;
            }
        }
    </style>
@endsection
