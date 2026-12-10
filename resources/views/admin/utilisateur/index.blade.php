@extends('layouts.app')
@section('title', 'Gestion des Utilisateurs')
@section('content')

    @php
        $canViewAllSchools = auth()->user()->can('utilisateurs.view_all_schools');
    @endphp

    <div class="breadcrumbs-area">
        <h3 style="font-weight: 800; color: #2d3748;">
            {{ $canViewAllSchools ? 'Comptes directeurs' : 'Utilisateurs' }}
        </h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li>{{ $canViewAllSchools ? 'Administrateurs des établissements' : 'Tous les comptes' }}</li>
        </ul>
    </div>

    <!-- Main Table -->
    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h3>{{ $canViewAllSchools ? 'Administrateurs des Établissements' : 'Liste des Comptes' }}</h3>
                    <p class="sa-subtitle">
                        {{ $canViewAllSchools
                            ? 'Comptes administrateurs rattachés aux établissements de la plateforme'
                            : 'Gérez les comptes utilisateurs de votre établissement' }}
                    </p>
                </div>
                @can('utilisateurs.create')
                    <a href="{{ route('admin.user.create') }}" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark shadow-sm" style="border-radius: 10px; font-weight: 600; padding: 10px 20px;">
                        <i class="fas fa-plus mr-2"></i> {{ $canViewAllSchools ? 'Créer un administrateur' : 'Créer un utilisateur' }}
                    </a>
                @endcan
            </div>

            @can('utilisateurs.view_all_schools')
            <!-- Filter Bar -->
            <form action="{{ route('admin.user.index') }}" method="GET" class="sa-filter-bar">
                <div style="min-width: 240px; flex: 0 1 300px;">
                    <select class="form-control" name="ecole_id" id="ecole_id" onchange="this.form.submit()">
                        <option value="">Toutes les écoles</option>
                        @foreach ($ecoles as $ecole)
                            <option value="{{ $ecole->id }}" {{ request('ecole_id') == $ecole->id ? 'selected' : '' }}>{{ $ecole->nom }}</option>
                        @endforeach
                    </select>
                </div>
                @if(request('ecole_id'))
                    <a href="{{ route('admin.user.index') }}" class="btn btn-light btn-sm" style="border-radius: 8px; padding: 8px 14px; font-size: 13px;">
                        <i class="fas fa-times mr-1"></i> Réinitialiser
                    </a>
                @endif
            </form>
            @endcan

            <div class="sa-table-wrap">
                <table class="table sa-table">
                    <thead>
                        <tr>
                            <th>Utilisateur</th>
                            <th>Établissement</th>
                            <th>Rôle</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div style="width: 38px; height: 38px; border-radius: 50%; background: linear-gradient(135deg, #667eea, #764ba2); display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700; font-size:14px; margin-right: 12px; flex-shrink: 0;">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div style="font-weight: 700; color: #1e293b;">{{ $user->name }}</div>
                                            <div style="font-size: 12.5px; color: #64748b;">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($user->ecole)
                                        <span class="sa-badge sa-badge-info">
                                            <i class="fas fa-school"></i> {{ $user->ecole->nom }}
                                        </span>
                                    @elseif($user->can('plateforme.bypass_tenant'))
                                        <span class="sa-badge sa-badge-dark">
                                            <i class="fas fa-globe"></i> Plateforme
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @forelse($user->roles as $role)
                                        <span class="sa-badge sa-badge-primary">
                                            {{ $role->name }}
                                        </span>
                                    @empty
                                        <span class="text-muted">—</span>
                                    @endforelse
                                </td>
                                <td class="text-right">
                                    <div class="sa-actions">
                                        <a href="{{ route('admin.user.show', $user->id) }}" class="sa-action-btn sa-action-view" title="Voir">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @can('utilisateurs.update')
                                            <a href="{{ route('admin.user.edit', $user->id) }}" class="sa-action-btn sa-action-edit" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endcan
                                        @can('utilisateurs.delete')
                                            <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST" style="margin: 0; display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="sa-action-btn sa-action-delete" title="Supprimer" onclick="return confirm('Confirmer la suppression de {{ $user->name }} ?')">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="sa-empty">
                                    <i class="fas fa-users-slash"></i>
                                    {{ $canViewAllSchools ? 'Aucun administrateur d\'établissement trouvé.' : 'Aucun utilisateur trouvé.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="sa-pagination">
                {{ $users->links() }}
            </div>
        </div>
    </div>

@endsection
