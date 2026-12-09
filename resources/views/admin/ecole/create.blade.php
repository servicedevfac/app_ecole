@extends('layouts.app')

@section('title', 'Nouvel Établissement')

@section('content')
    @php
        $createAdminChecked = old('create_admin', '1') == '1';
        $mustChangePwdChecked = old('admin_must_change_password', '1') == '1';
    @endphp

    <div class="breadcrumbs-area">
        <h3>Nouvel Établissement</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li><a href="{{ route('admin.ecole.index') }}">Écoles</a></li>
            <li>Ajouter un établissement</li>
        </ul>
    </div>

    {{-- Bannière Hero --}}
    <div class="eco-hero mb-4">
        <div class="eco-hero__left">
            <div class="eco-hero__icon">
                <i class="fas fa-school"></i>
            </div>
            <div>
                <h2 class="eco-hero__title">Créer un nouvel établissement</h2>
                <p class="eco-hero__subtitle">Configurez la fiche de l'école, son compte administrateur principal et son abonnement initial en une seule opération.</p>
            </div>
        </div>
        <div class="eco-hero__actions">
            <a href="{{ route('admin.ecole.index') }}" class="btn-eco-hero-back">
                <i class="fas fa-arrow-left mr-2"></i>Retour à la liste
            </a>
        </div>
    </div>

    {{-- Formulaire --}}
    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h4 class="mb-1">Configuration de l'établissement</h4>
                    <p class="sa-subtitle mb-0">Les champs marqués d'un astérisque (<span class="text-danger">*</span>) sont obligatoires.</p>
                </div>
            </div>

            <form action="{{ route('admin.ecole.store') }}" method="POST" enctype="multipart/form-data" class="eco-form">
                @csrf

                {{-- Section 1 : Informations de l'établissement --}}
                <div class="eco-form-section">
                    <div class="eco-section-title">
                        <span class="eco-section-badge">1</span>
                        <span>Informations de l'établissement</span>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group eco-field">
                            <label for="nom">Nom de l'école <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                name="nom"
                                id="nom"
                                value="{{ old('nom') }}"
                                class="form-control eco-input @error('nom') is-invalid @enderror"
                                placeholder="Ex : École Primaire Sainte Marie"
                                required
                            >
                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 form-group eco-field">
                            <label for="nom_responsable">Nom du responsable / directeur</label>
                            <input
                                type="text"
                                name="nom_responsable"
                                id="nom_responsable"
                                value="{{ old('nom_responsable') }}"
                                class="form-control eco-input @error('nom_responsable') is-invalid @enderror"
                                placeholder="Ex : M. Kouassi Jean"
                            >
                            @error('nom_responsable')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 form-group eco-field">
                            <label for="email">Email de contact de l'école</label>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                value="{{ old('email') }}"
                                class="form-control eco-input @error('email') is-invalid @enderror"
                                placeholder="contact@ecole.com"
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 form-group eco-field">
                            <label for="telephone">Téléphone</label>
                            <input
                                type="text"
                                name="telephone"
                                id="telephone"
                                value="{{ old('telephone') }}"
                                class="form-control eco-input @error('telephone') is-invalid @enderror"
                                placeholder="+225 ..."
                            >
                            @error('telephone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 form-group eco-field">
                            <label for="limite_etudiants">Limite d'élèves</label>
                            <input
                                type="number"
                                name="limite_etudiants"
                                id="limite_etudiants"
                                value="{{ old('limite_etudiants', 500) }}"
                                class="form-control eco-input @error('limite_etudiants') is-invalid @enderror"
                                placeholder="Ex : 1000"
                                min="1"
                            >
                            @error('limite_etudiants')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 form-group eco-field">
                            <label for="is_active">Statut du compte</label>
                            <select name="is_active" id="is_active" class="form-control eco-input @error('is_active') is-invalid @enderror">
                                <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Actif</option>
                                <option value="0" {{ old('is_active', '1') == '0' ? 'selected' : '' }}>Suspendu</option>
                            </select>
                            @error('is_active')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 form-group eco-field mb-0">
                            <label for="adresse">Adresse fixe</label>
                            <textarea
                                name="adresse"
                                id="adresse"
                                class="form-control eco-textarea @error('adresse') is-invalid @enderror"
                                rows="2"
                                placeholder="Adresse complète de l'établissement"
                            >{{ old('adresse') }}</textarea>
                            @error('adresse')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Section 2 : Compte Administrateur de l'établissement --}}
                <div class="eco-form-section eco-form-section--highlight">
                    <div class="eco-section-header-row">
                        <div class="eco-section-title mb-0 border-0 pb-0">
                            <span class="eco-section-badge">2</span>
                            <span>Compte Administrateur de l'établissement</span>
                        </div>
                        <label class="eco-switch-label" for="create_admin">
                            <input type="hidden" name="create_admin" value="0">
                            <input
                                type="checkbox"
                                name="create_admin"
                                id="create_admin"
                                value="1"
                                class="eco-switch-checkbox"
                                {{ $createAdminChecked ? 'checked' : '' }}
                            >
                            <span>Créer l'administrateur maintenant</span>
                        </label>
                    </div>

                    <div id="admin-account-fields" class="mt-3 pt-3" style="border-top: 1px solid #dbeafe; {{ $createAdminChecked ? '' : 'display: none;' }}">
                        <div class="row">
                            <div class="col-md-6 form-group eco-field">
                                <label for="admin_name">Nom complet de l'administrateur <span class="text-danger">*</span></label>
                                <input
                                    type="text"
                                    name="admin_name"
                                    id="admin_name"
                                    value="{{ old('admin_name') }}"
                                    class="form-control eco-input @error('admin_name') is-invalid @enderror"
                                    placeholder="Ex : Kouassi Jean (Admin)"
                                >
                                @error('admin_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 form-group eco-field">
                                <label for="admin_email">Email de connexion <span class="text-danger">*</span></label>
                                <input
                                    type="email"
                                    name="admin_email"
                                    id="admin_email"
                                    value="{{ old('admin_email') }}"
                                    class="form-control eco-input @error('admin_email') is-invalid @enderror"
                                    placeholder="admin@ecole.com"
                                >
                                @error('admin_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 form-group eco-field">
                                <label for="admin_password">Mot de passe <span class="text-danger">*</span></label>
                                <div class="eco-password-wrap">
                                    <input
                                        type="password"
                                        name="admin_password"
                                        id="admin_password"
                                        class="form-control eco-input eco-password-input @error('admin_password') is-invalid @enderror"
                                        placeholder="Minimum 8 caractères"
                                        autocomplete="new-password"
                                    >
                                    <button
                                        type="button"
                                        class="toggle-password-btn"
                                        onclick="toggleAdminPassword('admin_password', 'admin-eye1', this)"
                                        aria-label="Afficher le mot de passe"
                                        title="Afficher le mot de passe"
                                    >
                                        <i class="fas fa-eye" id="admin-eye1"></i>
                                    </button>
                                </div>
                                @error('admin_password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 form-group eco-field">
                                <label for="admin_password_confirmation">Confirmer le mot de passe <span class="text-danger">*</span></label>
                                <div class="eco-password-wrap">
                                    <input
                                        type="password"
                                        name="admin_password_confirmation"
                                        id="admin_password_confirmation"
                                        class="form-control eco-input eco-password-input"
                                        placeholder="Répéter le mot de passe"
                                        autocomplete="new-password"
                                    >
                                    <button
                                        type="button"
                                        class="toggle-password-btn"
                                        onclick="toggleAdminPassword('admin_password_confirmation', 'admin-eye2', this)"
                                        aria-label="Afficher le mot de passe"
                                        title="Afficher le mot de passe"
                                    >
                                        <i class="fas fa-eye" id="admin-eye2"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="eco-check-inline" for="admin_must_change_password">
                                    <input type="hidden" name="admin_must_change_password" value="0">
                                    <input
                                        type="checkbox"
                                        name="admin_must_change_password"
                                        id="admin_must_change_password"
                                        value="1"
                                        {{ $mustChangePwdChecked ? 'checked' : '' }}
                                    >
                                    <span>Forcer le changement de mot de passe lors de la première connexion</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Section 3 : Abonnement initial (optionnel) --}}
                @if(isset($plans) && $plans->isNotEmpty())
                    <div class="eco-form-section">
                        <div class="eco-section-title">
                            <span class="eco-section-badge">3</span>
                            <span>Abonnement initial (optionnel)</span>
                        </div>

                        <div class="row">
                            <div class="col-md-4 col-12 form-group eco-field mb-md-0">
                                <label for="plan_id">Plan</label>
                                <select name="plan_id" id="plan_id" class="form-control eco-input @error('plan_id') is-invalid @enderror">
                                    <option value="">— Sans abonnement initial —</option>
                                    @foreach($plans as $plan)
                                        <option value="{{ $plan->id }}" {{ (string) old('plan_id') === (string) $plan->id ? 'selected' : '' }}>
                                            {{ $plan->nom }} ({{ $plan->limite_etudiants ?? 'Illimité' }} élèves — {{ number_format($plan->prix_mensuel, 0, ',', ' ') }} FCFA/mois)
                                        </option>
                                    @endforeach
                                </select>
                                @error('plan_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 col-12 form-group eco-field mb-md-0">
                                <label for="cycle_facturation">Cycle</label>
                                <select name="cycle_facturation" id="cycle_facturation" class="form-control eco-input @error('cycle_facturation') is-invalid @enderror">
                                    <option value="essai" {{ old('cycle_facturation', 'essai') === 'essai' ? 'selected' : '' }}>Période d'essai gratuite</option>
                                    <option value="mensuel" {{ old('cycle_facturation') === 'mensuel' ? 'selected' : '' }}>Mensuel</option>
                                    <option value="trimestriel" {{ old('cycle_facturation') === 'trimestriel' ? 'selected' : '' }}>Trimestriel</option>
                                    <option value="annuel" {{ old('cycle_facturation') === 'annuel' ? 'selected' : '' }}>Annuel</option>
                                </select>
                                @error('cycle_facturation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 col-12 form-group eco-field mb-0">
                                <label for="mode_paiement">Mode de paiement (si payant)</label>
                                <select name="mode_paiement" id="mode_paiement" class="form-control eco-input @error('mode_paiement') is-invalid @enderror">
                                    <option value="Virement" {{ old('mode_paiement') === 'Virement' ? 'selected' : '' }}>Virement bancaire</option>
                                    <option value="Espèces" {{ old('mode_paiement') === 'Espèces' ? 'selected' : '' }}>Espèces</option>
                                    <option value="Mobile Money" {{ old('mode_paiement') === 'Mobile Money' ? 'selected' : '' }}>Mobile Money</option>
                                    <option value="Chèque" {{ old('mode_paiement') === 'Chèque' ? 'selected' : '' }}>Chèque</option>
                                </select>
                                @error('mode_paiement')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Section 4 : Logo de l'établissement --}}
                <div class="eco-form-section">
                    <div class="eco-section-title">
                        <span class="eco-section-badge">{{ isset($plans) && $plans->isNotEmpty() ? '4' : '3' }}</span>
                        <span>Logo de l'établissement</span>
                    </div>

                    <div class="d-flex align-items-center flex-wrap" style="gap: 20px;">
                        <div id="logo-preview-container" class="eco-logo-preview">
                            <i class="fas fa-camera"></i>
                        </div>
                        <div class="flex-grow-1">
                            <input type="file" name="logo" id="logo-input" class="d-none" accept="image/*">
                            <button type="button" onclick="document.getElementById('logo-input').click()" class="btn-eco-upload">
                                <i class="fas fa-upload mr-2"></i>Choisir une image
                            </button>
                            <p class="eco-help-text mb-0">Recommandé : .PNG, .JPG, .SVG (Format carré, max 2 Mo)</p>
                            @error('logo')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="eco-form-actions">
                    <a href="{{ route('admin.ecole.index') }}" class="btn-eco btn-eco-cancel">
                        <i class="fas fa-times mr-2"></i>Annuler
                    </a>
                    <button type="submit" class="btn-eco btn-eco-submit">
                        <i class="fas fa-save mr-2"></i>Enregistrer l'établissement
                    </button>
                </div>
            </form>
        </div>
    </div>

    <style>
        .eco-hero {
            background: #042954;
            border-radius: 16px;
            padding: 24px 28px;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 18px;
            box-shadow: 0 12px 28px rgba(4, 41, 84, 0.16);
        }

        .eco-hero__left {
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1 1 320px;
        }

        .eco-hero__icon {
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

        .eco-hero__title {
            margin: 0 0 4px 0;
            font-size: 21px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.25;
        }

        .eco-hero__subtitle {
            margin: 0;
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.88);
            line-height: 1.5;
        }

        .btn-eco-hero-back {
            display: inline-flex;
            align-items: center;
            height: 40px;
            padding: 0 16px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #ffffff !important;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none !important;
            transition: background 0.2s ease, transform 0.15s ease;
        }

        .btn-eco-hero-back:hover {
            background: rgba(255, 255, 255, 0.26);
            transform: translateY(-1px);
        }

        .eco-form-section {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px 22px;
            margin-bottom: 20px;
        }

        .eco-form-section--highlight {
            background: #f0f6ff;
            border-color: #bfdbfe;
        }

        .eco-section-header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .eco-section-title {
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

        .eco-section-badge {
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
            flex-shrink: 0;
        }

        .eco-switch-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 14px;
            background: #ffffff;
            border: 1px solid #bfdbfe;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            color: #1e3a8a;
            cursor: pointer;
            margin: 0;
        }

        .eco-switch-checkbox,
        .eco-check-inline input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: #1e40af;
            cursor: pointer;
        }

        .eco-check-inline {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13.5px;
            font-weight: 600;
            color: #1e3a8a;
            cursor: pointer;
            margin: 2px 0 0 0;
        }

        .eco-field {
            margin-bottom: 14px;
        }

        .eco-field label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #334155;
            margin-bottom: 7px;
        }

        .eco-input {
            height: 44px;
            padding: 10px 14px;
            font-size: 14px;
            color: #0f172a;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .eco-textarea {
            padding: 10px 14px;
            font-size: 14px;
            color: #0f172a;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .eco-input:focus,
        .eco-textarea:focus {
            border-color: #1e40af;
            box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.14);
            outline: none;
        }

        .eco-input.is-invalid,
        .eco-textarea.is-invalid {
            border-color: #dc2626;
        }

        .eco-field .invalid-feedback {
            font-size: 12.5px;
            margin-top: 5px;
        }

        .eco-password-wrap {
            position: relative;
        }

        .eco-password-input {
            padding-right: 46px;
        }

        .toggle-password-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: #64748b;
            cursor: pointer;
            padding: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
            z-index: 2;
        }

        .toggle-password-btn:hover {
            color: #042954;
        }

        .toggle-password-btn:focus {
            outline: none;
        }

        .toggle-password-btn i {
            font-size: 16px;
        }

        .eco-logo-preview {
            width: 96px;
            height: 96px;
            border: 2px dashed #cbd5e1;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            color: #94a3b8;
            font-size: 24px;
            overflow: hidden;
            flex-shrink: 0;
        }

        .btn-eco-upload {
            display: inline-flex;
            align-items: center;
            height: 40px;
            padding: 0 18px;
            border-radius: 9px;
            background: #eef2ff;
            color: #1e40af;
            border: 1px solid #c7d2fe;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .btn-eco-upload:hover {
            background: #dbeafe;
        }

        .eco-help-text {
            font-size: 12.5px;
            color: #64748b;
            margin-top: 8px;
        }

        .eco-form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 12px;
            padding-top: 8px;
        }

        .btn-eco {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 44px;
            padding: 0 22px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            text-decoration: none !important;
            transition: all 0.2s ease;
        }

        .btn-eco-cancel {
            background: #ffffff;
            color: #475569 !important;
            border: 1px solid #cbd5e1;
        }

        .btn-eco-cancel:hover {
            background: #f1f5f9;
            color: #0f172a !important;
        }

        .btn-eco-submit {
            background: #042954;
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(4, 41, 84, 0.25);
        }

        .btn-eco-submit:hover {
            background: #0b3d7a;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(4, 41, 84, 0.34);
        }

        @media (max-width: 767px) {
            .eco-hero {
                padding: 20px;
            }

            .eco-hero__title {
                font-size: 18px;
            }

            .eco-form-actions {
                justify-content: stretch;
            }

            .btn-eco {
                width: 100%;
            }
        }
    </style>

    @push('scripts')
    <script>
        function toggleAdminPassword(inputId, eyeId, btn) {
            var input = document.getElementById(inputId);
            var eye = document.getElementById(eyeId);
            if (!input || !eye) return;

            var isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';

            if (isHidden) {
                eye.classList.remove('fa-eye');
                eye.classList.add('fa-eye-slash');
                if (btn) {
                    btn.setAttribute('aria-label', 'Masquer le mot de passe');
                    btn.setAttribute('title', 'Masquer le mot de passe');
                }
            } else {
                eye.classList.remove('fa-eye-slash');
                eye.classList.add('fa-eye');
                if (btn) {
                    btn.setAttribute('aria-label', 'Afficher le mot de passe');
                    btn.setAttribute('title', 'Afficher le mot de passe');
                }
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            var createAdminCheckbox = document.getElementById('create_admin');
            var adminFieldsContainer = document.getElementById('admin-account-fields');
            var requiredAdminIds = ['admin_name', 'admin_email', 'admin_password', 'admin_password_confirmation'];

            function syncAdminSection() {
                if (!createAdminCheckbox || !adminFieldsContainer) return;
                var enabled = createAdminCheckbox.checked;
                adminFieldsContainer.style.display = enabled ? '' : 'none';

                requiredAdminIds.forEach(function (id) {
                    var el = document.getElementById(id);
                    if (el) {
                        el.required = enabled;
                    }
                });
            }

            if (createAdminCheckbox) {
                createAdminCheckbox.addEventListener('change', syncAdminSection);
                syncAdminSection();
            }

            var logoInput = document.getElementById('logo-input');
            if (logoInput) {
                logoInput.addEventListener('change', function () {
                    var file = this.files && this.files[0];
                    if (file) {
                        var preview = document.getElementById('logo-preview-container');
                        preview.innerHTML = '';
                        var img = document.createElement('img');
                        img.src = URL.createObjectURL(file);
                        img.style.width = '100%';
                        img.style.height = '100%';
                        img.style.objectFit = 'cover';
                        preview.appendChild(img);
                    }
                });
            }
        });
    </script>
    @endpush
@endsection
