@extends('layouts.app')
@section('title', 'Gestion des Utilisateurs')
@section('content')

    <div class="breadcrumbs-area">
        <h3 style="font-weight: 800; color: #2d3748;">Comptes directeurs & Utilisateurs</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li>Tous les comptes</li>
        </ul>
    </div>

    <!-- Summary Cards -->
    <div class="row gutters-20">
        <div class="col-xl-4 col-lg-4 col-md-6 col-12 mg-b-20">
            <div class="dashboard-summery-one h-100 mb-0 d-flex align-items-center" style="border-top: 4px solid #667eea; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); background: #fff; padding: 22px;">
                <div class="d-flex align-items-center justify-content-between w-100">
                    <div class="item-icon d-flex align-items-center justify-content-center flex-shrink-0" style="background: linear-gradient(135deg, #667eea, #764ba2); width: 60px; height: 60px; border-radius: 12px;">
                        <i class="fas fa-users text-white" style="font-size: 24px;"></i>
                    </div>
                    <div class="item-content text-right ml-3">
                        <h6 class="text-uppercase mb-1" style="font-size: 11px; letter-spacing: 1px; color: #777;">Total Utilisateurs</h6>
                        <h2 class="text-dark font-weight-bold mb-0" style="font-size: 28px;">{{ $users->total() }}</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-lg-4 col-md-6 col-12 mg-b-20">
            <div class="dashboard-summery-one h-100 mb-0 d-flex align-items-center" style="border-top: 4px solid #48bb78; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); background: #fff; padding: 22px;">
                <div class="d-flex align-items-center justify-content-between w-100">
                    <div class="item-icon d-flex align-items-center justify-content-center flex-shrink-0" style="background: linear-gradient(135deg, #48bb78, #38a169); width: 60px; height: 60px; border-radius: 12px;">
                        <i class="fas fa-school text-white" style="font-size: 24px;"></i>
                    </div>
                    <div class="item-content text-right ml-3">
                        <h6 class="text-uppercase mb-1" style="font-size: 11px; letter-spacing: 1px; color: #777;">Avec École (page)</h6>
                        <h2 class="text-dark font-weight-bold mb-0" style="font-size: 28px;">{{ $users->whereNotNull('ecole_id')->count() }}</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-lg-4 col-md-12 col-12 mg-b-20">
            <div class="dashboard-summery-one h-100 mb-0 d-flex align-items-center" style="border-top: 4px solid #f6ad55; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); background: #fff; padding: 22px;">
                <div class="d-flex align-items-center justify-content-between w-100">
                    <div class="item-icon d-flex align-items-center justify-content-center flex-shrink-0" style="background: linear-gradient(135deg, #f6ad55, #ed8936); width: 60px; height: 60px; border-radius: 12px;">
                        <i class="fas fa-shield-alt text-white" style="font-size: 24px;"></i>
                    </div>
                    <div class="item-content text-right ml-3">
                        <h6 class="text-uppercase mb-1" style="font-size: 11px; letter-spacing: 1px; color: #777;">Globaux (page)</h6>
                        <h2 class="text-dark font-weight-bold mb-0" style="font-size: 28px;">{{ $users->whereNull('ecole_id')->count() }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Table -->
    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h3>Liste des Comptes</h3>
                    <p class="sa-subtitle">Gérez les accès administrateurs, directeurs et personnels de la plateforme</p>
                </div>
                @can('utilisateurs.create')
                    <a href="{{ route('admin.user.create') }}" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark shadow-sm" style="border-radius: 10px; font-weight: 600; padding: 10px 20px;">
                        <i class="fas fa-plus mr-2"></i> Créer un utilisateur
                    </a>
                @endcan
            </div>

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
                                    @elseif($user->hasRole('Super Admin'))
                                        <span class="sa-badge sa-badge-dark">
                                            <i class="fas fa-globe"></i> Global
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @foreach($user->roles as $role)
                                        <span class="sa-badge sa-badge-primary">{{ $role->name }}</span>
                                    @endforeach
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
                                    Aucun utilisateur trouvé.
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
