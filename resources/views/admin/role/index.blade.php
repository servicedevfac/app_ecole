@extends('layouts.app')
@section('title', 'Rôles Plateforme')
@section('content')

    <div class="breadcrumbs-area">
        <h3 style="font-weight: 800; color: #2d3748;">Rôles Plateforme</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li>Administration Plateforme</li>
        </ul>
    </div>

    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h3>Rôles de la Plateforme</h3>
                    <p class="sa-subtitle">{{ $roles->count() }} rôle(s) plateforme — périmètre SaaS uniquement (les rôles d'établissements sont gérés séparément dans chaque école)</p>
                </div>
                @can('roles.create')
                    <a href="{{ route('admin.role.create') }}" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark shadow-sm" style="border-radius: 10px; font-weight: 600; padding: 10px 20px;">
                        <i class="fas fa-plus mr-2"></i> Ajouter un rôle plateforme
                    </a>
                @endcan
            </div>

            <div class="sa-table-wrap">
                <table class="table sa-table">
                    <thead>
                        <tr>
                            <th style="width: 70px;">ID</th>
                            <th>Nom du rôle</th>
                            <th>Utilisateurs</th>
                            <th>Permissions plateforme</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($roles as $role)
                            @php
                                $isProtected = (bool) ($role->is_protected ?? false);
                                $usersCount = (int) ($role->users_count ?? 0);
                                $permsCount = (int) ($role->permissions_count ?? 0);
                            @endphp
                            <tr>
                                <td style="color: #94a3b8; font-weight: 600;">#{{ $role->id }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div style="width: 34px; height: 34px; border-radius: 9px; background: {{ $isProtected ? '#042954' : '#eef2ff' }}; color: {{ $isProtected ? '#fff' : '#4f46e5' }}; display: flex; align-items: center; justify-content: center; margin-right: 12px; flex-shrink: 0;">
                                            <i class="fas fa-user-shield" style="font-size: 14px;"></i>
                                        </div>
                                        <div>
                                            <span style="font-weight: 700; color: #1e293b;">{{ $role->name }}</span>
                                            @if($isProtected)
                                                <div><span class="sa-badge sa-badge-dark mt-1"><i class="fas fa-lock" style="font-size: 10px;"></i> Système protégé</span></div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="sa-badge sa-badge-muted">{{ $usersCount }} utilisateur(s)</span>
                                </td>
                                <td>
                                    <span class="sa-badge sa-badge-info">
                                        {{ $isProtected ? 'Toutes (plateforme)' : $permsCount . ' permission(s)' }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <div class="sa-actions">
                                        @if(!$isProtected)
                                            @can('roles.assign_permissions')
                                                <a href="{{ route('admin.role.permissions', $role->id) }}" class="sa-action-btn sa-action-key" title="Permissions">
                                                    <i class="fas fa-key"></i>
                                                </a>
                                            @endcan
                                            @can('roles.update')
                                                <a href="{{ route('admin.role.edit', $role->id) }}" class="sa-action-btn sa-action-edit" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            @endcan
                                            @can('roles.delete')
                                                @if($usersCount === 0)
                                                    <form action="{{ route('admin.role.destroy', $role->id) }}" method="POST" style="margin: 0; display: inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="sa-action-btn sa-action-delete" title="Supprimer" onclick="return confirm('Confirmer la suppression du rôle {{ $role->name }} ?')">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            @endcan
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="sa-empty">
                                    <i class="fas fa-user-shield"></i>
                                    Aucun rôle plateforme configuré.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
