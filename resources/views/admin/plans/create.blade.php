@extends('layouts.app')
@section('title', 'Créer un Plan Tarifaire')
@section('content')

    <div class="breadcrumbs-area">
        <h3 style="font-weight: 800; color: #2d3748;">Nouveau Plan Tarifaire</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li><a href="{{ route('admin.plans.index') }}">Plans</a></li>
            <li>Créer</li>
        </ul>
    </div>

    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h3>Configurer un nouveau plan</h3>
                    <p class="sa-subtitle">Définissez les tarifs, la durée d'essai et les quotas associés.</p>
                </div>
            </div>

            <form action="{{ route('admin.plans.store') }}" method="POST" class="new-added-form">
                @csrf
                <div class="row gutters-20">
                    <div class="col-md-6 col-12 form-group">
                        <label>Nom du plan <span class="text-danger">*</span></label>
                        <input type="text" name="nom" value="{{ old('nom') }}" class="form-control" placeholder="Ex: Standard" required>
                    </div>
                    <div class="col-md-3 col-12 form-group">
                        <label>Durée d'essai (jours) <span class="text-danger">*</span></label>
                        <input type="number" name="duree_essai_jours" value="{{ old('duree_essai_jours', 14) }}" min="0" max="365" class="form-control" required>
                    </div>
                    <div class="col-md-3 col-12 form-group">
                        <label>Ordre d'affichage</label>
                        <input type="number" name="ordre" value="{{ old('ordre', 1) }}" min="0" class="form-control">
                    </div>

                    <div class="col-md-4 col-12 form-group">
                        <label>Prix Mensuel (FCFA) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="prix_mensuel" value="{{ old('prix_mensuel', 0) }}" min="0" class="form-control" required>
                    </div>
                    <div class="col-md-4 col-12 form-group">
                        <label>Prix Trimestriel (FCFA) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="prix_trimestriel" value="{{ old('prix_trimestriel', 0) }}" min="0" class="form-control" required>
                    </div>
                    <div class="col-md-4 col-12 form-group">
                        <label>Prix Annuel (FCFA) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="prix_annuel" value="{{ old('prix_annuel', 0) }}" min="0" class="form-control" required>
                    </div>

                    <div class="col-md-4 col-12 form-group">
                        <label>Limite d'élèves (vide = illimité)</label>
                        <input type="number" name="limite_etudiants" value="{{ old('limite_etudiants') }}" min="1" class="form-control" placeholder="Ex: 500">
                    </div>
                    <div class="col-md-4 col-12 form-group">
                        <label>Limite d'enseignants (vide = illimité)</label>
                        <input type="number" name="limite_enseignants" value="{{ old('limite_enseignants') }}" min="1" class="form-control" placeholder="Ex: 50">
                    </div>
                    <div class="col-md-4 col-12 form-group">
                        <label>Limite d'utilisateurs (vide = illimité)</label>
                        <input type="number" name="limite_utilisateurs" value="{{ old('limite_utilisateurs') }}" min="1" class="form-control" placeholder="Ex: 25">
                    </div>

                    <div class="col-12 form-group">
                        <label>Description</label>
                        <textarea name="description" rows="3" class="form-control" placeholder="Description commerciale du plan...">{{ old('description') }}</textarea>
                    </div>

                    <div class="col-12 form-group">
                        <div class="form-check">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" id="is_active" class="form-check-input" {{ old('is_active', true) ? 'checked' : '' }}>
                            <label for="is_active" class="form-check-label" style="display: inline-block; margin-bottom: 0;">Plan actif (disponible à la souscription)</label>
                        </div>
                    </div>

                    <div class="col-12 d-flex justify-content-end" style="gap: 12px;">
                        <a href="{{ route('admin.plans.index') }}" class="btn-fill-lg bg-blue-dark btn-hover-yellow" style="border-radius: 10px;">Annuler</a>
                        <button type="submit" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark" style="border-radius: 10px;">Enregistrer le plan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection
