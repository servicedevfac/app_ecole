@extends('layouts.app')

@section('title', "Modifier l'utilisateur")

@section('content')
    @php
        $roleLabels = [
            'admin' => 'Administrateur',
            'enseignant' => 'Enseignant',
            'parent' => 'Parent',
            'student' => 'Élève',
        ];
        $currentRoleName = method_exists($user, 'getRoleNames') ? $user->getRoleNames()->first() : null;
        $currentRoleLabel = $currentRoleName ? ($roleLabels[$currentRoleName] ?? $currentRoleName) : 'Aucun rôle';

        $words = preg_split('/\s+/', trim((string) ($user->name ?? 'U')));
        $initials = count($words) >= 2
            ? mb_strtoupper(mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1), 'UTF-8')
            : mb_strtoupper(mb_substr($words[0] ?? 'U', 0, 2), 'UTF-8');
    @endphp

    <div class="breadcrumbs-area">
        <h3>Modifier l'utilisateur</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li><a href="{{ route('admin.user.index') }}">Utilisateurs</a></li>
            <li>Modifier</li>
        </ul>
    </div>

    {{-- Bannière Hero --}}
    <div class="usr-hero mb-4">
        <div class="usr-hero__left">
            <div class="usr-hero__avatar">{{ $initials }}</div>
            <div>
                <h2 class="usr-hero__title">{{ $user->name }}</h2>
                <div class="usr-hero__meta">
                    <span><i class="fas fa-envelope mr-1"></i>{{ $user->email }}</span>
                    @if($user->created_at)
                        <span><i class="fas fa-calendar-alt mr-1"></i>Créé le {{ $user->created_at->format('d/m/Y') }}</span>
                    @endif
                    <span class="usr-hero-badge">{{ $currentRoleLabel }}</span>
                </div>
            </div>
        </div>

        <div class="usr-hero__actions">
            <a href="{{ route('admin.user.show', $user->id) }}" class="btn-usr-hero">
                <i class="fas fa-eye mr-2"></i>Voir le profil
            </a>
            <a href="{{ route('admin.user.index') }}" class="btn-usr-hero">
                <i class="fas fa-arrow-left mr-2"></i>Retour à la liste
            </a>
        </div>
    </div>

    {{-- Formulaire --}}
    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h4 class="mb-1">Paramètres du compte</h4>
                    <p class="sa-subtitle mb-0">Mettez à jour l'identité, les accès de sécurité, le rôle et l'établissement de l'utilisateur.</p>
                </div>
            </div>

            <form action="{{ route('admin.user.update', $user->id) }}" method="POST" class="usr-form">
                @csrf
                @method('PUT')

                {{-- Section 1 : Identité --}}
                <div class="usr-form-section">
                    <div class="usr-section-title">
                        <span class="usr-section-badge">1</span>
                        <span>Identité</span>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group usr-field">
                            <label for="name">Nom complet <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control usr-input @error('name') is-invalid @enderror"
                                value="{{ old('name', $user->name) }}"
                                placeholder="Ex : Jean Dupont"
                                required
                            >
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 form-group usr-field">
                            <label for="email">Adresse Email <span class="text-danger">*</span></label>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="form-control usr-input @error('email') is-invalid @enderror"
                                value="{{ old('email', $user->email) }}"
                                placeholder="utilisateur@ecole.com"
                                required
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Section 2 : Sécurité --}}
                <div class="usr-form-section">
                    <div class="usr-section-title">
                        <span class="usr-section-badge">2</span>
                        <span>Sécurité (Mot de passe)</span>
                    </div>

                    <div class="usr-info-banner mb-3">
                        <div class="usr-info-banner__icon">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <div class="usr-info-banner__text">
                            Ces champs sont facultatifs : laissez-les vides pour conserver le mot de passe actuel (minimum 8 caractères en cas de modification).
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group usr-field">
                            <label for="password">Nouveau mot de passe</label>
                            <div class="usr-password-wrap">
                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    class="form-control usr-input usr-password-input @error('password') is-invalid @enderror"
                                    placeholder="Laisser vide pour ne pas changer"
                                    autocomplete="new-password"
                                >
                                <button
                                    type="button"
                                    class="toggle-password-btn"
                                    onclick="togglePassword('password', 'eye1', this)"
                                    aria-label="Afficher le mot de passe"
                                    title="Afficher le mot de passe"
                                >
                                    <i class="fas fa-eye" id="eye1"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 form-group usr-field">
                            <label for="password_confirmation">Confirmer le mot de passe</label>
                            <div class="usr-password-wrap">
                                <input
                                    type="password"
                                    name="password_confirmation"
                                    id="password_confirmation"
                                    class="form-control usr-input usr-password-input"
                                    placeholder="Répéter le nouveau mot de passe"
                                    autocomplete="new-password"
                                >
                                <button
                                    type="button"
                                    class="toggle-password-btn"
                                    onclick="togglePassword('password_confirmation', 'eye2', this)"
                                    aria-label="Afficher le mot de passe"
                                    title="Afficher le mot de passe"
                                >
                                    <i class="fas fa-eye" id="eye2"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Section 3 : Rôle & Affectation --}}
                <div class="usr-form-section">
                    <div class="usr-section-title">
                        <span class="usr-section-badge">3</span>
                        <span>Rôle &amp; Affectation</span>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group usr-field">
                            <label for="role_id">Rôle <span class="text-danger">*</span></label>
                            <select name="role_id" id="role_id" class="form-control usr-input @error('role_id') is-invalid @enderror" required>
                                <option value="">— Choisir un rôle —</option>
                                @foreach($roles as $role)
                                    @php
                                        $isRoleSelected = old('role_id')
                                            ? (string) old('role_id') === (string) $role->id
                                            : $user->hasRole($role->name);
                                    @endphp
                                    <option value="{{ $role->id }}" data-name="{{ $role->name }}" {{ $isRoleSelected ? 'selected' : '' }}>
                                        {{ $roleLabels[$role->name] ?? $role->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('role_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 form-group usr-field" id="ecole_field">
                            @if($canSelectEcole ?? (auth()->check() && auth()->user()->hasRole('Super Admin') && (int) $user->id !== (int) auth()->id()))
                                <label for="ecole_id">
                                    Établissement <span class="text-danger" id="ecole_required_star">*</span>
                                </label>
                                <select name="ecole_id" id="ecole_id" class="form-control usr-input @error('ecole_id') is-invalid @enderror">
                                    <option value="">— Choisir un établissement —</option>
                                    @foreach($ecoles as $ecole)
                                        <option value="{{ $ecole->id }}" {{ (string) old('ecole_id', $user->ecole_id) === (string) $ecole->id ? 'selected' : '' }}>
                                            {{ $ecole->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="usr-help-text">
                                    <i class="fas fa-info-circle mr-1"></i>Obligatoire pour tous les rôles sauf Super Admin.
                                </small>
                                @error('ecole_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            @else
                                <label>Établissement</label>
                                <div class="usr-input" style="display: flex; align-items: center; gap: 10px; background-color: #f8fafc; color: #334155; font-weight: 600;">
                                    <i class="fas fa-lock" style="color: #64748b; font-size: 13px;"></i>
                                    <span>{{ $user->ecole->nom ?? ($user->hasRole('Super Admin') ? 'Plateforme globale' : 'Non rattaché') }}</span>
                                </div>
                                <small class="usr-help-text">
                                    <i class="fas fa-info-circle mr-1"></i>L'établissement ne peut pas être modifié.
                                </small>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Barre d'actions --}}
                <div class="usr-form-actions">
                    <a href="{{ route('admin.user.index') }}" class="btn-usr btn-usr-cancel">
                        <i class="fas fa-times mr-2"></i>Annuler
                    </a>
                    <button type="submit" class="btn-usr btn-usr-submit">
                        <i class="fas fa-save mr-2"></i>Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>

    <style>
        .usr-hero {
            background: linear-gradient(135deg, #042954 0%, #1e40af 58%, #4f46e5 100%);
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

        .usr-hero__left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .usr-hero__avatar {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.18);
            border: 2px solid rgba(255, 255, 255, 0.35);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 800;
            color: #ffffff;
            flex-shrink: 0;
        }

        .usr-hero__title {
            margin: 0 0 6px 0;
            font-size: 21px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.25;
        }

        .usr-hero__meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.88);
        }

        .usr-hero-badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #ffffff;
            font-size: 12px;
            font-weight: 700;
        }

        .usr-hero__actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn-usr-hero {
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

        .btn-usr-hero:hover {
            background: rgba(255, 255, 255, 0.26);
            transform: translateY(-1px);
        }

        .usr-form-section {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px 22px;
            margin-bottom: 20px;
        }

        .usr-section-title {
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

        .usr-section-badge {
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

        .usr-field {
            margin-bottom: 14px;
        }

        .usr-field label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #334155;
            margin-bottom: 7px;
        }

        .usr-input {
            height: 44px;
            padding: 10px 14px;
            font-size: 14px;
            color: #0f172a;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .usr-input:focus {
            border-color: #1e40af;
            box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.14);
            outline: none;
        }

        .usr-input.is-invalid {
            border-color: #dc2626;
        }

        .usr-field .invalid-feedback {
            font-size: 12.5px;
            margin-top: 5px;
        }

        .usr-password-wrap {
            position: relative;
        }

        .usr-password-input {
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

        .usr-info-banner {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-left: 4px solid #2563eb;
            border-radius: 10px;
        }

        .usr-info-banner__icon {
            color: #1d4ed8;
            font-size: 16px;
            flex-shrink: 0;
        }

        .usr-info-banner__text {
            font-size: 13px;
            color: #1e3a8a;
            line-height: 1.5;
        }

        .usr-help-text {
            display: block;
            font-size: 12px;
            color: #64748b;
            margin-top: 6px;
        }

        .usr-form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 12px;
            padding-top: 8px;
        }

        .btn-usr {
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

        .btn-usr-cancel {
            background: #ffffff;
            color: #475569 !important;
            border: 1px solid #cbd5e1;
        }

        .btn-usr-cancel:hover {
            background: #f1f5f9;
            color: #0f172a !important;
        }

        .btn-usr-submit {
            background: linear-gradient(135deg, #042954 0%, #1e40af 100%);
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(30, 64, 175, 0.25);
        }

        .btn-usr-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(30, 64, 175, 0.34);
        }

        @media (max-width: 767px) {
            .usr-hero {
                padding: 20px;
            }

            .usr-hero__title {
                font-size: 18px;
            }

            .usr-form-actions {
                justify-content: stretch;
            }

            .btn-usr {
                width: 100%;
            }
        }
    </style>

    @push('scripts')
    <script>
        function toggleEcoleField() {
            var roleSelect = document.getElementById('role_id');
            var ecoleField = document.getElementById('ecole_field');
            var ecoleSelect = document.getElementById('ecole_id');
            var star = document.getElementById('ecole_required_star');

            if (!roleSelect || !ecoleField || !ecoleSelect) return;

            var selectedOption = roleSelect.options[roleSelect.selectedIndex];
            var roleName = selectedOption ? selectedOption.getAttribute('data-name') : '';

            if (roleName === 'Super Admin') {
                if (ecoleSelect.value) {
                    ecoleSelect.dataset.lastEcole = ecoleSelect.value;
                }
                ecoleField.style.opacity = '0.45';
                ecoleField.style.pointerEvents = 'none';
                ecoleSelect.required = false;
                ecoleSelect.value = '';
                if (star) star.style.display = 'none';
            } else {
                ecoleField.style.opacity = '1';
                ecoleField.style.pointerEvents = 'auto';
                ecoleSelect.required = true;
                if (!ecoleSelect.value && ecoleSelect.dataset.lastEcole) {
                    ecoleSelect.value = ecoleSelect.dataset.lastEcole;
                }
                if (star) star.style.display = 'inline';
            }
        }

        function togglePassword(inputId, eyeId, btn) {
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
            var roleSelect = document.getElementById('role_id');
            if (roleSelect) {
                roleSelect.addEventListener('change', toggleEcoleField);
            }
            toggleEcoleField();
        });
    </script>
    @endpush
@endsection
