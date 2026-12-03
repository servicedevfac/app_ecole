@extends('layouts.app')
@section('title', 'Nouvel Établissement')
@section('content')

    <div class="breadcrumbs-area">
        <h3>Nouvel Établissement</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li><a href="{{ route('admin.ecole.index') }}">Écoles</a></li>
            <li>Ajouter un établissement</li>
        </ul>
    </div>

    <div class="card height-auto" style="border-radius: 20px; border: none; box-shadow: 0 15px 35px rgba(0,0,0,0.05); overflow: hidden;">
        <div class="card-header bg-white pt-4 pb-0 px-4 border-0">
            <h4 style="font-weight: 700; color: #2d3748; margin-bottom: 0;">Informations de l'établissement</h4>
            <p style="color: #a0aec0; font-size: 14px;">Remplissez les informations de base pour créer une nouvelle école.</p>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.ecole.store') }}" method="POST" enctype="multipart/form-data" class="new-added-form">
                @csrf
                <div class="row gutters-20">
                    <!-- School Name -->
                    <div class="col-xl-6 col-lg-6 col-12 form-group">
                        <label style="font-weight: 600; color: #4a5568;">Nom de l'école <span class="text-danger">*</span></label>
                        <input type="text" name="nom" value="{{ old('nom') }}" class="form-control" placeholder="Ex: École Primaire Sainte Marie" required style="border-radius: 10px; border: 1px solid #edf2f7; padding: 12px 15px;">
                    </div>

                    <!-- Responsable / Directeur -->
                    <div class="col-xl-6 col-lg-6 col-12 form-group">
                        <label style="font-weight: 600; color: #4a5568;">Nom du responsable / directeur</label>
                        <input type="text" name="nom_responsable" value="{{ old('nom_responsable') }}" class="form-control" placeholder="Ex: M. Kouassi Jean" style="border-radius: 10px; border: 1px solid #edf2f7; padding: 12px 15px;">
                    </div>

                    <!-- Email -->
                    <div class="col-xl-6 col-lg-6 col-12 form-group">
                        <label style="font-weight: 600; color: #4a5568;">Email de contact</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="contact@ecole.com" style="border-radius: 10px; border: 1px solid #edf2f7; padding: 12px 15px;">
                    </div>

                    <!-- Phone -->
                    <div class="col-xl-4 col-lg-6 col-12 form-group">
                        <label style="font-weight: 600; color: #4a5568;">Téléphone</label>
                        <input type="text" name="telephone" value="{{ old('telephone') }}" class="form-control" placeholder="+221 ..." style="border-radius: 10px; border: 1px solid #edf2f7; padding: 12px 15px;">
                    </div>

                    <!-- Students Limit -->
                    <div class="col-xl-4 col-lg-6 col-12 form-group">
                        <label style="font-weight: 600; color: #4a5568;">Limite d'élèves</label>
                        <input type="number" name="limite_etudiants" value="{{ old('limite_etudiants', 500) }}" class="form-control" placeholder="Ex: 1000" style="border-radius: 10px; border: 1px solid #edf2f7; padding: 12px 15px;">
                    </div>

                    <!-- Status -->
                    <div class="col-xl-4 col-lg-6 col-12 form-group">
                        <label style="font-weight: 600; color: #4a5568;">Statut du compte</label>
                        <select name="is_active" class="form-control" style="border-radius: 10px; border: 1px solid #edf2f7; padding: 10px 15px;">
                            <option value="1" {{ old('is_active') == '1' ? 'selected' : '' }}>Actif</option>
                            <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Suspendu</option>
                        </select>
                    </div>

                    <!-- Address -->
                    <div class="col-12 form-group">
                        <label style="font-weight: 600; color: #4a5568;">Adresse fixe</label>
                        <textarea name="adresse" class="form-control" rows="3" placeholder="Adresse complète de l'établissement" style="border-radius: 10px; border: 1px solid #edf2f7; padding: 12px 15px;">{{ old('adresse') }}</textarea>
                    </div>

                    <!-- Abonnement initial -->
                    @if(isset($plans) && $plans->isNotEmpty())
                    <div class="col-12 mb-3">
                        <div class="p-3" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px;">
                            <h5 style="font-weight: 700; color: #1e293b; margin-bottom: 12px;">
                                <i class="fas fa-file-signature mr-2 text-primary"></i> Abonnement initial (optionnel)
                            </h5>
                            <div class="row gutters-20">
                                <div class="col-md-4 col-12 form-group">
                                    <label style="font-weight: 600; color: #4a5568;">Plan</label>
                                    <select name="plan_id" class="form-control" style="border-radius: 10px; border: 1px solid #edf2f7;">
                                        <option value="">— Sans abonnement initial —</option>
                                        @foreach($plans as $plan)
                                            <option value="{{ $plan->id }}" {{ old('plan_id') == $plan->id ? 'selected' : '' }}>
                                                {{ $plan->nom }} ({{ $plan->limite_etudiants ?? 'Illimité' }} élèves — {{ number_format($plan->prix_mensuel, 0, ',', ' ') }} FCFA/mois)
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4 col-12 form-group">
                                    <label style="font-weight: 600; color: #4a5568;">Cycle</label>
                                    <select name="cycle_facturation" class="form-control" style="border-radius: 10px; border: 1px solid #edf2f7;">
                                        <option value="essai" {{ old('cycle_facturation') === 'essai' ? 'selected' : '' }}>Période d'essai gratuite</option>
                                        <option value="mensuel" {{ old('cycle_facturation') === 'mensuel' ? 'selected' : '' }}>Mensuel</option>
                                        <option value="trimestriel" {{ old('cycle_facturation') === 'trimestriel' ? 'selected' : '' }}>Trimestriel</option>
                                        <option value="annuel" {{ old('cycle_facturation') === 'annuel' ? 'selected' : '' }}>Annuel</option>
                                    </select>
                                </div>
                                <div class="col-md-4 col-12 form-group">
                                    <label style="font-weight: 600; color: #4a5568;">Mode de paiement (si payant)</label>
                                    <select name="mode_paiement" class="form-control" style="border-radius: 10px; border: 1px solid #edf2f7;">
                                        <option value="Virement">Virement bancaire</option>
                                        <option value="Espèces">Espèces</option>
                                        <option value="Mobile Money">Mobile Money</option>
                                        <option value="Chèque">Chèque</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Logo Upload -->
                    <div class="col-12 form-group mg-t-10 logo-upload-area">
                        <label style="font-weight: 600; color: #4a5568;">Logo de l'établissement</label>
                        <div class="d-flex align-items-center" style="gap: 20px;">
                            <div id="logo-preview-container" style="width: 100px; height: 100px; border: 2px dashed #cbd5e0; border-radius: 15px; display: flex; align-items: center; justify-content: center; background: #f7fafc; overflow: hidden;">
                                <i class="fas fa-camera text-muted" style="font-size: 24px;"></i>
                            </div>
                            <div class="flex-grow-1">
                                <input type="file" name="logo" id="logo-input" class="form-control-file d-none" accept="image/*">
                                <button type="button" onclick="document.getElementById('logo-input').click()" style="background: #eef2ff; color: #4338ca; border: 1px solid #c7d2fe; border-radius: 10px; font-weight: 600; padding: 10px 20px; cursor: pointer; display: inline-flex; align-items: center; gap: 8px;">
                                    <i class="fas fa-upload"></i> Choisir une image
                                </button>
                                <p style="font-size: 11px; color: #a0aec0; margin-top: 8px;">Recommandé: .PNG, .JPG (Carré, max 2Mo)</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 mg-t-20 d-flex justify-content-end" style="gap: 15px;">
                        <a href="{{ route('admin.ecole.index') }}" class="btn-fill-lg bg-blue-dark btn-hover-yellow" style="border-radius: 12px; font-weight: 600;">Annuler</a>
                        <button type="submit" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark" style="border-radius: 12px; font-weight: 700; box-shadow: 0 5px 15px rgba(255, 174, 0, 0.3);">
                            Enregistrer l'établissement <i class="fas fa-save mg-l-8"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            document.getElementById('logo-input').onchange = function(evt) {
                const [file] = this.files;
                if (file) {
                    const preview = document.getElementById('logo-preview-container');
                    preview.innerHTML = '';
                    const img = document.createElement('img');
                    img.src = URL.createObjectURL(file);
                    img.style.width = '100%';
                    img.style.height = '100%';
                    img.style.objectFit = 'cover';
                    preview.appendChild(img);
                }
            }
        </script>
    @endpush

    <style>
        .form-control:focus {
            border-color: #ffae01 !important;
            box-shadow: 0 0 0 3px rgba(255, 174, 1, 0.1) !important;
        }
        label { margin-bottom: 8px; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;}
        .new-added-form .logo-upload-area i {
            position: static !important;
            top: auto !important;
            right: auto !important;
            color: inherit !important;
        }
    </style>

@endsection
