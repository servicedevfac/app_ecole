@extends('layouts.app')
@section('title', 'Liste des inscriptions')
@section('content')

    <div class="breadcrumbs-area">
        <h3 style="font-weight: 800; color: #2d3748;">Gestion des Inscriptions</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li><a href="{{ route('admin.etudiant.index') }}">Élèves</a></li>
            <li>Inscriptions</li>
        </ul>
    </div>

    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h3>Toutes les Inscriptions</h3>
                    <p class="sa-subtitle">{{ $inscriptions->total() }} inscription(s) enregistrée(s)</p>
                </div>

                <div class="d-flex flex-wrap" style="gap: 10px;">
                    <a href="{{ route('admin.etudiant.index') }}" class="btn btn-light"
                        style="border-radius: 10px; font-weight: 600; padding: 10px 16px; display: inline-flex; align-items: center; gap: 6px; border: 1px solid #e2e8f0; font-size: 13.5px;">
                        <i class="fas fa-user-graduate"></i> Liste des élèves
                    </a>
                    <a href="{{ route('admin.inscription.create') }}" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark shadow-sm"
                        style="border-radius: 10px; font-weight: 600; padding: 10px 20px; display: inline-flex; align-items: center; gap: 6px; font-size: 13.5px;">
                        <i class="fas fa-plus"></i> Nouvelle Inscription
                    </a>
                </div>
            </div>

            <!-- Filter Bar -->
            <form method="GET" action="{{ route('admin.inscription.index') }}" class="sa-filter-bar">
                <div style="flex: 1 1 240px;">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                        placeholder="Rechercher (Nom, prénom ou matricule)...">
                </div>
                <div style="flex: 0 1 190px;">
                    <select name="status" class="form-control" onchange="this.form.submit()">
                        <option value="">Tous les statuts</option>
                        <option value="inscrite" {{ request('status') === 'inscrite' ? 'selected' : '' }}>Inscrite</option>
                        <option value="suspendue" {{ request('status') === 'suspendue' ? 'selected' : '' }}>Suspendue</option>
                        <option value="abandon" {{ request('status') === 'abandon' ? 'selected' : '' }}>Abandon</option>
                    </select>
                </div>
                <div style="flex: 0 1 210px;">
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
                    @if(request('search') || request('status') || request('classe_id'))
                        <a href="{{ route('admin.inscription.index') }}" class="btn btn-light"
                            style="border-radius: 9px; height: 40px; display: inline-flex; align-items: center; padding: 0 14px; font-size: 13px; border: 1px solid #e2e8f0;">
                            <i class="fas fa-times mr-1"></i> Réinitialiser
                        </a>
                    @endif
                </div>
            </form>

            <div class="sa-table-wrap">
                <table class="table sa-table">
                    <thead>
                        <tr>
                            <th>Élève</th>
                            <th>Année scolaire</th>
                            <th>Parcours (Cycle / Niveau / Classe)</th>
                            <th>Date</th>
                            <th>Statut</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($inscriptions as $inscription)
                            @php
                                $student = $inscription->student;
                                [$statusClass, $statusIcon, $statusLabel] = match($inscription->status) {
                                    'inscrite' => ['sa-badge-success', 'fa-check-circle', 'Inscrite'],
                                    'suspendue' => ['sa-badge-warning', 'fa-pause-circle', 'Suspendue'],
                                    'abandon' => ['sa-badge-danger', 'fa-times-circle', 'Abandon'],
                                    default => ['sa-badge-muted', 'fa-circle', ucfirst((string) $inscription->status)],
                                };
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($student && $student->photo)
                                            <img src="{{ Storage::disk('public')->url($student->photo) }}" alt="{{ $student->nom }}"
                                                style="width: 42px; height: 42px; border-radius: 50%; object-fit: cover; border: 2px solid #e2e8f0; margin-right: 12px; flex-shrink: 0;">
                                        @else
                                            <div style="width: 42px; height: 42px; border-radius: 50%; background: linear-gradient(135deg, #4f46e5, #6366f1); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 14px; margin-right: 12px; flex-shrink: 0;">
                                                {{ strtoupper(substr($student->prenom ?? $student->nom ?? 'E', 0, 1)) }}{{ strtoupper(substr($student->nom ?? '', 0, 1)) }}
                                            </div>
                                        @endif
                                        <div>
                                            @if($student)
                                                <a href="{{ route('admin.etudiant.show', $student->id) }}" style="font-weight: 700; color: #1e293b; font-size: 14px; text-decoration: none;">
                                                    {{ $student->nom }} {{ $student->prenom }}
                                                </a>
                                            @else
                                                <span style="font-weight: 700; color: #64748b;">Élève supprimé</span>
                                            @endif
                                            <div style="font-size: 12px; color: #64748b; font-family: monospace;">
                                                {{ $student->matricule ?? '—' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="sa-badge sa-badge-primary">
                                        {{ $inscription->anneeScolaire->annee ?? '—' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="sa-badge sa-badge-info" style="margin-bottom: 3px;">
                                        {{ optional($inscription->classe)->nom ?? '—' }}
                                    </span>
                                    <div style="font-size: 12px; color: #64748b;">
                                        {{ optional($inscription->cycle)->nom ?? '—' }}
                                        <i class="fas fa-angle-right mx-1"></i>
                                        {{ optional($inscription->niveau)->nom ?? '—' }}
                                    </div>
                                </td>
                                <td style="font-size: 13px; color: #64748b;">
                                    {{ $inscription->created_at?->format('d/m/Y') ?? '—' }}
                                </td>
                                <td>
                                    <span class="sa-badge {{ $statusClass }}">
                                        <i class="fas {{ $statusIcon }}"></i> {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <div class="sa-actions">
                                        @if($student)
                                            <a href="{{ route('admin.etudiant.show', $student->id) }}" class="sa-action-btn sa-action-view" title="Voir profil élève">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        @endif
                                        <a href="{{ route('admin.inscription.edit', $inscription->id) }}" class="sa-action-btn sa-action-edit" title="Modifier l'inscription">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.inscription.destroy', $inscription->id) }}" method="POST"
                                            onsubmit="return confirm('Voulez-vous vraiment supprimer cette inscription ?');"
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
                                    <i class="fas fa-file-signature"></i>
                                    Aucune inscription trouvée.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="sa-pagination">
                {{ $inscriptions->links() }}
            </div>
        </div>
    </div>

@endsection
