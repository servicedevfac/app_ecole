@extends('layouts.app')
@section('title', 'Liste des élèves')
@section('content')

    <div class="breadcrumbs-area">
        <h3 style="font-weight: 800; color: #2d3748;">Élèves</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li>Liste des élèves</li>
        </ul>
    </div>

    <!-- Main Unified Table Card -->
    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                        <h3>Liste des Élèves</h3>
                        @if($activeAnnee)
                            <span class="sa-badge sa-badge-primary">
                                <i class="fas fa-calendar-check"></i> {{ $activeAnnee->annee }}
                            </span>
                        @endif
                    </div>
                    <p class="sa-subtitle">{{ $etudiants->total() }} élève(s) enregistré(s) dans l'établissement</p>
                </div>

                <div class="d-flex flex-wrap" style="gap: 10px;">
                    <a href="{{ route('admin.inscription.index') }}" class="btn btn-light"
                        style="border-radius: 10px; font-weight: 600; padding: 10px 16px; display: inline-flex; align-items: center; gap: 6px; border: 1px solid #e2e8f0; font-size: 13.5px;">
                        <i class="fas fa-list-ul"></i> Liste Inscriptions
                    </a>
                    @can('etudiants.create')
                        <a href="{{ route('admin.inscription.create') }}" class="btn-fill-lg bg-blue-dark btn-hover-yellow text-white"
                            style="border-radius: 10px; font-weight: 600; padding: 10px 18px; display: inline-flex; align-items: center; gap: 6px; font-size: 13.5px;">
                            <i class="fas fa-file-invoice"></i> Inscrire un élève
                        </a>
                        <a href="{{ route('admin.etudiant.create') }}" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark shadow-sm"
                            style="border-radius: 10px; font-weight: 600; padding: 10px 20px; display: inline-flex; align-items: center; gap: 6px; font-size: 13.5px;">
                            <i class="fas fa-user-plus"></i> Nouvel élève
                        </a>
                    @endcan
                </div>
            </div>

            <!-- Filter Bar -->
            <form method="GET" action="{{ route('admin.etudiant.index') }}" class="sa-filter-bar">
                <div style="flex: 1 1 240px;">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                        placeholder="Rechercher (Nom, Prénom ou Matricule)...">
                </div>
                <div style="flex: 0 1 170px;">
                    <select name="sexe" class="form-control" onchange="this.form.submit()">
                        <option value="">Tous genres</option>
                        <option value="M" {{ request('sexe') === 'M' ? 'selected' : '' }}>Masculin</option>
                        <option value="F" {{ request('sexe') === 'F' ? 'selected' : '' }}>Féminin</option>
                    </select>
                </div>
                <div style="flex: 0 1 220px;">
                    <select name="classe_id" class="form-control" onchange="this.form.submit()">
                        <option value="">Toutes les classes</option>
                        @foreach($classes as $classe)
                            <option value="{{ $classe->id }}" {{ request('classe_id') == $classe->id ? 'selected' : '' }}>
                                {{ $classe->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="d-flex align-items-center" style="gap: 8px;">
                    <button type="submit" class="btn-fill-sm btn-gradient-yellow btn-hover-bluedark"
                        style="border-radius: 9px; height: 40px; padding: 0 18px; border: none; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fas fa-search"></i> Filtrer
                    </button>
                    @if(request()->hasAny(['search', 'sexe', 'classe_id']) && (request('search') || request('sexe') || request('classe_id')))
                        <a href="{{ route('admin.etudiant.index') }}" class="btn btn-light"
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
                            <th>Matricule</th>
                            <th>Élève</th>
                            <th>Inscription {{ $activeAnnee->annee ?? '' }}</th>
                            <th>Parents / Tuteurs</th>
                            <th>Téléphone</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($etudiants as $etudiant)
                            @php
                                $currentInscription = $etudiant->inscriptions->first();
                            @endphp
                            <tr>
                                <td>
                                    <a href="{{ route('admin.etudiant.show', $etudiant->id) }}" style="text-decoration: none;">
                                        <span class="sa-badge sa-badge-muted" style="font-family: monospace; font-weight: 700;">
                                            {{ $etudiant->matricule ?? '—' }}
                                        </span>
                                    </a>
                                </td>
                                <td>
                                    <a href="{{ route('admin.etudiant.show', $etudiant->id) }}" class="d-flex align-items-center" style="text-decoration: none;">
                                        @if($etudiant->photo)
                                            <img src="{{ Storage::disk('public')->url($etudiant->photo) }}" alt="{{ $etudiant->nom }}"
                                                style="width: 42px; height: 42px; border-radius: 50%; object-fit: cover; border: 2px solid #e2e8f0; margin-right: 12px; flex-shrink: 0;">
                                        @else
                                            <div style="width: 42px; height: 42px; border-radius: 50%; background: linear-gradient(135deg, #4f46e5, #6366f1); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 14px; margin-right: 12px; flex-shrink: 0;">
                                                {{ strtoupper(substr($etudiant->prenom, 0, 1)) }}{{ strtoupper(substr($etudiant->nom, 0, 1)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <div style="font-weight: 700; color: #1e293b; font-size: 14px;">
                                                {{ $etudiant->nom }} {{ $etudiant->prenom }}
                                            </div>
                                            <div style="font-size: 12px; color: #64748b; display: flex; align-items: center; gap: 6px; margin-top: 2px;">
                                                <span style="color: {{ $etudiant->sexe === 'F' ? '#db2777' : '#2563eb' }}; font-weight: 600;">
                                                    {{ $etudiant->sexe === 'F' ? 'Féminin' : 'Masculin' }}
                                                </span>
                                                @if($etudiant->date_naissance)
                                                    <span>&bull; Né(e) le {{ \Carbon\Carbon::parse($etudiant->date_naissance)->format('d/m/Y') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </a>
                                </td>
                                <td>
                                    @if($currentInscription)
                                        <span class="sa-badge sa-badge-success">
                                            <i class="fas fa-check-circle"></i> {{ $currentInscription->classe->nom ?? 'Inscrit' }}
                                        </span>
                                    @else
                                        <div class="d-flex align-items-center flex-wrap" style="gap: 6px;">
                                            <span class="sa-badge sa-badge-muted">Non inscrit</span>
                                            @can('etudiants.update')
                                                <a href="{{ route('admin.inscription.create', ['student_id' => $etudiant->id]) }}"
                                                    style="font-size: 12px; font-weight: 700; color: #d97706;">
                                                    + Inscrire
                                                </a>
                                            @endcan
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if($etudiant->parents && $etudiant->parents->count())
                                        @foreach($etudiant->parents->take(2) as $parent)
                                            <div style="font-size: 13px; color: #334155; font-weight: 600;">
                                                {{ $parent->nom }} {{ $parent->prenom }}
                                                @if($parent->telephone)
                                                    <small class="text-muted font-weight-normal">({{ $parent->telephone }})</small>
                                                @endif
                                            </div>
                                        @endforeach
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td style="font-size: 13.5px; color: #475569;">
                                    {{ $etudiant->phone ?? '—' }}
                                </td>
                                <td class="text-right">
                                    <div class="sa-actions">
                                        <a href="{{ route('admin.etudiant.show', $etudiant->id) }}" class="sa-action-btn sa-action-view" title="Profil complet">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.etudiant.documents.index', $etudiant->id) }}" class="sa-action-btn sa-action-key" title="Documents">
                                            <i class="fas fa-folder-open"></i>
                                        </a>
                                        <a href="{{ route('admin.etudiant.fiche', $etudiant->id) }}" target="_blank" class="sa-action-btn sa-action-view" title="Fiche PDF">
                                            <i class="fas fa-print"></i>
                                        </a>
                                        @can('etudiants.update')
                                            <a href="{{ route('admin.etudiant.edit', $etudiant->id) }}" class="sa-action-btn sa-action-edit" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endcan
                                        @can('etudiants.delete')
                                            <form action="{{ route('admin.etudiant.destroy', $etudiant->id) }}" method="POST"
                                                onsubmit="return confirm('Confirmer la suppression de {{ $etudiant->nom }} {{ $etudiant->prenom }} ?');"
                                                style="margin: 0; display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="sa-action-btn sa-action-delete" title="Supprimer">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="sa-empty">
                                    <i class="fas fa-user-graduate"></i>
                                    Aucun élève enregistré pour ces critères.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="sa-pagination">
                {{ $etudiants->links() }}
            </div>
        </div>
    </div>

@endsection
