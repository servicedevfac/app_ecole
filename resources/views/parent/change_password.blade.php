@extends('layouts.app')

@section('content')
    <div class="breadcrumbs-area">
        <h3>Sécurité du Compte</h3>
        <ul>
            <li>
                <a href="{{ route('parent.dashboard') }}">Accueil</a>
            </li>
            <li>Modifier le mot de passe</li>
        </ul>
    </div>

    <div class="card height-auto">
        <div class="card-body">
            <div class="heading-layout1 mg-b-20">
                <div class="item-title">
                    <h3>Modifier le mot de passe</h3>
                </div>
            </div>
            <form action="{{ route('parent.password.update') }}" method="POST" class="new-added-form">
                @csrf
                <div class="row">
                    <div class="col-xl-4 col-lg-6 col-12 form-group">
                        <label>Mot de passe actuel *</label>
                        <div class="password-input-wrap">
                            <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" style="padding-right: 45px;" required>
                            <button type="button" class="toggle-password-btn" onclick="togglePasswordVisibility(this)" aria-label="Afficher le mot de passe" title="Afficher le mot de passe">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-xl-4 col-lg-6 col-12 form-group">
                        <label>Nouveau mot de passe *</label>
                        <div class="password-input-wrap">
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" style="padding-right: 45px;" required>
                            <button type="button" class="toggle-password-btn" onclick="togglePasswordVisibility(this)" aria-label="Afficher le mot de passe" title="Afficher le mot de passe">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-xl-4 col-lg-6 col-12 form-group">
                        <label>Confirmer le nouveau mot de passe *</label>
                        <div class="password-input-wrap">
                            <input type="password" name="password_confirmation" class="form-control" style="padding-right: 45px;" required>
                            <button type="button" class="toggle-password-btn" onclick="togglePasswordVisibility(this)" aria-label="Afficher le mot de passe" title="Afficher le mot de passe">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-12 form-group mg-t-8">
                        <button type="submit" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark">Mettre à jour</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <style>
        .password-input-wrap {
            position: relative;
        }
        .new-added-form .toggle-password-btn,
        .new-added-form .form-group .toggle-password-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: #718096;
            cursor: pointer;
            padding: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
            z-index: 2;
        }
        .new-added-form .toggle-password-btn:hover,
        .new-added-form .form-group .toggle-password-btn:hover {
            color: #042954;
        }
        .new-added-form .toggle-password-btn:focus,
        .new-added-form .form-group .toggle-password-btn:focus {
            outline: none;
        }
        .new-added-form .toggle-password-btn i,
        .new-added-form .form-group .toggle-password-btn i {
            position: static !important;
            top: auto !important;
            right: auto !important;
            color: inherit !important;
            font-size: 16px;
        }
    </style>

    @push('scripts')
    <script>
        function togglePasswordVisibility(btn) {
            var wrap = btn.closest('.password-input-wrap');
            var input = wrap ? wrap.querySelector('input') : null;
            var icon = btn.querySelector('i');
            if (!input || !icon) return;

            var isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';

            if (isHidden) {
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
                btn.setAttribute('aria-label', 'Masquer le mot de passe');
                btn.setAttribute('title', 'Masquer le mot de passe');
            } else {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
                btn.setAttribute('aria-label', 'Afficher le mot de passe');
                btn.setAttribute('title', 'Afficher le mot de passe');
            }
        }
    </script>
    @endpush
@endsection
