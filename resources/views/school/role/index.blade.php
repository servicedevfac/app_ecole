@extends('layouts.app')
@section('title', 'Rôles & Permissions de l\'établissement')
@section('content')

    <div class="breadcrumbs-area">
        <h3 style="font-weight: 800; color: #2d3748;">Rôles &amp; Permissions</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li>{{ auth()->user()->ecole->nom ?? 'Mon établissement' }}</li>
        </ul>
    </div>

    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h3>Rôles de l'établissement</h3>
                    <p class="sa-subtitle">{{ $roles->count() }} rôle(s) configuré(s) pour {{ auth()->user()->ecole->nom ?? 'votre établissement' }}</p>
                </div>
                @can('school_roles.create')
                    <a href="{{ route('school.role.create') }}" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark shadow-sm" style="border-radius: 10px; font-weight: 600; padding: 10px 20px;">
                        <i class="fas fa-plus mr-2"></i> Ajouter un rôle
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
                            <th>Permissions</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($roles as $role)
                            @php
                                $usersCount = (int) ($role->users_count ?? 0);
                                $permsCount = (int) ($role->permissions_count ?? 0);
                            @endphp
                            <tr>
                                <td style="color: #94a3b8; font-weight: 600;">#{{ $role->id }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div style="width: 34px; height: 34px; border-radius: 9px; background: #eef2ff; color: #042954; display: flex; align-items: center; justify-content: center; margin-right: 12px; flex-shrink: 0;">
                                            <i class="fas fa-user-shield" style="font-size: 14px;"></i>
                                        </div>
                                        <span style="font-weight: 700; color: #1e293b;">{{ $role->name }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="sa-badge sa-badge-muted">{{ $usersCount }} utilisateur(s)</span>
                                </td>
                                <td>
                                    <span class="sa-badge sa-badge-info">{{ $permsCount }} permission(s)</span>
                                </td>
                                <td class="text-right">
                                    <div class="sa-actions">
                                        @can('school_roles.assign_permissions')
                                            <a href="{{ route('school.role.permissions', $role->id) }}" class="sa-action-btn sa-action-key" title="Permissions">
                                                <i class="fas fa-key"></i>
                                            </a>
                                        @endcan
                                        @can('school_roles.update')
                                            <a href="{{ route('school.role.edit', $role->id) }}" class="sa-action-btn sa-action-edit" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endcan
                                        @can('school_roles.delete')
                                            @if($usersCount === 0)
                                                <form action="{{ route('school.role.destroy', $role->id) }}" method="POST" style="margin: 0; display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="sa-action-btn sa-action-delete" title="Supprimer" onclick="return confirm('Confirmer la suppression du rôle {{ $role->name }} ?')">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="sa-empty">
                                    <i class="fas fa-user-shield"></i>
                                    Aucun rôle configuré pour votre établissement.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
