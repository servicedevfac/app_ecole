@extends('layouts.app')
@section('title', 'Liste des enseignants')
@section('content')

    <div class="breadcrumbs-area">
        <h3 style="font-weight: 800; color: #2d3748;">Enseignants</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li>Tous les enseignants</li>
        </ul>
    </div>

    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h3>Tous les Enseignants</h3>
                    <p class="sa-subtitle">{{ $enseignants->total() }} enseignant(s) enregistré(s) dans l'établissement</p>
                </div>

                <div class="d-flex flex-wrap" style="gap: 10px;">
                    <a href="{{ route('admin.affectation.create') }}" class="btn btn-light"
                        style="border-radius: 10px; font-weight: 600; padding: 10px 16px; display: inline-flex; align-items: center; gap: 6px; border: 1px solid #e2e8f0; font-size: 13.5px;">
                        <i class="fas fa-chalkboard-teacher"></i> Affecter à une classe
                    </a>
                    <a href="{{ route('admin.enseignant.create') }}" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark shadow-sm"
                        style="border-radius: 10px; font-weight: 600; padding: 10px 20px; display: inline-flex; align-items: center; gap: 6px; font-size: 13.5px;">
                        <i class="fas fa-plus"></i> Ajouter un enseignant
                    </a>
                </div>
            </div>

            <!-- Filter Bar -->
            <form method="GET" action="{{ route('admin.enseignant.index') }}" class="sa-filter-bar">
                <div style="flex: 1 1 240px;">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                        placeholder="Rechercher (Nom, prénom, email, spécialité)...">
                </div>
                <div style="flex: 0 1 210px;">
                    <select name="specialite" class="form-control" onchange="this.form.submit()">
                        <option value="">Toutes les spécialités</option>
                        @foreach($specialites as $spec)
                            <option value="{{ $spec }}" {{ request('specialite') === $spec ? 'selected' : '' }}>{{ $spec }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="flex: 0 1 170px;">
                    <select name="statut" class="form-control" onchange="this.form.submit()">
                        <option value="">Tous les statuts</option>
                        <option value="actif" {{ request('statut') === 'actif' ? 'selected' : '' }}>Actif</option>
                        <option value="Titulaire" {{ request('statut') === 'Titulaire' ? 'selected' : '' }}>Titulaire</option>
                        <option value="Vacataire" {{ request('statut') === 'Vacataire' ? 'selected' : '' }}>Vacataire</option>
                        <option value="inactif" {{ request('statut') === 'inactif' ? 'selected' : '' }}>Inactif</option>
                    </select>
                </div>
                <div class="d-flex align-items-center" style="gap: 8px;">
                    <button type="submit" class="btn-fill-sm btn-gradient-yellow btn-hover-bluedark"
                        style="border-radius: 9px; height: 40px; padding: 0 18px; border: none; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fas fa-search"></i> Filtrer
                    </button>
                    @if(request('search') || request('specialite') || request('statut'))
                        <a href="{{ route('admin.enseignant.index') }}" class="btn btn-light"
                            style="border-radius: 9px; height: 40px; display: inline-flex; align-items: center; padding: 0 14px; font-size: 13px; border: 1px solid #e2e8f0;">
                            <i class="fas fa-times mr-1"></i> Réinitialiser
                        </a>
                    @endif
                </div>
            </form>

            <!-- Table -->
            <div class="sa-table-wrap">
                <table class="table sa-table">
                    <thead>
                        <tr>
                            <th>Enseignant</th>
                            <th>Spécialité</th>
                            <th>Téléphone</th>
                            <th>Affectations</th>
                            <th>Statut</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($enseignants as $enseignant)
                            @php
                                $isActive = in_array(strtolower((string) $enseignant->statut), ['actif', 'titulaire', 'vacataire'], true);
                            @endphp
                            <tr>
                                <td>
                                    <a href="{{ route('admin.enseignant.show', $enseignant->id) }}" class="d-flex align-items-center" style="text-decoration: none;">
                                        <div style="width: 42px; height: 42px; border-radius: 50%; background: linear-gradient(135deg, #042954, #1e40af); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 14px; margin-right: 12px; flex-shrink: 0;">
                                            {{ strtoupper(substr($enseignant->prenom, 0, 1)) }}{{ strtoupper(substr($enseignant->nom, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div style="font-weight: 700; color: #1e293b; font-size: 14px;">
                                                {{ $enseignant->nom }} {{ $enseignant->prenom }}
                                            </div>
                                            <div style="font-size: 12.5px; color: #64748b;">{{ $enseignant->email ?? '—' }}</div>
                                        </div>
                                    </a>
                                </td>
                                <td>
                                    <span class="sa-badge sa-badge-primary">
                                        {{ $enseignant->specialite ?? '—' }}
                                    </span>
                                </td>
                                <td style="font-size: 13.5px;">
                                    @if($enseignant->telephone)
                                        <a href="tel:{{ $enseignant->telephone }}" style="color: #334155; font-weight: 600;">
                                            {{ $enseignant->telephone }}
                                        </a>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="sa-badge sa-badge-info">
                                        {{ $enseignant->affectations_count }} affectation(s)
                                    </span>
                                </td>
                                <td>
                                    <span class="sa-badge {{ $isActive ? 'sa-badge-success' : 'sa-badge-danger' }}">
                                        <i class="fas fa-circle" style="font-size: 7px;"></i> {{ ucfirst((string) ($enseignant->statut ?? 'Actif')) }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <div class="sa-actions">
                                        <a href="{{ route('admin.enseignant.show', $enseignant->id) }}" class="sa-action-btn sa-action-view" title="Voir profil">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.emploi_du_temps.by_teacher', $enseignant->id) }}" class="sa-action-btn sa-action-key" title="Emploi du temps">
                                            <i class="fas fa-calendar-alt"></i>
                                        </a>
                                        <a href="{{ route('admin.enseignant.edit', $enseignant->id) }}" class="sa-action-btn sa-action-edit" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.enseignant.destroy', $enseignant->id) }}" method="POST"
                                            onsubmit="return confirm('Confirmer la suppression de {{ $enseignant->prenom }} {{ $enseignant->nom }} ?');"
                                            style="margin: 0; display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="sa-action-btn sa-action-delete" title="Supprimer">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="sa-empty">
                                    <i class="fas fa-chalkboard-teacher"></i>
                                    Aucun enseignant trouvé pour ces critères.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="sa-pagination">
                {{ $enseignants->links() }}
            </div>
        </div>
    </div>

@endsection
