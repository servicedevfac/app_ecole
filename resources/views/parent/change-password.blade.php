@extends('layouts.app')

@section('content')
<div class="dashboard-content-one">
    <div class="breadcrumbs-area">
        <h3>Changement de mot de passe</h3>
        <ul>
            <li>
                <a href="{{ route('parent.dashboard') }}">Accueil</a>
            </li>
            <li>Modification du mot de passe</li>
        </ul>
    </div>

    <div class="row gutters-20">
        <div class="col-xl-12 col-12">
            <div class="card dashboard-card-one pd-b-20">
                <div class="card-body">
                    <div class="heading-layout1">
                        <div class="item-title">
                            <h3>Sécurisez votre compte</h3>
                        </div>
                    </div>
                    
                    @if(auth()->user()->must_change_password)
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle mr-2"></i>
                            Ceci est votre première connexion. Pour la sécurité de votre compte, vous devez obligatoirement modifier votre mot de passe par défaut.
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('warning'))
                        <div class="alert alert-warning">
                            {{ session('warning') }}
                        </div>
                    @endif

                    <form action="{{ route('parent.password.update') }}" method="POST" class="new-added-form">
                        @csrf
                        <div class="row">
                            <div class="col-12 col-md-4 mg-b-20">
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
                            <div class="col-12 col-md-4 mg-b-20">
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
                            <div class="col-12 col-md-4 mg-b-20">
                                <label>Confirmer le nouveau mot de passe *</label>
                                <div class="password-input-wrap">
                                    <input type="password" name="password_confirmation" class="form-control" style="padding-right: 45px;" required>
                                    <button type="button" class="toggle-password-btn" onclick="togglePasswordVisibility(this)" aria-label="Afficher le mot de passe" title="Afficher le mot de passe">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="col-12 mg-t-8">
                                <button type="submit" class="btn-fill-lg btn-gradient-yellow btn-hover-bluewood">Enregistrer les changements</button>
                                @if(!auth()->user()->must_change_password)
                                    <a href="{{ route('parent.dashboard') }}" class="btn-fill-lg bg-blue-dark btn-hover-yellow">Annuler</a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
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
