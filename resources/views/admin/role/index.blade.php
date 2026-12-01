@extends('layouts.app')
@section('title', 'Rôles & Permissions')
@section('content')

    <div class="breadcrumbs-area">
        <h3 style="font-weight: 800; color: #2d3748;">Rôles & Permissions</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li>Tous les rôles</li>
        </ul>
    </div>

    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h3>Tous les Rôles</h3>
                    <p class="sa-subtitle">{{ $roles->count() }} rôle(s) configuré(s) sur la plateforme</p>
                </div>
                @can('utilisateurs.create')
                    <a href="{{ route('admin.role.create') }}" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark shadow-sm" style="border-radius: 10px; font-weight: 600; padding: 10px 20px;">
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
                            <th>Type</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($roles as $role)
                            <tr>
                                <td style="color: #94a3b8; font-weight: 600;">#{{ $role->id }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div style="width: 34px; height: 34px; border-radius: 9px; background: {{ $role->name === 'Super Admin' ? '#1e293b' : '#eef2ff' }}; color: {{ $role->name === 'Super Admin' ? '#fff' : '#4f46e5' }}; display: flex; align-items: center; justify-content: center; margin-right: 12px; flex-shrink: 0;">
                                            <i class="fas fa-user-shield" style="font-size: 14px;"></i>
                                        </div>
                                        <span style="font-weight: 700; color: #1e293b;">{{ $role->name }}</span>
                                    </div>
                                </td>
                                <td>
                                    @if($role->name === 'Super Admin')
                                        <span class="sa-badge sa-badge-dark"><i class="fas fa-lock" style="font-size: 10px;"></i> Système protégé</span>
                                    @elseif($role->name === 'Utilisateur')
                                        <span class="sa-badge sa-badge-muted">Système</span>
                                    @else
                                        <span class="sa-badge sa-badge-primary">Personnalisable</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <div class="sa-actions">
                                        <a href="{{ route('admin.role.show', $role->id) }}" class="sa-action-btn sa-action-view" title="Voir">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @can('utilisateurs.update')
                                            @if($role->name != 'Super Admin')
                                                <a href="{{ route('admin.role.permissions', $role->id) }}" class="sa-action-btn sa-action-key" title="Permissions">
                                                    <i class="fas fa-key"></i>
                                                </a>
                                            @endif
                                            @if(!in_array($role->name, ['Utilisateur', 'Super Admin']))
                                                <a href="{{ route('admin.role.edit', $role->id) }}" class="sa-action-btn sa-action-edit" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            @endif
                                        @endcan
                                        @if($role->name != 'Super Admin')
                                            @can('utilisateurs.delete')
                                                <form action="{{ route('admin.role.destroy', $role->id) }}" method="POST" style="margin: 0; display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="sa-action-btn sa-action-delete" title="Supprimer" onclick="return confirm('Confirmer la suppression de ce rôle ?');">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            @endcan
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="sa-empty">
                                    <i class="fas fa-user-shield"></i>
                                    Aucun rôle configuré.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
