@extends('layouts.app')
@section('title', 'Gestion des Établissements')
@section('content')

    <div class="breadcrumbs-area">
        <h3 style="font-weight: 800; color: #2d3748;">Écoles</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li>Liste des écoles</li>
        </ul>
    </div>

    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h3>Liste des Établissements</h3>
                    <p class="sa-subtitle">{{ $ecoles->total() }} établissement(s) enregistré(s) sur la plateforme</p>
                </div>
                <a href="{{ route('admin.ecole.create') }}" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark shadow-sm" style="border-radius: 10px; font-weight: 600; padding: 10px 20px;">
                    <i class="fas fa-plus mr-2"></i> Ajouter un établissement
                </a>
            </div>

            <div class="sa-table-wrap">
                <table class="table sa-table">
                    <thead>
                        <tr>
                            <th>ID Unique</th>
                            <th>Établissement</th>
                            <th>Responsable / Directeur</th>
                            <th>Plan</th>
                            <th>Effectif & Staff</th>
                            <th>Statut</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ecoles as $ecole)
                            <tr>
                                <td>
                                    <span class="sa-badge sa-badge-muted" style="font-family: monospace; font-weight: 700;">
                                        {{ $ecole->code_etablissement ?? '—' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.ecole.show', $ecole) }}" class="d-flex align-items-center" style="text-decoration: none;">
                                        @if($ecole->logo)
                                            <img src="{{ Storage::disk('public')->url($ecole->logo) }}" alt="Logo" style="width: 42px; height: 42px; border-radius: 10px; object-fit: cover; border: 1px solid #e2e8f0; margin-right: 12px; flex-shrink: 0;">
                                        @else
                                            <div style="width: 42px; height: 42px; border-radius: 10px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; color: #94a3b8; font-size: 17px; margin-right: 12px; flex-shrink: 0;">
                                                <i class="fas fa-school"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div style="font-weight: 700; color: #1e293b; font-size: 14px;">{{ $ecole->nom }}</div>
                                            <div style="font-size: 12px; color: #94a3b8;">{{ $ecole->email ?? $ecole->slug }}</div>
                                        </div>
                                    </a>
                                </td>
                                <td>
                                    @if($ecole->nom_responsable)
                                        <span style="font-weight: 600; color: #334155;">{{ $ecole->nom_responsable }}</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="sa-badge sa-badge-info">{{ $ecole->plan ?? 'Standard' }}</span>
                                </td>
                                <td>
                                    <div style="font-weight: 600; color: #1e293b; font-size: 13.5px;">
                                        <i class="fas fa-user-graduate mr-1 text-muted"></i> {{ $ecole->etudiants_count }} élèves
                                    </div>
                                    <div style="font-size: 12px; color: #64748b;">
                                        <i class="fas fa-users-cog mr-1 text-muted"></i> {{ $ecole->users_count }} comptes &bull; {{ $ecole->enseignants_count }} profs
                                    </div>
                                </td>
                                <td>
                                    @if($ecole->is_active)
                                        <span class="sa-badge sa-badge-success">
                                            <i class="fas fa-circle" style="font-size: 7px;"></i> Actif
                                        </span>
                                    @else
                                        <span class="sa-badge sa-badge-danger">
                                            <i class="fas fa-circle" style="font-size: 7px;"></i> Inactif
                                        </span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <div class="sa-actions">
                                        <a href="{{ route('admin.ecole.show', $ecole->slug) }}" class="sa-action-btn sa-action-view" title="Voir les détails">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.ecole.edit', $ecole->slug) }}" class="sa-action-btn sa-action-edit" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.ecole.toggle_status', $ecole->slug) }}" method="POST" onsubmit="return confirm('{{ $ecole->is_active ? 'Désactiver cet établissement ? Tous ses utilisateurs perdront immédiatement accès à la plateforme.' : 'Réactiver cet établissement et rétablir l\'accès à ses utilisateurs ?' }}')" style="margin: 0; display: inline;">
                                            @csrf
                                            @method('PATCH')
                                            @if($ecole->is_active)
                                                <button type="submit" class="sa-action-btn sa-action-delete" title="Désactiver l'établissement">
                                                    <i class="fas fa-ban"></i>
                                                </button>
                                            @else
                                                <button type="submit" class="sa-action-btn sa-action-edit" title="Réactiver l'établissement">
                                                    <i class="fas fa-check-circle"></i>
                                                </button>
                                            @endif
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="sa-empty">
                                    <i class="fas fa-school"></i>
                                    Aucun établissement enregistré pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="sa-pagination">
                {{ $ecoles->links() }}
            </div>
        </div>
    </div>

@endsection
